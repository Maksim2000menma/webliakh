@extends('layouts.app')

@section('metaTags')

<title>{{ $post->title }}</title>
<meta name="description" content="{{ $post->meta_description }}">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="{{env('APP_URL')}}/blog/{{ $post->slug }}" />
<link rel="dns-prefetch" href="{{ env('APP_URL') }}">

<meta property="og:locale" content="ru_RU" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $post->title }}" />
<meta property="og:description" content="{{ $post->meta_description }}" />
<meta property="og:url" content="{{env('APP_URL')}}/blog/{{ $post->slug }}" />
<meta property="og:site_name" content="{{ env('SITE_NAME') }}" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="{{ env('SITE_NAME') }}">
<meta name="twitter:title" content="{{ $post->title }}">
<meta name="twitter:description" content="{{ $post->meta_description }}">

<meta itemprop="name" content="{{ env('SITE_NAME') }}" />
<meta itemprop="description" content="{{ $post->meta_description }}" />

<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "{{url('/') . '/blog/' . $post->slug}}"
        },
        "headline": "{{$post->title}}",
        "image": {
            "@type": "ImageObject",
            "url": "{{ $post->preview_img }}"
        },
        "datepublished": "{{$post->created_at}}",
        "datemodified": "{{$post->updated_at}}",
        "publisher": {
            "@type": "Organization",
            "name": "EtoWOW",
            "logo": {
                "@type": "ImageObject",
                "url": "https://etowow.com/img/logo.png"
            }
        }
    }
</script>

@endsection

@section('content')

<section class="section-box">
    <div class="text-center">
        <div class="container">
            <div class="box-white">
                <h1 class="mb-30 text-center">{{ $post->h1_title }}</h1>
                <div class="post-meta text-muted d-flex align-items-center mx-auto justify-content-center">
                    <div class="date">
                        <span class="font-xs color-text-paragraph-2 mr-20 d-inline-block">
                            <img class="img-middle mr-5" src="{{ asset('img/page/blog/calendar.svg')}}"> {{$post->updated_at->format('d.m Y G:i')}}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="crime-section-content post-loop-grid">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="single-body">
                    <figure class="preview-img"><img src="{{ $post->preview_img }}"></figure>
 
                    {!! $post->content !!}

                </div>
            </div>
        </div>
    </div>
</div>

@endsection