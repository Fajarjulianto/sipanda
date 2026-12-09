<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

test('login screen can be rendered', function () {
    $this->get(route('login'))->assertOk();
});

test('user can authenticate using username', function () {
    $user = User::factory()->create(['username' => 'operator.test', 'password' => 'rahasia']);

    $response = $this->post(route('login.store'), [
        'login' => 'operator.test',
        'password' => 'rahasia',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard'));
});

test('user can authenticate using email', function () {
    $user = User::factory()->create(['email' => 'user@example.test', 'password' => 'rahasia']);

    $this->post(route('login.store'), [
        'login' => 'user@example.test',
        'password' => 'rahasia',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('login fails with wrong password', function () {
    User::factory()->create(['username' => 'salah', 'password' => 'benar']);

    $this->post(route('login.store'), [
        'login' => 'salah',
        'password' => 'salah',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();
});

test('session id is regenerated after login', function () {
    $user = User::factory()->create(['username' => 'regenerate', 'password' => 'rahasia']);

    $this->get(route('login'));
    $before = session()->getId();

    $this->post(route('login.store'), [
        'login' => 'regenerate',
        'password' => 'rahasia',
    ]);

    expect(session()->getId())->not->toBe($before);
});

test('users can logout and session is invalidated', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('guest is redirected to login from internal pages', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('permintaan.index'))->assertRedirect(route('login'));
});

test('guest receives 401 when role middleware finds no user', function () {
    Route::middleware(['web', 'peran:admin'])->get('/_cek-401', fn () => 'ok');

    $this->get('/_cek-401')->assertUnauthorized();
});

test('authenticated user is redirected from login page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('login'))->assertRedirect(route('dashboard'));
});
