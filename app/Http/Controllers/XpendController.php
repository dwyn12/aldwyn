<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Household;
use App\Models\Invitation;
use App\Models\ProblemReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class XpendController extends Controller
{
    private function household(Request $request): ?Household
    {
        return $request->user()->households()->first();
    }

    private function accessibleExpenses(Request $request)
    {
        $household = $this->household($request);

        return Expense::with(['user', 'category'])->when($household, fn ($q) => $q->where('household_id', $household->id), fn ($q) => $q->where('user_id', $request->user()->id));
    }

    private function allowed(Request $request, Expense $expense): void
    {
        $household = $this->household($request);
        abort_unless(($household && $expense->household_id === $household->id) || (! $household && $expense->user_id === $request->user()->id), 403);
    }

    private function canEdit(Request $request, Expense $expense): void
    {
        $this->allowed($request, $expense);
        abort_unless($expense->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
    }

    public function dashboard(Request $request)
    {
        $base = $this->accessibleExpenses($request);
        $today = (clone $base)->whereDate('expense_date', today());
        $month = (clone $base)->whereBetween('expense_date', [now()->startOfMonth(), now()->endOfMonth()]);
        $household = $this->household($request);
        $budget = Budget::where($household ? 'household_id' : 'user_id', $household?->id ?? $request->user()->id)->whereDate('month', now()->startOfMonth())->first();
        $top = (clone $month)->selectRaw('category_id, SUM(amount) total')->groupBy('category_id')->orderByDesc('total')->first();
        $range = $request->query('range', 'daily');
        abort_unless(in_array($range, ['daily', 'weekly', 'monthly'], true), 404);
        [$labels,$values] = $this->chartData((clone $base), $range);

        return view('dashboard', compact('household', 'budget', 'top', 'labels', 'values', 'range'))->with(['todayTotal' => $today->sum('amount'), 'todayCount' => $today->count(), 'monthTotal' => $month->sum('amount'), 'recent' => $base->latest()->take(6)->get()]);
    }

    public function expenses(Request $request)
    {
        $q = $this->accessibleExpenses($request);
        if ($request->filled('search')) {
            $q->where('title', 'like', '%'.$request->search.'%');
        } if ($request->filled('category')) {
            $q->where('category_id', $request->category);
        } if ($request->filled('person')) {
            $q->whereHas('user', fn ($x) => $x->where('name', 'like', '%'.$request->person.'%'));
        } if ($request->filled('amount')) {
            $q->where('amount', $request->amount);
        }

        return view('expenses.index', ['expenses' => $q->latest()->paginate(12)->withQueryString(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function createExpense()
    {
        return view('expenses.form', ['expense' => new Expense, 'categories' => Category::orderBy('name')->get()]);
    }

    private function expenseData(Request $request): array
    {
        return $request->validate(['title' => ['required', 'string', 'max:120'], 'amount' => ['required', 'numeric', 'gt:0', 'max:99999999'], 'category_id' => ['required', 'exists:categories,id'], 'notes' => ['nullable', 'string', 'max:2000'], 'receipt' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']]);
    }

    public function storeExpense(Request $request)
    {
        $data = $this->expenseData($request);
        $data['user_id'] = $request->user()->id;
        $data['household_id'] = $this->household($request)?->id;
        $data['expense_date'] = today();
        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')->store('receipts', 'local');
        } $expense = Expense::create($data);
        $this->log($request, 'created expense', $expense);

        return redirect()->route('expenses.show', $expense)->with('success', 'Expense added successfully.');
    }

    public function showExpense(Request $request, Expense $expense)
    {
        $this->allowed($request, $expense);

        return view('expenses.show', compact('expense'));
    }

    public function editExpense(Request $request, Expense $expense)
    {
        $this->canEdit($request, $expense);

        return view('expenses.form', ['expense' => $expense, 'categories' => Category::orderBy('name')->get()]);
    }

    public function updateExpense(Request $request, Expense $expense)
    {
        $this->canEdit($request, $expense);
        $data = $this->expenseData($request);
        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path) {
                Storage::disk('local')->delete($expense->receipt_path);
            } $data['receipt_path'] = $request->file('receipt')->store('receipts', 'local');
        } $expense->update($data);
        $this->log($request, 'updated expense', $expense);

        return redirect()->route('expenses.show', $expense)->with('success', 'Expense updated successfully.');
    }

    public function deleteExpense(Request $request, Expense $expense)
    {
        $this->canEdit($request, $expense);
        if ($expense->receipt_path) {
            Storage::disk('local')->delete($expense->receipt_path);
        } $this->log($request, 'deleted expense', $expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }

    public function receipt(Request $request, Expense $expense)
    {
        $this->allowed($request, $expense);
        abort_unless($expense->receipt_path && Storage::disk('local')->exists($expense->receipt_path), 404);

        return Storage::disk('local')->response($expense->receipt_path);
    }

    public function saveBudget(Request $request)
    {
        $data = $request->validate(['amount' => ['required', 'numeric', 'gt:0', 'max:99999999']]);
        $household = $this->household($request);
        if ($household && (int) $household->owner_id !== (int) $request->user()->id) {
            return back()->with('error', 'Only the household owner can set the shared monthly budget.');
        }
        $month = now()->startOfMonth();
        $scope = $household
            ? ['household_id' => $household->id]
            : ['user_id' => $request->user()->id];

        $budget = Budget::where($scope)->whereDate('month', $month)->first();

        if ($budget) {
            $budget->update(['amount' => $data['amount']]);
        } else {
            Budget::create([...$scope, 'month' => $month, 'amount' => $data['amount']]);
        }

        return back()->with('success', 'Monthly budget saved.');
    }

    public function budgetPage(Request $request)
    {
        $household = $this->household($request);
        if ($household && (int) $household->owner_id !== (int) $request->user()->id) {
            return redirect()->route('dashboard')->with('error', 'Only the household owner can set the shared monthly budget.');
        }

        $budget = Budget::where(
            $household ? 'household_id' : 'user_id',
            $household?->id ?? $request->user()->id,
        )->whereDate('month', now()->startOfMonth())->first();

        return view('budget', compact('household', 'budget'));
    }

    public function householdPage(Request $request)
    {
        return view('household', ['household' => $this->household($request), 'invitations' => Invitation::where('email', $request->user()->email)->whereNull('accepted_at')->where('expires_at', '>', now())->get()]);
    }

    public function createHousehold(Request $request)
    {
        abort_if($this->household($request), 422, 'You already belong to a household.');
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $h = Household::create(['name' => $data['name'], 'owner_id' => $request->user()->id]);
        $h->members()->attach($request->user()->id, ['role' => 'owner']);

        return back()->with('success', 'Household created.');
    }

    public function invite(Request $request, Household $household)
    {
        abort_unless($household->owner_id === $request->user()->id, 403);
        if ($request->user()->isPartner()) {
            $memberCount = $household->members()->count();
            $pendingInvites = Invitation::where('household_id', $household->id)->whereNull('accepted_at')->where('expires_at', '>', now())->count();
            if ($memberCount + $pendingInvites >= 2) {
                abort(422, 'Partner households can only include one additional member.');
            }
        }

        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        Invitation::updateOrCreate(['household_id' => $household->id, 'email' => $data['email'], 'accepted_at' => null], ['invited_by' => $request->user()->id, 'token' => Str::random(48), 'expires_at' => now()->addDays(7)]);

        return back()->with('success', 'Invitation created. Share the invite link with the member.');
    }

    public function acceptInvite(Request $request, Invitation $invitation)
    {
        abort_unless($invitation->email === $request->user()->email && ! $invitation->accepted_at && $invitation->expires_at->isFuture(), 403);
        abort_if($this->household($request), 422, 'Leave your current household before joining another.');
        $household = $invitation->household;
        if ($household->owner->isPartner() && $household->members()->count() >= 2) {
            abort(422, 'This partner household is already full.');
        }
        if ($household->members()->where('user_id', $request->user()->id)->exists()) {
            $invitation->update(['accepted_at' => now()]);

            return redirect()->route('household')->with('success', 'You are already a member of '.$household->name.'.');
        }
        $household->members()->attach($request->user()->id, ['role' => 'member']);
        $invitation->update(['accepted_at' => now()]);

        return redirect()->route('household')->with('success', 'You joined '.$household->name.'.');
    }

    public function removeMember(Request $request, Household $household, $userId)
    {
        abort_unless($household->owner_id === $request->user()->id && (int) $userId !== $household->owner_id, 403);
        $household->members()->detach($userId);

        return back()->with('success', 'Member removed.');
    }

    public function profile(Request $request)
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100'], 'email' => ['required', 'email', 'unique:users,email,'.$request->user()->id]]);
        $request->user()->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function changePassword(Request $request)
    {
        $request->validate(['current_password' => ['required', 'current_password'], 'password' => ['required', 'string', 'min:14', 'max:72', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/\d/', 'regex:/[^A-Za-z0-9\s]/', 'confirmed']]);
        $request->user()->update(['password' => $request->password]);

        return back()->with('success', 'Password changed.');
    }

    public function reportForm()
    {
        return view('reports.create');
    }

    public function submitReport(Request $request)
    {
        $data = $request->validate(['subject' => ['required', 'string', 'max:140'], 'message' => ['required', 'string', 'max:3000']]);
        ProblemReport::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('dashboard')->with('success', 'Problem report sent. We’ll review it shortly.');
    }

    private function chartData($query, string $range): array
    {
        $labels = [];
        $keys = [];
        if ($range === 'daily') {
            for ($day = now()->subDays(6)->startOfDay(); $day->lte(now()); $day->addDay()) {
                $keys[] = $day->toDateString();
                $labels[] = $day->format('D');
            } $index = $query->whereBetween('expense_date', [now()->subDays(6)->toDateString(), today()])->get()->groupBy(fn ($e) => $e->expense_date->toDateString())->map(fn ($items) => $items->sum('amount'));
        } elseif ($range === 'weekly') {
            for ($week = now()->startOfWeek()->subWeeks(7); $week->lte(now()); $week->addWeek()) {
                $keys[] = $week->toDateString();
                $labels[] = $week->format('M j');
            } $index = $query->whereBetween('expense_date', [now()->startOfWeek()->subWeeks(7)->toDateString(), today()])->get()->groupBy(fn ($e) => $e->expense_date->startOfWeek()->toDateString())->map(fn ($items) => $items->sum('amount'));
        } else {
            for ($month = now()->startOfMonth()->subMonths(11); $month->lte(now()); $month->addMonth()) {
                $keys[] = $month->format('Y-m');
                $labels[] = $month->format('M');
            } $index = $query->whereBetween('expense_date', [now()->startOfMonth()->subMonths(11)->toDateString(), today()])->get()->groupBy(fn ($e) => $e->expense_date->format('Y-m'))->map(fn ($items) => $items->sum('amount'));
        }

        return [$labels, array_map(fn ($key) => (float) ($index[$key] ?? 0), $keys)];
    }

    private function log(Request $r, string $action, $model): void
    {
        \DB::table('activity_logs')->insert(['user_id' => $r->user()->id, 'action' => $action, 'subject_type' => get_class($model), 'subject_id' => $model->id, 'ip_address' => $r->ip(), 'created_at' => now(), 'updated_at' => now()]);
    }
}
