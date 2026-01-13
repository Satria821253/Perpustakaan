@extends('layouts.app')
@section('content')
<head>
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<div class="vidio">
     <video autoplay muted loop src="{{ asset('assets/video/sasuke.mp4') }}"></video>
</div>
<body>
    <div class="container">
        <h1>Manajemen Data Buku</h1>
        <div class="nav">
            <ul>
                <li><a href="/kategori">Kategori</a></li>
                <li><a href="/penerbit">Penerbit</a></li>
                <li><a href="/buku">Buku</a></li>
            </ul>
        </div>
        <h3>Kategori</h3>
        <a href="{{ route('kategori.create') }}" class="tombol">Tambah</a>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allKategori as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->nama_kategori }}</td>
                    <td>
                        <form action="{{ route('kategori.destroy', $r->id) }}"
                            method="POST">
                            <a href="{{ route('kategori.show', $r->id) }}" class="tombol">Detail</a>
                            <a href="{{ route('kategori.edit', $r->id) }}" class="tombol">Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
 <div class="footer">@copyright; 2025 Sazany</div>
    </div>
</body>

<div class="atur" onload="iniJam()">
<div class="datetime">
    <div class="date">
        <span id="dayname">Day</span>
        <span id="month">Month</span>
        <span id="daynum">00</span>
        <span id="year">Year</span>
    </div>
    <div class="time">
        <span class="timer" id="hour">00</span>:
        <span class="timer" id="minutes">00</span>:
        <span class="timer" id="seconds">00</span>
        <span class="timer" id="priod">AM</span>
    </div>
</div>
</div>
<audio id="bgMusic" loop muted>
  <source src="{{ asset('assets/audio/contoh.mp3') }}" type="audio/mpeg">
</audio>
<script src="{{ asset('assets/js/iklan.js') }}"></script>

@endsection
