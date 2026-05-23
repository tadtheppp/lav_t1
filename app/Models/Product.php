<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'description', 'price', 'image'];

    // เพิ่มบรรทัดนี้ไว้ด้านใน class Product
    public function histories()
{
    // ให้ดึงประวัติการแก้ไขล่าสุดขึ้นก่อนเสมอก็เลยใช้ latest()
    return $this->hasMany(ProductHistory::class)->latest();
}
}
