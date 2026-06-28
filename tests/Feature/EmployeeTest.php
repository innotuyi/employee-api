<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate(): string
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        return $response->json('token');
    }

    public function test_unauthenticated_user_cannot_access_employees(): void
    {
        $this->getJson('/api/employees')->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_employee(): void
    {
        $token = $this->authenticate();

        $response = $this->withToken($token)->postJson('/api/employees', [
            'first_name' => 'Alice',
            'last_name' => 'Smith',
            'email' => 'alice@company.com',
            'department' => 'Engineering',
            'position' => 'Backend Developer',
            'salary' => 75000,
            'hire_date' => '2024-01-15',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.email', 'alice@company.com');

        $this->assertDatabaseHas('employees', [
            'email' => 'alice@company.com',
        ]);
    }

    public function test_authenticated_user_can_list_employees(): void
    {
        $token = $this->authenticate();
        $user = User::first();

        Employee::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);

        $response = $this->withToken($token)->getJson('/api/employees');

        $response->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_authenticated_user_can_update_employee(): void
    {
        $token = $this->authenticate();
        $user = User::first();

        $employee = Employee::factory()->create([
            'user_id' => $user->id,
            'department' => 'HR',
        ]);

        $response = $this->withToken($token)->putJson("/api/employees/{$employee->id}", [
            'department' => 'Finance',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.department', 'Finance');
    }

    public function test_authenticated_user_can_delete_employee(): void
    {
        $token = $this->authenticate();
        $user = User::first();

        $employee = Employee::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->withToken($token)->deleteJson("/api/employees/{$employee->id}");

        $response->assertOk();
        $this->assertSoftDeleted('employees', [
            'id' => $employee->id,
        ]);
    }
}
