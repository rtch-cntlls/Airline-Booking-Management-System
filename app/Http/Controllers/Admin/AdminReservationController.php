<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\BookingOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'tickets.flight']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_reference', 'LIKE', "%{$search}%")
                  ->orWhereHas('tickets', function($tQ) use ($search) {
                      $tQ->where('passenger_first_name', 'LIKE', "%{$search}%")
                         ->orWhere('passenger_last_name', 'LIKE', "%{$search}%")
                         ->orWhere('passenger_passport_number', 'LIKE', "%{$search}%")
                         ->orWhereHas('flight', function($fQ) use ($search) {
                             $fQ->where('flight_number', 'LIKE', "%{$search}%");
                         });
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.pages.booking.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'tickets.flight', 'tickets.seat', 'overrides.admin']);
        return view('admin.pages.booking.show', compact('booking'));
    }

    public function override(Request $request, Booking $booking)
    {
        $request->validate([
            'action_type' => 'required|in:modify_price,cancel,refund',
            'reason' => 'required|string|min:5',
            'refund_amount' => 'required_if:action_type,refund|numeric|min:0|max:' . $booking->total_price,
            'new_total' => 'required_if:action_type,modify_price|numeric|min:0'
        ]);

        DB::transaction(function () use ($request, $booking) {
            $oldStatus = $booking->status;
            $refund = 0.00;

            if ($request->action_type === 'cancel') {
                $booking->status = 'cancelled';
            } elseif ($request->action_type === 'refund') {
                $booking->status = 'refunded';
                $refund = $request->refund_amount;
            } elseif ($request->action_type === 'modify_price') {
                $booking->total_price = $request->new_total;
            }

            $booking->save();

            BookingOverride::create([
                'booking_id' => $booking->id,
                'admin_id' => Auth::id() ?? 1,
                'action_type' => $request->action_type,
                'reason' => $request->reason,
                'refund_amount' => $refund
            ]);
        });

        return redirect()->route('admin.booking.show', $booking->id)
                         ->with('success', 'Booking administrative override processed successfully.');
    }

    public function downloadManifest(Flight $flight)
    {
        $flight->load('tickets.booking');
        $fileName = "manifest_flight_{$flight->id}_" . now()->format('Ymd') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($flight) {
            $file = fopen('php://output', 'w');
  
            fputcsv($file, ['Ticket ID', 'Booking Ref', 'Seat ID', 'First Name', 'Last Name', 'Passport Number', 'Fare Paid', 'Status']);

            foreach ($flight->tickets as $ticket) {
                fputcsv($file, [
                    $ticket->id,
                    $ticket->booking->booking_reference ?? 'N/A',
                    $ticket->seat_id,
                    $ticket->passenger_first_name,
                    $ticket->passenger_last_name,
                    $ticket->passenger_passport_number ?? 'None',
                    $ticket->final_price,
                    $ticket->booking->status ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}