<!-- resources/views/layouts/customer.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafe Paaz — @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --espresso:   #1a1209;
            --roast:      #2d1f0e;
            --caramel:    #c8822a;
            --gold:       #e8a94a;
            --cream:      #fdf6ec;
            --latte:      #f5e6cc;
            --mist:       #f9f4ee;
            --text-main:  #1a1209;
            --text-soft:  #7a6551;
            --radius-sm:  8px;
            --radius-md:  16px;
            --radius-lg:  24px;
            --shadow-sm:  0 2px 12px rgba(26,18,9,.08);
            --shadow-md:  0 8px 32px rgba(26,18,9,.12);
            --shadow-lg:  0 20px 60px rgba(26,18,9,.18);
            --transition: .25s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--mist);
            color: var(--text-main);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NAVBAR ───────────────────────────────────────────── */
        .navbar-paaz {
            background: var(--espresso);
            padding: 0;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 4px 24px rgba(26,18,9,.3);
        }

        .navbar-paaz .container {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand-paaz {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--caramel), var(--gold));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--espresso);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.35rem;
            color: var(--cream);
            letter-spacing: .02em;
        }

        .brand-name span {
            color: var(--gold);
        }

        .table-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50px;
            padding: 6px 14px;
            color: var(--latte);
            font-size: .82rem;
            font-weight: 500;
            letter-spacing: .03em;
        }

        .table-pill i {
            color: var(--gold);
            font-size: .75rem;
        }

        /* ── MAIN ─────────────────────────────────────────────── */
        main {
            padding-bottom: 100px;
        }

        /* ── FLOATING CART ────────────────────────────────────── */
        .cart-floating {
            position: fixed;
            bottom: 28px;
            right: 24px;
            z-index: 1050;
        }

        .btn-cart {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--caramel), var(--gold));
            border: none;
            color: var(--espresso);
            font-size: 1.2rem;
            box-shadow: 0 8px 24px rgba(200,130,42,.45);
            position: relative;
            transition: transform var(--transition), box-shadow var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cart:hover {
            transform: scale(1.08) translateY(-2px);
            box-shadow: 0 12px 32px rgba(200,130,42,.55);
        }

        .btn-cart:active {
            transform: scale(.96);
        }

        #cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 22px;
            height: 22px;
            background: var(--espresso);
            color: var(--gold);
            border-radius: 50%;
            font-size: .7rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--mist);
            line-height: 1;
        }

        /* ── OFFCANVAS CART ───────────────────────────────────── */
        #cartOffcanvas {
            width: 380px;
            background: var(--cream);
            border-left: none;
            box-shadow: var(--shadow-lg);
        }

        .offcanvas-header {
            background: var(--espresso);
            padding: 20px 24px;
        }

        .offcanvas-header .offcanvas-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: var(--cream);
            font-weight: 500;
        }

        .offcanvas-header .btn-close {
            filter: invert(1) opacity(.7);
        }

        .offcanvas-body {
            padding: 0;
            overflow-y: auto;
        }

        /* ── UTILITIES ────────────────────────────────────────── */
        .text-caramel { color: var(--caramel) !important; }
        .text-soft    { color: var(--text-soft) !important; }
        .bg-cream     { background: var(--cream) !important; }

        /* ── BOOTSTRAP OVERRIDE ───────────────────────────────── */
        .btn-primary {
            background: linear-gradient(135deg, var(--caramel), var(--gold));
            border: none;
            color: var(--espresso);
            font-weight: 600;
            border-radius: var(--radius-sm);
            transition: transform var(--transition), box-shadow var(--transition);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--gold), var(--caramel));
            color: var(--espresso);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(200,130,42,.3);
        }

        .btn-outline-secondary {
            border-color: var(--latte);
            color: var(--text-soft);
            border-radius: var(--radius-sm);
        }

        .btn-outline-secondary:hover {
            background: var(--latte);
            border-color: var(--latte);
            color: var(--text-main);
        }

        .form-control, .form-control-sm {
            background: #fff;
            border: 1.5px solid var(--latte);
            border-radius: var(--radius-sm);
            color: var(--text-main);
            transition: border-color var(--transition), box-shadow var(--transition);
        }

        .form-control:focus, .form-control-sm:focus {
            border-color: var(--caramel);
            box-shadow: 0 0 0 3px rgba(200,130,42,.15);
            outline: none;
        }

        .alert-info {
            background: #e8f4fd;
            border: 1px solid #b8ddf5;
            border-radius: var(--radius-md);
            color: #1a4a6e;
        }

        .alert-warning {
            background: #fff8e6;
            border: 1px solid #ffd97a;
            border-radius: var(--radius-md);
            color: #7a5200;
        }

        .alert-success {
            background: #e8f8ef;
            border: 1px solid #90ddb0;
            border-radius: var(--radius-md);
            color: #1a5c36;
        }

        .badge {
            border-radius: 6px;
            font-weight: 600;
            letter-spacing: .03em;
        }

        /* ── PAGE ENTRY ANIMATION ─────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up {
            animation: fadeUp .45s ease both;
        }
    </style>
</head>
<body>
    <nav class="navbar-paaz">
        <div class="container">
            <a class="navbar-brand-paaz" href="#">
                <div class="brand-icon">
                    <i class="fas fa-mug-hot"></i>
                </div>
                <span class="brand-name">Kafe <span>Paaz</span></span>
            </a>
            <div class="table-pill">
                <i class="fas fa-table-cells-large"></i>
                Meja &nbsp;<strong id="current-table">@yield('table_number')</strong>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Floating Cart Button -->
    <div class="cart-floating">
        <button class="btn-cart" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-label="Keranjang pesanan">
            <i class="fas fa-basket-shopping"></i>
            <span id="cart-badge">0</span>
        </button>
    </div>

    <!-- Cart Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title"><i class="fas fa-basket-shopping me-2" style="color:var(--gold)"></i>Keranjang Pesanan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <div id="cart-content" style="padding: 20px;"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @yield('scripts')
</body>
</html>