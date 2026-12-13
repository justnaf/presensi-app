<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\RedirectsWithFlash;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\EventAttendee;
use App\Models\EventStaticQr;
use App\Models\Institution; // 1. Import the Institution model
use App\Support\Geo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    use RedirectsWithFlash;

    /**
     * Display the public welcome/landing page.
     */
    public function welcome(): Response
    {
        // Fetch the 3 latest events open for registration
        $events = Event::where('status', 'registration')->orWhere('status', 'ongoing')
            ->select('id', 'name', 'poster_image', 'start_date', 'end_date', 'status')
            ->latest()
            ->take(3)
            ->get();

        return Inertia::render('Public/Welcome', [
            'events' => $events,
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('Public/About');
    }

    /**
     * Menampilkan halaman indeks semua event publik.
     */
    public function indexActivities(): Response
    {
        $selectFields = ['id', 'name', 'poster_image', 'start_date', 'end_date', 'status', 'attendance_mode'];

        // Ambil semua event yang sedang berlangsung
        $ongoingEvents = Event::where('status', 'ongoing')
            ->select($selectFields)
            ->orderBy('start_date', 'asc')
            ->get();

        // Ambil event mendatang dengan mode barcode
        $upcomingBarcodeEvents = Event::where('status', 'registration')
            ->where('attendance_mode', 'barcode')
            ->select($selectFields)
            ->orderBy('start_date', 'asc')
            ->get();

        // Ambil event mendatang dengan mode ticketing
        $upcomingTicketingEvents = Event::where('status', 'registration')
            ->where('attendance_mode', 'ticketing')
            ->select($selectFields)
            ->orderBy('start_date', 'asc')
            ->get();

        return Inertia::render('Public/Events/Index', [
            'ongoingEvents' => $ongoingEvents,
            'upcomingBarcodeEvents' => $upcomingBarcodeEvents,
            'upcomingTicketingEvents' => $upcomingTicketingEvents,
        ]);
    }

    public function showActivities(Event $kegiatan): Response
    {
        // Abort if the event is still a draft
        if ($kegiatan->status === 'draft') {
            abort(404);
        }

        // Eager load all necessary relationships
        $kegiatan->load(['category:id,name', 'rundowns' => function ($query) {
            $query->orderBy('start_time', 'asc');
        }]);

        // Check if the current user is already registered
        $isRegistered = false;
        if (Auth::check()) {
            $isRegistered = EventAttendee::where('event_id', $kegiatan->id)
                ->where('user_id', Auth::id())
                ->exists();
        }

        return Inertia::render('Public/Events/Show', [
            'event' => $kegiatan,
            'isRegistered' => $isRegistered,
        ]);
    }

    /**
     * Shows the check-in form after a user scans a static QR code.
     */
    public function showCheckInForm(Request $request): Response|RedirectResponse
    {
        $validated = $request->validate(['code' => 'required|string|uuid']);
        $staticQr = EventStaticQr::where('code', $validated['code'])->first();

        if (! $staticQr) {
            return $this->flashRedirect('route', 'home', [], 'error', 'QR Code tidak valid atau tidak ditemukan.');
        }

        if ($staticQr->expires_at && $staticQr->expires_at->isPast()) {
            return $this->flashRedirect('route', 'home', [], 'error', 'QR Code sudah kedaluwarsa. Silakan hubungi panitia.');
        }

        $event = Event::find($staticQr->event_id);

        if (! $event || ! in_array($event->status, ['registration', 'ongoing'])) {
            return $this->flashRedirect('route', 'home', [], 'error', 'Event ini tidak aktif atau pendaftaran telah ditutup.');
        }

        if ($event->attendance_mode !== 'barcode') {
            return $this->flashRedirect('route', 'home', [], 'error', 'Metode absensi untuk event ini tidak valid.');
        }

        if (Auth::check()) {
            if (EventAttendance::where('event_id', $event->id)->where('user_id', Auth::id())->exists()) {
                return $this->flashRedirect('route', 'home', [], 'success', 'Anda sudah tercatat hadir di event ini. Terima kasih!');
            }
        }

        return Inertia::render('Public/CheckIn', [
            'event' => $event->only('id', 'name'),
            'staticQr' => $staticQr->only('id', 'code', 'label'),
            'institutions' => Institution::all(['id', 'name']),
        ]);
    }

    /**
     * Processes the check-in data from the user.
     */
    public function processCheckIn(Request $request): RedirectResponse
    {
        // 1. Correctly validate all fields sent from the form
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'is_guest' => 'nullable|boolean',
            'code' => 'required|string|uuid|exists:event_static_qrs,code',
            'event_id' => 'nullable|exists:events,id',
            'institution_id' => 'nullable|exists:institutions,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        // 2. Resolve the event from the scanned QR code itself. Never trust the
        // client-provided event_id: a valid code from event A must not be usable
        // to check in to event B.
        $staticQr = EventStaticQr::with('event')->where('code', $validated['code'])->first();

        if (! $staticQr || ! $staticQr->event) {
            return $this->redirectBackWithError('QR Code tidak valid atau event tidak ditemukan.');
        }

        if ($staticQr->expires_at && $staticQr->expires_at->isPast()) {
            return $this->redirectBackWithError('QR Code sudah kedaluwarsa. Silakan hubungi panitia.');
        }

        $event = $staticQr->event;

        if (! in_array($event->status, ['registration', 'ongoing'], true)) {
            return $this->redirectBackWithError('Event ini tidak aktif atau pendaftaran telah ditutup.');
        }

        if ($event->attendance_mode !== 'barcode') {
            return $this->redirectBackWithError('Metode absensi untuk event ini tidak valid.');
        }

        if (! empty($validated['event_id']) && (int) $validated['event_id'] !== $event->id) {
            return $this->redirectBackWithError('QR Code tidak cocok dengan event yang dipilih.');
        }

        $user = Auth::user();

        // Guests must provide a name; authenticated users always use their account.
        if (! $user && blank($validated['name'] ?? null)) {
            throw ValidationException::withMessages([
                'name' => 'Nama lengkap wajib diisi untuk check-in tamu.',
            ]);
        }

        // Security re-check to prevent duplicate attendance for signed-in users.
        if ($user && EventAttendance::where('event_id', $event->id)->where('user_id', $user->id)->exists()) {
            return $this->redirectBackWithError('Anda sudah tercatat hadir.');
        }

        // 3. Enforce the event geofence on the server side.
        if ($event->latitude === null || $event->longitude === null) {
            return $this->redirectBackWithError('Lokasi event belum diatur. Hubungi panitia.');
        }

        $distanceMeters = Geo::distanceMeters(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $event->latitude,
            (float) $event->longitude,
        );

        $radiusMeters = (int) config('presensi.attendance_radius_meters', 200);

        if ($distanceMeters > $radiusMeters) {
            return $this->redirectBackWithError(sprintf(
                'Anda berada di luar radius lokasi event (%.0f m dari titik lokasi, maksimal %d m).',
                $distanceMeters,
                $radiusMeters,
            ));
        }

        // 4. Build the attendance payload. Signed-in users can never spoof their
        // identity by submitting is_guest = true.
        $attendeeName = $user?->name ?? $validated['name'];
        $attendeeInstitution = null;

        if (! $user && ! empty($validated['institution_id'])) {
            $institution = Institution::find($validated['institution_id']);
            $attendeeInstitution = $institution?->name;
        }

        try {
            $scannedValue = sprintf(
                '%s - BRCD - %s',
                $staticQr->label,
                strtoupper(Str::random(10))
            );

            EventAttendance::create([
                'event_id' => $event->id,
                'user_id' => $user?->id,
                'scanned_barcode_value' => $scannedValue,
                'name' => $attendeeName,
                'origin_institution' => $attendeeInstitution,
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'distance_meters' => round($distanceMeters, 2),
            ]);

            return $this->flashRedirect('route', 'home', [], 'success', 'Check-in berhasil! Selamat datang.');
        } catch (\Exception $e) {
            return $this->redirectError($e, 'Terjadi kesalahan saat pendaftaran. Silakan coba pindai ulang.');
        }
    }
}
