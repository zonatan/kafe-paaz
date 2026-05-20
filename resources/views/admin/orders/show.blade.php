@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)
@section('page-title', '#' . $order->order_number)
@section('breadcrumb', 'Pesanan › Detail')

@section('topbar-actions')
<a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
</a>
<button onclick="window.print()" class="btn btn-secondary btn-sm">
    <i class="fas fa-print"></i> Cetak
</button>
@endsection

@section('content')

<div style="display:grid; grid-template-columns:1fr 300px; gap:20px;">

    {{-- LEFT COLUMN --}}
    <div style="display:flex; flex-direction:column; gap:20px;">

        {{-- ORDER INFO --}}
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, var(--brand-deeper), var(--brand)); padding:20px 24px;">
                <div>
                    <div style="font-family:'Playfair Display',serif; font-size:18px; color:#fff; font-weight:500;">
                        Pesanan #{{ $order->order_number }}
                    </div>
                    <div style="font-size:12.5px; color:rgba(255,255,255,.65); margin-top:3px;">
                        {{ $order->created_at->format('d MMMM Y, H:i') }}
                    </div>
                </div>
                <span class="badge badge-{{ $order->status }}" style="font-size:12px;">
                    {{ strtoupper($order->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="grid-2" style="gap:20px;">
                    <div>
                        <div style="font-size:11.5px; color:var(--text-3); font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-bottom:12px;">Info Pelanggan</div>
                        <div style="display:flex; flex-direction:column; gap:8px;">
                            <div style="display:flex; gap:10px;">
                                <span style="color:var(--text-3); width:100px; flex-shrink:0; font-size:13px;">Meja</span>
                                <strong>{{ $order->table->number }}</strong>
                            </div>
                            <div style="display:flex; gap:10px;">
                                <span style="color:var(--text-3); width:100px; flex-shrink:0; font-size:13px;">Nama</span>
                                <span>{{ $order->customer_name ?: '—' }}</span>
                            </div>
                            <div style="display:flex; gap:10px;">
                                <span style="color:var(--text-3); width:100px; flex-shrink:0; font-size:13px;">Waktu Pesan</span>
                                <span>{{ $order->created_at->format('H:i, d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11.5px; color:var(--text-3); font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-bottom:12px;">Status</div>
                        <div style="display:flex; flex-direction:column; gap:8px;">
                            <div style="display:flex; gap:10px; align-items:center;">
                                <span style="color:var(--text-3); width:100px; flex-shrink:0; font-size:13px;">Pesanan</span>
                                <span class="badge badge-{{ $order->status }}">{{ strtoupper($order->status) }}</span>
                            </div>
                            <div style="display:flex; gap:10px; align-items:center;">
                                <span style="color:var(--text-3); width:100px; flex-shrink:0; font-size:13px;">Pembayaran</span>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                                    {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                                </span>
                            </div>
                            <div style="display:flex; gap:10px; align-items:center;">
                                <span style="color:var(--text-3); width:100px; flex-shrink:0; font-size:13px;">Total</span>
                                <strong style="font-size:16px; color:var(--brand);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                @if($order->notes)
                <div class="divider"></div>
                <div class="alert alert-warning">
                    <i class="fas fa-note-sticky"></i>
                    <div><strong>Catatan:</strong> {{ $order->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- ORDER ITEMS --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-list" style="margin-right:8px; color:var(--text-3);"></i>Item Pesanan</span>
                <span style="font-size:13px; color:var(--text-3);">{{ $order->items->count() }} item</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td><strong>{{ $item->menu->name }}</strong></td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>
                                <span style="background:var(--brand-light); color:var(--brand); font-weight:700; padding:3px 10px; border-radius:20px; font-size:13px;">
                                    {{ $item->quantity }}×
                                </span>
                            </td>
                            <td style="font-weight:600;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            <td style="font-size:12.5px; color:var(--text-3);">{{ $item->notes ?: '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--surface2);">
                            <td colspan="3" style="text-align:right; font-weight:700; color:var(--text-2); font-size:13px;">TOTAL</td>
                            <td colspan="2" style="font-weight:800; font-size:16px; color:var(--brand);">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

    {{-- RIGHT COLUMN --}}
    <div style="display:flex; flex-direction:column; gap:16px;">

        {{-- QUICK UPDATE --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Update Status</span>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:14px;">
                {{-- Status Pesanan --}}
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <div class="form-group" style="margin-bottom:8px;">
                        <label class="form-label">Status Pesanan</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            @foreach(['pending','confirmed','processing','ready','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <div class="divider" style="margin:0;"></div>

                {{-- Status Pembayaran --}}
                <form action="{{ route('admin.orders.updatePaymentStatus', $order->id) }}" method="POST">
                    @csrf
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="payment_status" class="form-select" onchange="this.form.submit()">
                            <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Sudah Bayar (Lunas)</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        {{-- TIMELINE --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Timeline</span>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @php
                    $steps = [
                        'pending'    => 'Pesanan dibuat',
                        'confirmed'  => 'Pesanan dikonfirmasi',
                        'processing' => 'Sedang dimasak',
                        'ready'      => 'Siap disajikan',
                        'completed'  => 'Pesanan selesai',
                    ];
                    $statusOrder = array_keys($steps);
                    $currentIdx  = array_search($order->status, $statusOrder);
                    @endphp

                    @foreach($steps as $key => $label)
                    @php $idx = array_search($key, $statusOrder); @endphp
                    <div class="timeline-item {{ $idx <= $currentIdx ? 'done' : '' }}">
                        <div class="timeline-dot"></div>
                        <div class="timeline-label">{{ $label }}</div>
                        @if($idx === 0)
                        <div class="timeline-time">{{ $order->created_at->format('H:i') }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

@endsection