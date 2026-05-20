<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\ActivityLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query()->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $bookings = $query->paginate(10)->appends($request->query());

        return view('admin.booking.index', compact('bookings'));
    }

    public function create()
    {
        return view('admin.booking.create');
    }

    public function store(Request $request)
    {
        try {
            $booking = Booking::create($request->all());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Booking', 'tambahkan data', [
            'id' => $booking->id,
            'nama' => $booking->nama,
            'tanggal_booking' => $booking->tanggal_booking?->format('Y-m-d'),
        ]);

        return redirect()->route('admin.booking.index')->with('success', 'Data booking berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        return view('admin.booking.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        try {
            $booking->update($request->all());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Booking', 'update data', [
            'id' => $booking->id,
            'nama' => $booking->nama,
            'tanggal_booking' => $booking->tanggal_booking?->format('Y-m-d'),
        ]);

        return redirect()->route('admin.booking.index')->with('success', 'Data booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $payload = [
            'id' => $booking->id,
            'nama' => $booking->nama,
            'tanggal_booking' => $booking->tanggal_booking?->format('Y-m-d'),
        ];
        $booking->delete();

        ActivityLogService::log('Booking', 'hapus data', $payload);

        return redirect()->route('admin.booking.index')->with('success', 'Data booking berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:bookings,id'],
        ]);

        $count = Booking::whereIn('id', $validated['ids'])->delete();

        ActivityLogService::log('Booking', 'hapus data', [
            'ids' => $validated['ids'],
            'count' => $count,
        ]);

        return redirect()->route('admin.booking.index')->with('success', $count . ' data booking berhasil dihapus.');
    }

    public function monthlyReport(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'date_format:Y-m'],
        ]);

        $month = Carbon::createFromFormat('Y-m', $validated['bulan']);

        $bookings = Booking::query()
            ->whereYear('tanggal_booking', $month->year)
            ->whereMonth('tanggal_booking', $month->month)
            ->orderBy('tanggal_booking')
            ->orderBy('nama')
            ->get();

        $totalNominal = (float) $bookings->sum('harga');

        return view('admin.booking.report', [
            'bookings' => $bookings,
            'month' => $month,
            'selectedMonth' => $validated['bulan'],
            'totalNominal' => $totalNominal,
        ]);
    }
}
