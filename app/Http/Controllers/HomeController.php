<?php
namespace App\Http\Controllers;

use App\Models\{Category, ContactMessage, Food, Order, Reservation, Review, User};
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index() {
        return view('pages.home', [
            'categories' => Category::where('is_active', true)->get(),
            'popular' => Food::with('category')->where('is_popular', true)->where('is_available', true)->take(6)->get(),
            'offers' => Food::with('category')->where('is_available', true)->whereNotNull('discount_price')->whereColumn('discount_price', '<', 'price')->take(3)->get(),
            'reviews' => Review::with('user')->where('is_approved', true)->latest()->take(6)->get(),
            'stats' => [
                'customers' => User::where('role', 'customer')->count(),
                'orders' => Order::count(),
                'dishes' => Food::count(),
                'reservations' => Reservation::count(),
            ],
        ]);
    }

    public function about() { return view('pages.about'); }

    public function contact() { return view('pages.contact'); }

    public function contactStore(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);
        ContactMessage::create($data);
        return back()->with('success', 'Thank you! Your message has been sent. We will reply soon.');
    }
}
