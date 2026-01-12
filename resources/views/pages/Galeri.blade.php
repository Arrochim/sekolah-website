@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
@endpush

@section('content')

<section class="galeri-header">
    <span class="badge">Fasilitas</span>
    <h1>Fasilitas Ponpes Modern Darel Azhar</h1>
</section>

<section class="galeri-menu">
    <button class="active" data-category="eksterior">Eksterior</button>
    <button data-category="asrama">Asrama</button>
    <button data-category="kelas">Kelas</button>
    <button data-category="kolam">DAZ Swimming Pool</button>
    <button data-category="lab">Lab. Komputer</button>
    <button data-category="masjid">Masjid Jami</button>
</section>

<section class="galeri-grid" id="galeriGrid">
    {{-- gambar akan dimuat via JS --}}
</section>

<script src="{{ asset('js/galeri.js') }}"></script>

<!-- MODAL IMAGE -->
<div class="image-modal" id="imageModal">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImg">
</div>

@endsection
