<?php

use App\Models\User;
use Database\Seeders\Userseeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\DatabaseTransactions;

// uses(DatabaseTransactions::class);
uses(RefreshDatabase::class);

// beforeEach(function () {
//     $this->seed(); // ✅ دیتابیس قبل از هر تست با DatabaseSeeder پر می‌شود
// });

test('test_login_validation', function () {
    $response = $this->postJson('/api/admin/login');
    $response->assertStatus(422);
});

test('an_admin_can_login_to_admin_panel_with_correct_data', function () {
    // $this->post('/api/admin/login', [
    //     'email' => 'admin@gmail.com',
    //     'password' => '12345678',
    // ])->assertStatus(200);

    // $user = User::factory()->create([
    //     'email' => 'admin@gmail.com',
    //     'password' => bcrypt('12345678'),
    // ]);

    $this->seed(Userseeder::class);
    // $this->seed(); // run all seeds

    $response = $this->postJson('/api/admin/login', [
        'email' => 'admin@gmail.com',
        'password' => '12345678',
    ], [
        'User-Agent' => 'Pest Test',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure(['name', 'token']);
    $response->dump();
});

test('an_admin_cannot_login_to_admin_panel_with_wrong_data', function () {
    $response = $this->postJson('/api/admin/login', [
        'email' => 'admin@gmail.com',
        'password' => '123',
    ], [
        'User-Agent' => 'Pest Test',
    ]);

    $response->assertStatus(401);
});
