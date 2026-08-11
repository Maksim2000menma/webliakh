@extends('layouts.app')

@section('metaTags')
<title>Contact - Web Liakh</title>
<meta name="description" content="I'm open to conversations about any topic — ideas, partnerships, web, SEO, or your story. Have a question or proposal? Text me">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/contact" />

<link rel="alternate" hreflang="en" href="https://webliakh.com/contact" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru/contact" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com/contact" />

<meta property="og:locale" content="en" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Contact - Web Liakh" />
<meta property="og:description" content="I'm open to conversations about any topic — ideas, partnerships, web, SEO, or your story. Have a question or proposal? Text me" />
<meta property="og:url" content="https://webliakh.com/contact" />
<meta property="og:site_name" content="webliakh.com" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Contact - Web Liakh">
<meta name="twitter:description" content="I'm open to conversations about any topic — ideas, partnerships, web, SEO, or your story. Have a question or proposal? Text me">
@endsection

@section('content')
<div class="section-lg">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                <span class="title-heading">Contact Us</span>
                <h1 class="display-3 fw-medium">Get In Touch</h1>
                <p>I’m open to conversations about any topic — whether you want to discuss an idea, explore a partnership, share your story, or just connect on web and SEO. Have a question, proposal, or something you’d like to talk through? <br/><b><i>Feel free to reach out - I’m always ready to talk!</i></b></p>
                <ul class="list-inline mt-4 mb-4">
                    <li>
                        <a class="button-circle" href="https://linkedin.com/in/maksim-liakh" target="_blank"><i class="bi bi-linkedin"></i></a>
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