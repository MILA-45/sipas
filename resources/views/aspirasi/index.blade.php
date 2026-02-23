@extends('layouts.app')

@section('content')

<table border="2" cellspacing="2" cellpadding="10">
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal</th>
            @if(auth()->user()->role == 'admin')
            <th>Nama Siswa</th>
            @endif
            <th>Judul</th>
            @if(auth()->user()->role == 'admin')
            <th>Kategori</th>
            @endif
            <th>Keterangan</th>
            <th>Status</th>
</tr>
</thead>

<tbody>
    @forelse ($aspirasi as $aspirasi)
    <tr>
        <td>{{ $loop->iteration}}</td>
        <td>{{ $aspirasi->created_at->translatedFormat('d F Y')}}</td>

        @if(auth()->user()->role == 'admin')
        <td>
            {{ $aspirasi->user->name ?? '-' }}
            [{{ $aspirasi->user->nis ?? '-' }}]
</td>
@endif

<td>
    <a href="{{ route('aspirasi.show', $aspirasi->id)}}">
        {{ $aspirasi->title}}
</a>
</td>

@if(auth()->user()->role == 'admin')
<td>{{ $aspirasi->kategori->ket_kategori ?? '-'}}</td>
@endif

<td>{{ $aspirasi->description }}</td>

<td>
@if(auth()->user()->role == 'admin')
<form method="POST" action="{{ route('aspirasi.updateStatus', $aspirasi->id)}}">
    @csrf 
    @method('PUT')
    <select name="status" onchange="this.form.submit()">
        <option value="diajukan" {{ $aspirasi->status === 'diajukan' ? 'selected' : '' }}>diajukan</option>
        <option value="diproses" {{ $aspirasi->status === 'diproses' ? 'selected' : '' }}>diproses</option>
        <option value="selesai" {{ $aspirasi->status === 'selesai' ? 'selected' : '' }}>selesai</option>
</select>
</form>
@else
{{ ucfirst($aspirasi->status ) }}
@endif
</td>
</tr>
@empty
<tr>
    <td colspan="6" align="center"> Belum ada aspirasi</td>
</tr>
@endforelse

</tbody>
</table>
@endsection