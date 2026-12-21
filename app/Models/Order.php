<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    public const STATUSES = ['pending','confirmed','preparing','ready','out_for_delivery','completed','cancelled'];
    public const STATUS_LABELS = [
        'pending' => 'Pending', 'confirmed' => 'Confirmed', 'preparing' => 'Preparing', 'ready' => 'Ready',
        'out_for_delivery' => 'Out for Delivery', 'completed' => 'Completed', 'cancelled' => 'Cancelled',
    ];
    protected $fillable = ['order_number','user_id','customer_name','email','phone','delivery_address',
        'order_type','payment_method','status','subtotal','tax','total','notes'];

    public function items()   { return $this->hasMany(OrderItem::class); }
    public function user()    { return $this->belongsTo(User::class); }
    public function payment() { return $this->hasOne(Payment::class); }
    public function getStatusLabelAttribute(): string { return self::STATUS_LABELS[$this->status] ?? $this->status; }
}
