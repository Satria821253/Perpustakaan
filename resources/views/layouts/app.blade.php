<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <link href="{{ asset('assets/css/Home.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-content">
            <ul class="sidebar-menu">
                <div class="garis-horizontal-sidebar"></div>
                <div class="daftarmenu">DAFTAR MENU</div>
                <li><a href="{{ route('Beranda') }}"><i class="fa-solid fa-shop"></i> Beranda</a></li>
                <li><a href="{{ route('kategori.index') }}"><i class="fa-solid fa-layer-group"></i>Category</a></li>
                <li><a href="{{ route('penerbit.index') }}"><i class="fa-solid fa-user-secret"></i></i>Penerbit</a></li>
                <li><a href="{{ route('buku.index') }}"><i class="fa-solid fa-book"></i>Book</a></li>
                <li><a href="#"><i class="fa-solid fa-right-to-bracket"></i> Masuk</a></li>
                <li><a href="#"><i class="fa-solid fa-user-plus"></i> Daftar</a></li>
                    <div>
                        <img src="{{ asset('assets/images/sasuke2.png') }}" alt="Foto" class="img-sidebar">
                    </div>
            </ul>
        </div>
    </div>
    <div class="navbar">
        <div class="logo-container">
            <div class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="logo">Perpustakaan Digital</div>
        </div>

        <div class="nav-right">
            <div class="search-menu-container">
                <button class="search-menu-btn" id="searchMenuBtn">
                    <i class="fas fa-search"></i>
                </button>
                <button class="search-menu" id="searchMenu">
                    <input type="text" class="search-menu-input" placeholder="Search...">
                </button>
            </div>
        </div>
    </div>
</div>
<div class="overlay" id="overlay"></div>

    <script src="{{ asset('assets/js/waktu.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            iniJam();
        });  
    </script>

@yield('content')
<script src="{{ asset('assets/js/Home.js') }}"></script>
</body>
</html>
