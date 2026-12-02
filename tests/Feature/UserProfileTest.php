<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('users.profile passes for anyone', function () {
    $this
        ->get(route("users.profile", ['user' => User::factory()->create()]))
        ->assertStatus(200);

    $this
        ->actingAs(User::factory()->create())
        ->get(route("users.profile", ['user' => User::factory()->create()]))
        ->assertStatus(200);
});

test('users.profile fails with not found when trying to open tab not specified in UserProfileTab enum', function () {
    $this
        ->get(route("users.profile", ['user' => User::factory()->create(), 'tab' => 'wrong-value']))
        ->assertNotFound();
});

test('users.profile returns inertia response with user data, tab content, list of tabs and active tab', function () {
    $this
        ->get(route("users.profile", ['user' => User::factory()->create()]))
        ->assertSuccessful()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('app/UserProfile')
                ->has('user')
                ->has('tabs')
                ->has('activeTab')
                ->loadDeferredProps(
                    fn (AssertableInertia $reload) => $reload
                        ->has('content')
                )
        );
});

test('users.profile will return 404 for missing entry', function () {
    $this
        ->get(route("users.profile", ['user' => 'not-existing']))
        ->assertNotFound();
});
