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
    <h3>Edit Penerbit</h3>
    <form action="{{ route('penerbit.update', $penerbit->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Nama Penerbit</label>
            <input type="text" name="nama_penerbit" id="" value="{{ $penerbit->nama_penerbit }}">
        </div>
        <button type="submit" class="tombol">Update</button>
    </form>
 <div class="footer">@copyright; 2025 Sazany</div>
    </div>
</body>
<div class="atur">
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
        <span class="timer" id="priode">AM</span>
    </div>
</div>
</div>
<audio id="bgMusic" loop muted>
  <source src="{{ asset('assets/audio/contoh.mp3') }}" type="audio/mpeg">
</audio>
<script src="{{ asset('assets/js/iklan.js') }}"></script>
@endsection

