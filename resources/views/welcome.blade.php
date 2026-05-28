@extends('layouts.master')

@section('content')

<h1 class="mb-4">Home Kasir Ice Cream</h1>

<div class="row">

    <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
            <h3>Ice Cream Vanilla</h3>
            <p>Harga : Rp 10.000</p>

            <a href="/detail-produk" class="btn btn-primary">
                Detail Produk
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
            <h3>Ice Cream Chocolate</h3>
            <p>Harga : Rp 12.000</p>

            <a href="/detail-produk" class="btn btn-success">
                Detail Produk
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
            <h3>Ice Cream Strawberry</h3>
            <p>Harga : Rp 11.000</p>

            <a href="/detail-produk" class="btn btn-danger">
                Detail Produk
            </a>
        </div>
    </div>

</div>

@endsection