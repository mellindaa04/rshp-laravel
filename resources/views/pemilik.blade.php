@extends('layouts.main')

@section('content')
<h2 class="text-primary fw-bold mb-3">Daftar Pemilik Hewan</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID Pemilik</th>
      <th>Nama Pemilik</th>
      <th>No. WA</th>
      <th>Alamat</th>
      <th>Username</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $p)
      <tr>
        <td>{{ $p->id_pemilik }}</td>
        <td>{{ $p->nama_pemilik }}</td>
        <td>{{ $p->no_wa }}</td>
        <td>{{ $p->alamat }}</td>
        <td>{{ $p->user->username ?? '-' }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection