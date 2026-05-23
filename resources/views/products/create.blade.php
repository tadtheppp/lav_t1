@extends('layouts.app')
@section('title', 'เพิ่มสินค้า')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">เพิ่มสินค้าใหม่</h1>
        <p class="page-sub">กรอกข้อมูลสินค้าที่ต้องการเพิ่ม</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn-secondary">กลับ</a>
</div>

<div class="form-card glass">
    <form method="POST" action="{{ route('products.store') }}"
          enctype="multipart/form-data" class="product-form">
        @csrf

        <div class="form-group">
            <label class="form-label">ชื่อสินค้า <span class="required">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="form-input @error('name') input-error @enderror"
                   placeholder="กรอกชื่อสินค้า" autofocus>
            @error('name')<span class="error-text">⚠️ {{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">ประเภทสินค้า <span class="required">*</span></label>
            <select name="type" class="form-input @error('type') input-error @enderror">
                <option value="">เลือกประเภทสินค้า</option>
                <option value="Porsche" {{ old('type') == 'Porsche' ? 'selected' : '' }}>Porsche</option>
                <option value="BMW" {{ old('type') == 'BMW' ? 'selected' : '' }}>BMW</option>
                <option value="Mercedes" {{ old('type') == 'Mercedes' ? 'selected' : '' }}>Mercedes</option>
                <option value="Ford" {{ old('type') == 'Ford' ? 'selected' : '' }}>Ford</option>
            </select>
            @error('type')<span class="error-text">⚠️ {{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">คำอธิบายสินค้า</label>
            <textarea name="description" rows="4"
                      class="form-input @error('description') input-error @enderror"
                      placeholder="รายละเอียดสินค้า (ไม่บังคับ)">{{ old('description') }}</textarea>
            @error('description')<span class="error-text">⚠️ {{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">ราคา (บาท) <span class="required">*</span></label>
                <input type="number" name="price" value="{{ old('price') }}"
                       class="form-input @error('price') input-error @enderror"
                       placeholder="0.00" step="0.01" min="0">
                @error('price')<span class="error-text">⚠️ {{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">รูปภาพสินค้า</label>
                <input type="file" name="image" accept="image/*"
                       class="form-input @error('image') input-error @enderror"
                       onchange="previewImage(this)">
                @error('image')<span class="error-text">⚠️ {{ $message }}</span>@enderror
                <img id=" image-preview" src="#" alt="Preview"
                     class="image-preview" style="display:none">
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('products.index') }}" class="btn-secondary">ยกเลิก</a>
            <button type="submit" class="btn-primary">บันทึกสินค้า</button>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
