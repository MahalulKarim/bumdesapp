<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Barcode - MKDev</title>
    <style>
        /* SETTING UKURAN KERTAS THERMAL / LABEL */
        @page {
            size: auto;
            margin: 0mm; /* Menghilangkan header/footer bawaan browser seperti tanggal/url */
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 10px;
            background-color: #ffffff;
            -webkit-print-color-adjust: exact;
        }

        /* GRID PEMBUNGKUS LABEL BARCODE */
        .barcode-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* Default: 3 Baris Label per Lembar. Sesuaikan jika kertasmu isi 1 atau 2 */
            gap: 15px;
        }

        /* KOTAK STICKER LABEL PER PRODUK */
        .barcode-card {
            border: 1px dashed #000000;
            padding: 8px;
            text-align: center;
            page-break-inside: avoid;
            background-color: #fff;
            border-radius: 4px;
        }

        .product-name {
            font-size: 11px;
            font-weight: bold;
            color: #000;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: uppercase;
        }

        .barcode-image {
            margin: 5px auto;
            display: block;
            max-width: 100%;
            height: 45px; /* Tinggi batang barcode */
        }

        .sku-text {
            font-size: 10px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 2px 0;
        }

        .price-text {
            font-size: 12px;
            font-weight: 800;
            margin-top: 3px;
            border-top: 1px solid #ddd;
            padding-top: 2px;
        }

        /* PERINTAH OTOMATIS BUKA DIALOG PRINT BROWSER */
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
            .barcode-card {
                border: 1px solid #000; /* Pertegas garis saat dicetak */
            }
        }

        /* TOMBOL KONTROL ATAS */
        .top-bar {
            background: #212529;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 5px;
        }
        .btn-print {
            background: #198754;
            color: white;
            border: none;
            padding: 6px 15px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="top-bar no-print">
        <div style="font-size: 14px;">
            <strong>🖨️ Antrean Cetak Berhasil Dibuat:</strong> Tercatat <span style="color: #ffc107; font-weight: bold;">{{ count($printQueue) }} lembar</span> label siap cetak.
        </div>
        <button class="btn-print" onclick="window.print()">🔥 Mulai Cetak Sekarang</button>
    </div>

    <div class="barcode-container">
        @foreach($printQueue as $item)
            <div class="barcode-card">
                <div class="product-name">{{ $item['name'] }}</div>
                
                <img class="barcode-image" 
                     src="https://bwipjs-api.metafloor.com/?bcid=code128&text={{ urlencode($item['sku']) }}&includetext=false&scale=2" 
                     alt="Barcode {{ $item['sku'] }}">
                
                <div class="sku-text">*{{ $item['sku'] }}*</div>
                
                <div class="price-text">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
            </div>
        @endforeach
    </div>

    <script>
        window.onload = function() {
            // Beri sedikit delay 500ms agar gambar barcode dari API selesai di-load sempurna oleh browser
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>