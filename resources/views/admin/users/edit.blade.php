@extends('layouts.app')

@section('content')
<h3>Edit Akun</h3>

<form method="POST" action="{{ route('admin.users.update', $user->id)}}">
    @csrf 
    @method('PUT')

    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="text" name="name" value="{{ $user->name }}"><br><br>
    <input type="text" name="nis" value="{{ $user->nis }}"><br><br>
    <input type="text" name="kelas" value="{{ $user->kelas }}"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <input type="password" name="password_confirmation" placeholder="Ulangi Password"><br><br>

    <button type="submit">Update</button>
</form>
@endsection
