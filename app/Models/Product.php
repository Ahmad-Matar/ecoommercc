<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
 protected $fillable = ['name','name_ar','slug','description','description_ar','price','stock','image','category','is_active'];
 protected $casts = ['price'=>'decimal:2','is_active'=>'boolean'];
 public function orderItems(){ return $this->hasMany(OrderItem::class); }
}
