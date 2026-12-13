<?php

namespace App\Http\Controllers\Admin\Events;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\RedirectsWithFlash;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\EventAttendee;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ScannerController extends Controller
{
    use RedirectsWithFlash;

    public function __construct()
    {
        $this->middleware('permission:scan attendance');
    }

    /**
     * Display the scanner page with an event selection dropdown.
     */
    public function index(): Response
    {
        $events = Event::where('attendance_mode', 'ticketing')
            ->select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return Inertia::render('Admin/Events/Event/Scanner', [
            'events' => $events,
        ]);
    }

    /**
     * API to process the scanned QR Code ticket.
     */
    public function processScan(Request $request, Event $event): JsonResponse
    {
        $validated = $request->validate([
            'ticket_code' => 'required|string',
        ]);

        if (! in_array($event->status, ['registration', 'ongoing'], true)) {
            return response()->json([
                'message' => 'Event ini tidak menerima absensi saat ini.',
            ], 422);
        }

        $ticketCode = $validated['ticket_code'];

        try {
            // The transaction + unique constraint guarantee that two concurrent
            // scans of the same ticket cannot both create an attendance row.
            $result = DB::transaction(function () use ($event, $ticketCode) {
                $attendee = EventAttendee::where('ticket_code', $ticketCode)
                    ->where('event_id', $event->id)
                    ->with('user:id,name')
                    ->lockForUpdate()
                    ->first();

                if (! $attendee) {
                    return ['status' => 404, 'message' => 'Tiket tidak valid untuk event ini.'];
                }

                $isAlreadyScanned = EventAttendance::where('event_id', $event->id)
                    ->where('attendee_id', $attendee->id)
                    ->lockForUpdate()
                    ->exists();

                if ($isAlreadyScanned) {
                    return [
                        'status' => 409,
                        'message' => 'Tiket ini sudah pernah digunakan.',
                        'attendee_name' => $attendee->user->name,
                    ];
                }

                EventAttendance::create([
                    'event_id' => $event->id,
                    'user_id' => $attendee->user_id,
                    'attendee_id' => $attendee->id,
                    'scanned_by' => Auth::id(),
                    'scanned_barcode_value' => $ticketCode,
                    'name' => $attendee->user->name,
                ]);

                return [
                    'status' => 200,
                    'message' => 'Check-in Berhasil!',
                    'attendee_name' => $attendee->user->name,
                ];
            });
        } catch (UniqueConstraintViolationException $e) {
            return response()->json([
                'message' => 'Tiket ini sudah pernah digunakan.',
            ], 409);
        }

        $status = $result['status'];
        unset($result['status']);

        return response()->json($result, $status);
    }
}
