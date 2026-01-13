@extends('layouts.app')
@section('content')
<head>
    <link href="{{ asset('assets/css/iklan.css') }}" rel="stylesheet">
</head>
    <div class="vidio">
        <video autoplay muted loop src="{{ asset('assets/video/sasuke.mp4') }}"></video>
    </div>
    <div class="vidio-tambahan">
        <video autoplay muted loop src="{{ asset('assets/video/sasuke.mp4') }}"></video>
    </div>
<body>
<div class="slider">
    <div class="slides">
        <input type="radio" name="radio-btn" id="radio1">
        <input type="radio" name="radio-btn" id="radio2">
        <input type="radio" name="radio-btn" id="radio3">

        <div class="slide frist">
            <img src="{{ asset('assets/images/iklan1.jpg') }}"alt="">
        </div>
        <div class="slide">
            <img src="{{ asset('assets/images/iklan2.jpg') }}"alt="">
        </div>
        <div class="slide">
            <img src="{{ asset('assets/images/iklan3.jpg') }}"alt="">
        </div>

        <div class="navigation-auto">
            <div class="auto-btn1"></div>
            <div class="auto-btn2"></div>
            <div class="auto-btn3"></div>
        </div>
    </div>

    <div class="navigation-manual">
        <label for="radio1" class="manual-btn"></label>
        <label for="radio2" class="manual-btn"></label>
        <label for="radio3" class="manual-btn"></label>
    </div>
</div>
</body>>
<audio id="bgMusic" loop muted>
  <source src="{{ asset('assets/audio/contoh.mp3') }}" type="audio/mpeg">
</audio>
<script src="{{ asset('assets/js/iklan.js') }}"></script>
@endsection
