<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function showForm()
    {
        return view('booking.form');
    }

    public function submitBooking(Request $request)
    {
        // Validation
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'booking_date' => 'required|date',
            'booking_type' => 'required|in:Full Day,Half Day,Custom',
            'booking_slot' => 'required_if:booking_type,Half Day|in:First Half,Second Half',
            'from_time' => 'required_if:booking_type,Custom',
            'to_time' => 'required_if:booking_type,Custom|after:from_time',
        ]);

        $type = $request->booking_type;
        $date = $request->booking_date;

        // Check for conflicts
        $conflict = Booking::where('booking_date', $date)
            ->where(function($q) use ($type, $request) {

                if($type === 'Full Day'){
                    $q->whereNotNull('id'); 
                }

                elseif($type === 'Half Day'){
                    $slotTimes = $request->booking_slot === 'First Half' ? ['09:00','13:00'] : ['13:00','17:00'];
                    $q->where('booking_type','Full Day')
                      ->orWhere(function($q2) use ($request) {
                          $q2->where('booking_type','Half Day')
                             ->where('booking_slot',$request->booking_slot);
                      })
                      ->orWhere(function($q3) use ($slotTimes) {
                          $q3->where('booking_type','Custom')
                             ->whereTime('from_time','<',$slotTimes[1])
                             ->whereTime('to_time','>',$slotTimes[0]);
                      });
                }

                elseif($type === 'Custom'){
                    $from = $request->from_time;
                    $to = $request->to_time;
                    $q->where('booking_type','Full Day')
                      ->orWhere('booking_type','Half Day')
                      ->orWhere(function($q2) use ($from,$to) {
                          $q2->where('booking_type','Custom')
                             ->whereTime('from_time','<',$to)
                             ->whereTime('to_time','>',$from);
                      });
                }

            })->exists();

        if($conflict){
            return back()->withErrors(['booking_date'=>'Booking conflicts with existing booking'])->withInput();
        }

        // Create booking
        Booking::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'booking_date' => $request->booking_date,
            'booking_type' => $type,
            'booking_slot' => $request->booking_slot,
            'from_time' => $request->from_time,
            'to_time' => $request->to_time,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success','Booking done successfully!');
    }
}
