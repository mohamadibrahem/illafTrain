<?php

namespace Tests\Feature;

use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_users_via_filament(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'New Staff',
                'email' => 'staffer@example.com',
                'role' => 'staff',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::where('email', 'staffer@example.com')->first();
        $this->assertNotNull($created);

        Livewire::test(EditUser::class, ['record' => $created->getRouteKey()])
            ->fillForm([
                'name' => 'Updated Staff',
                'email' => 'staffer@example.com',
                'role' => 'staff',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('Updated Staff', $created->fresh()->name);

        Livewire::test(ListUsers::class)
            ->callTableAction('delete', $created);

        $this->assertDatabaseMissing('users', ['email' => 'staffer@example.com']);
    }

    public function test_staff_cannot_access_user_management_resource(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff);

        $this->get('/admin/users')->assertForbidden();
    }
}
