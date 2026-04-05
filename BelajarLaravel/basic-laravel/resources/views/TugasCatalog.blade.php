@extends("layouts.Tugas")
@section('content')
    <div class="container">
        <h2 style="margin-top: 30px;">Daftar Produk Terbaru</h2>
        
        <div class="product-grid">
            
            <div class="card">
                <h3>iPhone 15</h3>
                <p class="price">Rp 15.000.000</p>
                <p>Status: Tersedia</p>
            </div>

            <div class="card">
                <h3>Samsung S24</h3>
                <p class="price">Rp 14.500.000</p>
                <p>Status: Tersedia</p>
            </div>

            <div class="card">
                <h3>Xiaomi 14</h3>
                <p class="price">Rp 10.000.000</p>
                <p>Status: Habis</p>
            </div>

        </div>
    </div>
@endsection