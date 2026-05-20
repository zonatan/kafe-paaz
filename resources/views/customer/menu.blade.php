{{-- resources/views/customer/menu.blade.php --}}
@extends('layouts.customer')

@section('title', 'Menu')
@section('table_number', $table->number)

@section('content')

{{-- ── HERO BANNER ──────────────────────────────────────────────── --}}
<div class="menu-hero">
    <div class="hero-inner container">
        <p class="hero-eyebrow">Selamat datang di</p>
        <h1 class="hero-title">Menu Hari Ini</h1>
        <p class="hero-sub">Temukan cita rasa terbaik kami — pilih, pesan, nikmati.</p>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#f9f4ee"/>
        </svg>
    </div>
</div>

<div class="container" style="max-width:1100px; padding-top:32px;">

    {{-- ── ACTIVE ORDER BANNER ──────────────────────────────────── --}}
    @if($activeOrder)
    <div class="active-order-bar fade-up mb-4">
        <div class="aob-left">
            <span class="aob-dot
                @if($activeOrder->isProcessing()) processing
                @elseif($activeOrder->isReady()) ready
                @else default @endif"></span>
            <div>
                <p class="aob-label">Pesanan Aktif</p>
                <p class="aob-num">#{{ $activeOrder->order_number }}</p>
            </div>
        </div>
        <div class="aob-right">
            <span class="status-chip
                @if($activeOrder->isPending()) chip-pending
                @elseif($activeOrder->isConfirmed()) chip-confirmed
                @elseif($activeOrder->isProcessing()) chip-cooking
                @elseif($activeOrder->isReady()) chip-ready
                @endif">
                {{ strtoupper($activeOrder->status) }}
            </span>
            <a href="{{ route('customer.order-status', ['table' => $table->number, 'order' => $activeOrder->order_number]) }}"
               class="btn-track">
                Lacak <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    @endif

    {{-- ── SEARCH ───────────────────────────────────────────────── --}}
    <div class="search-wrap fade-up mb-5">
        <i class="fas fa-magnifying-glass search-icon"></i>
        <input type="text" id="menu-search" class="search-input" placeholder="Cari menu…">
    </div>

    {{-- ── CATEGORIES ───────────────────────────────────────────── --}}
    <div id="menu-container">
        @foreach($categories as $category)
        @if($category->menus->count() > 0)
        <div class="category-section mb-5" data-category="{{ $category->name }}">
            <div class="cat-header mb-4">
                <h2 class="cat-title">{{ $category->name }}</h2>
                <div class="cat-line"></div>
            </div>

            <div class="row g-4">
                @foreach($category->menus as $menu)
                <div class="col-md-4 col-sm-6 menu-item fade-up"
                     data-name="{{ strtolower($menu->name) }}"
                     data-description="{{ strtolower($menu->description) }}">
                    <div class="menu-card">
                        {{-- Image --}}
                        <div class="menu-img-wrap">
                            @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="menu-img">
                            @else
                            <div class="menu-img-placeholder">
                                <i class="fas fa-utensils"></i>
                            </div>
                            @endif
                            <div class="menu-price-chip">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                        </div>

                        {{-- Body --}}
                        <div class="menu-body">
                            <h5 class="menu-name">{{ $menu->name }}</h5>
                            <p class="menu-desc">{{ $menu->description }}</p>

                            {{-- Order Controls --}}
                            <form class="add-to-cart-form">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                <input type="text" name="notes" class="form-control form-control-sm mb-3"
                                       placeholder="✏ Catatan (opsional)">
                                <div class="order-row">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn quantity-minus">−</button>
                                        <input type="number" name="quantity" value="1" min="1"
                                               class="qty-input quantity-input">
                                        <button type="button" class="qty-btn quantity-plus">+</button>
                                    </div>
                                    <button type="submit" class="btn-add">
                                        <i class="fas fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @endforeach
    </div>

    {{-- No Results --}}
    <div id="no-results" class="no-results d-none">
        <i class="fas fa-magnifying-glass"></i>
        <p>Tidak ada menu yang cocok.</p>
    </div>

