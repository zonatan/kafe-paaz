{{-- resources/views/customer/order-status.blade.php --}}
@extends('layouts.customer')

@section('title', 'Status Pesanan — ' . $order->order_number)
@section('table_number', $table->number)

@section('content')

@php
    $progress = 20;
    if ($order->isCompleted())  $progress = 100;
    elseif ($order->isReady())  $progress = 80;
    elseif ($order->isProcessing()) $progress = 60;
    elseif ($order->isConfirmed())  $progress = 40;

    $steps = [
        ['label' => 'Menunggu',     'sub' => 'Pesanan masuk',    'icon' => 'clock',           'active' => true],
        ['label' => 'Dikonfirmasi', 'sub' => 'Pesanan diproses', 'icon' => 'check-circle',    'active' => $order->isConfirmed() || $order->isProcessing() || $order->isReady() || $order->isCompleted()],
        ['label' => 'Memasak',      'sub' => 'Sedang dimasak',   'icon' => 'fire-burner',     'active' => $order->isProcessing() || $order->isReady() || $order->isCompleted()],
        ['label' => 'Siap',         'sub' => 'Siap disajikan',   'icon' => 'bell-concierge',  'active' => $order->isReady() || $order->isCompleted()],
        ['label' => 'Selesai',      'sub' => 'Dinikmati!',       'icon' => 'flag-checkered',  'active' => $order->isCompleted()],
    ];
@endphp

<div class="status-page">

    {{-- ── TOP BAND ────────────────────────────────────────────── --}}
    <div class="status-hero">
        <div class="container">
            <a href="{{ route('customer.menu', ['table' => $table->number]) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Menu
            </a>
            <div class="status-hero-body">
                <p class="order-eyebrow">No. Pesanan</p>
                <h1 class="order-num">{{ $order->order_number }}</h1>
                <div class="order-meta">
                    <span><i class="fas fa-calendar-days"></i> {{ $order->created_at->format('d M Y, H:i') }}</span>
                    @if($order->customer_name)
                    <span><i class="fas fa-user"></i> {{ $order->customer_name }}</span>
                    @endif
                    <span><i class="fas fa-money-bill-wave"></i> {{ strtoupper($order->payment_method) }}</span>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#f9f4ee"/>
            </svg>
        </div>
    </div>

    <div class="container status-content">
        <div class="row g-4 justify-content-center">

            {{-- ── LEFT COLUMN ───────────────────────────────────── --}}
            <div class="col-lg-7">

                {{-- STATUS TRACKER --}}
                <div class="status-card fade-up mb-4">
                    <div class="sc-header">
                        <span class="sc-icon"><i class="fas fa-route"></i></span>
                        <h3 class="sc-title">Status Pesanan</h3>
                        <span class="progress-pct">{{ $progress }}%</span>
                    </div>
                    <div class="track-bar-wrap">
                        <div class="track-bar">
                            <div class="track-fill" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>
                    <div class="steps-row">
                        @foreach($steps as $step)
                        <div class="step {{ $step['active'] ? 'active' : '' }}">
                            <div class="step-icon-wrap">
                                <i class="fas fa-{{ $step['icon'] }}"></i>
                            </div>
                            <p class="step-label">{{ $step['label'] }}</p>
                            <p class="step-sub">{{ $step['sub'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- PAYMENT STATUS --}}
                <div class="status-card fade-up mb-4">
                    <div class="sc-header">
                        <span class="sc-icon"><i class="fas fa-wallet"></i></span>
                        <h3 class="sc-title">Pembayaran</h3>
                    </div>
                    @if($order->payment_status === 'paid')
                    <div class="payment-box paid">
                        <i class="fas fa-circle-check payment-icon"></i>
                        <div>
                            <p class="payment-status-label">LUNAS</p>
                            <p class="payment-status-sub">Pembayaran telah diterima. Terima kasih!</p>
                        </div>
                    </div>
                    @else
                    <div class="payment-box pending">
                        <div class="payment-left">
                            <i class="fas fa-hourglass-half payment-icon spinning"></i>
                            <div>
                                <p class="payment-status-label">BELUM DIBAYAR</p>
                                <p class="payment-status-sub">Tunjukkan kode berikut ke kasir</p>
                            </div>
                        </div>
                        <div class="order-code-box">
                            <span class="order-code">{{ $order->order_number }}</span>
                            <small>Kode pesanan</small>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- NOTES --}}
                @if($order->notes)
                <div class="status-card fade-up mb-4">
                    <div class="sc-header">
                        <span class="sc-icon"><i class="fas fa-note-sticky"></i></span>
                        <h3 class="sc-title">Catatan</h3>
                    </div>
                    <p class="order-notes-text">{{ $order->notes }}</p>
                </div>
                @endif

            </div>

            {{-- ── RIGHT COLUMN ──────────────────────────────────── --}}
            <div class="col-lg-5">

                {{-- ORDER ITEMS --}}
                <div class="status-card fade-up mb-4">
                    <div class="sc-header">
                        <span class="sc-icon"><i class="fas fa-utensils"></i></span>
                        <h3 class="sc-title">Rincian Pesanan</h3>
                    </div>

                    <div class="items-list">
                        @foreach($order->items as $item)
                        <div class="order-item-row">
                            <div class="oi-qty">{{ $item->quantity }}×</div>
                            <div class="oi-info">
                                <p class="oi-name">{{ $item->menu->name }}</p>
                                @if($item->notes)
                                <p class="oi-note">{{ $item->notes }}</p>
                                @endif
                            </div>
                            <div class="oi-price">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
                        </div>
                        @endforeach
                    </div>

                    <div class="items-total">
                        <span>Total Pembayaran</span>
                        <span class="items-total-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="action-buttons fade-up">
                    <a href="{{ route('customer.menu', ['table' => $table->number]) }}" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-plus me-2"></i>Pesan Lagi
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-print me-2"></i>Cetak
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<style>
/* ── STATUS HERO ─────────────────────────────────────────────────── */
.status-hero {
    background: var(--espresso);
    position: relative;
    overflow: hidden;
    padding: 32px 0 0;
}

