@extends('layouts.main')

@section('title', 'Daftar Mahasiswa')

@section('content')

  <x-alert type="success" message="Data mahasiswa berhasil dimuat!" />

  <table>
    <thead>
      <tr>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Umur</th>
        <th>Mata Kuliah</th>
      </tr>
    </thead>
    <tbody>
      @foreach($students as $student)
        @include('partials.student-card', ['student' => $student])
      @endforeach
    </tbody>
  </table>

@endsection
