@extends('layouts.main')

@section('title', 'Pemesanan Tiket')

@section('content')
<div class="d-flex justify-content-center align-items-center mt-4">
  <div class="card shadow-lg p-4" style="max-width: 600px; width:100%;">
    <h3 class="text-center mb-4 fw-bold text-primary">🚌 Pemesanan Tiket</h3>

    {{-- Error Alert --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <strong>Periksa kembali inputan kamu:</strong>
        <ul class="mb-0">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('tiket.proses') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
      </div>

<div class="mb-3">
  <label class="form-label fw-semibold">Tempat Wisata</label>
  <select name="tujuan" class="form-select" required>
    <option value="" disabled selected>Pilih tempat wisata</option>
    @foreach ($tujuan as $t)
      <option value="{{ $t }}">{{ $t }}</option>
    @endforeach
  </select>
</div>


      <div class="mb-3">
        <label class="form-label fw-semibold">Tanggal Berangkat</label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Jumlah Tiket</label>
          <input type="number" name="jumlah" min="1" value="1" class="form-control" required>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Kelas</label>
          <select name="kelas" class="form-select" required>
            @foreach ($kelas as $k)
              <option value="{{ $k }}">{{ $k }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100 fw-semibold">Pesan Sekarang</button>
    </form>
  </div>
</div>
@endsection
