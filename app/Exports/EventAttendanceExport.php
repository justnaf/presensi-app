<?php

namespace App\Exports;

use App\Models\EventAttendance;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EventAttendanceExport implements FromQuery, ShouldAutoSize, WithChunkReading, WithHeadings, WithMapping
{
    protected int $eventId;

    public function __construct(int $eventId)
    {
        $this->eventId = $eventId;
    }

    /**
     * Query the data lazily so large attendance lists are not loaded at once.
     */
    public function query(): Builder
    {
        return EventAttendance::query()
            ->where('event_id', $this->eventId)
            ->with(['event:id,name', 'user.institutions:id,name', 'scannedBy:id,name'])
            ->orderBy('id');
    }

    /**
     * Mendefinisikan header kolom Excel.
     */
    public function headings(): array
    {
        return [
            'Nama Event',
            'Nama Peserta',
            'Asal Instansi',
            'Kode Pindai',
            'Waktu Kehadiran',
            'Longitude',
            'Latitude',
            'Jarak (m)',
            'Petugas',
        ];
    }

    /**
     * Memetakan data untuk setiap baris di Excel.
     *
     * @param  EventAttendance  $attendance
     */
    public function map($attendance): array
    {
        // Logika untuk menentukan nama institusi
        $institutionName = $attendance->user?->institutions->first()?->name ?? $attendance->origin_institution;

        return [
            $attendance->event->name,
            $attendance->name, // Nama sudah disiapkan saat check-in
            $institutionName,
            $attendance->scanned_barcode_value,
            $attendance->scanned_at->format('d M Y, H:i:s'),
            $attendance->longitude,
            $attendance->latitude,
            $attendance->distance_meters,
            $attendance->scannedBy?->name ?? 'Check-in Mandiri',
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }
}
