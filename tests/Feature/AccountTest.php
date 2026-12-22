<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function form(array $changes = []): array
    {
        return $changes + ['name' => 'Asha Mussa', 'username' => 'Asha_2012', 'curriculum' => 'necta', 'level' => 'form2', 'school' => 'Mlimani', 'password' => 'siri123', 'password_confirmation' => 'siri123'];
    }

    public function test_a_child_registers_with_a_username_and_no_phone(): void
    {
        $this->post('/register', $this->form())->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['username' => 'asha_2012', 'phone' => null, 'level' => 'form2', 'is_admin' => false]);
        $this->assertSame('lower', User::sole()->band());
    }

    public function test_a_class_must_belong_to_the_syllabus(): void
    {
        $this->post('/register', $this->form(['curriculum' => 'ib', 'level' => 'form2']))->assertSessionHasErrors('level');
        $this->post('/register', $this->form(['curriculum' => 'ib', 'level' => 'dp']))->assertSessionHasNoErrors();
        $this->assertSame('advanced', User::sole()->band());
    }

    public function test_usernames_are_unique_and_simple(): void
    {
        User::factory()->create(['username' => 'asha']);
        foreach (['Asha', 'as', 'asha mussa', 'asha!'] as $username) {
            $this->post('/register', $this->form(['username' => $username]))->assertSessionHasErrors('username');
        }
        $this->post('/register', $this->form(['phone' => '0212345678']))->assertSessionHasErrors('phone');
        $this->post('/register', $this->form(['is_admin' => 1]));
        $this->assertFalse(User::where('username', 'asha_2012')->sole()->is_admin);
    }

    public function test_signing_in_with_username_or_phone(): void
    {
        User::factory()->create(['username' => 'juma', 'phone' => '0754000111', 'password' => 'siri123']);

        $this->post('/login', ['login' => 'juma', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->assertGuest();
        $this->post('/login', ['login' => 'JUMA', 'password' => 'siri123'])->assertRedirect(route('dashboard'));
        $this->post('/logout');
        $this->post('/login', ['login' => '+255 754 000 111', 'password' => 'siri123'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('play.index'))->assertRedirect(route('login'));
    }

    public function test_the_account_is_changed_and_deleted_with_the_password(): void
    {
        $user = User::factory()->create(['password' => 'siri123']);
        $this->actingAs($user)->put('/account', ['name' => 'New Name', 'curriculum' => 'cambridge', 'level' => 'igcse', 'avatar' => '🚀'])->assertSessionHasNoErrors();
        $this->assertSame('upper', $user->fresh()->band());
        $this->actingAs($user)->put('/account', ['name' => 'X', 'curriculum' => 'necta', 'level' => 'form1', 'avatar' => '💀'])->assertSessionHasErrors('avatar');

        $this->actingAs($user)->delete('/account', ['delete_password' => 'wrong'])->assertSessionHasErrors('delete_password');
        $this->assertModelExists($user);
        $this->actingAs($user)->delete('/account', ['delete_password' => 'siri123'])->assertRedirect(route('home'));
        $this->assertModelMissing($user);
    }

    public function test_the_admin_pages_do_not_exist_for_others(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertNotFound();
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
    }

    public function test_the_admin_can_block_an_account_and_give_a_new_password(): void
    {
        $person = User::factory()->create(['username' => 'baraka']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin?q=bara')->assertSee('baraka');
        $this->actingAs($admin)->patch(route('admin.users.password', $person))->assertSessionHas('new_password');
        $this->actingAs($admin)->patch(route('admin.users.suspend', $person));
        $this->actingAs($admin)->patch(route('admin.users.suspend', $admin))->assertForbidden();
        $this->actingAs($person->fresh())->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_the_console_command_makes_an_admin(): void
    {
        $user = User::factory()->create(['username' => 'mwalimu', 'phone' => '0712345678']);
        $other = User::factory()->create(['username' => 'neema']);

        $this->artisan('app:admin', ['login' => '255712345678'])->assertSuccessful();
        $this->artisan('app:admin', ['login' => 'Neema'])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
        $this->assertTrue($other->fresh()->is_admin);
        $this->artisan('app:admin', ['login' => 'nobody'])->assertFailed();
    }
}
