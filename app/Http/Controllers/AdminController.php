<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Household;
use App\Models\ProblemReport;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function authorizeAdmin(Request $r): void
    {
        abort_unless($r->user()->isAdmin(), 403);
    }

    public function dashboard(Request $r)
    {
        $this->authorizeAdmin($r);

        return view('admin.dashboard', ['users' => User::count(), 'active' => User::where('status', 'active')->count(), 'groups' => Household::count(), 'expenses' => Expense::count(), 'recentUsers' => User::latest()->take(6)->get(), 'logs' => \DB::table('activity_logs')->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')->select('activity_logs.*', 'users.name')->latest('activity_logs.created_at')->take(10)->get()]);
    }

    public function users(Request $r)
    {
        $this->authorizeAdmin($r);

        return view('admin.users', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function toggleUser(Request $r, User $user)
    {
        $this->authorizeAdmin($r);
        abort_if($user->id === $r->user()->id, 422, 'You cannot deactivate your own account.');
        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);

        return back()->with('success', 'Account status updated.');
    }

    public function deleteUser(Request $r, User $user)
    {
        $this->authorizeAdmin($r);
        abort_if($user->id === $r->user()->id, 422, 'You cannot delete your own account.');
        $user->delete();

        return back()->with('success', 'User account deleted.');
    }

    public function groups(Request $r)
    {
        $this->authorizeAdmin($r);

        return view('admin.groups', ['groups' => Household::withCount('members')->latest()->paginate(20)]);
    }

    public function reports(Request $r)
    {
        $this->authorizeAdmin($r);

        return view('admin.reports', ['reports' => ProblemReport::with('user')->latest()->paginate(20)]);
    }

    public function updateReport(Request $r, ProblemReport $report)
    {
        $this->authorizeAdmin($r);
        $data = $r->validate(['status' => ['required', 'in:open,in_progress,resolved']]);
        $report->update($data);

        return back()->with('success', 'Report status updated.');
    }

    public function settings(Request $r)
    {
        $this->authorizeAdmin($r);

        return view('admin.settings', ['registrationEnabled' => SystemSetting::value('registration_enabled', '1'), 'supportEmail' => SystemSetting::value('support_email', '')]);
    }

    public function saveSettings(Request $r)
    {
        $this->authorizeAdmin($r);
        $data = $r->validate(['registration_enabled' => ['required', 'boolean'], 'support_email' => ['nullable', 'email', 'max:255']]);
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', 'System settings saved.');
    }
}
