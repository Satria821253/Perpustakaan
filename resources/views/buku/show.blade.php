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
        <h3>Detail Buku</h3>
        <table>
            <tbody>
                <tr>
                    <td width="150px">Judul Buku</td>
                    <td width="2px">:</td>
                    <td>{{ $buku->judul }}</td>
                </tr>
                <tr>
                    <td>Pengarang</td>
                    <td>:</td>
                    <td>{{ $buku->pengarang }}</td>
                </tr>
                <tr>
                    <td>Penerbit</td>
                    <td>:</td>
                    <td>{{ $buku->penerbit->nama_penerbit}}</td>
                </tr>
                                <tr>
                    <td>Kategori</td>
                    <td>:</td>
                    <td>{{ $buku->kategori->nama_kategori }}</td>
            </tbody>
        </table>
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

