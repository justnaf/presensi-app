<?php

use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\EventAttendee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function makeOperationalEvent(array $attributes = []): Event
{
    return Event::create(array_merge([
        'name' => 'Operational '.Str::random(6),
        'status' => 'ongoing',
        'latitude' => 0,
        'longitude' => 0,
        'max_attendees' => 0,
        'start_date' => now()->toDateString(),
        'end_date' => now()->toDateString(),
        'type' => 'seminar',
        'attendance_mode' => 'ticketing',
    ], $attributes));
}

function makeAdminWithPermission(string $permission): User
{
    Role::firstOrCreate(['name' => 'Administrator']);
    Permission::firstOrCreate(['name' => $permission]);

    $admin = User::factory()->create();
    $admin->assignRole('Administrator');
    $admin->givePermissionTo($permission);

    return $admin;
}

test('the health endpoint reports the database status', function () {
    $this->get('/health')
        ->assertOk()
        ->assertJson(['status' => 'ok']);
});

test('the attendance export can be downloaded', function () {
    $admin = makeAdminWithPermission('export attendance');
    $event = makeOperationalEvent();

    EventAttendance::create([
        'event_id' => $event->id,
        'name' => 'Peserta Uji',
        'scanned_barcode_value' => 'EXPORT-1',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.data.attendances.export', ['event_id' => $event->id]))
        ->assertOk();
});

test('the attendee export can be downloaded', function () {
    $admin = makeAdminWithPermission('export event attendees');
    $event = makeOperationalEvent();
    $attendeeUser = User::factory()->create();

    EventAttendee::create([
        'event_id' => $event->id,
        'user_id' => $attendeeUser->id,
        'ticket_code' => 'TICKET-EXPORT-1',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.data.attendees.export', ['event_id' => $event->id]))
        ->assertOk();
});

test('editing an event with rundowns without times does not crash', function () {
    $admin = makeAdminWithPermission('edit events');
    $event = makeOperationalEvent(['status' => 'draft']);

    $event->rundowns()->create(['title' => 'Registrasi']);

    $this->actingAs($admin)
        ->get(route('admin.events.edit', $event))
        ->assertOk();
});
