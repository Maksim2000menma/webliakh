@extends('layouts.app')

@section('metaTags')
<title>Последние статьи и тренды | Блог EtoWow</title>
<meta name="description" content="Делимся мыслями, опытом и лайфхаками при выборе подарка. Тут много интерестных идей которые можно взять на заметку">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="{{env('APP_URL')}}/blog" />
<link rel="dns-prefetch" href="{{ env('APP_URL') }}">

<meta property="og:locale" content="ru_RU" />
<meta property="og:type" content="article" />
<meta property="og:title" content="Последние статьи и тренды | Блог EtoWow" />
<meta property="og:description" content="Делимся мыслями, опытом и лайфхаками при выборе подарка. Тут много интерестных идей которые можно взять на заметку" />
<meta property="og:url" content="{{env('APP_URL')}}/blog" />
<meta property="og:site_name" content="{{ env('SITE_NAME') }}" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="{{ env('SITE_NAME') }}">
<meta name="twitter:title" content="Последние статьи и тренды | Блог EtoWow">
<meta name="twitter:description" content="Делимся мыслями, опытом и лайфхаками при выборе подарка. Тут много интерестных идей которые можно взять на заметку">

<meta itemprop="name" content="{{ env('SITE_NAME') }}" />
<meta itemprop="description" content="Делимся мыслями, опытом и лайфхаками при выборе подарка. Тут много интерестных идей которые можно взять на заметку" />
@endsection

@section('content')

<section class="section-box">
    <div class="breacrumb-cover">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="mb-10">Блог</h1>
                    <p class="font-lg color-text-paragraph-2">Сборник интерестных идей и советов</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-box mt-50">
    <div class="post-loop-grid">
        <div class="container">
            <div class="row mt-30">
                <div class="col-lg-8">
                    @if($posts->count())
                    <div class="row">
                        @foreach($posts as $post)
                        <div class="col-lg-6 mb-30">
                            <div class="card-grid-3 hover-up">
                                <div class="text-center card-grid-3-image">
                                    <a href="{{ url('/blog/'. $post->slug) }}">
                                        <figure><img class="blog-preview-img" src="{{ $post->preview_img }}"></figure>
                                    </a>
                                </div>
                                <div class="card-block-info">
                                    <h5><a href="{{ url('/blog/'. $post->slug) }}">{{ $post->title }}</a></h5>
                                    <p class="mt-10 color-text-paragraph font-sm">{{ $post->meta_description }}</p>
                                    <div class="card-2-bottom mt-20">
                                        <div class="row">
                                            <div class="col-lg-6 col-6">
                                                <div class="d-flex">
                                                    <div class="info-right-img">
                                                        <span class="font-xs color-text-paragraph-2">{{$post->updated_at->format('d.m Y')}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                    <div class="paginations">
                        {{ $posts->links() }}
                    </div>
                    @else
                    <h3>Увы, сейчас тут нет постов :(</h3>
                    @endif
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12 col-12 pl-40 pl-lg-15 mt-lg-30">
                    <div class="sidebar-border-bg bg-right"><span class="text-grey">Поделись своей</span><span class="text-hiring">ИДЕЕЙ</span>
                        <p class="font-sm color-text-paragraph mt-5">Мы создаём вместе! Поделись идеей, пожеланием или предложением — помоги сделать проект лучше и полезнее для всех</p>
                        <div class="mt-15"><a class="btn btn-paragraph-2" href="{{ url('/contact') }}">Связаться</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection