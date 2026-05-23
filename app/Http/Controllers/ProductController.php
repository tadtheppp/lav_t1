<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::query();

    // ค้นหาจากชื่อ
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // กรองตามช่วงราคา
    if ($request->filled('price_range')) {
        [$min, $max] = explode('-', $request->price_range);
        $query->whereBetween('price', [(int)$min, (int)$max]);
    }

    match($request->input('sort', '')) {
        'price_asc'  => $query->orderBy('price', 'asc'),
        'price_desc' => $query->orderBy('price', 'desc'),
        'name_asc'   => $query->orderBy('name', 'asc'),
        default      => $query->latest(),
    };

    $products = $query->paginate(8)->withQueryString();

    return view('products.index', compact('products'));
}

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price'       => ['required', 'numeric', 'min:0'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required'  => 'กรุณากรอกชื่อสินค้า',
            'type.required'  => 'กรุณาเลือกประเภทสินค้า',
            'price.required' => 'กรุณากรอกราคาสินค้า',
            'price.numeric'  => 'ราคาต้องเป็นตัวเลข',
            'price.min'      => 'ราคาต้องไม่ติดลบ',
            'image.image'    => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'image.max'      => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')
                         ->with('success', 'เพิ่มสินค้าสำเร็จ!');
    }

    public function edit(Product $product)
    {
        // 🟢 2. ให้ดึงประวัติการแก้ไขแนบไปกับตัวสินค้าด้วย เพื่อเอาไปโชว์ในกล่องฝั่งขวา
        $product->load('histories');

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price'       => ['required', 'numeric', 'min:0'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required'  => 'กรุณากรอกชื่อสินค้า',
            'type.required'  => 'กรุณาเลือกประเภทสินค้า',
            'price.required' => 'กรุณากรอกราคาสินค้า',
            'price.numeric'  => 'ราคาต้องเป็นตัวเลข',
            'price.min'      => 'ราคาต้องไม่ติดลบ',
            'image.image'    => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'image.max'      => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // 🟢 3. เปลี่ยนวิธีการบันทึกข้อมูล เพื่อเทียบค่าเก่า-ค่าใหม่ ก่อนเซฟลงฐานข้อมูล
        $product->fill($validated); // เอาข้อมูลใหม่ไปทับ แต่ยังไม่ save

        $dirtyFields = $product->getDirty(); // หาว่าช่องไหนถูกเปลี่ยนค่าบ้าง
        $originalValues = $product->getOriginal(); // ดึงค่าเก่าออกมาเก็บไว้เทียบ

        $product->save(); // บันทึกข้อมูลสินค้าลงตาราง Product

        // วนลูปบันทึกประวัติลงตาราง ProductHistory เฉพาะช่องที่โดนเปลี่ยนจริงๆ
        foreach ($dirtyFields as $field => $newValue) {
            if (in_array($field, ['updated_at', 'created_at'])) continue;

            $product->histories()->create([
                'field_name' => $field,
                'old_value'  => $originalValues[$field] ?? null,
                'new_value'  => $newValue,
            ]);
        }

        return redirect()->route('products.index')
                         ->with('success', 'อัปเดตสินค้าและบันทึกประวัติสำเร็จแล้ว!');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'ลบสินค้าสำเร็จแล้ว!');
    }
}
