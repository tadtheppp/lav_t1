@extends('layouts.app')
@section('title', 'แก้ไขสินค้า')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">แก้ไขสินค้า</h1>
    </div>
    <a href="{{ route('products.index') }}" class="btn-secondary">กลับ</a>
</div>

<div class="edit-layout">
    <div class="form-card glass">
        <form method="POST" action="{{ route('products.update', $product) }}"
              enctype="multipart/form-data" class="product-form">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">ชื่อสินค้า <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                       class="form-input @error('name') input-error @enderror"
                       placeholder="กรอกชื่อสินค้า">
                @error('name')<span class="error-text">⚠️ {{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">ประเภทสินค้า <span class="required">*</span></label>
                    <select name="type" class="form-input @error('type') input-error @enderror">
                        <option value="">เลือกประเภทสินค้า</option>
                        <option value="Porsche" {{ old('type', $product->type) == 'Porsche' ? 'selected' : '' }}>Porsche</option>
                        <option value="BMW" {{ old('type', $product->type) == 'BMW' ? 'selected' : '' }}>BMW</option>
                        <option value="Mercedes" {{ old('type', $product->type) == 'Mercedes' ? 'selected' : '' }}>Mercedes</option>
                        <option value="Ford" {{ old('type', $product->type) == 'Ford' ? 'selected' : '' }}>Ford</option>
                    </select>
                    @error('type')<span class="error-text">⚠️ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">ราคา (บาท) <span class="required">*</span></label>
                    <input type="text" name="price" value="{{ old('price', $product->price) }}"
                           class="form-input @error('price') input-error @enderror"
                           placeholder="0.00"
                           oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                    @error('price')<span class="error-text">⚠️ {{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">คำอธิบายสินค้า</label>
                <textarea name="description" rows="4"
                          class="form-input @error('description') input-error @enderror"
                          placeholder="รายละเอียดสินค้า">{{ old('description', $product->description) }}</textarea>
                @error('description')<span class="error-text">⚠️ {{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">รูปภาพสินค้า</label>

                <div class="current-image-wrap">
                    <img id="main-preview"
                         src="{{ $product->image ? Storage::url($product->image) : '' }}"
                         data-original="{{ $product->image ? Storage::url($product->image) : '' }}"
                         alt="Preview" class="image-preview"
                         style="{{ $product->image ? 'max-height: 250px; object-fit: cover;' : 'display:none;' }}">
                    <p class="image-hint">📎 แนะนำขนาด 1200x800px ไฟล์ไม่เกิน 2MB (เลือกไฟล์ใหม่เพื่อเปลี่ยนรูป)</p>
                </div>

                <input type="file" name="image" accept="image/*"
                       class="form-input @error('image') input-error @enderror"
                       onchange="previewImage(this)">
                @error('image')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">บันทึกและอัปเดตข้อมูล</button>
            </div>
        </form>
    </div>

    <div class="history-sidebar glass">
        <div class="history-header">
            <h3>ประวัติการแก้ไข</h3>
        </div>

        <div class="history-list">
            @forelse($product->histories as $history)
                <div class="timeline-item">
                    <div class="history-card-item">
                        <div class="history-date">
                            <span>{{ $history->created_at->format('d/m/') }}{{ $history->created_at->year + 543 }}{{ $history->created_at->format(' | H:i') }} น.</span>
                        </div>

                        @if($history->field_name == 'image')
                            <div class="history-action">อัปเดต <strong>รูปภาพสินค้า</strong></div>
                            <div class="history-change">
                                เปลี่ยนรูปภาพสินค้าใหม่
                            </div>
                        @else
                            <div class="history-action">แก้ไข <strong>
                                {{ match($history->field_name) {
                                    'name' => 'ชื่อสินค้า',
                                    'type' => 'ประเภทสินค้า',
                                    'description' => 'คำอธิบายสินค้า',
                                    'price' => 'ราคา (บาท)',
                                    default => $history->field_name
                                } }}
                            </strong></div>

                            <div class="history-change">
                                <span class="diff-old">{{ $history->field_name == 'price' ? number_format($history->old_value, 2) : Str::limit($history->old_value, 20) }}</span>
                                <span class="diff-new">→ {{ $history->field_name == 'price' ? number_format($history->new_value, 2) : Str::limit($history->new_value, 20) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="timeline-item">
                    <div class="history-card-item">
                        <div class="history-date">
                        <div class="history-action"><strong>สร้างรายการใหม่</strong></div>
                        <div class="history-change">เพิ่มข้อมูลเข้าสู่ระบบเริ่มต้น</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('main-preview');
    const originalSrc = preview.getAttribute('data-original');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        if (originalSrc) {
            preview.src = originalSrc;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }
}
</script>
@endsection
