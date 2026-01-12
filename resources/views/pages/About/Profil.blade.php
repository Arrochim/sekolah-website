@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('title', 'Profil Pesantren')

@section('content')
<section class="hero-struktur">
    <h1></h1>
</section>
<section class="struktur-gambar">
    <img src="{{ asset('images/Profil 1.png') }}" alt="Struktur Organisasi 1">
    <img src="{{ asset('images/Profil 2.png') }}" alt="Struktur Organisasi 2">
    <img src="{{ asset('images/list.png') }}" alt="Struktur Organisasi 2">
</section>
@endsection
