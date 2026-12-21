<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Food extends Model {
    protected $table = 'foods';
    protected $fillable = ['category_id','name','slug','description','ingredients','price','discount_price','image','is_available','is_popular'];
    protected $casts = ['is_available' => 'boolean', 'is_popular' => 'boolean'];

    public function category() { return $this->belongsTo(Category::class); }
    public function reviews()  { return $this->hasMany(Review::class); }

    public function getHasDiscountAttribute(): bool {
        return $this->discount_price !== null && (float) $this->discount_price < (float) $this->price;
    }
    public function getFinalPriceAttribute(): float {
        return $this->has_discount ? (float) $this->discount_price : (float) $this->price;
    }
    public function getImageUrlAttribute(): string {
        if (!$this->image) return asset('assets/images/placeholder.svg');
        return str_starts_with($this->image, 'http') ? $this->image : asset('storage/' . $this->image);
    }
    public function ingredientList(): array {
        return array_filter(array_map('trim', explode(',', (string) $this->ingredients)));
    }
}
