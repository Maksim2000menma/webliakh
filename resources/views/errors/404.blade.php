@extends('layouts.app')

@section('metaTags')
<title>404 - Page not found</title>
<meta name="robots" content="noindex, nofollow" />
@endsection

@section('content')
<div class="section-lg">
  <div class="container">
    <div class="row">
      <div class="col-12 col-lg-10 offset-lg-1 col-xl-8 offset-xl-2">
        <h1 class="display-1 fw-bold stroke-text hero-text">404</h1>
        <h2 class="fw-light">Sorry, It appears that the page you were looking for doesn't exist or might have been moved.</h2>
        <a class="button button-lg mt-4" href="{{ url('/') }}">Go Home Page</a>
      </div>
    </div>
  </div>
</div>
@endsection