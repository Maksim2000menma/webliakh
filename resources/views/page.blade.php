@extends('layouts.app')

@section('metaTags')
<title>{{ $page->title }}</title>
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/{{ $page->slug }}" />

<meta property="og:locale" content="en" />
<meta property="og:type" content="website" />
<meta property="og:title" content="{{ $page->title }} - Web Liakh" />
<meta property="og:description" content="{{ $page->description }}" />
<meta property="og:url" content="https://webliakh.com/{{ $page->slug }}" />
<meta property="og:site_name" content="webliakh.com" />
<meta property="og:image" content="{{$page->preview_img}}" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="{{ $page->title }} - Web Liakh">
<meta name="twitter:description" content="{{ $page->description }}">
<meta name="twitter:image" content="{{ $page->preview_img }}">

{!! $page->meta_tags !!}
@endsection

@section('content')
<div class="section-content">
    <div class="container bg-lighter border-radius-1">

        <div class="row author-section mt-4">
            <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                <div class="row align-items-center">
                    <div class="col-4 col-md-2">
                        <img class="rounded-circle author-image" src="{{ asset('/img/maksim_liakh.jpeg') }}" alt="">
                    </div>

                    <div class="col-8 col-md-10">
                        <b class="title-heading">Author</b>
                        <p class="name">Maksim Liakh</p>
                        <p class="description">
                            I'm seo engineer with extensive web development experience, I promote both personal and client projects. I have more than 8 years of experience working with web projects
                        </p>
                    </div>

                </div>
            </div>
        </div>


        <div class="row blog-content">
            <div class="col-12 col-lg-10 offset-lg-1 col-xl-8 offset-xl-2">
                <h1 class="display-4 fw-normal">{{ $page->h1_title }}</h1>

                <img class="border-radius-1" style="margin-bottom: 5px;" src="{{$page->preview_img}}">
                <span class="sm-heading"> {{ $page->updated_at->format('d.m.Y H:i') }}</span>

                <div class="pt-4">
                    {!! $page->content !!}
                </div>
            </div>
        </div>

    </div>
</div>

@endsection