</div>

{{-- ── CHECKOUT MODAL ────────────────────────────────────────────── --}}
<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content checkout-modal">
            <div class="modal-header checkout-modal-header">
                <div>
                    <h5 class="modal-title">Konfirmasi Pesanan</h5>
                    <p class="modal-subtitle">Lengkapi detail di bawah untuk melanjutkan</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="checkoutForm">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-600">Nama Pemesan <span class="text-soft">(opsional)</span></label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name"
                               placeholder="Masukkan nama Anda…">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-600">Catatan Pesanan <span class="text-soft">(opsional)</span></label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                                  placeholder="Contoh: Kurangi gula, pisahkan saus…"></textarea>
                    </div>
                    <div class="checkout-info-note">
                        <i class="fas fa-circle-info"></i>
                        <span>Pembayaran dilakukan secara <strong>cash di kasir</strong> setelah pesanan selesai.</span>
                    </div>
                </div>
                <div class="modal-footer checkout-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-paper-plane me-1"></i> Buat Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<style>
/* ── HERO ────────────────────────────────────────────────────────── */
.menu-hero {
    background: var(--espresso);
    position: relative;
    padding: 48px 0 0;
    overflow: hidden;
}

.menu-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 80% at 80% 50%, rgba(200,130,42,.18), transparent),
                radial-gradient(ellipse 40% 60% at 10% 80%, rgba(232,169,74,.1), transparent);
}

.hero-inner { position: relative; z-index: 1; padding-bottom: 40px; }

.hero-eyebrow {
    font-size: .8rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 500;
    margin-bottom: 10px;
}

.hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.2rem, 5vw, 3.2rem);
    color: var(--cream);
    line-height: 1.15;
    margin-bottom: 12px;
}

.hero-sub {
    color: rgba(253,246,236,.6);
    font-size: .95rem;
}

.hero-wave {
    line-height: 0;
}

.hero-wave svg { width: 100%; height: 48px; display: block; }

/* ── ACTIVE ORDER BAR ────────────────────────────────────────────── */
.active-order-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: #fff;
    border: 1.5px solid var(--latte);
    border-radius: var(--radius-md);
    padding: 16px 20px;
    box-shadow: var(--shadow-sm);
}

.aob-left { display: flex; align-items: center; gap: 14px; }
.aob-right { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }

.aob-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
    background: var(--text-soft);
    position: relative;
}
.aob-dot.processing { background: #f59e0b; animation: pulse 1.4s infinite; }
.aob-dot.ready      { background: #22c55e; animation: pulse 1.4s infinite; }
@keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 currentColor; }
    50%     { box-shadow: 0 0 0 5px transparent; }
}

.aob-label { font-size: .72rem; color: var(--text-soft); text-transform: uppercase; letter-spacing: .08em; margin: 0; }
.aob-num   { font-family: 'Playfair Display', serif; font-size: 1rem; margin: 0; font-weight: 700; }

.status-chip {
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .06em;
    padding: 4px 10px;
    border-radius: 50px;
}
.chip-pending   { background: #f1f1f1; color: #666; }
.chip-confirmed { background: #dbeafe; color: #1e40af; }
.chip-cooking   { background: #fef3c7; color: #92400e; }
.chip-ready     { background: #dcfce7; color: #166534; }

.btn-track {
    font-size: .82rem;
    font-weight: 600;
    color: var(--caramel);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: gap var(--transition);
}
.btn-track:hover { color: var(--espresso); gap: 8px; }

/* ── SEARCH ─────────────────────────────────────────────────────── */
.search-wrap {
    position: relative;
}
.search-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-soft);
    font-size: .9rem;
}
.search-input {
    width: 100%;
    padding: 14px 18px 14px 46px;
    background: #fff;
    border: 1.5px solid var(--latte);
    border-radius: 50px;
    font-family: 'DM Sans', sans-serif;
    font-size: .95rem;
    color: var(--text-main);
    box-shadow: var(--shadow-sm);
    transition: border-color var(--transition), box-shadow var(--transition);
    outline: none;
}
.search-input:focus {
    border-color: var(--caramel);
    box-shadow: 0 0 0 4px rgba(200,130,42,.12);
}

/* ── CATEGORY HEADER ─────────────────────────────────────────────── */
.cat-header { display: flex; align-items: center; gap: 16px; }
.cat-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    white-space: nowrap;
    color: var(--espresso);
}
.cat-line {
    flex: 1;
    height: 1.5px;
    background: linear-gradient(90deg, var(--latte), transparent);
    border-radius: 2px;
}

/* ── MENU CARD ───────────────────────────────────────────────────── */
.menu-card {
    background: #fff;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform var(--transition), box-shadow var(--transition);
}
.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}

