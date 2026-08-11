@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">Админ панель</div>
    <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
        @endif
        <h1>Админка</h1>
        
    </div>
</div>
</div>
@endsection