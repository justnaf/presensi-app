<?php

namespace App\Exports;

use App\Models\EventAttendee;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EventAttendeesExport implements FromQuery, WithChunkReading, WithHeadings, WithMapping
{
    protected int $eventId;

    /**
     * Menerima event ID untuk memfilter peserta.
     */
    public function __construct(int $eventId)
    {
        $this->eventId = $eventId;
    }

    /**
     * Query the data lazily so large attendee lists are not loaded at once.
     */
    public function query(): Builder
    {
        return EventAttendee::query()
            ->where('event_id', $this->eventId)
            ->with('user:id,name')
            ->orderBy('id');
    }

    /**
     * Mendefinisikan header untuk kolom Excel.
     */
    public function headings(): array
    {
        return [
            'Nama Peserta',
            'Kode Tiket',
            'Tanggal Registrasi',
        ];
    }

    /**
     * Memetakan setiap baris data ke format yang diinginkan.
     *
     * @param  EventAttendee  $attendee
     */
    public function map($attendee): array
    {
        return [
            $attendee->user->name,
            $attendee->ticket_code,
            // Format tanggal agar mudah dibaca di Excel
            $attendee->registered_at->format('d-m-Y H:i:s'),
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }
}
