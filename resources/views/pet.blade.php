@extends('layouts.main')

@section('content')
<h2 class="text-primary fw-bold mb-3">Daftar Hewan Peliharaan</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID Pet</th>
      <th>Nama Hewan</th>
      <th>Pemilik</th>
      <th>Ras</th>
      <th>Tanggal Lahir</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $p)
      <tr>
        <td>{{ $p->id_pet }}</td>
        <td>{{ $p->nama_pet }}</td>
        <td>{{ $p->pemilik->nama_pemilik ?? '-' }}</td>
        <td>{{ $p->ras->nama_ras ?? '-' }}</td>
        <td>{{ $p->tgl_lahir }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection