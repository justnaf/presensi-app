<?php

use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\EventAttendee;
use App\Models\EventStaticQr;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function makeEvent(array $attributes = []): Event
{
    return Event::create(array_merge([
        'name' => 'Event '.Str::random(6),
        'status' => 'ongoing',
        'location_name' => 'Lokasi Event',
        'latitude' => 0,
        'longitude' => 0,
        'max_attendees' => 0,
        'start_date' => now()->toDateString(),
        'end_date' => now()->toDateString(),
        'type' => 'seminar',
        'attendance_mode' => 'barcode',
    ], $attributes));
}

function makeStaticQr(Event $event): EventStaticQr
{
    return EventStaticQr::create([
        'event_id' => $event->id,
        'label' => 'Pintu Masuk',
        'code' => (string) Str::uuid(),
    ]);
}

function checkInPayload(EventStaticQr $qr, array $overrides = []): array
{
    return array_merge([
        'name' => 'Tamu Undangan',
        'is_guest' => true,
        'code' => $qr->code,
        'event_id' => $qr->event_id,
        'latitude' => 0,
        'longitude' => 0,
    ], $overrides);
}

test('check-in rejects a QR code used for a different event', function () {
    $eventA = makeEvent();
    $eventB = makeEvent();
    $qr = makeStaticQr($eventA);

    $response = $this->post(route('public.checkin.process'), checkInPayload($qr, [
        'event_id' => $eventB->id,
    ]));

    $response->assertSessionHas('error');
    expect(EventAttendance::count())->toBe(0);
});

test('check-in is rejected outside the event radius', function () {
    $event = makeEvent();
    $qr = makeStaticQr($event);

    $response = $this->post(route('public.checkin.process'), checkInPayload($qr, [
        'latitude' => 0.01, // ~1.1 km away
        'longitude' => 0,
    ]));

    $response->assertSessionHas('error');
    expect(EventAttendance::count())->toBe(0);
});

test('check-in is accepted inside the event radius and records the distance', function () {
    $event = makeEvent();
    $qr = makeStaticQr($event);

    $response = $this->post(route('public.checkin.process'), checkInPayload($qr, [
        'latitude' => 0.0005, // ~55 m away
        'longitude' => 0,
    ]));

    $response->assertSessionHas('success');

    $attendance = EventAttendance::firstOrFail();
    expect($attendance->user_id)->toBeNull();
    expect((float) $attendance->distance_meters)->toBeLessThan(200);
});

test('check-in rejects an inactive event', function () {
    $event = makeEvent(['status' => 'completed']);
    $qr = makeStaticQr($event);

    $response = $this->post(route('public.checkin.process'), checkInPayload($qr));

    $response->assertSessionHas('error');
    expect(EventAttendance::count())->toBe(0);
});

test('guest check-in requires a name', function () {
    $event = makeEvent();
    $qr = makeStaticQr($event);

    $response = $this->post(route('public.checkin.process'), checkInPayload($qr, [
        'name' => '',
    ]));

    $response->assertSessionHasErrors('name');
    expect(EventAttendance::count())->toBe(0);
});

test('signed-in users cannot spoof their name via guest check-in', function () {
    $event = makeEvent();
    $qr = makeStaticQr($event);
    $user = User::factory()->create(['name' => 'Nama Akun']);

    $response = $this->actingAs($user)->post(route('public.checkin.process'), checkInPayload($qr, [
        'name' => 'Nama Palsu',
        'is_guest' => true,
    ]));

    $response->assertSessionHas('success');

    $attendance = EventAttendance::firstOrFail();
    expect($attendance->user_id)->toBe($user->id);
    expect($attendance->name)->toBe('Nama Akun');
});

test('the same ticket cannot be scanned twice', function () {
    Role::create(['name' => 'Administrator']);
    Permission::create(['name' => 'scan attendance']);

    $admin = User::factory()->create();
    $admin->assignRole('Administrator');
    $admin->givePermissionTo('scan attendance');

    $event = makeEvent(['attendance_mode' => 'ticketing', 'status' => 'ongoing']);
    $attendeeUser = User::factory()->create();
    $attendee = EventAttendee::create([
        'user_id' => $attendeeUser->id,
        'event_id' => $event->id,
        'ticket_code' => 'TICKET-UNIQUE-1',
    ]);

    $url = route('admin.events.scan', $event);

    $this->actingAs($admin)->postJson($url, ['ticket_code' => $attendee->ticket_code])->assertOk();
    $this->actingAs($admin)->postJson($url, ['ticket_code' => $attendee->ticket_code])->assertStatus(409);

    expect(EventAttendance::where('attendee_id', $attendee->id)->count())->toBe(1);
    expect(EventAttendance::where('attendee_id', $attendee->id)->first()->scanned_by)->toBe($admin->id);
});

test('a database constraint prevents duplicate attendance', function () {
    $event = makeEvent();
    $user = User::factory()->create();

    EventAttendance::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'name' => $user->name,
        'scanned_barcode_value' => 'first',
    ]);

    expect(fn () => EventAttendance::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'name' => $user->name,
        'scanned_barcode_value' => 'second',
    ]))->toThrow(UniqueConstraintViolationException::class);
});

test('event registration cannot exceed the quota', function () {
    Permission::create(['name' => 'join activities']);

    $event = makeEvent([
        'status' => 'registration',
        'attendance_mode' => 'ticketing',
        'max_attendees' => 1,
    ]);

    $first = User::factory()->create();
    $second = User::factory()->create();
    $first->givePermissionTo('join activities');
    $second->givePermissionTo('join activities');

    $this->actingAs($first)
        ->post(route('activities.join', $event))
        ->assertSessionHas('success');

    $this->actingAs($second)
        ->post(route('activities.join', $event))
        ->assertSessionHas('error');

    expect(EventAttendee::where('event_id', $event->id)->count())->toBe(1);
});

test('an admin can update their profile without a route error', function () {
    Role::create(['name' => 'Administrator']);
    $admin = User::factory()->create();
    $admin->assignRole('Administrator');

    $response = $this->actingAs($admin)->patch(route('profile.update'), [
        'name' => 'Admin Baru',
        'username' => $admin->username,
        'email' => $admin->email,
    ]);

    $response->assertRedirect(route('profile.edit'));
    expect($admin->fresh()->name)->toBe('Admin Baru');
});

test('an expired static QR code cannot be used for check-in', function () {
    $event = makeEvent();
    $qr = makeStaticQr($event);
    $qr->update(['expires_at' => now()->subMinute()]);

    $response = $this->post(route('public.checkin.process'), checkInPayload($qr));

    $response->assertSessionHas('error');
    expect(EventAttendance::count())->toBe(0);
});

test('an admin can rotate a static QR code', function () {
    Role::create(['name' => 'Administrator']);
    Permission::create(['name' => 'manage static qrs']);

    $admin = User::factory()->create();
    $admin->assignRole('Administrator');
    $admin->givePermissionTo('manage static qrs');

    $event = makeEvent();
    $qr = makeStaticQr($event);
    $oldCode = $qr->code;

    $this->actingAs($admin)
        ->post(route('admin.events.static-qrs.regenerate', ['staticQr' => $qr->id]))
        ->assertSessionHas('success');

    expect($qr->fresh()->code)->not->toBe($oldCode);
});

test('regular users can access their own settings pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('profile.edit'))->assertOk();
    $this->actingAs($user)->get(route('password.edit'))->assertOk();
    $this->actingAs($user)->get(route('appearance'))->assertOk();
});