.menu-img-wrap { position: relative; }

.menu-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}

.menu-img-placeholder {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, var(--latte), var(--mist));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: var(--caramel);
    opacity: .5;
}

.menu-price-chip {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: var(--espresso);
    color: var(--gold);
    font-size: .78rem;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 50px;
    letter-spacing: .02em;
    box-shadow: 0 2px 10px rgba(0,0,0,.25);
}

.menu-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.menu-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 6px;
    color: var(--espresso);
}

.menu-desc {
    font-size: .83rem;
    color: var(--text-soft);
    line-height: 1.55;
    flex: 1;
    margin-bottom: 16px;
}

/* ── ORDER CONTROLS ──────────────────────────────────────────────── */
.order-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-control {
    display: flex;
    align-items: center;
    border: 1.5px solid var(--latte);
    border-radius: var(--radius-sm);
    overflow: hidden;
}

.qty-btn {
    width: 32px;
    height: 34px;
    border: none;
    background: var(--mist);
    color: var(--espresso);
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    line-height: 1;
    transition: background var(--transition);
}
.qty-btn:hover { background: var(--latte); }

.qty-input {
    width: 40px;
    height: 34px;
    border: none;
    border-left: 1.5px solid var(--latte);
    border-right: 1.5px solid var(--latte);
    text-align: center;
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    font-weight: 600;
    color: var(--espresso);
    -moz-appearance: textfield;
    outline: none;
}
.qty-input::-webkit-inner-spin-button,
.qty-input::-webkit-outer-spin-button { -webkit-appearance: none; }

.btn-add {
    flex: 1;
    height: 34px;
    background: linear-gradient(135deg, var(--caramel), var(--gold));
    border: none;
    border-radius: var(--radius-sm);
    color: var(--espresso);
    font-size: .82rem;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: transform var(--transition), box-shadow var(--transition);
}
.btn-add:hover {
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(200,130,42,.3);
}
.btn-add:active { transform: scale(.97); }

/* ── NO RESULTS ──────────────────────────────────────────────────── */
.no-results {
    text-align: center;
    padding: 60px 0;
}
.no-results i {
    font-size: 2.8rem;
    color: var(--latte);
    margin-bottom: 16px;
    display: block;
}
.no-results p {
    color: var(--text-soft);
    font-size: .95rem;
}

/* ── CART ITEMS ──────────────────────────────────────────────────── */
.cart-item {
    padding: 16px 0;
    border-bottom: 1px solid var(--latte);
}
.cart-item:last-of-type { border-bottom: none; }
.cart-item-name { font-weight: 600; font-size: .9rem; margin-bottom: 3px; }
.cart-item-note { font-size: .76rem; color: var(--text-soft); }
.cart-item-price { font-size: .82rem; color: var(--caramel); font-weight: 500; }
.cart-item-total { font-weight: 700; font-size: .95rem; }

.cart-total-row {
    padding: 16px 0 0;
    border-top: 2px solid var(--espresso);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
}
.cart-total-label { font-weight: 600; }
.cart-total-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--caramel);
}

