<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller {
    public function index() { return view('admin.reviews', ['reviews' => Review::with('user')->latest()->paginate(15)]); }

    public function toggle(Review $review) {
        $review->update(['is_approved' => !$review->is_approved]);
        return back()->with('success', $review->is_approved ? 'Review approved and now visible.' : 'Review hidden.');
    }
    public function destroy(Review $review) {
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}
