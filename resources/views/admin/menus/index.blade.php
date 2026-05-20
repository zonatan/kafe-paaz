@extends('layouts.admin')

@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')
@section('breadcrumb', 'Kelola daftar menu kafe')

@section('topbar-actions')
<button class="btn btn-primary" onclick="openModal('addMenuModal')">
    <i class="fas fa-plus"></i> Tambah Menu
</button>
@endsection

@section('content')

{{-- SEARCH & FILTER BAR --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">

            {{-- Category filter --}}
            <div class="filter-pills" style="flex:1;">
                <a href="{{ route('admin.menus.index') }}"
                   class="filter-pill {{ !request('category') ? 'active' : '' }}">
                    Semua Menu
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('admin.menus.index', ['category' => $cat->id] + request()->except('category','page')) }}"
                   class="filter-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            {{-- Availability filter --}}
            <div style="display:flex; gap:6px;">
                <a href="{{ route('admin.menus.index', request()->except('available','page')) }}"
                   class="btn btn-sm {{ !request()->has('available') ? 'btn-primary' : 'btn-outline' }}">
                    Semua
                </a>
                <a href="{{ route('admin.menus.index', ['available'=>1] + request()->except('available','page')) }}"
                   class="btn btn-sm {{ request('available') === '1' ? 'btn-success' : 'btn-outline' }}">
                    Tersedia
                </a>
                <a href="{{ route('admin.menus.index', ['available'=>0] + request()->except('available','page')) }}"
                   class="btn btn-sm {{ request('available') === '0' ? 'btn-danger' : 'btn-outline' }}">
                    Habis
                </a>
            </div>

            {{-- Search --}}
            <form method="GET" action="{{ route('admin.menus.index') }}" style="display:flex; gap:8px;">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('available') !== null) <input type="hidden" name="available" value="{{ request('available') }}"> @endif
                <div class="search-wrap">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-input" placeholder="Cari nama menu..."
                           style="width:190px;">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </form>
        </div>
    </div>
</div>

{{-- MENU GRID --}}
@if($menus->count() > 0)
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px; margin-bottom:24px;">
    @foreach($menus as $menu)
    <div class="menu-card">
        {{-- Image --}}
        @if($menu->image)
        <img src="{{ asset('storage/' . $menu->image) }}"
             alt="{{ $menu->name }}" class="thumb">
        @else
        <div class="thumb-placeholder">
            <i class="fas fa-utensils"></i>
        </div>
        @endif

        {{-- Content --}}
        <div class="card-content">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:6px;">
                <div class="menu-name">{{ $menu->name }}</div>
                <span class="price-tag" style="white-space:nowrap; flex-shrink:0;">
                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                </span>
            </div>
            <div class="menu-desc">{{ Str::limit($menu->description, 80) ?: 'Tidak ada deskripsi.' }}</div>
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="background:var(--surface2); border:1px solid var(--border); color:var(--text-2); font-size:11.5px; font-weight:600; padding:3px 10px; border-radius:20px;">
                    {{ $menu->category->name }}
                </span>
                <div class="toggle-wrap">
                    <label class="toggle">
                        <input type="checkbox" class="availability-toggle"
                               data-menu-id="{{ $menu->id }}"
                               {{ $menu->is_available ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                    <span class="avail-label" style="font-size:12px; color:var(--text-3);">
                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="card-footer" style="display: flex; gap: 8px; padding: 12px 16px; border-top: 1px solid var(--border); background: var(--surface2);">
    <button class="btn btn-outline btn-sm" style="flex: 1;" onclick="editMenu({{ $menu->toJson() }})">
        <i class="fas fa-pen"></i> Edit
    </button>
    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" style="flex: 1;"
          onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </form>
</div>

    </div>
    @endforeach
</div>

{{-- Pagination info --}}
@if($menus->hasPages())
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <span style="font-size:13px; color:var(--text-3);">
        Menampilkan {{ $menus->firstItem() }}–{{ $menus->lastItem() }} dari {{ $menus->total() }} menu
    </span>
    <div class="pagination">
        {{ $menus->appends(request()->query())->links('pagination::simple-tailwind') }}
    </div>
</div>
@endif

@else
<div class="card">
    <div class="empty-state">
        <div class="icon"><i class="fas fa-utensils"></i></div>
        <h3>Belum Ada Menu</h3>
        <p>Tambahkan menu pertama untuk mulai menerima pesanan.</p>
        <button class="btn btn-primary" onclick="openModal('addMenuModal')">
            <i class="fas fa-plus"></i> Tambah Menu Pertama
        </button>
    </div>
</div>
@endif


{{-- ══════════ MODAL: TAMBAH MENU ══════════ --}}
<div class="modal-backdrop" id="addMenuModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <span class="modal-title">Tambah Menu Baru</span>
            <button class="modal-close" onclick="closeModal('addMenuModal')">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="grid-2">
                    <div>
                        <div class="form-group">
                            <label class="form-label">Nama Menu *</label>
                            <input type="text" name="name" class="form-input" required
                                   placeholder="Contoh: Cappuccino, Nasi Goreng...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">— Pilih Kategori —</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Harga (Rp) *</label>
                            <input type="number" name="price" class="form-input"
                                   min="0" step="500" required placeholder="25000">
                        </div>
                        <div class="form-group">
                            <label class="form-check">
                                <input type="checkbox" name="is_available" value="1" checked>
                                <span>Menu Tersedia</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-textarea"
                                      placeholder="Deskripsi singkat menu..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Foto Menu</label>
                            <input type="file" name="image" class="form-input"
                                   accept="image/*" id="addImageInput">
                            <div class="form-hint">JPEG/PNG/GIF, maks 2MB</div>
                        </div>
                        <div id="addImagePreview" style="display:none; margin-top:10px;">
                            <img id="addPreviewImg" style="max-height:130px; border-radius:var(--radius-md); border:1px solid var(--border);">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addMenuModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════ MODAL: EDIT MENU ══════════ --}}
