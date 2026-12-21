<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    protected $fillable = ['user_id','restaurant_table_id','name','phone','email',
        'reservation_date','reservation_time','guests','special_requests','status'];
    protected $casts = ['reservation_date' => 'date'];

    public function table() { return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
