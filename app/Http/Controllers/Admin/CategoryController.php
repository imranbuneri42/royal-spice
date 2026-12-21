<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller {
    public function index() {
        return view('admin.categories.index', ['categories' => Category::withCount('foods')->orderBy('name')->get()]);
    }
    public function create() { return view('admin.categories.form', ['category' => new Category()]); }

    public function store(Request $request) {
        $data = $this->validated($request);
        Category::create($data + ['slug' => $this->slug($data['name'])]);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }
    public function edit(Category $category) { return view('admin.categories.form', compact('category')); }

    public function update(Request $request, Category $category) {
        $data = $this->validated($request, $category->id);
        $category->update($data + ['slug' => $this->slug($data['name'], $category->id)]);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category) {
        if ($category->foods()->exists()) {
            return back()->with('error', 'This category still has foods. Move or delete them first.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }

    private function validated(Request $r, ?int $id = null): array {
        $data = $r->validate(['name' => 'required|string|max:80|unique:categories,name' . ($id ? ",$id" : '')]);
        $data['is_active'] = $r->boolean('is_active');
        return $data;
    }
    private function slug(string $name, ?int $ignore = null): string {
        $base = Str::slug($name); $slug = $base; $i = 2;
        while (Category::where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) $slug = $base . '-' . $i++;
        return $slug;
    }
}
