<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PlayStation;
use App\Models\PlayStationLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sortBy = $request->get('sort_by', 'created_at');
        $bookingOrder = $request->get('booking', 'desc');
        $dateFilter = $request->get('date_filter', 'today'); // default today
        $customDate = $request->get('custom_date');

        $allowedSorts = ['created_at'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        // Base query
        $query = Booking::with(['playstation', 'user', 'playstation.logs']);
        $logs = PlayStationLog::all();
        // فلترة حسب الاختيار
        if ($customDate) {
            // لو المستخدم اختار تاريخ يدوي
            $query->whereDate('created_at', $customDate);
        } elseif ($dateFilter === 'today') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($dateFilter === 'yesterday') {
            $query->whereDate('created_at', Carbon::yesterday());
        } elseif ($dateFilter === 'lastMonth') {
            $query->whereMonth('created_at', Carbon::now()->subMonth()->month)
                ->whereYear('created_at', Carbon::now()->subMonth()->year);
        } elseif ($dateFilter === 'thisMonth') {
            $query->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year);
        }
        $bookings = $query->orderBy($sortBy, $bookingOrder)->paginate(10);
        $totalAmount = $query->sum('amount');

        return view('admin.booking.list', compact('bookings', 'totalAmount', 'sortBy', 'bookingOrder', 'dateFilter', 'customDate','logs'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function storeStep1($psid, Request $request)
{
    $user = Auth::user();
    $playstation = PlayStation::findOrFail($psid);

    $startTime = Carbon::now();
    $today = $startTime->toDateString();

    // check if user provided duration
    if ($request->duration) {
        $durationMinutes = (int)$request->duration;
        $endTime = (clone $startTime)->addMinutes($durationMinutes); // add duration

        $durationDecimal = $durationMinutes / 60;

        $booking = Booking::create([
            'user_id'         => $user->id,
            'play_station_id' => $psid,
            'start_time'      => $startTime,
            'end_time'        => $endTime,
            'total_time'      => $durationDecimal,
            'status'          => 'in_progress',
            'created_at'      => $today,
        ]);
    } else {
        $booking = Booking::create([
            'user_id'         => $user->id,
            'play_station_id' => $psid,
            'start_time'      => $startTime,
            'status'          => 'in_progress',
            'created_at'      => $today,
        ]);
    }

    $playstation->available = false;
    $playstation->save();

    return redirect()->route('dashboard');
}
    // public function storeStep1($psid, Request $request)
    // {
    //     $user = Auth::user();
    //     $playstation = PlayStation::findOrFail($psid);
    //     $startTime = Carbon::now();
    //     $today = $startTime->toDateString();
    //     if ($request->end_time) {
    //         $endTime = Carbon::parse($request->end_time);
    //         $durationMinutes = $startTime->diffInMinutes($endTime, false);
    //         $durationDecimal = $durationMinutes / 60;

    //         $booking = Booking::create([
    //             'user_id'        => $user->id,
    //             'play_station_id' => $psid,
    //             'start_time'     => $startTime,
    //             'end_time'       => $endTime,
    //             'total_time'     => $durationDecimal,
    //             'status'         => 'in_progress',
    //             'created_at'     => $today,
    //         ]);
    //     } else {

    //         $booking = Booking::create([
    //             'user_id'        => $user->id,
    //             'play_station_id' => $psid,
    //             'start_time'     => $startTime,
    //             'status'         => 'in_progress',
    //             'created_at'     => $today,
    //         ]);
    //     }

    //     $playstation->available = false;
    //     $playstation->save();
    //     return redirect()->route('dashboard');
    // }


    public function storeStep2($psid)
    {
        $playstation = PlayStation::find($psid);
        $hourlyRate = $playstation->hourly_rate;
        $booking = Booking::where('play_station_id', $psid)->where('status', 'in_progress')->first();
        $start_time = $booking->start_time;
        $end_time = $booking->end_time;

        $end_time = \Carbon\Carbon::now();
        $endTimeFormat = $end_time->format('H:i');
        $duration = $end_time->diffInMinutes($start_time);
        $durationDecimal = $duration / 60;
        // calculate amount
        $total_amount = $hourlyRate * $durationDecimal;
        // update
        $booking->end_time = $end_time;
        $booking->total_time = $durationDecimal;
        $booking->amount = $total_amount;
        $booking->status = "completed";
        $booking->save();
        $playstation->available = true;
        $playstation->save();
        return redirect()->route('showbook', $booking->id);
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $booking = Booking::find($id);
        return view('cost', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($bookid)
    {
        $booking = Booking::find($bookid);
        $booking->delete();
        return redirect()->route('get_booking');
    }
}
