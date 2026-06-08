@extends('admin.layouts.app')

@section('content')
@php
    $title = 'Dashboard';
@endphp

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <small class="text-secondary">Selamat Datang Kembali, <strong>{{ Auth::user()->name }}</strong> (Administrator)</small>
        </div>
        <div class="text-secondary fw-semibold">
            📅 {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }} 
            | <span id="realtime-clock" class="text-dark fw-bold">00:00:00</span> WIB
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 style-card" style="border-left: 4px solid #0d6efd !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Total Produk</span>
                            <h3 class="m-0 fw-bold text-dark">{{ number_format($totalProducts, 0, ',', '.') }}</h3>
                        </div>
                        <div class="fs-2 text-primary opacity-50">📦</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 style-card" style="border-left: 4px solid #198754 !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Item Terjual Hari Ini</span>
                            <h3 class="m-0 fw-bold text-success">
                                {{ number_format($totalItemsSoldToday, 0, ',', '.') }}
                                <span class="fs-6 text-muted">/ {{ number_format($totalItemsSoldAllTime, 0, ',', '.') }} total</span>
                            </h3>
                        </div>
                        <div class="fs-2 opacity-50">🛒</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 style-card" style="border-left: 4px solid #20c997 !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Pemasukan Hari Ini</span>
                            <h3 class="m-0 fw-bold text-success">Rp {{ number_format($totalIncomeToday, 0, ',', '.') }}</h3>
                        </div>
                        <div class="fs-2 text-info opacity-50">💰</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 style-card" style="border-left: 4px solid #ffc107 !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Stok Menipis (<=5)</span>
                            <h3 class="m-0 fw-bold text-warning">{{ number_format($lowStockProducts, 0, ',', '.') }} <span class="fs-6 text-muted">Item</span></h3>
                        </div>
                        <div class="fs-2 text-warning opacity-50">⚠️</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 style-card" style="border-left: 4px solid #dc3545 !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Kewajiban Utang Berjalan</span>
                            <h4 class="m-0 fw-bold text-danger">Rp {{ number_format($totalDebts, 0, ',', '.') }}</h4>
                        </div>
                        <div class="fs-2 text-danger opacity-50">📉</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 style-card" style="border-left: 4px solid #0dcaf0 !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Total Piutang Toko</span>
                            <h4 class="m-0 fw-bold text-info">Rp {{ number_format($totalReceivables, 0, ',', '.') }}</h4>
                        </div>
                        <div class="fs-2 text-info opacity-50">📈</div>
                    </div>
                </div>
            </div>
        </div>

      <div class="row pt-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between border-bottom-0">
                    <h6 class="m-0 fw-bold text-dark">📈 Grafik Tren Total Omset Penjualan Toko (7 Hari Terakhir)</h6>
                    <span class="badge bg-light text-primary px-3 py-2 border">Berdasarkan Nilai Nota Transaksi</span>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="position: relative; height:320px; width:100%">
                        <canvas id="incomeLineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- <div class="col-xl-7 col-lg-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between border-bottom-0">
                    <h6 class="m-0 fw-bold text-dark">📈 Grafik Tren Total Omset Penjualan Toko (7 Hari Terakhir)</h6>
                    <span class="badge bg-light text-primary px-3 py-2 border">Nota Transaksi</span>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="position: relative; height:320px; width:100%">
                        <canvas id="incomeLineChart"></canvas>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="col-xl-6 col-lg-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between border-bottom-0">
                    <h6 class="m-0 fw-bold text-dark">📊 Kontribusi Penjualan Per Kasir</h6>
                    <span class="badge bg-light text-success px-3 py-2 border">Total Omset Staf</span>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="position: relative; height:320px; width:100%">
                        <canvas id="cashierBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // === 1. LOGIKA LINE CHART (TREN OMSET) ===
        const ctxLine = document.getElementById('incomeLineChart').getContext('2d');
        const gradientLine = ctxLine.createLinearGradient(0, 0, 0, 300);
        gradientLine.addColorStop(0, 'rgba(13, 110, 253, 0.25)');
        gradientLine.addColorStop(1, 'rgba(13, 110, 253, 0.0)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Total Omset (Rp)',
                    data: {!! json_encode($chartDataSales) !!},
                    fill: true,
                    backgroundColor: gradientLine,
                    borderColor: '#0d6efd',
                    borderWidth: 3,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        grid: { color: '#f1f1f1' },
                        ticks: { callback: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); } }
                    }
                }
            }
        });

        // === 2. 🔥 BARU: LOGIKA BAR CHART (PENJUALAN PER KASIR) ===
        const ctxBar = document.getElementById('cashierBarChart').getContext('2d');
        
        // Buat gradasi warna oranye/kuning aesthetics untuk grafik batang kasir
        const gradientBar = ctxBar.createLinearGradient(0, 0, 0, 300);
        gradientBar.addColorStop(0, '#20c997'); // Hijau Toska Segar
        gradientBar.addColorStop(1, '#02aab0');

        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {!! json_encode($cashierLabels) !!}, // Nama-nama Kasir
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: {!! json_encode($cashierData) !!}, // Total Capaian Angka Penjualan
                    backgroundColor: gradientBar,
                    borderRadius: 6, // Membuat sudut batang agak melengkung (modern look)
                    borderWidth: 0,
                    barThickness: 28 // Tebal bar ideal
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Omset Input: Rp ' + context.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        grid: { color: '#f1f1f1' },
                        ticks: { callback: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); } }
                    }
                }
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        function updateClock() {
            const now = new Date();
            
            // Ambil jam, menit, dan detik
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let seconds = now.getSeconds();
            
            // Format agar selalu 2 digit (misal: 05, bukan 5)
            hours = hours < 10 ? '0' + hours : hours;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            
            // Tembak ke dalam element HTML
            const clockElement = document.getElementById('realtime-clock');
            if (clockElement) {
                clockElement.textContent = hours + ':' + minutes + ':' + seconds;
            }
        }
        
        // Jalankan fungsi pertama kali
        updateClock();
        
        // Ulangi jalankan fungsi setiap 1000 milidetik (1 detik) secara realtime
        setInterval(updateClock, 1000);
    });
</script>
<style>
    /* Styling tambahan agar card melayang lembut pas di-hover */
    .style-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .style-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
    }
</style>
@endsection