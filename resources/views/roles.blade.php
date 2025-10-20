@extends('layouts.main')

@section('content')
<h2 class="text-primary fw-bold mb-3">Daftar Role Pengguna</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID Role</th>
      <th>Nama Role</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $r)
      <tr>
        <td>{{ $r->id_role }}</td>
        <td>{{ $r->nama_role }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection