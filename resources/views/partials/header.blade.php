<header class="header">
    <div class="container">
        <div class="logo">
    <img src="{{ asset('images/DA.png') }}" alt="Logo Sekolah">
    <h2></h2>
</div>

<!--shallwab hasdnsad jdbsadba j -->
       <nav>
    <ul class="nav-menu">
        <li><a href="{{ route('home') }}">Beranda</a></li>


    <li class="dropdown">
    <a href="#">
        About Us <i class="fas fa-chevron-down"></i>
    </a>
    <ul class="dropdown-menu">
        <li><a href="{{ route('about.profil') }}">Profil Pesantren</a></li>
        <li><a href="{{ route('about.pimpinan') }}">Profil Pimpinan</a></li>
        <li><a href="{{ route('about.struktur') }}">Struktur Harian</a></li>
        <li><a href="{{ route('about.unit') }}">Program & Kurikulum</a></li>
  
    </ul>
</li>




        <li><a href="{{ route('galeri') }}">Galeri</a></li>

        <li><a href="/berita">Berita & Artikel</a></li>
       
        <li class="dropdown dropdown-right">

    <a href="#">
        PPDB <i class="fas fa-chevron-down"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('ppdb.pendaftaran') }}">
                Pendaftaran Siswa Baru
            </a>
        </li>
        <li>
            <a href="{{ route('ppdb.biaya') }}">
                Informasi Biaya
            </a>
        </li>
    </ul>
</li>

    </ul>
</nav>

    </div>
</header>
<script src="{{ asset('js/dropdown.js') }}"></script>