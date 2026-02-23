@extends('layouts.app')

@section('content')
<h3>Manajemen Akun</h3>

<td>
    <a href="{{ route('admin.users.create') }}">Tambah Akun</a>
</td>

<table border="2" cellpadding="10" cellspacing="2">
    <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Username</th>
        <th>NIS</th>
        <th>Kelas</th>
        <th>Role</th>
        <th>Aksi</th>
</tr>

@foreach($users as $u)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->username }}</td>
    <td>{{ $u->nis }}</td>
    <td>{{ $u->kelas }}</td>
    <td>{{ $u->role }}</td>
    <td>
        <a href="{{ route('admin.users.edit', $u->id) }}">Edit</a>
        <form action="{{ route('admin.users.destroy', $u->id) }}"
        method="POST"
        style="display:inline"
        onsubmit="return confirm('Yakin hapus akun ini?')">
        @csrf 
        @method('DELETE')
        <button type="submit">Hapus</button>
</form>
</td>
</tr>
@endforeach
</table>
@endsection