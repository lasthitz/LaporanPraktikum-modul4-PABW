@extends('layouts.main')

@section('title', 'Ringkasan Pemesanan')

@section('content')
<div class="d-flex justify-content-center align-items-center mt-5">
  <div class="card shadow-lg p-4" style="max-width: 650px; width:100%;">
    <h3 class="text-center mb-4 fw-bold text-success">✅ Ringkasan Pemesanan</h3>

    <ul class="list-group mb-4">
      <li class="list-group-item"><strong>Nama:</strong> {{ $data['nama'] }}</li>
      <li class="list-group-item"><strong>Email:</strong> {{ $data['email'] }}</li>
      <li class="list-group-item"><strong>Tujuan:</strong> {{ $data['tujuan'] }}</li>
      <li class="list-group-item"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($data['tanggal'])->format('d M Y') }}</li>
      <li class="list-group-item"><strong>Kelas:</strong> {{ $data['kelas'] }}</li>
      <li class="list-group-item"><strong>Jumlah:</strong> {{ $data['jumlah'] }}</li>
    </ul>

    <div class="border-top pt-3">
      <p><strong>Harga Dasar per Tiket:</strong> Rp {{ number_format($hargaDasar,0,',','.') }}</p>
      <p><strong>Biaya Tambahan:</strong> Rp {{ number_format($biaya,0,',','.') }}</p>
      <p><strong>Subtotal:</strong> Rp {{ number_format($subtotal,0,',','.') }}</p>
      <p><strong>Diskon:</strong> Rp {{ number_format($diskon,0,',','.') }}</p>
      <h4 class="fw-bold text-success mt-3">Total: Rp {{ number_format($total,0,',','.') }}</h4>
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('tiket.form') }}" class="btn btn-outline-primary fw-semibold">Buat Pesanan Baru</a>
    </div>
  </div>
</div>
@endsection
