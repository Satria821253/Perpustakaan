@extends('layouts.app')
@section('content')
<head>
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<div class="vidio">
     <video autoplay muted loop src="{{ asset('assets/video/sasuke.mp4') }}"></video>
</div>
<body>
    <div class="containerc">
        <h1>Manajemen Data Buku</h1>
        <div class="nav">
            <ul>
                <li><a href="/kategori">Kategori</a></li>
                <li><a href="/penerbit">Penerbit</a></li>
                <li><a href="/buku">Buku</a></li>
            </ul>
        </div>
    <h3>Edit Buku</h3>
    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')
                <div class="form-group">
            <label for="">Judul Buku:</label>
            <input type="text" name="judul" id="" value="{{ $buku->judul }}">
        </div>
          <div class="form-group">
            <label for="">Pengarang:</label>
            <input type="text" name="pengarang" id="" value="{{ $buku->pengarang }}">
        </div>
          <div class="form-group">
            <label for="">Tahun Terbit:</label>
            <input type="text" name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}">
        </div>
        <div class="form-group">
            <label for="">Penerbit:</label>
            <select name="penerbit_id" id="">
                @foreach ($penerbit as $p)
                    <option value="{{ $p->id }}"{{ ($p->id == $buku->penerbit_id) ? 'selected':''}}>{{ $p->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="">Kategori:</label>
            <select name="kategori_id" id="">
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}"{{ ($k->id == $buku->kategori_id) ? 'selected':''}}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="tombol">Update</button>
    </form>
 <div class="footer">@copyright; 2025 Sazany</div>
    </div>
</body>
<audio id="bgMusic" loop muted>
  <source src="{{ asset('assets/audio/contoh.mp3') }}" type="audio/mpeg">
</audio>
<script src="{{ asset('assets/js/iklan.js') }}"></script>
@endsection