.status-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 60% 80% at 90% 40%, rgba(200,130,42,.2), transparent),
                radial-gradient(ellipse 40% 60% at 0% 100%, rgba(232,169,74,.1), transparent);
}

.status-hero .container { position: relative; z-index: 1; }

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: rgba(253,246,236,.55);
    font-size: .82rem;
    text-decoration: none;
    margin-bottom: 24px;
    transition: color var(--transition), gap var(--transition);
}
.back-btn:hover { color: var(--gold); gap: 10px; }

.status-hero-body { padding-bottom: 36px; }

.order-eyebrow {
    font-size: .72rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 4px;
}

.order-num {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    color: var(--cream);
    margin-bottom: 14px;
    letter-spacing: .02em;
}

.order-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}
.order-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .8rem;
    color: rgba(253,246,236,.55);
}
.order-meta i { color: var(--gold); font-size: .72rem; }

/* ── STATUS CONTENT ──────────────────────────────────────────────── */
.status-content { padding-top: 32px; max-width: 1100px; }

/* ── STATUS CARD ─────────────────────────────────────────────────── */
.status-card {
    background: #fff;
    border-radius: var(--radius-lg);
    padding: 24px;
    box-shadow: var(--shadow-sm);
}

.sc-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.sc-icon {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--caramel), var(--gold));
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--espresso);
    font-size: .85rem;
    flex-shrink: 0;
}

.sc-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--espresso);
    margin: 0;
    flex: 1;
}

.progress-pct {
    font-size: .78rem;
    font-weight: 700;
    color: var(--caramel);
}

/* ── PROGRESS BAR ────────────────────────────────────────────────── */
.track-bar-wrap { margin-bottom: 28px; }
.track-bar {
    height: 6px;
    background: var(--latte);
    border-radius: 50px;
    overflow: hidden;
}
.track-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--caramel), var(--gold));
    border-radius: 50px;
    transition: width .8s cubic-bezier(.4,0,.2,1);
}

/* ── STEPS ───────────────────────────────────────────────────────── */
.steps-row {
    display: flex;
    justify-content: space-between;
    gap: 4px;
}

