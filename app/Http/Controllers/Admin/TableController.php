<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class TableController extends Controller {
    public function index() {
        $tables = RestaurantTable::withCount(['reservations as upcoming_count' => fn ($q) => $q->whereDate('reservation_date', '>=', today())])->orderBy('table_number')->get();
        return view('admin.tables.index', compact('tables'));
    }
    public function create() { return view('admin.tables.form', ['table' => new RestaurantTable()]); }

    public function store(Request $request) {
        RestaurantTable::create($this->validated($request));
        return redirect()->route('admin.tables.index')->with('success', 'Table added.');
    }
    public function edit(RestaurantTable $table) { return view('admin.tables.form', compact('table')); }

    public function update(Request $request, RestaurantTable $table) {
        $table->update($this->validated($request, $table->id));
        return redirect()->route('admin.tables.index')->with('success', 'Table updated.');
    }

    public function destroy(RestaurantTable $table) {
        $table->delete(); // reservations ka table_id null ho jata hai
        return back()->with('success', 'Table deleted.');
    }

    private function validated(Request $r, ?int $id = null): array {
        return $r->validate([
            'table_number' => 'required|string|max:20|unique:restaurant_tables,table_number' . ($id ? ",$id" : ''),
            'capacity' => 'required|integer|min:1|max:50',
            'status' => 'required|in:available,occupied',
        ]);
    }
}
