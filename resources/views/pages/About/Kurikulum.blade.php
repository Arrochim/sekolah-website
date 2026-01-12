@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')

{{-- HERO FULL (gambar doang) --}}
<section class="hero hero-kurikulum"></section>

<div class="about-wrapper">
    <h1 class="page-title">Program & Kurikulum</h1>
    <p class="page-subtitle">Kurikulum terpadu: nasional + pesantren, fokus adab, ilmu, dan skill.</p>

    <div class="kurikulum-grid">
        <div class="kurikulum-text">
            <h2></h2>
            <ul class="kurikulum-list">
               Kurikulum yang digunakan di Pondok Pesantren Modern Darel Azhar merupakan kurikulum terpadu yang menggabungkan kurikulum Pondok Modern Darussalam Gontor dengan kurikulum nasional (Diknas). Perpaduan ini dirancang untuk melahirkan santri yang tidak hanya unggul dalam keilmuan agama, tetapi juga memiliki kompetensi akademik umum yang kuat dan relevan dengan perkembangan zaman.</ul>
<ul class="kurikulum-list">
Kurikulum Gontor menjadi fondasi utama dalam pembentukan karakter, kedisiplinan, dan penguasaan ilmu-ilmu keislaman serta bahasa, khususnya bahasa Arab dan Inggris. Nilai-nilai kepesantrenan seperti keikhlasan, kesederhanaan, kemandirian, ukhuwah Islamiyah, dan kebebasan yang bertanggung jawab ditanamkan secara intensif melalui kegiatan pendidikan selama 24 jam di lingkungan pesantren.</ul>
<ul class="kurikulum-list">
Sementara itu, kurikulum Diknas melengkapi sistem pendidikan di Pondok Pesantren Modern Darel Azhar dengan mata pelajaran umum yang terstandar secara nasional. Melalui kurikulum ini, santri dibekali pengetahuan dan keterampilan akademik yang memungkinkan mereka melanjutkan pendidikan ke jenjang yang lebih tinggi serta beradaptasi dengan tuntutan dunia modern tanpa kehilangan identitas keislamannya.</ul>
<ul class="kurikulum-list">
Dengan mengintegrasikan kedua kurikulum tersebut, Pondok Pesantren Modern Darel Azhar berupaya menciptakan sistem pendidikan yang seimbang antara ilmu agama dan ilmu umum, antara pembinaan akhlak dan pengembangan intelektual. Perpaduan ini diharapkan mampu melahirkan generasi santri yang berwawasan luas, berakhlak mulia, serta siap berperan aktif dalam masyarakat dan kehidupan global.
            </ul>
        </div>

        <div class="kurikulum-side">
            <img src="{{ asset('images/kurikulum/side.jpeg') }}" class="kurikulum-side-img" alt="Kegiatan belajar">
        </div>
    </div>
</div>

@endsection
