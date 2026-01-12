@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/ppdb.css') }}">
@endpush
@section('content')

<section class="pendaftaran-header">
    <h1>Pendaftaran Santri Baru Darel Azhar</h1>
    <h3 class="berwarna">Alur Pendaftaran Santri Baru</h3>
    <img src="{{ asset('images/pendaftaran/1.png') }}" alt="Alur Pendaftaran">
</section>

 <section class="content-section">
        <!-- Sub Judul 2: Ujian dan Materi Ujian -->
        <div class="content-left">
            <h3 class="berwarna">Ujian dan Materi Ujian</h3>
            <img src="{{ asset('images/pendaftaran/3.png') }}" alt="Ujian Materi">
        </div>

        <!-- Sub Judul 3: Waktu Pendaftaran -->
        <div class="content-right">
            <h3 class="berwarna">Waktu Pendaftaran</h3>
            <img src="{{ asset('images/pendaftaran/2.png') }}" alt="Waktu Pendaftaran">
        </div>
    </section>


@endsection