.btn-remove-item {
    width: 28px; height: 28px;
    border: none;
    background: #fef2f2;
    border-radius: 8px;
    color: #ef4444;
    cursor: pointer;
    font-size: .75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background var(--transition);
    flex-shrink: 0;
}
.btn-remove-item:hover { background: #fee2e2; }

.cart-empty {
    text-align: center;
    padding: 48px 20px;
    color: var(--text-soft);
}
.cart-empty i { font-size: 2.5rem; color: var(--latte); display: block; margin-bottom: 12px; }

/* ── CHECKOUT MODAL ──────────────────────────────────────────────── */
.checkout-modal {
    border: none;
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.checkout-modal-header {
    background: var(--espresso);
    padding: 24px 28px;
    border: none;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.checkout-modal-header .modal-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--cream);
    font-weight: 500;
    margin: 0 0 3px;
}

.modal-subtitle {
    font-size: .78rem;
    color: rgba(253,246,236,.5);
    margin: 0;
}

.checkout-info-note {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    background: var(--mist);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    font-size: .83rem;
    color: var(--text-soft);
}
.checkout-info-note i { color: var(--caramel); margin-top: 2px; flex-shrink: 0; }

.checkout-modal-footer {
    border: none;
    padding: 16px 28px 24px;
    gap: 10px;
}

/* ── ALERT TOAST ─────────────────────────────────────────────────── */
.paaz-toast {
    position: fixed;
    top: 80px;
    right: 24px;
    z-index: 9999;
    background: var(--espresso);
    color: var(--cream);
    padding: 12px 20px;
    border-radius: var(--radius-md);
    font-size: .88rem;
    font-weight: 500;
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideInRight .3s ease, fadeOut .3s ease 2.7s forwards;
    max-width: 300px;
}
.paaz-toast.success i { color: #4ade80; }
.paaz-toast.error   i { color: #f87171; }

@keyframes slideInRight {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes fadeOut {
    from { opacity: 1; }
    to   { opacity: 0; pointer-events: none; }
}

/* ── STAGGERED FADE-UP ───────────────────────────────────────────── */
.menu-item:nth-child(1) { animation-delay: .05s; }
.menu-item:nth-child(2) { animation-delay: .12s; }
.menu-item:nth-child(3) { animation-delay: .19s; }
.menu-item:nth-child(4) { animation-delay: .26s; }
.menu-item:nth-child(5) { animation-delay: .33s; }
.menu-item:nth-child(6) { animation-delay: .40s; }

.fw-600 { font-weight: 600; }
</style>

<script>
const tableNumber = '{{ $table->number }}';

/* ── QTY CONTROLS ─────────────────────────────────────────────────── */
document.querySelectorAll('.quantity-minus').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentNode.querySelector('.quantity-input');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    });
});

document.querySelectorAll('.quantity-plus').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentNode.querySelector('.quantity-input');
        input.value = parseInt(input.value) + 1;
    });
});

/* ── ADD TO CART ──────────────────────────────────────────────────── */
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = this.querySelector('.btn-add');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;

        try {
            const response = await fetch(`/table/${tableNumber}/cart/add`, {
                method: 'POST',
                body: new FormData(this),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const result = await response.json();
            if (result.success) {
                updateCartBadge(result.cart_count);
                showToast('Ditambahkan ke keranjang ✓', 'success');
                loadCartContent();
            }
        } catch {
            showToast('Terjadi kesalahan', 'error');
        } finally {
            btn.innerHTML = '<i class="fas fa-plus"></i> Tambah';
            btn.disabled = false;
        }
    });
});

/* ── CART BADGE ───────────────────────────────────────────────────── */
function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    badge.textContent = count;
    badge.style.transform = 'scale(1.4)';
    setTimeout(() => badge.style.transform = '', 200);
}

/* ── LOAD CART ────────────────────────────────────────────────────── */
async function loadCartContent() {
    try {
        const response = await fetch(`/table/${tableNumber}/cart`);
        const result = await response.json();
        document.getElementById('cart-content').innerHTML = generateCartHTML(result.cart, result.total);
    } catch (err) {
        console.error(err);
    }
}

