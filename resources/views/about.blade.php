@extends('layouts.app')

@section('title', 'About Us - Company Profile')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>Tentang Kami</h2>
        <p class="lead">Kami adalah perusahaan teknologi yang berfokus pada solusi digital inovatif.</p>
        <p>Visi kami adalah menjadi mitra terdepan dalam transformasi digital bagi organisasi dan bisnis di seluruh Indonesia.</p>
    </div>
    <div class="col-md-6">
        <img src="https://picsum.photos/600/400?random=20" class="img-fluid rounded shadow" alt="About Us">
    </div>
</div>

<div class="mt-5">
    <h3>Tim Kami</h3>
    <div class="row text-center mt-4">
        <div class="col-md-4">
            <div class="card border-0">
                <img src="https://picsum.photos/200/200?random=21" class="rounded-circle mx-auto" width="150" alt="CEO">
                <div class="card-body">
                    <h5>Andi Wijaya</h5>
                    <p class="text-muted">Chief Executive Officer</p>
                </div>
            </div>
        </div>
        </div>
</div>
@endsection