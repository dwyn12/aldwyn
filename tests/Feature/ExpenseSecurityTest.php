<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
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
}