.step {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    opacity: .3;
    transition: opacity var(--transition);
}
.step.active { opacity: 1; }

.step-icon-wrap {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: var(--mist);
    border: 2px solid var(--latte);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .9rem;
    color: var(--text-soft);
    margin-bottom: 8px;
    transition: all var(--transition);
}

.step.active .step-icon-wrap {
    background: linear-gradient(135deg, var(--caramel), var(--gold));
    border-color: transparent;
    color: var(--espresso);
    box-shadow: 0 4px 14px rgba(200,130,42,.3);
}

.step-label {
    font-size: .72rem;
    font-weight: 700;
    color: var(--espresso);
    margin: 0 0 2px;
    line-height: 1.2;
}

.step-sub {
    font-size: .65rem;
    color: var(--text-soft);
    margin: 0;
    line-height: 1.3;
}

/* ── PAYMENT BOX ─────────────────────────────────────────────────── */
.payment-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px;
    border-radius: var(--radius-md);
}

.payment-box.paid    { background: #f0fdf4; border: 1.5px solid #86efac; }
.payment-box.pending { background: #fffbeb; border: 1.5px solid #fcd34d; }

.payment-left { display: flex; align-items: center; gap: 14px; }

.payment-icon {
    font-size: 1.6rem;
    flex-shrink: 0;
}
.paid .payment-icon    { color: #22c55e; }
.pending .payment-icon { color: #f59e0b; }

@keyframes spinSlow {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
.spinning { animation: spinSlow 3s linear infinite; }

.payment-status-label {
    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .1em;
    margin: 0 0 2px;
}
.paid .payment-status-label    { color: #15803d; }
.pending .payment-status-label { color: #92400e; }

.payment-status-sub {
    font-size: .78rem;
    margin: 0;
    color: var(--text-soft);
}

.order-code-box {
    text-align: center;
    background: var(--espresso);
    border-radius: var(--radius-sm);
    padding: 10px 16px;
    flex-shrink: 0;
}
.order-code {
    display: block;
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--gold);
    font-weight: 700;
    letter-spacing: .04em;
}
.order-code-box small {
    font-size: .65rem;
    color: rgba(253,246,236,.45);
    letter-spacing: .06em;
    text-transform: uppercase;
}

/* ── ORDER ITEMS ─────────────────────────────────────────────────── */
.items-list { margin-bottom: 16px; }

.order-item-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--latte);
}
.order-item-row:last-child { border-bottom: none; }

.oi-qty {
    font-size: .8rem;
    font-weight: 800;
    color: var(--caramel);
    width: 28px;
    flex-shrink: 0;
    padding-top: 2px;
}

.oi-info { flex: 1; }
.oi-name { font-size: .9rem; font-weight: 600; margin: 0 0 3px; color: var(--espresso); }
.oi-note { font-size: .75rem; color: var(--text-soft); margin: 0; }

.oi-price {
    font-size: .88rem;
    font-weight: 700;
    color: var(--text-main);
    white-space: nowrap;
}

.items-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid var(--espresso);
    padding-top: 14px;
    margin-top: 4px;
    font-weight: 700;
}
.items-total-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    color: var(--caramel);
}

/* ── ORDER NOTES ─────────────────────────────────────────────────── */
.order-notes-text {
    background: var(--mist);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    font-size: .88rem;
    color: var(--text-soft);
    margin: 0;
    font-style: italic;
}

/* ── PRINT ───────────────────────────────────────────────────────── */
@media print {
    .navbar-paaz, .cart-floating, .action-buttons, .back-btn { display: none !important; }
    .status-hero { background: #fff !important; }
    .order-num, .order-eyebrow, .order-meta span { color: #000 !important; }
}
</style>

<script>
// Auto-refresh status every 10 seconds
setInterval(() => {
    fetch(`/table/{{ $table->number }}/order/{{ $order->order_number }}/status/json`)
        .then(r => r.json())
        .then(data => {
            if (data.status !== '{{ $order->status }}' || data.payment_status !== '{{ $order->payment_status }}') {
                location.reload();
            }
        })
        .catch(() => {});
}, 10000);
</script>
@endsection