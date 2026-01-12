@extends('layouts.app')

@section('content')

   @include('partials.hero', ['title' => ''])


    {{-- VISI MISI --}}
    <section class="visi-section">
    <div class="visi-container">

        <!-- TEXT -->
        <div class="visi-text">
    <div class="visi-box">
        <h2>Visi</h2>
            <h2>Visi</h2>
            <p>
                Terwujudnya Cendekiawan Muslim yang berakhlaq mulia,
                sehat jasmani rohani, menguasai IMTAQ dan IPTEK,
                serta kompetitif hingga tingkat internasional.
            </p>
</div>
<div class="visi-text">
    <div class="visi-box">
            <h2>Misi</h2>
            <ul>
                <li>Mewujudkan cendekiawan muslim yang bertaqwa dan berakhlak mulia</li>
                <li>Menguasai ilmu pengetahuan dan teknologi</li>
                <li>Membentuk karakter muslim yang kaffah</li>
                <li>Mempersiapkan alumni berdaya saing global</li>
            </ul>
        </div>

        <!-- IMAGE -->
        <div class="visi-image">
            <img src="{{ asset('images/misi.png') }}" alt="Visi Misi Darel Azhar">
        </div>
        
        <!-- program -->

    <section class="program-unggulan">
    <div class="container">
        <h2>Program Unggulan</h2>
        <p class="subtitle">Pondok Pesantren Modern Darel Azhar</p>

        <div class="program-grid">
            <div class="program-card blue">
                <img src="{{ asset('images/program/Program Unggulan 1.png') }}" alt="Tahfidz">
                <h3>Tahfidz Al-Qur’an</h3>
                <p>Teori kuat, praktik tepat dengan metode bersanad.</p>
            </div>

            <div class="program-card pink">
                <img src="{{ asset('images/program/Program Unggulan 2.png') }}" alt="silat">
                <h3>Internalisasi Adab</h3>
                <p>Knowing, Being, dan Doing berbasis nilai Qurani.</p>
            </div>

            <div class="program-card purple">
                <img src="{{ asset('images/program/Program Unggulan 3.png') }}" alt="pramuka">
                <h3>Arabic & English</h3>
                <p>Grammar, speaking, reading, dan writing.</p>
            </div>

            <div class="program-card green">
                <img src="{{ asset('images/program/Program Unggulan 4.png') }}" alt="pramuka">
                <h3>Information Technology</h3>
                <p>Programming, multimedia, dan teknologi modern.</p>
            </div>
        </div>
    </div>
</section>


    </div>
</section>


@endsection
