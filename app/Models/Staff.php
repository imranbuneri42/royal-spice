<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model {
    protected $table = 'staff';
    protected $fillable = ['user_id','name','position','phone','salary','joined_at','is_active'];
    public function user() { return $this->belongsTo(User::class); }
}