function generateCartHTML(cart, total) {
    if (!cart || Object.keys(cart).length === 0) {
        return `<div class="cart-empty">
            <i class="fas fa-basket-shopping"></i>
            <p>Keranjang masih kosong</p>
            <small>Pilih menu favoritmu!</small>
        </div>`;
    }

    let html = '<div>';
    Object.entries(cart).forEach(([key, item]) => {
        html += `
        <div class="cart-item d-flex gap-3 align-items-start">
            <div class="flex-grow-1">
                <p class="cart-item-name">${item.name}</p>
                ${item.notes ? `<p class="cart-item-note">${item.notes}</p>` : ''}
                <p class="cart-item-price">Rp ${fmt(item.price)} × ${item.quantity}</p>
            </div>
            <div class="d-flex flex-column align-items-end gap-1">
                <span class="cart-item-total">Rp ${fmt(item.price * item.quantity)}</span>
                <button class="btn-remove-item remove-item" data-key="${key}" aria-label="Hapus">
                    <i class="fas fa-trash-can"></i>
                </button>
            </div>
        </div>`;
    });
    html += `</div>
    <div class="cart-total-row">
        <span class="cart-total-label">Total</span>
        <span class="cart-total-amount">Rp ${fmt(total)}</span>
    </div>
    <button class="btn btn-primary w-100 mt-4" data-bs-toggle="modal" data-bs-target="#checkoutModal">
        <i class="fas fa-paper-plane me-2"></i>Checkout
    </button>`;
    return html;
}

function fmt(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/* ── REMOVE ITEM ──────────────────────────────────────────────────── */
document.addEventListener('click', async function(e) {
    const btn = e.target.closest('.remove-item');
    if (!btn) return;
    try {
        const response = await fetch(`/table/${tableNumber}/cart/remove`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ item_key: btn.dataset.key })
        });
        const result = await response.json();
        if (result.success) {
            loadCartContent();
            showToast('Item dihapus dari keranjang', 'success');
        }
    } catch {
        showToast('Terjadi kesalahan', 'error');
    }
});

/* ── TOAST ────────────────────────────────────────────────────────── */
function showToast(msg, type = 'success') {
    const icon = type === 'success' ? 'circle-check' : 'circle-exclamation';
    const toast = document.createElement('div');
    toast.className = `paaz-toast ${type}`;
    toast.innerHTML = `<i class="fas fa-${icon}"></i> ${msg}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3200);
}

/* ── SEARCH ───────────────────────────────────────────────────────── */
document.getElementById('menu-search').addEventListener('input', function() {
    const term = this.value.toLowerCase().trim();
    let anyVisible = false;

    document.querySelectorAll('.menu-item').forEach(item => {
        const matches = item.dataset.name.includes(term) || item.dataset.description.includes(term);
        item.style.display = matches ? '' : 'none';
        if (matches) anyVisible = true;
    });

    document.querySelectorAll('.category-section').forEach(sec => {
        const vis = [...sec.querySelectorAll('.menu-item')].some(i => i.style.display !== 'none');
        sec.style.display = vis ? '' : 'none';
    });

    document.getElementById('no-results').classList.toggle('d-none', anyVisible || !term);
});

/* ── CHECKOUT ─────────────────────────────────────────────────────── */
document.getElementById('checkoutForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses…';

    try {
        const response = await fetch(`/table/${tableNumber}/checkout`, {
            method: 'POST',
            body: new FormData(this),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const result = await response.json();

        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('checkoutModal'))?.hide();
            bootstrap.Offcanvas.getInstance(document.getElementById('cartOffcanvas'))?.hide();
            window.location.href = `/table/${tableNumber}/order/${result.order_number}/status`;
        } else {
            showToast(result.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Buat Pesanan';
        }
    } catch {
        showToast('Gagal memproses pesanan', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Buat Pesanan';
    }
});

/* ── INIT ─────────────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', loadCartContent);
</script>
@endsection