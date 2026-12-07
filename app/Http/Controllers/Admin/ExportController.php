<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\User;
use App\Support\Activity;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->query('from');
        $to = $request->query('to');

        return view('admin.export.index', compact('from', 'to'));
    }

    public function bookings(Request $request): StreamedResponse
    {
        [$from, $to] = $this->dateRange($request);

        Activity::log('export.bookings', 'Export', null, ['format' => 'csv', 'from' => $from, 'to' => $to]);

        $filename = 'reservasi-'.$this->suffix($from, $to).'.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Kode', 'Peminjam', 'Email', 'Mulai', 'Selesai', 'Status', 'Pembayaran', 'Total Sewa', 'Deposit', 'Dibuat']);

            $this->bookingsQuery($from, $to)->chunk(200, function ($bookings) use ($handle) {
                foreach ($bookings as $booking) {
                    fputcsv($handle, [
                        $booking->code,
                        $booking->contact_name,
                        $booking->contact_email,
                        $booking->start_date?->format('Y-m-d'),
                        $booking->end_date?->format('Y-m-d'),
                        $booking->status->label(),
                        $booking->payment_status->label(),
                        $booking->total_price,
                        $booking->deposit_total,
                        $booking->created_at?->format('Y-m-d H:i'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function users(Request $request): StreamedResponse
    {
        Activity::log('export.users', 'Export', null, ['format' => 'csv']);

        $filename = 'pengguna-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nama', 'Email', 'Telepon', 'Role', 'Status', 'Terdaftar']);

            User::query()
                ->orderBy('created_at', 'desc')
                ->chunk(200, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        fputcsv($handle, [
                            $user->name,
                            $user->email,
                            $user->phone ?? '-',
                            $user->role->label(),
                            $user->is_active ? 'Aktif' : 'Nonaktif',
                            $user->created_at?->format('Y-m-d H:i'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function bookingsPdf(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $bookings = $this->bookingsQuery($from, $to)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(2000)
            ->get();

        Activity::log('export.bookings', 'Export', null, ['format' => 'pdf', 'from' => $from, 'to' => $to]);

        $pdf = Pdf::loadView('admin.export.pdf-bookings', [
            'bookings' => $bookings,
            'from' => $from,
            'to' => $to,
            'siteName' => Setting::get('site_name', 'TendaKu'),
        ]);

        return $pdf->download('reservasi-'.$this->suffix($from, $to).'.pdf');
    }

    private function bookingsQuery(?string $from, ?string $to)
    {
        return Booking::query()
            ->with('user')
            ->when($from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function dateRange(Request $request): array
    {
        $from = $request->query('from') ?: null;
        $to = $request->query('to') ?: null;

        if ($from && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $from = null;
        }
        if ($to && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $to = null;
        }

        return [$from, $to];
    }

    private function suffix(?string $from, ?string $to): string
    {
        if ($from || $to) {
            return ($from ?? 'awal').'_'.($to ?? 'sekarang');
        }

        return now()->format('Ymd-His');
    }
}
