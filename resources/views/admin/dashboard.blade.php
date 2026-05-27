@extends('admin.layouts.app')
@section('content')
@php
    $title='Dashboard'
@endphp
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">Dashboard Admin</div>
                <div class="card-body">
                    <h5>Selamat Datang, {{ Auth::user()->name }}!</h5>
                    <p>Anda login sebagai <strong>Administrator</strong>.</p>
                    <hr>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border p-3">
                                <h6>Total Produk</h6>
                                <h3>0</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border p-3">
                                <h6>Penjualan Hari Ini</h6>
                                <h3>Rp 0</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border p-3">
                                <h6>Stok Menipis</h6>
                                <h3>0</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection