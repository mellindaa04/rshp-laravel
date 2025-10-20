@extends('layouts.main')

@section('content')
<h2 class="text-primary fw-bold mb-3">Daftar Ras Hewan</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID Ras</th>
      <th>Nama Ras</th>
      <th>Jenis Hewan</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $r)
      <tr>
        <td>{{ $r->id_ras }}</td>
        <td>{{ $r->nama_ras }}</td>
        <td>{{ $r->jenis->nama_jenis ?? '-' }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection