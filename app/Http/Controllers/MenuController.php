<?php
namespace App\Http\Controllers;

use App\Models\{Category, Food};
use Illuminate\Http\Request;

class MenuController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->query('q'));
        $slug = $request->query('category');

        $foods = Food::with('category')
            ->when($slug, fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")))
            ->orderByDesc('is_available')->orderBy('name')
            ->paginate(12)->withQueryString();

        return view('menu.index', [
            'foods' => $foods,
            'categories' => Category::where('is_active', true)->get(),
            'activeCategory' => $slug, 'q' => $q,
        ]);
    }

    public function show(Food $food) {
        $related = Food::where('category_id', $food->category_id)->where('id', '!=', $food->id)->where('is_available', true)->take(3)->get();
        return view('menu.show', compact('food', 'related'));
    }
}
