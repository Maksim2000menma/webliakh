@extends('layouts.ruapp')

@section('metaTags')
<title>Хаб знаний о техническом SEO и веб-разработка - Web Liakh</title>
<meta name="description" content="Полезные материалы о SEO, веб-разработке, аудите сайтов, поисковой оптимизации, скорости загрузки и AI-трендах в поиске">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/ru/articles" />

<link rel="alternate" hreflang="en" href="https://webliakh.com/articles" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru/articles" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com/articles" />

<meta property="og:locale" content="en" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Хаб знаний о техническом SEO и веб-разработка - Web Liakh" />
<meta property="og:description" content="Полезные материалы о SEO, веб-разработке, аудите сайтов, поисковой оптимизации, скорости загрузки и AI-трендах в поиске" />
<meta property="og:url" content="https://webliakh.com/ru/articles" />
<meta property="og:site_name" content="webliakh.com" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Хаб знаний о техническом SEO и веб-разработка - Web Liakh">
<meta name="twitter:description" content="Полезные материалы о SEO, веб-разработке, аудите сайтов, поисковой оптимизации, скорости загрузки и AI-трендах в поиске">
@endsection

@section('content')
<div class="section-lg">
    <div class="container">
        <h1>Статьи о SEO, веб-разработке и развитии digital-проектов</h1>
        <p>Понятные и практичные материалы для создания более эффективных сайтов и улучшения их позиций в поисковых системах</p>
        <br />

        <div class="row portfolio-grid g-4 gy-md-5 g-xl-5">
            @if($pages->isEmpty())
            <div class="col-12">
                <p class="display-2">Данные не найдены :(</p>
            </div>
            @else

            @foreach($pages as $page)
            <div class="col-12 col-md-6 portfolio-item category-1">
                <div class="portfolio-box">

                    <div class="portfolio-img">
                        <a href="{{ url('/ru/' . $page->slug) }}">
                            <img src="{{ $page->preview_img }}" alt="">
                        </a>
                    </div>
                    <div class="pt-4">
                        <h2>
                            <a class="link-hover-2" href="{{ url('/ru/' . $page->slug) }}">
                                {{ $page->title }}
                            </a>
                        </h2>
                    </div>
                </div>
            </div>
            @endforeach

            @endif
        </div>
    </div>
</div>
@endsection