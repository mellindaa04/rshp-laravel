@extends('layouts.main')

@section('content')
<h2 class="text-primary fw-bold mb-3">Daftar User</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID User</th>
      <th>Username</th>
      <th>Nama Lengkap</th>
      <th>Role</th>
      <th>Dibuat Pada</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $u)
      <tr>
        <td>{{ $u->id_user }}</td>
        <td>{{ $u->username }}</td>
        <td>{{ $u->nama_lengkap }}</td>
        <td>{{ $u->role->nama_role ?? '-' }}</td>
        <td>{{ $u->created_at }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection