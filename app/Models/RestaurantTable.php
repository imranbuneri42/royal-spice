<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model {
    protected $fillable = ['table_number', 'capacity', 'status'];
    public function reservations() { return $this->hasMany(Reservation::class); }
}
