@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('aspirasi.store')}}" enctype="multipart/form-data">
    @csrf 
    <table cellpadding="5">

    <p>
        Nama    : <b>{{ Auth::user()->name }}</b><br>
        NIS     : <B>{{ Auth::user()->nis }}</b>
</p>
<tr>
    <td>Judul</td>
    <td><input type="text" name="title" required></td>
</tr>
<tr>
    <td>Deskripsi</td>
    <td><input type="text" name="description" required></td>
</tr>

<tr>
    <td>Kategori</td>
    <td>
        <select name="kategori_id" required>
            <option value="">--Pilih Kategori--</option>
            @foreach ($kategori as $k)
            <option value="{{ $k->id}}">
                {{ $k->ket_kategori }}
</option>
@endforeach
</select>
</td>
</tr>
<tr> 
    <td>Foto (Opsional)</td>
    <td><input type="file" name="photo"></td>
</tr>

<tr>
    <td><button type="submit">Kirim</button></td>
</tr>
</table>
</form>
@endsection