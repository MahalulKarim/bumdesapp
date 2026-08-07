<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; line-height: 1.4; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .mb-0 { margin-bottom: 0px; }
        .mt-5 { margin-top: 30px; }
        hr { border: 0; border-top: 1px solid #000; margin-top: 5px; margin-bottom: 20px; }
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #333; padding: 6px 10px; vertical-align: middle; }
        .bg-dark { background-color: #222222; color: #ffffff; }
        .bg-light { background-color: #f8f9fa; fw-bold; }
        .table-title { font-size: 11px; background-color: #eaeaea; font-weight: bold; }
        
        /* Signature Layout */
        .signature-container { width: 100%; margin-top: 40px; border: none; }
        .signature-container td { border: none; padding: 0; text-align: center; width: 50%; }
        .space-ttd { height: 70px; }
    </style>
</head>
{{-- onload="window.print()" --}}
<body onload="window.print()">

    <h3 class="text-center mb-0" style="margin-bottom: -15px;">LAPORAN LABA RUGI {{ $globalProfile->instansi_name }}</h3>
    <h3 class="text-center mb-0" style="margin-bottom: -15px;">DESA KAMBANGAN KECAMATAN BRUNO</h3>
    <h3 class="text-center mb-0" style="margin-bottom: px;">KABUPATEN PUREOREJO</h3>
  
    <h4 class="text-center text-muted mb-4" style="margin-top: 0; font-weight: normal; color: #555;">
       Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->locale('id')->isoFormat('D MMMM Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->locale('id')->isoFormat('D MMMM Y') }}  
    </h4>
    <hr>

    @php 
        $totalPendapatanUsaha = 0;
        $totalIncomeOther = 0;
        $totalHppProduk = 0;
        $totalExpenseOther = 0;
        $totalHutangPihakKetiga = 0;
    @endphp

    <table>
        <thead>
            <tr class="">
                <th colspan="2" style="text-align: left;">URAIAN</th>
                <th class="text-end" style="width: 25%;">JUMLAH (Rp)</th>
                <th class="text-end" style="width: 25%;">SUBTOTAL (Rp)</th>
            </tr>
        </thead>
        <tbody>
            
            <tr class="table-title">
                <td style="width: 5%;">I</td>
                <td colspan="3">PENDAPATAN USAHA</td>
            </tr>
            @php $noProdIn = 1; @endphp
            @forelse($produkLabaRugi as $namaProduk => $data)
                @php $totalPendapatanUsaha += $data['masuk']; @endphp
                <tr>
                    <td class="text-center" style="color: #666;">{{ $noProdIn++ }}</td>
                    <td style="padding-left: 20px;">Penjualan {{ $namaProduk }}</td>
                    <td class="text-end">Rp {{ number_format($data['masuk'], 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @empty
                <tr>
                    <td></td>
                    <td style="padding-left: 20px; color: #777;">Tidak ada penjualan produk</td>
                    <td class="text-end">Rp 0</td>
                    <td></td>
                </tr>
            @endforelse

            @foreach($detailIncomeOther as $namaInc => $amountInc)
                @php $totalIncomeOther += $amountInc; @endphp
                <tr>
                    <td class="text-center">-</td>
                    <td style="padding-left: 20px;">{{ $namaInc }}</td>
                    <td class="text-end">Rp {{ number_format($amountInc, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endforeach

            @php $grandPendapatan = $totalPendapatanUsaha + $totalIncomeOther; @endphp
            <tr class="bg-light fw-bold">
                <td colspan="2" class="text-end">TOTAL PENDAPATAN USAHA</td>
                <td></td>
                <td class="text-end">Rp {{ number_format($grandPendapatan, 0, ',', '.') }}</td>
            </tr>

            <tr class="table-title">
                <td>II</td>
                <td colspan="3">HARGA POKOK PENJUALAN (HPP)</td>
            </tr>
            @php $noProdOut = 1; @endphp
            @forelse($produkLabaRugi as $namaProduk => $data)
                @if($data['keluar'] > 0)
                    @php $totalHppProduk += $data['keluar']; @endphp
                    <tr>
                        <td class="text-center">{{ $noProdOut++ }}</td>
                        <td style="padding-left: 20px;">HPP Pembelian {{ $namaProduk }}</td>
                        <td class="text-end">Rp {{ number_format($data['keluar'], 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td></td>
                    <td style="padding-left: 20px; color: #777;">Tidak ada pengeluaran modal HPP</td>
                    <td class="text-end">Rp 0</td>
                    <td></td>
                </tr>
            @endforelse

            <tr class="bg-light fw-bold">
                <td colspan="2" class="text-end">TOTAL HARGA POKOK PENJUALAN (HPP)</td>
                <td></td>
                <td class="text-end">Rp {{ number_format($totalHppProduk, 0, ',', '.') }}</td>
            </tr>

            <tr class="table-title">
                <td>III</td>
                <td colspan="3">BIAYA OPERASIONAL / BIAYA LAIN</td>
            </tr>
            @php $noExp = 1; @endphp
            @foreach($detailExpenseOther as $namaExp => $amountExp)
                @php $totalExpenseOther += $amountExp; @endphp
                <tr>
                    <td class="text-center">{{ $noExp++ }}</td>
                    <td style="padding-left: 20px;">{{ $namaExp }}</td>
                    <td class="text-end">Rp {{ number_format($amountExp, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endforeach

            @foreach($detailHutangPihakKetiga as $kreditur => $amountHutang)
                @php $totalHutangPihakKetiga += $amountHutang; @endphp
                <tr>
                    <td class="text-center">-</td>
                    <td style="padding-left: 20px;">Angsuran Hutang: {{ $kreditur }}</td>
                    <td class="text-end">Rp {{ number_format($amountHutang, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endforeach

            @php $grandBiayaOperasional = $totalExpenseOther + $totalHutangPihakKetiga; @endphp
            <tr class="bg-light fw-bold">
                <td colspan="2" class="text-end">TOTAL BIAYA OPERASIONAL / LAINNYA</td>
                <td></td>
                <td class="text-end">Rp {{ number_format($grandBiayaOperasional, 0, ',', '.') }}</td>
            </tr>

            @php 
                $labaRugiBersih = $grandPendapatan - $totalHppProduk - $grandBiayaOperasional; 
            @endphp
            <tr class="bg-dark fw-bold">
                <td colspan="2" class="text-center" style="color: #fff;">TOTAL LABA / RUGI BERSIH (I - II - III)</td>
                <td></td>
                <td class="text-end" style="color: #fff;">Rp {{ number_format($labaRugiBersih, 0, ',', '.') }}</td>
            </tr>

        </tbody>
    </table>

    <table class="signature-container">
        <tr>
            <td></td>
            <td>Kambangan, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</td>
        </tr>
        <tr>
            <td class="fw-bold">DIREKTUR,</td>
            <td class="fw-bold">BENDAHARA,</td>
        </tr>
        <tr>
            <td class="fw-bold">{{ $globalProfile->instansi_name }}</td>
            <td class="fw-bold">{{ $globalProfile->instansi_name }}</td>
        </tr>
        <tr>
            <td class="space-ttd"></td>
            <td class="space-ttd"></td>
        </tr>
        <tr>
            <td class="fw-bold" style="text-decoration: underline;">__________________</td>
            <td class="fw-bold" style="text-decoration: underline;">__________________</td>
        </tr>
    </table>
  <!-- SCRIPT AUTO PRINT & AUTO CLOSE -->
    <script>
        window.print();

        // Ketika dialog print selesai (di-klik Print atau Cancel), tab otomatis menutup diri
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>