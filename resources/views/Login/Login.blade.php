@extends('layouts.app')
@section('content')
<head>
    <link href="{{ asset('assets/css/Login.css') }}" rel="stylesheet">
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
    <h1>Masuk</h1>
    <p class="description">Masuk dengan akun yang telah Anda daftarkan.</p>

    <div class="input-group">
        <label for="username">Username</label>
        <input type="text" id="username">
    </div>

    <div class="input-group">
        <label for="password">Kata sandi</label>
        <input type="text" id="password">
    </div>

    <hr>

    <div class="options">
        <label>
            <input type="checkbox"> Ingat akun aku
        </label>
        <a href="{{ route('lupa_pw') }}" class="P">Lupa kata sandi?</a>
    </div>

    <button class="login-button">Masuk</button>
</div>
<div class="img-login">
    <img src="{{ asset('assets/images/sasuke2.png') }}" alt="Foto">
</div>
</body>
<script src="{{ asset('assets/js/Home.js') }}"></script>
@endsection

