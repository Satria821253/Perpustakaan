@extends('layouts.app')
@section('content')
 <head>
    <link href="{{ asset('assets/css/Register.css') }}" rel="stylesheet">
</head>

<body>
    <div class="btn">
        <a href="{{ route('login') }}">
            <button class="edit">
                LOGIN
            </button>
        </a>
    </div>
    <div class="btnR">
        <a href="{{ route('Registrasi') }}">
            <button class="regis">
                REGISTER
            </button>
        </a>
    </div>

<div class="login-container">
    <h1>Daftar</h1>
    <p class="description">Masuk dengan pendaftaran yang valid.</p>

    <div class="input-group">
        <label for="username">Username</label>
        <input type="text" id="username">
    </div>

    <div class="input-group">
        <label for="nama_lengkap">Nama lengkap</label>
        <input type="text" id="nama_lengkap">
    </div>

    <div class="input-group">
        <label for="alamat_email">Alamat email</label>
        <input type="text" id="alamat_email">
    </div>

    <div class="input-group">
        <label for="nomor_wa">Nomor whatsapp</label>
        <input type="text" id="nomor_wa">
    </div>

    <div class="input-group">
        <label for="password">Kata sandi</label>
        <input type="text" id="password">
    </div>

    <div class="input-group">
        <label for="konfirmasi">Konfirmasi kata sandi</label>
        <input type="text" id="konfirmasi">
    </div>

    <hr>

    <div class="options">
        <label>
        <input type="checkbox">Saya setuju dengan
        <a href="#" style="color: red;">Syarat dan Ketentuan</a>
        dan
        <a href="#" style="color: red;" class="u">Kebijakan Privasi</a>
        </label>
    </div>

    <button class="login-button">Daftar</button>
</div>
<div class="img-login">
    <img src="{{ asset('assets/images/sasuke2.png') }}" alt="Foto">
</div>
</body>
@endsection
