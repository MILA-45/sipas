<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPAS App</title>
</head>
<body>
    <h1>SIPAS</h1>
    <h2>Sistem Informasi Pengaduan Aspirasi Sekolah</h2>
    <hr>
    <nav style="display: flex; align-items: center; gap: 10px;">
        <a href="{{route('aspirasi.index')}}">Home</a>
        @if(auth()->user()->role=='user')
        <a href="{{route('aspirasi.create')}}">Buat Aspirasi</a>
        @endif
        @if(auth()->user()->role=='admin')
        <a href="{{route('admin.users.index')}}">Manajemen Akun</a>
        @endif
        <p style="margin:0;">Hai, {{auth()->user()->name}}</p>
        <form method="POST" action="{{route ('logout')}}">
            @csrf 
            <button type="submit">Logout</button>

</form>
</nav>
<hr>
@if (session('success'))
<p style="color: green;">
    {{session('success')}}
</p>
@endif
@yield('content')
</body>
</html>