@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page-title', 'Pesanan')
@section('breadcrumb', 'Daftar semua pesanan masuk')

@section('topbar-actions')
<button onclick="window.location.reload()" class="btn btn-outline btn-sm">
    <i class="fas fa-rotate-right"></i> Refresh
</button>
@endsection

@section('content')

{{-- FILTER BAR --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 22px;">
        <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">

            {{-- STATUS PILLS --}}
            <div class="filter-pills" style="flex:1;">
                <a href="{{ route('admin.orders.index') }}"
                   class="filter-pill {{ !request('status') ? 'active' : '' }}">
                    Semua
                    <span class="count">{{ array_sum($statusCounts) }}</span>
                </a>
                @foreach($statusCounts as $status => $count)
                <a href="{{ route('admin.orders.index', ['status' => $status] + request()->except('status', 'page')) }}"
                   class="filter-pill {{ request('status') == $status ? 'active' : '' }}">
                    {{ ucfirst($status) }}
                    <span class="count">{{ $count }}</span>
                </a>
                @endforeach
            </div>

            {{-- SEARCH --}}
            <form method="GET" action="{{ route('admin.orders.index') }}" style="display:flex; gap:8px;">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="search-wrap">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-input" placeholder="Cari nomor / nama..."
                           style="width:200px;">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </form>

        </div>
    </div>
</div>

{{-- ORDERS TABLE --}}
<div class="card">
    @if($orders->count() > 0)
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Meja</th>
                    <th>Pemesan</th>
                    <th>Total</th>
                    <th>Status Pesanan</th>
                    <th>Pembayaran</th>
                    <th>Waktu</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>
                        <span style="font-family:monospace; font-size:12.5px; font-weight:600; color:var(--brand);">
                            {{ $order->order_number }}
                        </span>
                        @if($order->notes)
                        <br><span style="font-size:11.5px; color:var(--text-3);">
                            <i class="fas fa-note-sticky"></i> {{ Str::limit($order->notes, 28) }}
                        </span>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight:600; background:var(--surface2); padding:3px 10px; border-radius:20px; font-size:12.5px; border:1px solid var(--border);">
                            {{ $order->table->number }}
                        </span>
                    </td>
                    <td style="color:var(--text-2);">{{ $order->customer_name ?: '—' }}</td>
                    <td style="font-weight:700;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $order->status }}">
                            {{ strtoupper($order->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $order->payment_status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                            {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM' }}
                        </span>
                    </td>
                    <td style="color:var(--text-3); font-size:12.5px; white-space:nowrap;">
                        {{ $order->created_at->format('H:i') }}
                        <br><span style="font-size:11px;">{{ $order->created_at->format('d/m') }}</span>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px; justify-content:flex-end;">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn btn-outline btn-sm btn-icon" title="Lihat detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-outline btn-sm btn-icon"
                                    title="Ubah status"
                                    onclick="openStatusModal({{ $order->id }}, '{{ $order->status }}')">
                                <i class="fas fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-outline btn-sm btn-icon"
                                    title="Ubah pembayaran"
                                    onclick="openPaymentModal({{ $order->id }}, '{{ $order->payment_status }}')">
                                <i class="fas fa-credit-card"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div style="padding:16px 22px; border-top:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
        <span style="font-size:13px; color:var(--text-3);">
            Menampilkan <strong>{{ $orders->firstItem() }}–{{ $orders->lastItem() }}</strong>
            dari <strong>{{ $orders->total() }}</strong> pesanan
        </span>
        <div class="pagination">
            {{ $orders->appends(request()->query())->links('pagination::simple-tailwind') }}
        </div>
    </div>

    @else
    <div class="empty-state">
        <div class="icon"><i class="fas fa-receipt"></i></div>
        <h3>Tidak ada pesanan</h3>
        <p>Tidak ada pesanan yang cocok dengan filter yang dipilih.</p>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Reset Filter</a>
    </div>
    @endif
</div>

{{-- ═ MODAL: UBAH STATUS ═ --}}
<div class="modal-backdrop" id="statusModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Ubah Status Pesanan</span>
            <button class="modal-close" onclick="closeModal('statusModal')">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <form id="statusForm" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Status Baru</label>
                    <select name="status" class="form-select" id="statusSelect">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="processing">Processing</option>
                        <option value="ready">Ready</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('statusModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ═ MODAL: UBAH PEMBAYARAN ═ --}}
<div class="modal-backdrop" id="paymentModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Ubah Status Pembayaran</span>
            <button class="modal-close" onclick="closeModal('paymentModal')">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <form id="paymentForm" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Status Pembayaran</label>
                    <select name="payment_status" class="form-select" id="paymentSelect">
                        <option value="pending">Belum Bayar</option>
                        <option value="paid">Sudah Bayar (LUNAS)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('paymentModal')">Batal</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openStatusModal(orderId, currentStatus) {
    document.getElementById('statusForm').action = `/admin/orders/${orderId}/status`;
    document.getElementById('statusSelect').value = currentStatus;
    openModal('statusModal');
}
function openPaymentModal(orderId, currentPayment) {
    document.getElementById('paymentForm').action = `/admin/orders/${orderId}/payment-status`;
    document.getElementById('paymentSelect').value = currentPayment;
    openModal('paymentModal');
}

// Auto-refresh tiap 30 detik
let refreshTimer = setTimeout(() => window.location.reload(), 30000);
document.addEventListener('visibilitychange', () => {
    if (document.hidden) { clearTimeout(refreshTimer); }
    else { refreshTimer = setTimeout(() => window.location.reload(), 30000); }
});
</script>
@endpush