@extends('layouts.admin')

@section('title', 'Manajemen Meja')
@section('page-title', 'Manajemen Meja')
@section('breadcrumb', 'Kelola meja dan QR code')

@section('topbar-actions')
<a href="{{ route('admin.tables.bulk-generate') }}" class="btn btn-secondary btn-sm">
    <i class="fas fa-qrcode"></i> Generate Semua QR
</a>
<button class="btn btn-primary" onclick="openModal('addTableModal')">
    <i class="fas fa-plus"></i> Tambah Meja
</button>
@endsection

@section('content')

@if($tables->count() > 0)
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px;">
    @foreach($tables as $table)
    <div class="table-card">
        <div class="table-card-head">
            <div>
                <div style="font-size:11px; color:var(--text-3); text-transform:uppercase; letter-spacing:.5px; font-weight:600; margin-bottom:2px;">Meja</div>
                <div class="table-number">{{ $table->number }}</div>
            </div>
            <span class="badge {{ $table->is_available ? 'badge-ready' : 'badge-cancelled' }}">
                {{ $table->is_available ? 'Tersedia' : 'Terisi' }}
            </span>
        </div>

        <div class="table-card-body">
            {{-- QR Code --}}
            <div class="qr-wrap">
                <img src="{{ route('admin.tables.qr-code', $table->id) }}?t={{ time() }}"
                     alt="QR Meja {{ $table->number }}"
                     style="max-width:180px; height:180px; object-fit:contain; display:block; margin:0 auto;"
                     onerror="this.onerror=null; this.parentElement.innerHTML='<div style=\'padding:20px; color:var(--text-3); font-size:13px;\'>QR tidak tersedia</div>'">
            </div>
            <div style="text-align:center; font-size:12px; color:var(--text-3); margin-top:8px; margin-bottom:4px;">
                Scan untuk memesan di meja ini
            </div>
            <div style="text-align:center; font-size:13px; color:var(--text-2);">
                <i class="fas fa-users" style="margin-right:5px;"></i>
                Kapasitas: <strong>{{ $table->capacity }} orang</strong>
            </div>
        </div>

        <div class="table-card-foot">
            <button onclick="handleDownloadQR({{ $table->id }}, '{{ $table->number }}')"
                    class="btn btn-outline btn-sm" style="flex:1;">
                <i class="fas fa-download"></i> Download QR
            </button>
            <button class="btn btn-outline btn-sm btn-icon"
                    onclick="editTable({{ $table->toJson() }})">
                <i class="fas fa-pen"></i>
            </button>
            <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST"
                  onsubmit="return confirm('Hapus meja {{ addslashes($table->number) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm btn-icon">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>

@else
<div class="card">
    <div class="empty-state">
        <div class="icon"><i class="fas fa-border-all"></i></div>
        <h3>Belum Ada Meja</h3>
        <p>Tambahkan meja pertama untuk mulai menerima pesanan via QR code.</p>
        <button class="btn btn-primary" onclick="openModal('addTableModal')">
            <i class="fas fa-plus"></i> Tambah Meja Pertama
        </button>
    </div>
</div>
@endif


{{-- ══════════ MODAL: TAMBAH MEJA ══════════ --}}
<div class="modal-backdrop" id="addTableModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Tambah Meja Baru</span>
            <button class="modal-close" onclick="closeModal('addTableModal')">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.tables.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nomor / Kode Meja *</label>
                    <input type="text" name="number" class="form-input" required
                           placeholder="Contoh: T01, A1, VIP-1...">
                    <div class="form-hint">Kode unik untuk identifikasi meja.</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Kapasitas (orang) *</label>
                    <input type="number" name="capacity" class="form-input"
                           min="1" max="20" value="4" required>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_available" value="1" checked>
                        <span>Meja Tersedia</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addTableModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Meja</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════ MODAL: EDIT MEJA ══════════ --}}
<div class="modal-backdrop" id="editTableModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Edit Meja</span>
            <button class="modal-close" onclick="closeModal('editTableModal')">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <form id="editTableForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nomor / Kode Meja *</label>
                    <input type="text" name="number" id="editTableNumber" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kapasitas (orang) *</label>
                    <input type="number" name="capacity" id="editTableCapacity" class="form-input"
                           min="1" max="20" required>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_available" id="editTableAvailable" value="1">
                        <span>Meja Tersedia</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editTableModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Update Meja</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode/1.5.3/qrcode.min.js"></script>
<script>
function editTable(table) {
    document.getElementById('editTableForm').action = `/admin/tables/${table.id}`;
    document.getElementById('editTableNumber').value = table.number;
    document.getElementById('editTableCapacity').value = table.capacity;
    document.getElementById('editTableAvailable').checked = !!table.is_available;
    openModal('editTableModal');
}

function downloadQRCode(tableId, tableNumber) {
    const url = `{{ route('admin.tables.qr-code', ':id') }}`.replace(':id', tableId);
    const img = new Image();
    img.crossOrigin = 'Anonymous';
    img.src = url + '?t=' + Date.now();

    img.onload = function() {
        const canvas = document.createElement('canvas');
        canvas.width = 400; canvas.height = 440;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, 400, 440);
        ctx.drawImage(img, 50, 30, 300, 300);
        ctx.fillStyle = '#1A1714';
        ctx.font = '600 16px DM Sans, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(`Kafe Paaz — Meja ${tableNumber}`, 200, 370);
        ctx.fillStyle = '#9C978F';
        ctx.font = '13px DM Sans, sans-serif';
        ctx.fillText('Scan untuk memesan', 200, 395);

        const link = document.createElement('a');
        link.download = `qr-meja-${tableNumber}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    };

    img.onerror = function() {
        // Fallback: generate dengan qrcode.js
        generateAndDownloadQRCode(tableNumber);
    };
}

function generateAndDownloadQRCode(tableNumber) {
    const orderUrl = `{{ url('/table') }}/${tableNumber}`;
    const container = document.createElement('div');
    container.style.cssText = 'position:fixed; left:-9999px; top:-9999px;';
    document.body.appendChild(container);

    new QRCode(container, {
        text: orderUrl,
        width: 300, height: 300,
        colorDark: '#000000', colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    setTimeout(() => {
        const qrCanvas = container.querySelector('canvas');
        if (qrCanvas) {
            const canvas = document.createElement('canvas');
            canvas.width = 400; canvas.height = 440;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, 400, 440);
            ctx.drawImage(qrCanvas, 50, 30, 300, 300);
            ctx.fillStyle = '#1A1714';
            ctx.font = '600 16px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(`Kafe Paaz — Meja ${tableNumber}`, 200, 370);
            ctx.fillStyle = '#9C978F';
            ctx.font = '13px sans-serif';
            ctx.fillText('Scan untuk memesan', 200, 395);

            const link = document.createElement('a');
            link.download = `qr-meja-${tableNumber}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        }
        document.body.removeChild(container);
    }, 200);
}

function handleDownloadQR(tableId, tableNumber) {
    downloadQRCode(tableId, tableNumber);
}
</script>
@endpush