@extends('layouts.app')

@section('content')
<h3>Tambah Akun</h3>

<form method="POST" action="{{ route('admin.users.store') }}">
    @csrf

    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="text" name="name" placeholder="Nama"><br><br>
    <input type="text" name="nis" placeholder="NIS"><br><br>
    <input type="text" name="kelas" placeholder="Kelas"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <input type="password" name="password_confirmation" placeholder="Ulangi Password"><br><br>

    <button type="submit">Simpan</button>
</form>
@endsection
