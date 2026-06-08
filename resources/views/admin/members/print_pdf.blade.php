<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Cetak Kartu - {{ $member->member_code }}</title>
    <style>
     @media print {
    /* Hapus background pada body agar putih bersih */
    body { 
        background: white !important; 
        padding: 0; 
    }
    
    .no-print { display: none; }
    
    .card { 
        box-shadow: none; 
        border: 1px solid #000; 
        /* Penting: Pastikan browser mencetak warna background */
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact; 
    }
}

         body {  display: inline-block;font-family: 'Poppins', sans-serif; background: hsl(0, 0%, 100%); padding: 40px; }
        
        .card {
            width: 350px; height: 200px;
            
            /* GABUNGKAN KEDUANYA DI SINI */
            /* Pola garis (stripes) harus ditulis lebih dulu (di atas), baru gradiennya */
            background: 
                linear-gradient(45deg, rgba(255,255,255,.07) 25%, transparent 25%, transparent 50%, rgba(255,255,255,.07) 50%, rgba(255,255,255,.07) 75%, transparent 75%, transparent),
                linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
            
            background-size: 40px 40px, auto; /* 40px untuk pola garis, auto untuk gradien */
            
            color: white; 
            border-radius: 15px; 
            padding: 25px;
            position: relative; 
            border: 1px solid #d1d1d1;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            box-sizing: border-box;
            display: flex; 
            flex-direction: column; 
            justify-content: space-between;
        }

        .instansi { font-size: 11px; text-transform: uppercase; letter-spacing: 2px; opacity: 0.8; font-weight: 600; }
        .name { font-size: 20px; font-weight: 700; margin: 8px 0; border-bottom: 2px solid rgba(255,255,255,0.3); padding-bottom: 5px;color: #f1c40f; }
        .code { font-size: 13px; font-weight: 400; color: #f1c40f; background: rgba(0,0,0,0.2); display: inline-block; padding: 2px 10px; border-radius: 4px; }
        .points-box { align-self: flex-end; text-align: right; }
        .points-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; }
        .points-value { font-size: 18px; font-weight: 700; color: #f1c40f; }

        @media print {
            body { background: hsl(189, 58%, 20%); ; padding: 0; }
            .no-print { display: none; }
            .card { box-shadow: none; border: 1px solid #000; } /* Border tetap muncul di kertas */
        }
    </style>
</head>
<body>

    <div class="card">
        <div>
            <div class="instansi">{{ $globalProfile->instansi_name ?? 'NAMA INSTANSI' }}</div>
            <div class="name">{{ $member->name }}</div>
            <div class="code">{{ $member->member_code }}</div>
        </div>
        {{-- <div class="points-box">
            <div class="points-label">Total Poin</div>
            <div class="points-value">{{ $member->points }}</div>
        </div> --}}
    </div>

    <div style="margin-top: 30px; text-align: center;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 25px; cursor: pointer; background: #2c3e50; color: white; border: none; border-radius: 5px; font-family: 'Poppins', sans-serif; font-weight: 600;">
            🖨️ Cetak Kartu Sekarang
        </button>
    </div>

</body>
</html>