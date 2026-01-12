@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/berita.css') }}">
@endpush

@section('content')

<section class="news-page">

    <!-- HEADER PAGE -->
    <div class="news-header">
        <span class="news-badge">Artikel</span>
        <h1>Artikel Ponpes Modern Darel Azhar</h1>
        <p>Artikel edukatif dan inspiratif untuk santri dan masyarakat.</p>
    </div>

    <div class="news-layout">

        <!-- LEFT CONTENT -->
        <div class="news-main detail-page">

            <!-- BACK -->
            <a href="{{ route('berita.index') }}" class="btn-back">
                ← Kembali ke Berita
            </a>

            <!-- ISI ARTIKEL -->
            <article class="detail-article">

                <h2 class="detail-title">
                    {{ $artikel['title'] }}
                </h2>

                <p class="detail-meta">
                    Diposting: {{ $artikel['date'] }} • Admin
                </p>

                <img src="{{ asset($artikel['img']) }}" alt="{{ $artikel['title'] }}" class="detail-img">

                <div class="detail-content">
                    {!! $artikel['content'] !!}
                </div>

            </article>

        </div>

        <!-- RIGHT SIDEBAR (SAMA PERSIS) -->
        <aside class="news-sidebar">
            <div class="sidebar-box">
                <h3>Video Terbaru</h3>

                <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                        title="YouTube video"
                        frameborder="0"
                        allowfullscreen></iframe>
                </div>

                <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                        title="YouTube video"
                        frameborder="0"
                        allowfullscreen></iframe>
                </div>

                <div class="tiktok-box">
                    <p>📌 Embed TikTok bisa kamu taruh di sini nanti.</p>
                </div>
            </div>
        </aside>

    </div>

</section>

@endsection
