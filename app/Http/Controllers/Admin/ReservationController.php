<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Reservation, RestaurantTable};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ReservationController extends Controller {
    public function index(Request $request) {
        $status = $request->query('status');
        $date = $request->query('date');
        $reservations = Reservation::with('table')
            ->when($status, fn ($x) => $x->where('status', $status))
            ->when($date, fn ($x) => $x->whereDate('reservation_date', $date))
            ->orderByDesc('reservation_date')->orderBy('reservation_time')->paginate(15)->withQueryString();
        return view('admin.reservations.index', ['reservations' => $reservations, 'tables' => RestaurantTable::orderBy('table_number')->get(), 'status' => $status, 'date' => $date]);
    }

    public function update(Request $request, Reservation $reservation) {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'restaurant_table_id' => 'nullable|exists:restaurant_tables,id',
        ]);

        if ($data['status'] === 'cancelled') {
            $data['restaurant_table_id'] = null; // slot free ho jata hai
        } elseif (!empty($data['restaurant_table_id'])) {
            $table = RestaurantTable::findOrFail($data['restaurant_table_id']);
            if ($table->capacity < $reservation->guests) {
                return back()->with('error', "Table {$table->table_number} seats only {$table->capacity} guests.");
            }
            $clash = Reservation::where('restaurant_table_id', $table->id)->where('id', '!=', $reservation->id)
                ->where('reservation_date', $reservation->reservation_date->toDateString())->where('reservation_time', $reservation->reservation_time)->exists();
            if ($clash) return back()->with('error', "Table {$table->table_number} is already booked for that date and time.");
        }

        try {
            $reservation->update($data);
        } catch (QueryException $e) {
            return back()->with('error', 'That table is already booked for this time slot.');
        }
        return back()->with('success', 'Reservation updated.');
    }

    public function destroy(Reservation $reservation) {
        $reservation->delete();
        return back()->with('success', 'Reservation deleted.');
    }
}
