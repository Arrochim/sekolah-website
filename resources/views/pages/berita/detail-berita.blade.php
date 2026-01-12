@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/berita.css') }}">
@endpush

@section('content')

<section class="news-page">

    <div class="news-header">
        <span class="news-badge">Berita & Informasi</span>
        <h1>Berita Ponpes Modern Darel Azhar</h1>
        <p>Informasi terhangat, artikel edukatif, dan update kegiatan terbaru.</p>
    </div>

    <div class="news-layout">

        <div class="news-main detail-page">

            <a href="{{ route('berita.index') }}" class="btn-back">
                ← Kembali ke Berita
            </a>

            <article class="detail-article">

                <h2 class="detail-title">{{ $berita['title'] }}</h2>
                <p class="detail-meta">Diposting: {{ $berita['date'] }} • Admin</p>

                <img src="{{ asset($berita['img']) }}" 
                     alt="{{ $berita['title'] }}" 
                     class="detail-img">

                <div class="detail-content">
                    <p style="white-space: pre-line;">
                        {{ $berita['content'] }}
                    </p>
                </div>

            </article>

        </div>

        <aside class="news-sidebar">
            <div class="sidebar-box">
                <h3>Video Terbaru</h3>

                <div class="video-box">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/mYfTBNJNTdM?si=Nf47IHpz4C84TGq-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>

                <div class="video-box">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/Zw5xIBPh9is?si=KS3uFNvENAZG45I9" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>

                <div class="tiktok-box">
                   <blockquote class="tiktok-embed" cite="https://www.tiktok.com/@darelazhar.official/video/7505082200388324616" data-video-id="7505082200388324616" style="max-width: 605px;min-width: 325px;" > <section> <a target="_blank" title="@darelazhar.official" href="https://www.tiktok.com/@darelazhar.official?refer=embed">@darelazhar.official</a> Stecu stecu yuk mondok bersama kami di Darel Azhar <a title="ayomondok" target="_blank" href="https://www.tiktok.com/tag/ayomondok?refer=embed">#ayomondok</a> <a title="mondokitukeren" target="_blank" href="https://www.tiktok.com/tag/mondokitukeren?refer=embed">#mondokitukeren</a> <a target="_blank" title="♬ suara asli  - darelazhar" href="https://www.tiktok.com/music/suara-asli-darelazhar-7505082278936382224?refer=embed">♬ suara asli  - darelazhar</a> </section> </blockquote> <script async src="https://www.tiktok.com/embed.js"></script>
                </div>

            </div>
        </aside>

    </div>

</section>

@endsection
