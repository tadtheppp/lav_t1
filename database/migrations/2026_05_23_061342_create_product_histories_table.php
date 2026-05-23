<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('product_histories', function (Blueprint $table) {
        $table->id();
        // เชื่อมโยงกับตารางสินค้า ถ้าสินค้าโดนลบ ประวัติจะลบตาม (onDelete cascade)
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
        $table->string('field_name');   // เก็บว่าแก้ไขช่องไหน เช่น name, price, type
        $table->text('old_value')->nullable(); // ค่าเดิมก่อนแก้
        $table->text('new_value')->nullable(); // ค่าใหม่ที่แก้แล้ว
        $table->timestamps();
    });
}
};
