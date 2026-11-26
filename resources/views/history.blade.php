<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Zona IT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; background: #f4f6fb; color: #172033; font-family: "DM Sans", sans-serif; }
        .topbar { height: 76px; background: white; border-bottom: 1px solid #edf0f5; }
        .brand-mark { width: 42px; height: 42px; display:grid; place-items:center; border-radius:13px; color:white; background:linear-gradient(135deg,#7568f2,#5145c8); font-family:"Manrope",sans-serif; font-weight:800; }
        .brand-name { font-family:"Manrope",sans-serif; font-weight:800; }
        .workspace { max-width: 1200px; padding: 28px 24px 48px; }
        .panel { border:1px solid #edf0f5; border-radius:18px; background:white; box-shadow:0 10px 35px rgba(31,42,68,.055); overflow:hidden; }
        .panel-head { display:flex; justify-content:space-between; align-items:center; padding:22px; border-bottom:1px solid #edf0f5; }
        .panel-title { margin:0; font-family:"Manrope",sans-serif; font-size:18px; font-weight:800; }
        .back-btn { border:1px solid #e4e8f0; border-radius:10px; color:#687187; background:white; text-decoration:none; font-weight:700; padding:9px 13px; }
        .back-btn:hover { background:#f2f1ff; color:#6457e8; }
        .trx-row { display:grid; grid-template-columns: 100px 180px 1fr 160px 130px; align-items:center; gap:12px; padding:16px 22px; border-bottom:1px solid #edf0f5; }
        .trx-row:last-child { border-bottom:0; }
        .trx-head { background:#f8f9fc; color:#9299aa; font-size:11px; font-weight:800; letter-spacing:.5px; text-transform:uppercase; }
        .trx-id { font-weight:800; color:#6457e8; }
        .items { color:#687187; font-size:13px; }
        .trx-total { font-weight:800; text-align:right; }
        .print-btn { border:1px solid #ddd9fb; border-radius:9px; background:#f7f6ff; color:#6457e8; font-size:13px; font-weight:800; height:38px; }
        .print-btn:hover { background:#6457e8; color:white; }
        .empty-state { padding:40px 20px; text-align:center; color:#9299aa; }
        @media (max-width: 768px) {
            .workspace { padding:18px 12px; }
            .trx-head { display:none; }
            .trx-row { grid-template-columns:1fr auto; }
            .trx-date, .items { grid-column:1 / -1; }
            .trx-total { text-align:left; }
        }
        @media print {
            body * { visibility:hidden; }
            .printable-area, .printable-area * { visibility:visible; }
            .printable-area { position:absolute; left:0; top:0; width:100%; }
        }
    </style>
</head>
<body>
    <header class="topbar d-flex align-items-center">
        <div class="container-fluid px-4 d-flex align-items-center gap-3">
            <a href="/" class="brand-mark text-decoration-none">Z</a>
            <div class="brand-name">Zona IT</div>
        </div>
    </header>

    <main class="workspace container-fluid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h1 class="panel-title">Riwayat Transaksi</h1>
                    <div class="text-secondary small mt-1">{{ $transactions->count() }} transaksi tercatat</div>
                </div>
                <a href="{{ url('/') }}" class="back-btn">Kembali ke Kasir</a>
            </div>

            <div class="trx-row trx-head">
                <div>ID</div>
                <div>Tanggal</div>
                <div>Produk</div>
                <div class="text-end">Total</div>
                <div class="text-end">Aksi</div>
            </div>

            @forelse($transactions as $trx)
                <div class="trx-row">
                    <div class="trx-id">#{{ $trx->id }}</div>
                    <div class="trx-date text-secondary">{{ $trx->created_at->format('d/m/Y H:i') }}</div>
                    <div class="items">
                        {{ $trx->details->map(fn ($detail) => $detail->product->name . ' x' . $detail->quantity)->implode(', ') }}
                    </div>
                    <div class="trx-total">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                    <div class="text-end">
                        <button type="button" class="print-btn px-3" onclick="printReceipt('receipt-{{ $trx->id }}')">Cetak Struk</button>
                    </div>
                </div>

                <div id="receipt-{{ $trx->id }}" class="d-none printable-area p-4">
                    <h4 class="text-center">ZONA IT</h4>
                    <p class="text-center mb-1">Struk Pembelian #{{ $trx->id }}</p>
                    <p class="text-center text-muted small">{{ $trx->created_at->format('d/m/Y H:i') }}</p>
                    <hr>
                    @foreach($trx->details as $detail)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $detail->product->name }} x{{ $detail->quantity }}</span>
                            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-center mt-4 small">Terima kasih atas kunjungan Anda</p>
                </div>
            @empty
                <div class="empty-state">Belum ada transaksi.</div>
            @endforelse
        </div>
    </main>

    <script>
        function printReceipt(elementId) {
            const content = document.getElementById(elementId).innerHTML;
            const receiptWindow = window.open('', '', 'height=600,width=400');
            receiptWindow.document.write('<html><head><title>Struk Zona IT</title>');
            receiptWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
            receiptWindow.document.write('</head><body>');
            receiptWindow.document.write(content);
            receiptWindow.document.write('</body></html>');
            receiptWindow.document.close();
            receiptWindow.focus();
            setTimeout(function () {
                receiptWindow.print();
                receiptWindow.close();
            }, 500);
        }
    </script>
</body>
</html>
