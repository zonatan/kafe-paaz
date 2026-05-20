@if($orders->count() > 0)

{{-- SUMMARY BAR --}}
<div class="grid-4" style="margin-bottom:20px;">
    @php
    $confirmed  = $orders->where('status','confirmed')->count();
    $processing = $orders->where('status','processing')->count();
    @endphp
    <div class="stat-card" style="border-left:3px solid #f39c12; padding:14px 18px;">
        <div class="stat-label">Menunggu Dimasak</div>
        <div class="stat-value" style="font-size:28px;">{{ $confirmed }}</div>
    </div>
    <div class="stat-card" style="border-left:3px solid #3498db; padding:14px 18px;">
        <div class="stat-label">Sedang Dimasak</div>
        <div class="stat-value" style="font-size:28px;">{{ $processing }}</div>
    </div>
    <div class="stat-card" style="border-left:3px solid #27ae60; padding:14px 18px;">
        <div class="stat-label">Total Aktif</div>
        <div class="stat-value" style="font-size:28px;">{{ $orders->count() }}</div>
    </div>
    <div class="stat-card" style="padding:14px 18px;">
        <div class="stat-label">Auto-refresh</div>
        <div style="font-size:14px; font-weight:600; color:var(--text-2); margin-top:4px;">
            <i class="fas fa-rotate-right" style="color:var(--brand);"></i>
            setiap 10 detik
        </div>
    </div>
</div>

{{-- ORDERS GRID --}}
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
    @foreach($orders as $order)
    <div class="kitchen-order-card {{ $order->status }}">
        <div class="kitchen-order-head">
            <div>
                <div style="font-weight:700; font-size:15px; font-family:monospace;">
                    #{{ $order->order_number }}
                </div>
                <div style="font-size:12.5px; color:var(--text-3); margin-top:2px;">
                    <i class="fas fa-border-all" style="margin-right:4px;"></i>Meja {{ $order->table->number }}
                    @if($order->customer_name)
                        · {{ $order->customer_name }}
                    @endif
                </div>
            </div>
            <div style="text-align:right;">
                <div class="timer-badge" data-order-time="{{ $order->created_at->toIso8601String() }}">00:00</div>
                <div style="margin-top:4px;">
                    <span class="badge {{ $order->status === 'confirmed' ? 'badge-confirmed' : 'badge-processing' }}">
                        @if($order->status === 'confirmed')
                            <i class="fas fa-clock"></i> Menunggu
                        @else
                            <i class="fas fa-fire"></i> Dimasak
                        @endif
                    </span>
                </div>
            </div>
        </div>

        @if($order->notes)
        <div style="padding:8px 18px; background:#fef9ec; border-bottom:1px solid var(--border);">
            <span style="font-size:12.5px; color:#9a7d0a;">
                <i class="fas fa-triangle-exclamation" style="margin-right:4px;"></i>
                <strong>Catatan:</strong> {{ $order->notes }}
            </span>
        </div>
        @endif

        <div class="kitchen-order-body">
            @foreach($order->items as $item)
            <div class="kitchen-item">
                <div class="qty">{{ $item->quantity }}</div>
                <div style="flex:1;">
                    <div style="font-weight:600; font-size:14px;">{{ $item->menu->name }}</div>
                    @if($item->notes)
                    <div style="font-size:12px; color:var(--text-3); font-style:italic; margin-top:2px;">
                        📝 {{ $item->notes }}
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="kitchen-order-foot">
            @if($order->status === 'confirmed')
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="processing">
                <button type="submit" class="btn-warning">
                    <i class="fas fa-fire-burner"></i> Mulai Memasak
                </button>
            </form>
            @elseif($order->status === 'processing')
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="ready">
                <button type="submit" class="btn-success">
                    <i class="fas fa-bell-concierge"></i> Siap Disajikan
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>

@else
<div class="card" style="margin-top:40px;">
    <div class="empty-state">
        <div class="icon" style="font-size:52px; margin-bottom:16px;">
            <i class="fas fa-fire-burner" style="color:#3498db;"></i>
        </div>
        <h3 style="margin-bottom:8px;">Dapur Bersih!</h3>
        <p style="color:var(--text-3);">Tidak ada pesanan aktif yang perlu diproses saat ini.<br>Pesanan baru akan muncul otomatis.</p>
    </div>
</div>
@endif