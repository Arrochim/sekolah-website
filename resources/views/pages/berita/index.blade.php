@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/berita.css') }}">
@endpush

@section('content')

<section class="news-page">

    <!-- HEADER PAGE -->
    <div class="news-header">
        <span class="news-badge">Berita & Artikel</span>
        <h1>Berita Terbaru Ponpes Modern Darel Azhar</h1>
        <p>Informasi terhangat, artikel edukatif, dan update kegiatan terbaru.</p>
    </div>

    <div class="news-layout">

        <!-- LEFT CONTENT -->
        <div class="news-main">

            {{-- AMBIL HOT NEWS (berita pertama / terbaru) --}}
            @php
                $hotNews = collect($berita)->firstWhere('type', 'berita');
            @endphp

            @if($hotNews)
            <!-- HOT NEWS -->
            <article class="hot-news">
                <div class="hot-card">

                    <div class="hot-image">
                        <img class="hot-img"
                            src="{{ asset($hotNews['img']) }}"
                            alt="{{ $hotNews['title'] }}">
                    </div>

                    <div class="hot-content">
                        <span class="hot-badge">HOT NEWS</span>

                        <h2 class="hot-title">
                            {{ $hotNews['title'] }}
                        </h2>

                        <p class="hot-desc">
                            {{ $hotNews['excerpt'] }}
                        </p>

                        <a href="{{ route('berita.detail', $hotNews['slug']) }}" class="btn-read">
                            Baca Selengkapnya →
                        </a>
                    </div>

                </div>
            </article>
            @endif

            <!-- TABS -->
            <div class="news-tabs">
                <button class="tab-btn active" data-tab="berita">Berita</button>
                <button class="tab-btn" data-tab="artikel">Artikel</button>
            </div>

            <!-- GRID BERITA -->
            <div class="news-grid tab-content active" id="berita">
                @foreach($berita as $item)
                    @if(($item['type'] ?? null) === 'berita')
                        <a href="{{ route('berita.detail', $item['slug']) }}" class="news-card">
                            <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}">
                            <div class="news-body">
                                <span class="news-date">{{ $item['date'] }}</span>
                                <h3 class="news-title">{{ $item['title'] }}</h3>
                                <p class="news-desc">{{ $item['excerpt'] }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>

            <!-- GRID ARTIKEL -->
            <div class="news-grid tab-content" id="artikel">
                @foreach($artikel as $item)
                    <a href="{{ route('artikel.detail', $item['slug']) }}" class="news-card">
                        <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}">
                        <div class="news-body">
                            <span class="news-date">{{ $item['date'] }}</span>
                            <h3 class="news-title">{{ $item['title'] }}</h3>
                            <p class="news-desc">{{ $item['excerpt'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

        </div> <!-- ✅ PENUTUP news-main WAJIB -->

        <!-- RIGHT SIDEBAR -->
        <aside class="news-sidebar">
            <div class="sidebar-box">
                <h3>Video Terbaru</h3>

                <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/mYfTBNJNTdM?si=Nf47IHpz4C84TGq-"
                        title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>

                <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/Zw5xIBPh9is?si=KS3uFNvENAZG45I9"
                        title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>

                <div class="tiktok-box">
                    <blockquote class="tiktok-embed"
                        cite="https://www.tiktok.com/@darelazhar.official/video/7505082200388324616"
                        data-video-id="7505082200388324616">
                        <section>
                            <a target="_blank" title="@darelazhar.official"
                                href="https://www.tiktok.com/@darelazhar.official?refer=embed">
                                @darelazhar.official
                            </a>
                        </section>
                    </blockquote>
                    <script async src="https://www.tiktok.com/embed.js"></script>
                </div>

            </div>
        </aside>

    </div> <!-- ✅ PENUTUP news-layout -->

</section>

<script src="{{ asset('js/berita.js') }}"></script>
@endsection
