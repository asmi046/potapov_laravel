@extends('layouts.all')

@php
    $title = '';
    $description = '';
@endphp

@section('title', $title)
@section('description', $description)


@section('main')
    <header class="header">
        <x-main-header></x-main-header>
    </header>

    <section id="preview" class="preview">
        <x-preview></x-preview>
    </section>

    <section class="service">
        <x-translator></x-translator>
    </section>

    <section class="video">
        <div class="container">
            <h2 class="section-title">ВИДЕО</h2>

            <swiper-container id="video_swiper">
                @foreach (config('lend_data.video') as $item)
                    <swiper-slide>
                        <a data-fslightbox="page-galery" data-autoplay href="{{ asset($item['src']) }}" class="video-content">
                            <video playsinline style="display: none" src="{{ asset($item['src']) }}"
                                poster="{{ asset($item['promo']) }}"></video>
                            <img src="{{ asset($item['promo']) }}" alt="Видео с Александром Потаповым">
                            <div class="play-icon">
                                <img src="{{ asset('/icons/play-video.svg') }}" alt="Иконка старта видео">
                            </div>
                            <div class="video-content__text">
                                {!! $item['text'] !!}
                            </div>
                        </a>
                    </swiper-slide>
                @endforeach


            </swiper-container>
        </div>
    </section>

    <section class="price">
        <div class="container">
            <h2 class="section-title">ПРАЙС 2026 - 2027</h2>
            <x-price></x-price>
            <br>

            <p style="text-align: center;" class="snoska">* базовый свет — это продуманное световое решение, которое делает
                праздник более стильным и атмосферным. В комплекте 4 прибора на двух т-образных стойках + 2 стойки
                освещения напротив главной сцены.</p>
            <p style="text-align: center;" class="snoska">** базовый звук — это минимальный, но достаточный набор звукового
                оборудования, чтобы мероприятие звучало профессионально и комфортно для гостей. В комплекте 2 фирменных
                колонки мощностью по 650 вт каждая.</p>
            <p style="text-align: center;" class="snoska">*** дополнительные технические возможности, а так же спецэффекты
                обсуждаются на встрече, на которой составляется отдельная смета в
                зависимости от площадки и
                количества гостей мероприятия.</p>
        </div>
    </section>

    <section class="photograph">
        <x-photograph></x-photograph>
    </section>

    <section class="promo">
        <div class="container">
            <h2 class="section-title">PROMO 2026 - 2027</h2>
            <div class="promo__videos" style="display: flex; gap: 20px;">
                <video style="border-radius: 20px; flex: 1; width: 50%;" autoplay loop muted controls
                    src="{{ asset('/video/promo_2026.mp4') }}"></video>
                <video style="border-radius: 20px; flex: 1; width: 50%;" autoplay loop muted controls
                    src="{{ asset('/video/promo_2027.mp4') }}"></video>
            </div>
        </div>
    </section>

    <footer class="footer">
        <x-footer></x-footer>
    </footer>
@endsection
