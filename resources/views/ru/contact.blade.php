@extends('layouts.ruapp')

@section('metaTags')
<title>Контакты - Web Liakh</title>
<meta name="description" content="Я открыт для обсуждения любых тем — идей, партнерства, web, SEO или вашей истории. У вас есть вопрос или предложение? Напиши мне!">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/ru/contact" />

<link rel="alternate" hreflang="en" href="https://webliakh.com/contact" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru/contact" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com/contact" />

<meta property="og:locale" content="ru" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Контакты - Web Liakh" />
<meta property="og:description" content="Я открыт для обсуждения любых тем — идей, партнерства, web, SEO или вашей истории. У вас есть вопрос или предложение? Напиши мне!" />
<meta property="og:url" content="https://webliakh.com/ru/contact" />
<meta property="og:site_name" content="webliakh.com" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Контакты - Web Liakh">
<meta name="twitter:description" content="Я открыт для обсуждения любых тем — идей, партнерства, web, SEO или вашей истории. У вас есть вопрос или предложение? Напиши мне!">
@endsection

@section('content')
<div class="section-lg">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                <span class="title-heading">Контакты</span>
                <h1 class="display-3 fw-medium">Способы связи</h1>
                <p>Я открыт для разговоров на любые темы — хотите ли вы обсудить идею, рассмотреть возможность партнерства, поделиться своей историей или просто пообщаться про WEB и SEO. У вас есть вопрос, предложение или ещё что-то, что вы хотели бы обсудить? <br /><b><i>Не стесняйтесь обращаться ко мне - я всегда готов пообщатся!</i></b></p>
                <ul class="list-inline mt-4 mb-4">
                    <li>
                        <a class="button-circle" href="https://linkedin.com/in/maksim-liakh" target="_blank"><i class="bi bi-linkedin"></i></a>
                    </li>
                    <li>
                        <a class="button-circle" href="https://vk.com/maksim_lyakh" target="_blank"><b>vk</b></a>
                    </li>
                    <li>
                        <a class="button-circle" href="https://www.instagram.com/menma.2000" target="_blank"><i class="bi bi-instagram"></i></a>
                    </li>
                    <li>
                        <a class="button-circle" href="https://t.me/max_menma" target="_blank"><i class="bi bi-telegram"></i></a>
                    </li>
                </ul>

                <span class="sm-heading">Email:</span>
                <a href="mailto:maksim.liakh.dev@gmail.com" class="h3 contact-heading">maksim.liakh.dev@gmail.com</a>
            </div>
        </div>
    </div>
</div>

@endsection