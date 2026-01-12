@extends('layouts.app')

@section('content')

   @include('partials.hero', ['title' => ''])


   <section class="visi-section">
    <div class="visi-container">

        <!-- IMAGE -->
        <div class="visi-image">
            <img src="{{ asset('images/misi.png') }}" alt="Visi Misi Darel Azhar">
        </div>

        <!-- TEXT -->
        <div class="visi-text">

            <div class="visi-box">
    <span class="visi-badge">Visi</span>
               
                <p>
                    Terwujudnya Cendekiawan Muslim yang berakhlaq mulia,
                    sehat jasmani rohani, menguasai IMTAQ dan IPTEK,
                    serta kompetitif hingga tingkat internasional.
                </p>
            </div>

           <div class="visi-box">
    <span class="visi-badge">Misi</span>
                
                <ul>
                    <li>Mewujudkan Cendekiawan Muslim yang bertaqwa, berakhlaq mulia , sehat ‎jasmani rohani, cerdas, cakap, terampil, percaya diri, berkepribadian kuat, ‎berwatak pejuang, mampu mengembangkan diri dan keluarga serta ‎bertanggungjawab atas pembangunan umat dan bangsa.‎</li>
                    <li>Mewujudkan generasi masa depan yang berkepribadian Islami, menguasai ilmu ‎dan tekhnologi serta kompetitif sampai tingkat internasional</li>
                    <li>Membentuk karakter Muslim yang Kaffah berdasarkan Al-Qur-an dan Sunnah</li>
                    <li>Mewujudkan alumni Daar el-Azhar yang cerdas, Islami, dan memiliki mutu ‎keilmuan yang kompetitif secara internasional</li>
                    <li>Mempersiapkan kader yang mu'min, muttaqin dan rasikhina fil 'ilmi (insan kamil) ‎serta mampu mengimplementasikannya dalam dunia kehidupan islami, demi ‎pengabadian hidup hanya kepada Allah SWT</li>
                </ul>
            </div>

        </div>

    </div>
</section>

        <!-- program -->

    <section class="program-unggulan">
    <div class="container">
        <h2>Program Unggulan</h2>
        <p class="subtitle">Pondok Pesantren Modern Darel Azhar</p>

        <div class="program-grid">
            <div class="program-card blue">
                <img src="{{ asset('images/program/Program Unggulan 1.png') }}" alt="Tahfidz">
                
            </div>

            <div class="program-card pink">
                <img src="{{ asset('images/program/Program Unggulan 2.png') }}" alt="silat">
                
            </div>

            <div class="program-card purple">
                <img src="{{ asset('images/program/Program Unggulan 3.png') }}" alt="pramuka">
               
            </div>

            <div class="program-card green">
                <img src="{{ asset('images/program/Program Unggulan 4.png') }}" alt="pramuka">
                
            </div>
        </div>



    </div>
</section>


@endsection
