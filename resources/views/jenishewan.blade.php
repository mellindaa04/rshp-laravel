@extends('layouts.main')

@section('content')
<h2 class="text-primary fw-bold mb-3">Daftar Jenis Hewan</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nama Jenis</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $jenis)
      <tr>
        <td>{{ $jenis->id_jenis }}</td>
        <td>{{ $jenis->nama_jenis }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection