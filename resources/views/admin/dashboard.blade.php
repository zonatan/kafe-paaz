@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('topbar-actions')
<a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-receipt"></i> Lihat Semua Pesanan
</a>
@endsection

@section('content')

{{-- STAT CARDS --}}
<div class="grid-4" style="margin-bottom: 24px;">
    <div class="stat-card" style="border-left: 3px solid #2980B9;">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="stat-sub">Semua pesanan selesai</div>
        <i class="fas fa-money-bill-wave stat-icon" style="color:#2980B9;"></i>
    </div>
    <div class="stat-card" style="border-left: 3px solid var(--brand);">
        <div class="stat-label">Pesanan Menunggu</div>
        <div class="stat-value">{{ $pendingOrders }}</div>
        <div class="stat-sub">Perlu dikonfirmasi</div>
        <i class="fas fa-clock stat-icon" style="color:var(--brand);"></i>
    </div>
    <div class="stat-card" style="border-left: 3px solid #8E44AD;">
        <div class="stat-label">Total Pesanan Hari Ini</div>
        <div class="stat-value">{{ $totalOrders }}</div>
        <div class="stat-sub">Semua status</div>
        <i class="fas fa-receipt stat-icon" style="color:#8E44AD;"></i>
    </div>
    <div class="stat-card" style="border-left: 3px solid #27AE60;">
        <div class="stat-label">Total Menu</div>
        <div class="stat-value">{{ $totalMenus }}</div>
        <div class="stat-sub">Menu tersedia</div>
        <i class="fas fa-utensils stat-icon" style="color:#27AE60;"></i>
    </div>
</div>

{{-- MAIN ROW --}}
<div style="display: grid; grid-template-columns: 1fr 320px; gap: 20px;">

    {{-- RECENT ORDERS --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Pesanan Terbaru</span>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @if($recentOrders->count() > 0)
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Meja</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Waktu</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td><strong style="font-family:monospace; font-size:12.5px;">{{ $order->order_number }}</strong></td>
                        <td>{{ $order->table->number }}</td>
                        <td style="font-weight:600;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                        </td>
                        <td style="color:var(--text-3); font-size:12.5px;">{{ $order->created_at->format('H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-outline btn-sm btn-icon">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <div class="icon"><i class="fas fa-receipt"></i></div>
            <h3>Belum ada pesanan</h3>
            <p>Pesanan dari pelanggan akan muncul di sini.</p>
        </div>
        @endif
    </div>

    {{-- SIDEBAR RIGHT --}}
    <div style="display:flex; flex-direction:column; gap:16px;">

        {{-- STATUS SUMMARY --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Ringkasan Status</span>
            </div>
            <div style="padding: 6px 0;">
                @php
                $statuses = [
                    ['label' => 'Menunggu', 'key' => 'pending', 'value' => $pendingOrders, 'color' => '#E67E22'],
                    ['label' => 'Diproses', 'key' => 'processing', 'value' => $processingOrders ?? 0, 'color' => '#8E44AD'],
                    ['label' => 'Siap Saji', 'key' => 'ready', 'value' => $readyOrders ?? 0, 'color' => '#27AE60'],
                    ['label' => 'Selesai', 'key' => 'completed', 'value' => $completedOrders ?? 0, 'color' => '#16A085'],
                ];
                @endphp
                @foreach($statuses as $s)
                <div style="display:flex; align-items:center; justify-content:space-between; padding: 11px 22px; border-bottom: 1px solid var(--border);">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="width:8px; height:8px; border-radius:50%; background:{{ $s['color'] }}; display:inline-block; flex-shrink:0;"></span>
                        <span style="font-size:13.5px; color:var(--text-2);">{{ $s['label'] }}</span>
                    </div>
                    <span style="font-weight:700; font-size:15px; color:var(--text-1);">{{ $s['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Aksi Cepat</span>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:8px;">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-primary" style="justify-content:center;">
                    <i class="fas fa-receipt"></i> Kelola Pesanan
                </a>
                <a href="{{ route('admin.kitchen.display') }}" class="btn btn-warning" style="justify-content:center;">
                    <i class="fas fa-fire-burner"></i> Display Dapur
                </a>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary" style="justify-content:center;">
                    <i class="fas fa-utensils"></i> Manajemen Menu
                </a>
                <a href="{{ route('admin.tables.index') }}" class="btn btn-secondary" style="justify-content:center;">
                    <i class="fas fa-border-all"></i> Manajemen Meja
                </a>
            </div>
        </div>

    </div>
</div>

@endsection