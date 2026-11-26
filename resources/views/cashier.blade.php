<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Zona IT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #172033;
            --muted: #7a8499;
            --brand: #6457e8;
            --brand-dark: #4d40cf;
            --surface: #ffffff;
            --page: #f4f6fb;
            --line: #edf0f5;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font-family: "DM Sans", sans-serif;
        }

        .app-shell { min-height: 100vh; }
        .topbar {
            height: 76px;
            background: rgba(255, 255, 255, .92);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }
        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: white;
            background: linear-gradient(135deg, #7568f2, #5145c8);
            box-shadow: 0 8px 18px rgba(100, 87, 232, .22);
            font-family: "Manrope", sans-serif;
            font-weight: 800;
        }
        .brand-name { font-family: "Manrope", sans-serif; font-weight: 800; letter-spacing: -.4px; }
        .nav-link-custom {
            color: #687187;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 10px;
        }
        .nav-link-custom:hover { background: #f2f1ff; color: var(--brand); }

        .workspace { max-width: 1440px; padding: 28px 24px 48px; }
        .panel {
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--surface);
            box-shadow: 0 10px 35px rgba(31, 42, 68, .055);
        }
        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 22px 12px;
        }
        .panel-title {
            margin: 0;
            font-family: "Manrope", sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .product-form { padding: 8px 22px 22px; }
        .form-label { color: #596177; font-size: 13px; font-weight: 700; margin-bottom: 7px; }
        .form-control {
            min-height: 44px;
            border: 1px solid #e4e8f0;
            border-radius: 10px;
            background: #fbfcfe;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #aaa3f5;
            box-shadow: 0 0 0 .22rem rgba(100, 87, 232, .11);
            background: white;
        }
        .btn-brand {
            min-height: 44px;
            border: 0;
            border-radius: 10px;
            background: var(--brand);
            color: white;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(100, 87, 232, .18);
        }
        .btn-brand:hover { background: var(--brand-dark); color: white; }

        .cart-panel { margin-top: 16px; }
        .cart-list { max-height: 260px; overflow-y: auto; padding: 4px 22px 12px; }
        .cart-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
        }
        .cart-item:last-child { border-bottom: 0; }
        .cart-name { font-size: 14px; font-weight: 700; }
        .cart-meta { color: var(--muted); font-size: 12px; }
        .cart-subtotal { align-self: center; font-size: 14px; font-weight: 800; }
        .cart-footer { border-top: 1px solid var(--line); padding: 16px 22px 22px; }
        .cart-total { display: flex; justify-content: space-between; align-items: end; margin-bottom: 14px; }
        .cart-total span { color: var(--muted); font-size: 13px; }
        .cart-total strong { font-family: "Manrope", sans-serif; font-size: 22px; }

        .catalog-toolbar { padding: 8px 22px 16px; }
        .search-wrap { position: relative; max-width: 320px; }
        .search-wrap input { padding-left: 42px; }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #929aac;
        }
        .product-table-wrap { padding: 0 22px 16px; }
        .product-table { margin: 0; }
        .product-table th {
            border: 0;
            background: #f8f9fc;
            color: #9299aa;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            padding: 12px 14px;
        }
        .product-table th:first-child { border-radius: 10px 0 0 10px; }
        .product-table th:last-child { border-radius: 0 10px 10px 0; }
        .product-table td {
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            padding: 14px;
            font-size: 14px;
        }
        .product-table tbody tr:last-child td { border-bottom: 0; }
        .product-table tbody tr { transition: background .15s ease; }
        .product-table tbody tr:hover { background: #fbfbff; }
        .product-name { font-weight: 700; }
        .stock-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #55735e;
            background: #edf8f0;
            border-radius: 999px;
            padding: 5px 9px;
            font-size: 12px;
            font-weight: 700;
        }
        .stock-pill.low { color: #956827; background: #fff6df; }
        .stock-pill.empty { color: #8a8f9d; background: #f1f2f5; }
        .buy-btn {
            width: 76px;
            height: 36px;
            border: 1px solid #ddd9fb;
            border-radius: 9px;
            background: #f7f6ff;
            color: var(--brand);
            font-size: 13px;
            font-weight: 800;
        }
        .buy-btn:hover { border-color: var(--brand); background: var(--brand); color: white; }

        .alert { border: 0; border-radius: 12px; margin: 18px 24px 0; }
        .empty-state { color: var(--muted); padding: 30px 0; text-align: center; }

        @media (max-width: 991px) {
            .workspace { padding: 18px 12px 36px; }
            .cart-panel { margin-bottom: 16px; }
            .topbar { height: auto; padding: 12px 0; }
        }
        @media (max-width: 576px) {
            .nav-link-custom span { display: none; }
            .product-table-wrap { overflow-x: auto; }
            .product-table { min-width: 620px; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <div class="container-fluid px-4 h-100 d-flex align-items-center justify-content-between">
                <a href="/" class="d-flex align-items-center gap-3 text-decoration-none text-dark">
                    <div class="brand-mark">Z</div>
                    <div>
                        <div class="brand-name">Zona IT</div>
                        <div class="text-secondary small">Point of Sale</div>
                    </div>
                </a>
                <a href="{{ route('transaction.history') }}" class="nav-link-custom">
                    <span>Riwayat transaksi</span>
                </a>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <main class="workspace container-fluid">
            <div class="row g-3">
                <aside class="col-lg-4">
                    <section class="panel">
                        <div class="panel-head">
                            <h1 class="panel-title">Tambah Produk</h1>
                        </div>
                        <form action="{{ route('product.store') }}" method="POST" class="product-form">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="name">Nama produk</label>
                                <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Mouse Wireless" required>
                            </div>
                            <div class="row g-2">
                                <div class="col-sm-7">
                                    <label class="form-label" for="price">Harga</label>
                                    <input id="price" type="number" name="price" class="form-control" value="{{ old('price') }}" placeholder="0" min="0" required>
                                </div>
                                <div class="col-sm-5">
                                    <label class="form-label" for="stock">Stok</label>
                                    <input id="stock" type="number" name="stock" class="form-control" value="{{ old('stock') }}" placeholder="0" min="0" required>
                                </div>
                            </div>
                            @if($errors->any())
                                <div class="text-danger small mt-2">
                                    {{ $errors->first() }}
                                </div>
                            @endif
                            <button type="submit" class="btn btn-brand w-100 mt-3">Simpan Produk</button>
                        </form>
                    </section>

                    @php $total = 0; $cartCount = 0; @endphp
                    @if(session('cart'))
                        @foreach(session('cart') as $details)
                            @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; $cartCount += $details['quantity']; @endphp
                        @endforeach
                    @endif
                    <section class="panel cart-panel">
                        <div class="panel-head">
                            <h2 class="panel-title">Keranjang</h2>
                            <span class="badge rounded-pill text-bg-light">{{ $cartCount }} item</span>
                        </div>
                        <div class="cart-list">
                            @if(session('cart'))
                                @foreach(session('cart') as $details)
                                    @php $subtotal = $details['price'] * $details['quantity']; @endphp
                                    <div class="cart-item">
                                        <div>
                                            <div class="cart-name">{{ $details['name'] }}</div>
                                            <div class="cart-meta">{{ $details['quantity'] }} x Rp {{ number_format($details['price'], 0, ',', '.') }}</div>
                                        </div>
                                        <div class="cart-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                                    </div>
                                @endforeach
                            @else
                                <div class="empty-state">Keranjang masih kosong</div>
                            @endif
                        </div>
                        <div class="cart-footer">
                            <div class="cart-total">
                                <span>Total pembayaran</span>
                                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                            </div>
                            @if(session('cart'))
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-brand w-100">Checkout Sekarang</button>
                                </form>
                            @else
                                <button type="button" class="btn btn-brand w-100" disabled>Checkout Sekarang</button>
                            @endif
                        </div>
                    </section>
                </aside>

                <section class="col-lg-8">
                    <div class="panel">
                        <div class="panel-head">
                            <div>
                                <h2 class="panel-title">Katalog Produk</h2>
                                <div class="text-secondary small mt-1">{{ $products->count() }} produk tersedia</div>
                            </div>
                        </div>
                        <div class="catalog-toolbar">
                            <div class="search-wrap">
                                <span class="search-icon">&#9906;</span>
                                <input id="productSearch" type="search" class="form-control" placeholder="Cari produk...">
                            </div>
                        </div>
                        <div class="product-table-wrap">
                            <table class="table product-table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="productRows">
                                    @forelse($products as $product)
                                        <tr data-name="{{ strtolower($product->name) }}">
                                            <td>
                                                <div class="product-name">{{ $product->name }}</div>
                                            </td>
                                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                            <td>
                                                @if($product->stock > 10)
                                                    <span class="stock-pill">{{ $product->stock }} tersedia</span>
                                                @elseif($product->stock > 0)
                                                    <span class="stock-pill low">{{ $product->stock }} tersisa</span>
                                                @else
                                                    <span class="stock-pill empty">Habis</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($product->stock > 0)
                                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="buy-btn">+ Tambah</button>
                                                    </form>
                                                @else
                                                    <button type="button" class="buy-btn" disabled>Habis</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-state">Belum ada produk.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script>
        const productSearch = document.getElementById('productSearch');
        productSearch?.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            document.querySelectorAll('#productRows tr[data-name]').forEach(function (row) {
                row.style.display = row.dataset.name.includes(keyword) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
