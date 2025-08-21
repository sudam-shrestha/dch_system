<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
beforeEach(function () {
    $this->user = User::factory()->create();
});
test('confirm password screen can be rendered', function () {
    // $user = User::factory()->create();

    $response = $this->actingAs($this->user)->get('/confirm-password');

    $response->assertStatus(200);
   
});

test('password can be confirmed', function () {
   

    // simulate accessing a protected route
   $this->actingAs($this->user)->get(route('profile.edit'))->assertRedirect(route('password.confirm'));


    // now confirm password
    $response = $this->actingAs($this->user)->post(route('password.confirm.store'), [
        'password' => 'password',
    ]);

    $response->assertRedirect(); // Laravel should redirect to intended URL
    $response->assertSessionHasNoErrors();
});


test('password is not confirmed with invalid password', function () {
    // $user = User::factory()->create();

    $response = $this->actingAs($this->user)->post('/confirm-password', [
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors();
});
