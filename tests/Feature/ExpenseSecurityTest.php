<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\Household;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
    }

    public function test_expense_date_is_set_by_the_server_not_the_request(): void
    {
        $user = User::factory()->create();
        $category = Category::first();

        $this->actingAs($user)->post(route('expenses.store'), [
            'title' => 'Lunch', 'amount' => 250, 'category_id' => $category->id,
            'expense_date' => '2020-01-01',
        ])->assertRedirect();

        $this->assertTrue(Expense::where('title', 'Lunch')->firstOrFail()->expense_date->isToday());
    }

    public function test_a_user_cannot_open_another_users_individual_expense(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $expense = Expense::create(['user_id' => $owner->id, 'category_id' => Category::first()->id, 'title' => 'Private', 'amount' => 100, 'expense_date' => today()]);

        $this->actingAs($other)->get(route('expenses.show', $expense))->assertForbidden();
    }

    public function test_saving_an_existing_monthly_budget_updates_it(): void
    {
        $user = User::factory()->create();
        $month = now()->startOfMonth();
        Budget::create(['user_id' => $user->id, 'amount' => 100, 'month' => $month]);

        $this->actingAs($user)->post(route('budget.save'), ['amount' => 250])
            ->assertRedirect();

        $this->assertSame(1, Budget::where('user_id', $user->id)->whereDate('month', $month)->count());
        $this->assertSame('250.00', Budget::where('user_id', $user->id)->whereDate('month', $month)->firstOrFail()->amount);
    }

    public function test_budget_page_is_available_to_an_individual_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('budget.edit'))
            ->assertOk()
            ->assertSee('Save budget');
    }

    public function test_household_member_cannot_access_the_budget_editor(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $household = Household::create(['name' => 'Home', 'owner_id' => $owner->id]);
        $household->members()->attach([$owner->id => ['role' => 'owner'], $member->id => ['role' => 'member']]);

        $this->actingAs($member)->get(route('budget.edit'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error', 'Only the household owner can set the shared monthly budget.');
    }
}
