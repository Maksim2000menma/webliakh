@extends('layouts.app')

@section('metaTags')
<title>Technical SEO and Web Development Knowledge Hub - Web Liakh</title>
<meta name="description" content="Discover useful guides on SEO, web development, website audits, search optimization, performance and AI-driven search trends.">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/articles" />

<link rel="alternate" hreflang="en" href="https://webliakh.com/articles" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru/articles" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com/articles" />

<meta property="og:locale" content="en" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Technical SEO and Web Development Knowledge Hub - Web Liakh" />
<meta property="og:description" content="Discover useful guides on SEO, web development, website audits, search optimization, performance and AI-driven search trends." />
<meta property="og:url" content="https://webliakh.com/articles" />
<meta property="og:site_name" content="webliakh.com" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Technical SEO and Web Development Knowledge Hub - Web Liakh">
<meta name="twitter:description" content="Discover useful guides on SEO, web development, website audits, search optimization, performance and AI-driven search trends.">
@endsection

@section('content')
<div class="section-lg">
    <div class="container">
        <h1>Articles on SEO, Web Development and Digital Growth</h1>
        <p>Explore clear, useful and technical insights for building better websites and improving search visibility</p>
        <br />

        <div class="row portfolio-grid g-4 gy-md-5 g-xl-5">
            @if($pages->isEmpty())
            <div class="col-12">
                <p class="display-2">No data found :(</p>
            </div>
            @else

            @foreach($pages as $page)
            <div class="col-12 col-md-6 portfolio-item category-1">
                <div class="portfolio-box">

                    <div class="portfolio-img">
                        <a href="{{ url('/' . $page->slug) }}">
                            <img src="{{ $page->preview_img }}" alt="">
                        </a>
                    </div>
                    <div class="pt-4">
                        <h2>
                            <a class="link-hover-2" href="{{ url('/' . $page->slug) }}">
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