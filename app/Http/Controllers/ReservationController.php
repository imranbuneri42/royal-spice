<?php
namespace App\Http\Controllers;

use App\Models\{Reservation, RestaurantTable};
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller {
    public function create() {
        return view('pages.reservation', [
            'slots' => config('restaurant.reservation_slots'),
            'maxGuests' => (int) (RestaurantTable::max('capacity') ?: 10),
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request) {
        $slots = config('restaurant.reservation_slots');
        $max = (int) (RestaurantTable::max('capacity') ?: 10);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'email' => 'required|email|max:150',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|in:' . implode(',', $slots),
            'guests' => "required|integer|min:1|max:$max",
            'special_requests' => 'nullable|string|max:500',
        ], ['phone.regex' => 'Please enter a valid phone number.', 'guests.max' => "We can seat up to $max guests per table."]);

        $date = Carbon::parse($data['reservation_date'])->toDateString();
        $time = $data['reservation_time'] . ':00';

        if ($date === today()->toDateString() && Carbon::parse($date . ' ' . $time)->isPast()) {
            throw ValidationException::withMessages(['reservation_time' => 'That time has already passed. Please choose a later slot.']);
        }

        // Double booking rokne ke liye: us date+time par jo table free ho wahi assign hoti hai.
        $table = RestaurantTable::where('capacity', '>=', $data['guests'])
            ->whereDoesntHave('reservations', fn ($q) => $q->where('reservation_date', $date)->where('reservation_time', $time))
            ->orderBy('capacity')->first();

        if (!$table) {
            throw ValidationException::withMessages(['reservation_time' => 'No table is available for that date, time and party size. Please try another slot.']);
        }

        try {
            Reservation::create([
                'user_id' => Auth::id(), 'restaurant_table_id' => $table->id,
                'name' => $data['name'], 'phone' => $data['phone'], 'email' => $data['email'],
                'reservation_date' => $date, 'reservation_time' => $time, 'guests' => $data['guests'],
                'special_requests' => $data['special_requests'] ?? null, 'status' => 'pending',
            ]);
        } catch (QueryException $e) {
            // Unique key ne same table/time par dusri booking pakar li.
            throw ValidationException::withMessages(['reservation_time' => 'That slot was just taken. Please choose another time.']);
        }

        return redirect()->route('reservation.create')->with('success', "Reservation received for {$data['guests']} guest(s) on " . Carbon::parse($date)->format('d M Y') . " at " . Carbon::parse($time)->format('h:i A') . ". Table {$table->table_number} is held for you. We will confirm shortly.");
    }
}
