<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Food};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FoodController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->query('q'));
        $foods = Food::with('category')->when($q !== '', fn ($x) => $x->where('name', 'like', "%$q%"))->latest()->paginate(12)->withQueryString();
        return view('admin.foods.index', compact('foods', 'q'));
    }

    public function create() {
        return view('admin.foods.form', ['food' => new Food(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request) {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['name']);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('foods', 'public');
        Food::create($data);
        return redirect()->route('admin.foods.index')->with('success', 'Food added.');
    }

    public function edit(Food $food) {
        return view('admin.foods.form', ['food' => $food, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Food $food) {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['name'], $food->id);
        if ($request->hasFile('image')) {
            $this->deleteImage($food);
            $data['image'] = $request->file('image')->store('foods', 'public');
        }
        $food->update($data);
        return redirect()->route('admin.foods.index')->with('success', 'Food updated.');
    }

    public function destroy(Food $food) {
        $this->deleteImage($food);
        $food->delete();
        return back()->with('success', 'Food deleted.');
    }

    private function validated(Request $r): array {
        $data = $r->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'ingredients' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:1|max:1000000',
            'discount_price' => 'nullable|numeric|min:1|lt:price',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['image']);
        $data['is_available'] = $r->boolean('is_available');
        $data['is_popular'] = $r->boolean('is_popular');
        return $data;
    }

    private function deleteImage(Food $food): void {
        if ($food->image && !str_starts_with($food->image, 'http')) Storage::disk('public')->delete($food->image);
    }

    private function slug(string $name, ?int $ignore = null): string {
        $base = Str::slug($name); $slug = $base; $i = 2;
        while (Food::where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) $slug = $base . '-' . $i++;
        return $slug;
    }
}
