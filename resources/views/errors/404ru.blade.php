@extends('layouts.ruapp')

@section('metaTags')
<title>404 - Страница не найдена</title>
<meta name="robots" content="noindex, nofollow" />
@endsection

@section('content')
<div class="section-lg">
  <div class="container">
    <div class="row">
      <div class="col-12 col-lg-10 offset-lg-1 col-xl-8 offset-xl-2">
        <h1 class="display-1 fw-bold stroke-text hero-text">404</h1>
        <h2 class="fw-light">Увы, страница которую вы искали не найдена или была перемещена</h2>
        <a class="button button-lg mt-4" href="{{ url('/') }}">Перейти на главную страницу</a>
      </div>
    </div>
  </div>
</div>
@endsection