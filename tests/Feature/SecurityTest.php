<?php

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('login failures do not reveal whether a username exists', function () {
    User::factory()->create(['username' => 'knownuser']);

    $unknown = $this->post(route('login'), [
        'username' => 'does-not-exist',
        'password' => 'wrong-password',
    ]);

    $wrongPassword = $this->post(route('login'), [
        'username' => 'knownuser',
        'password' => 'wrong-password',
    ]);

    $unknown->assertSessionHasErrors('username');
    $wrongPassword->assertSessionHasErrors('username');

    expect($unknown->getSession()->get('errors')->first('username'))
        ->toBe($wrongPassword->getSession()->get('errors')->first('username'));
});

test('registration rejects a non-image avatar', function () {
    Role::create(['name' => 'Pengguna']);
    $institution = Institution::factory()->create();

    $response = $this->post(route('register'), [
        'name' => 'Evil User',
        'username' => 'eviluser',
        'email' => 'evil@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'institution_id' => $institution->id,
        'avatar' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
    ]);

    $response->assertSessionHasErrors('avatar');
    $this->assertDatabaseMissing('users', ['username' => 'eviluser']);
});

test('the database enforces unique usernames', function () {
    User::factory()->create(['username' => 'duplicate']);

    expect(fn () => User::create([
        'name' => 'Another',
        'username' => 'duplicate',
        'email' => 'another@example.com',
        'password' => Hash::make('password'),
    ]))->toThrow(UniqueConstraintViolationException::class);
});

test('the attendance page only requires the view attendance permission', function () {
    Role::create(['name' => 'Administrator']);
    Permission::create(['name' => 'view attendance']);

    $admin = User::factory()->create();
    $admin->assignRole('Administrator');
    $admin->givePermissionTo('view attendance');

    $this->actingAs($admin)
        ->get(route('admin.data.attendances.index'))
        ->assertOk();
});

test('the database seeder is idempotent', function () {
    $this->seed();
    $this->seed();

    expect(Role::where('name', 'Administrator')->count())->toBe(1);
    expect(Role::where('name', 'Pengguna')->count())->toBe(1);
    expect(Permission::where('name', 'scan attendance')->count())->toBe(1);
});
