<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller {
    public function show(Request $request) {
        $user = $request->user();
        return view('customer.profile', [
            'user' => $user,
            'orderCount' => $user->orders()->count(),
            'reservations' => $user->reservations()->with('table')->latest('reservation_date')->take(5)->get(),
        ]);
    }

    public function update(Request $request) {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'address' => 'nullable|string|max:500',
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        $user->fill(['name' => $data['name'], 'phone' => $data['phone'] ?? null, 'address' => $data['address'] ?? null]);
        if (!empty($data['password'])) $user->password = $data['password'];
        $user->save();
        return back()->with('success', 'Profile updated.');
    }

    public function storeReview(Request $request) {
        $data = $request->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'required|string|max:600']);
        Review::create($data + ['user_id' => $request->user()->id, 'is_approved' => false]);
        return back()->with('success', 'Thanks for your review! It will appear after approval.');
    }
}