<div class="modal-backdrop" id="editMenuModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <span class="modal-title">Edit Menu</span>
            <button class="modal-close" onclick="closeModal('editMenuModal')">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <form id="editMenuForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="grid-2">
                    <div>
                        <div class="form-group">
                            <label class="form-label">Nama Menu *</label>
                            <input type="text" name="name" id="editName" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori *</label>
                            <select name="category_id" id="editCategory" class="form-select" required>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Harga (Rp) *</label>
                            <input type="number" name="price" id="editPrice" class="form-input"
                                   min="0" step="500" required>
                        </div>
                        <div class="form-group">
                            <label class="form-check">
                                <input type="checkbox" name="is_available" id="editAvailable" value="1">
                                <span>Menu Tersedia</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" id="editDescription" class="form-textarea"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Foto Menu</label>
                            <input type="file" name="image" id="editImageInput" class="form-input" accept="image/*">
                            <div class="form-hint">Kosongkan jika tidak ingin mengubah foto.</div>
                        </div>
                        <div id="editImagePreview" style="margin-top:10px;">
                            <img id="editPreviewImg" style="max-height:130px; border-radius:var(--radius-md); border:1px solid var(--border);">
                            <div style="font-size:11.5px; color:var(--text-3); margin-top:5px;">Foto saat ini</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editMenuModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Update Menu</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Preview foto - tambah
document.getElementById('addImageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('addPreviewImg').src = e.target.result;
            document.getElementById('addImagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Preview foto - edit
document.getElementById('editImageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => { document.getElementById('editPreviewImg').src = e.target.result; };
        reader.readAsDataURL(file);
    }
});

// Buka modal edit dengan data menu
function editMenu(menu) {
    document.getElementById('editMenuForm').action = `/admin/menus/${menu.id}`;
    document.getElementById('editName').value = menu.name;
    document.getElementById('editDescription').value = menu.description || '';
    document.getElementById('editPrice').value = menu.price;
    document.getElementById('editCategory').value = menu.category_id;
    document.getElementById('editAvailable').checked = !!menu.is_available;

    const preview = document.getElementById('editPreviewImg');
    if (menu.image) {
        preview.src = `/storage/${menu.image}`;
        document.getElementById('editImagePreview').style.display = 'block';
    } else {
        preview.src = '';
        document.getElementById('editImagePreview').style.display = 'none';
    }

    openModal('editMenuModal');
}

// Toggle ketersediaan via AJAX
document.querySelectorAll('.availability-toggle').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const menuId = this.dataset.menuId;
        const isAvailable = this.checked ? 1 : 0;
        const label = this.closest('.toggle-wrap').querySelector('.avail-label');

        fetch(`/admin/menus/${menuId}/availability`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ is_available: isAvailable })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success && label) {
                label.textContent = isAvailable ? 'Tersedia' : 'Habis';
            }
        })
        .catch(() => { this.checked = !this.checked; });
    });
});
</script>
@endpush