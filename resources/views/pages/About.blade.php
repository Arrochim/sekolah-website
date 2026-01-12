@extends('layouts.app')

@section('title', 'About Us | Darel Azhar')

@section('content')

<section class="hero">
    <h1>About Us</h1>
</section>

<section class="about-wrapper">

    {{-- MENU ABOUT --}}
    <div class="about-menu">
        <a href="#profil">Profil Pesantren</a>
        <a href="#pimpinan">Profil Pimpinan</a>
        <a href="#struktur">Struktur Harian</a>
        <a href="#guru">Tenaga Pendidik</a>
        <a href="#unit">Unit Lembaga</a>
        <a href="#kontak">Kontak</a>
    </div>

    {{-- PROFIL PESANTREN --}}
    <section id="profil" class="about-section">
        <h2>Profil Pesantren</h2>
        <p>
            Pondok Pesantren Modern Darel Azhar merupakan lembaga pendidikan
            Islam yang mengintegrasikan ilmu agama dan ilmu umum untuk
            membentuk generasi muslim berakhlak mulia dan berdaya saing global.
        </p>
    </section>

    {{-- PIMPINAN --}}
    <section id="pimpinan" class="about-section two-column">
        <div>
            <h2>Profil Pimpinan</h2>
            <p>
                Pondok Pesantren Darel Azhar dipimpin oleh pimpinan yang
                berpengalaman di bidang pendidikan dan dakwah.
            </p>
        </div>
        <img src="{{ asset('images/pimpinan.jpg') }}" alt="Pimpinan">
    </section>

    {{-- STRUKTUR --}}
    <section id="struktur" class="about-section">
        <h2>Struktur Harian</h2>
        <p>Struktur organisasi harian pesantren.</p>
    </section>

    {{-- TENAGA PENDIDIK --}}
    <section id="guru" class="about-section">
        <h2>Tenaga Pendidik</h2>
        <p>Guru dan ustadz profesional dan berkompeten.</p>
    </section>

    {{-- UNIT --}}
    <section id="unit" class="about-section">
        <h2>Unit Lembaga</h2>
        <p>Berbagai unit pendidikan dan kegiatan pesantren.</p>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="about-section">
        <h2>Kontak</h2>
        <p>Email: ppmdarelazhar@gmail.com</p>
        <p>Telp: 0812-6677-8899</p>
    </section>

</section>

@endsection
