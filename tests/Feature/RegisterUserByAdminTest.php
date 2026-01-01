<?php
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/** @var TestCase $this */

use App\Models\User;
use Database\Seeders\Userseeder;
use Illuminate\Support\Facades\Gate;

use function PHPUnit\Framework\assertEquals;

uses(RefreshDatabase::class);


beforeEach(function () {
    $this->seed(Userseeder::class); // ✅ دیتابیس قبل از هر تست با DatabaseSeeder پر می‌شود
});

test('authentication', function () {
    $response = $this->postJson('/api/admin/user');
    $response->assertStatus(401);
});

test('authorization', function () {
    $user = User::whereEmail('user@gmail.com')->first();
    $response = $this->actingAs($user)->postJson('/api/admin/user');
    $response->assertStatus(403);
});

test('validation', function () {
    Gate::shouldReceive('allows')
        ->with('create_user')
        ->andReturn(true);
    $user = User::whereEmail('admin@gmail.com')->first();
    $response = $this->actingAs($user)->postJson('/api/admin/user');
    $response->assertStatus(422);
});

test('an_admin_can_register_new_user', function () {
    Gate::shouldReceive('allows')
        ->with('create_user')
        ->andReturn(true);
    $user = User::whereEmail('admin@gmail.com')->first();
    $response = $this->actingAs($user)->postJson('/api/admin/user',[
            'first_name' => 'test',
            'last_name' => 'testi',
            'email' => 'test@gmail.com',
            'password' => Hash::make('12345678'),
    ]);//->dump();
    $response->assertStatus(200)
        ->assertJsonStructure(['message'])
        ->assertJson(['message' => 'user created successfully']);

    $registeredUser = User::findOrFail($response->json('data')['id']);
    $this->assertEquals($registeredUser->email, 'test@gmail.com');

});
