@extends('layouts.app')
@section('title', 'สินค้าทั้งหมด')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">สินค้าทั้งหมด</h1>
        <p class="page-sub">มีสินค้าทั้งหมด {{ $products->total() }} รายการ</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn-primary">
        <span></span> เพิ่มสินค้า
    </a>
</div>

{{-- Search & Filter --}}
{{-- Search & Filter --}}
<div class="search-bar glass">
    <form method="GET" action="{{ route('products.index') }}">

        <div class="search-form" style="display: flex; align-items: center; gap: 0.75rem;">

            {{-- ช่องค้นหา --}}
            <div class="search-input-wrap" style="flex: 1;">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-input search-input" placeholder="ค้นหาชื่อหรือคำอธิบายสินค้า...">
            </div>

            {{-- เรียงตาม --}}
            <select name="sort" class="form-input sort-select" onchange="this.form.submit()">
                <option value="">เรียงตาม: ล่าสุด</option>
                <option value="name_asc"   {{ request('sort')=='name_asc'   ? 'selected':'' }}>ชื่อ A-Z</option>
                <option value="price_asc"  {{ request('sort')=='price_asc'  ? 'selected':'' }}>ราคา ต่ำ → สูง</option>
                <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected':'' }}>ราคา สูง → ต่ำ</option>
            </select>

            {{-- ช่วงราคา (ขวาสุด, เล็กกว่า) --}}
            <select name="price_range" class="form-input" onchange="this.form.submit()"
                    style="width: auto; min-width: 130px; font-size: 0.85rem; padding: 0.4rem 0.7rem; margin-left: auto;">
                <option value="">ช่วงราคา: ทั้งหมด</option>
                <option value="0-500000"          {{ request('price_range') == '0-500000'          ? 'selected' : '' }}>0 - 500k</option>
                <option value="500001-1000000"    {{ request('price_range') == '500001-1000000'    ? 'selected' : '' }}>500k - 1m</option>
                <option value="1000001-5000000"   {{ request('price_range') == '1000001-5000000'   ? 'selected' : '' }}>1m - 5m</option>
                <option value="5000001-10000000"  {{ request('price_range') == '5000001-10000000'  ? 'selected' : '' }}>5m - 10m</option>
                <option value="10000001-99999999" {{ request('price_range') == '10000001-99999999' ? 'selected' : '' }}>10m ขึ้นไป</option>
            </select>

            <button type="submit" class="btn-primary">ค้นหา</button>

            @if(request('search') || request('sort') || request('price_range'))
                <a href="{{ route('products.index') }}" class="btn-ghost">✕ ล้าง</a>
            @endif

        </div>

    </form>
</div>

{{-- Product List --}}
@if($products->isEmpty())
<div class="empty-state glass">
    <span class="empty-icon"></span>
    <h3>ไม่พบสินค้า</h3>
    <p>ลองค้นหาด้วยคำอื่น หรือเพิ่มสินค้าใหม่</p>
    <a href="{{ route('products.create') }}" class="btn-primary" style="margin-top:1.2rem">เพิ่มสินค้าแรก</a>
</div>
@else
<div class="product-list">
    @foreach($products as $index => $product)
    <div class="product-row glass">
        {{-- เลขลำดับ --}}
        <div class="product-index">{{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}</div>

        {{-- รูปภาพ --}}
        <div class="product-thumb">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="thumb-placeholder"></div>
            @endif
        </div>

        {{-- ข้อมูล --}}
        <div class="product-info">
            <h3 class="product-name">{{ $product->name }}</h3>
            <div class="product-type">ประเภท: <span>{{ $product->type ?? 'ไม่ระบุ' }}</span></div>
            <p class="product-desc">{{ $product->description ? Str::limit($product->description, 100) : 'ไม่มีคำอธิบาย' }}</p>
        </div>

        {{-- ราคา (เปลี่ยนเป็น , 0 เพื่อตัดทศนิยมออก) --}}
        <div class="product-price-col">
            <span class="price-label">ราคา</span>
            <span class="price-value">{{ number_format($product->price, 0) }} บาท</span>
        </div>

        {{-- Actions --}}
        <div class="product-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn-edit">
                แก้ไข
            </a>

            <form id="delete-form-{{ $product->id }}" method="POST" action="{{ route('products.destroy', $product) }}" style="display: none;">
                @csrf @method('DELETE')
            </form>

            <button type="button" class="btn-delete" onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')">
                🗑️
            </button>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="pagination-wrap">
    {{ $products->links('pagination.custom') }}
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(id, name) {
    Swal.fire({
        title: 'ยืนยันการลบข้อมูล',
        text: `คุณต้องการลบรายการ "${name}" ใช่หรือไม่?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444', // สีแดง
        cancelButtonColor: '#94a3b8',  // สีเทาสบายตา
        confirmButtonText: 'ลบข้อมูล',
        cancelButtonText: 'ยกเลิก',
        customClass: {
            popup: 'glass' // ดึงดีไซน์กระจกใสจาก CSS ของคุณมาใช้
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endsection
