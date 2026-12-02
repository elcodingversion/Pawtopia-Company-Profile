<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are sent to the Filament admin login and account registration pages', function () {
    $this->get(route('login'))->assertRedirect('/admin/login');
    $this->get(route('register'))->assertRedirect('/account/register');
    $this->get('/admin/login')->assertOk();
    $this->get('/account/register')->assertOk();
});

test('legacy html auth urls redirect to the Laravel routes', function () {
    $this->get('/login.html')->assertRedirect(route('login'));
    $this->get('/register.html')->assertRedirect(route('register'));
});

test('registration creates and signs in a regular user even if an admin role is submitted', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'New Member',
        'email' => 'member@example.com',
        'password' => 'A-secure-password',
        'password_confirmation' => 'A-secure-password',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'member@example.com',
        'role' => 'user',
    ]);
});

test('users can log in and log out', function () {
    User::factory()->create([
        'email' => 'member@example.com',
        'password' => 'A-secure-password',
    ]);

    $this->post(route('login.store'), [
        'email' => 'member@example.com',
        'password' => 'A-secure-password',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticated();

    $this->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('only administrators can access the admin panel', function () {
    $this->get('/admin')->assertRedirect('/admin/login');

    $member = User::factory()->create();
    $this->actingAs($member)->get('/admin')->assertForbidden();

    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    $dashboard = $this->actingAs($admin)
        ->get('/admin')
        ->assertOk();

    foreach (['Dashboard', 'Article Category', 'Article', 'Info', 'Review', 'Service', 'Sosial Media', 'Staff'] as $label) {
        $dashboard->assertSee($label);
    }

    $dashboard
        ->assertSeeInOrder(['Dashboard', 'Article Category', 'Article', 'Info', 'Review', 'Service', 'Sosial Media', 'Staff'])
        ->assertSee('Ringkasan Situs')
        ->assertSee('Pengguna');
});

test('regular users can access their account panel', function () {
    $member = User::factory()->create();

    $this->actingAs($member)
        ->get('/account')
        ->assertOk()
        ->assertSee('Status akun');
});
