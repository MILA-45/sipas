@extends('layouts.app')

@section('content')
<article>
    <header>
        <h2>{{ $aspirasi->title }}</h2>
        <p>Status:<strong>{{$aspirasi->status}}</strong></p>
</header>

<ssection>
    <p>Deskripsi:{{$aspirasi->description}}</p>
</section>
@if ($aspirasi->photo)
<h3> Foto Pendukung : </h3>
<img 
src="{{ asset('storage/' .$aspirasi->photo)}}"
alt="Foto Aspirasi"
style="max-width: 420px; height: auto; border: 1px solid #ccc; padding: 4px;">
@endif

<section>
    <h3>Balasan</h3>
    @if ($aspirasi->responses->isEmpty())
    <p>Belum ada balasan.</p>
    @else
    <table>
        @foreach ($aspirasi->responses as $responses)
        <tr>
            <td><strong>{{$responses->user->name}}</strong>
            <td>:</td>
            <td>{{$responses->message}}</td>
</tr>
@endforeach
</table>
@endif
</section>
@if($aspirasi->status !=='selesai')
@if(auth()->user()->role== 'admin' || auth()->id()==$aspirasi->user_id)

<section>
<h3>Kirim Balasan</h3>

<form method="post" action="{{route('responses.store', $aspirasi)}}">
    @csrf 
    <table>
        <tr>
            <td><label for="message">Pesan:</label></td>
</tr>
<tr>
    <td><textarea id="message" name="message" required></textarea></td>
</tr>
<tr>
    <td colspan="2" align="right">
        <button type="submit">Kirim Balasan</button>
</td>
</tr>
</table>
</form>
</section>
@endif 
@else 
<hr>
<p style="color: red;"><strong>Aspirasi ini telah ditutup. Anda tidak dapat mengirim balasan.</strong></p>
@endif
</article>
@endsection

