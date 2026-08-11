@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">Редактирование записи</div>
    <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
        @endif
        <div class="col-md-12">
            <form method="post" id="formEditor" action="{{ route('post.update', $post->id) }}" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="title">Статус записи</label>
                    <select class="form-control" id="status" name="status">
                        <option value="{{ $post->status }}" selected>{{ $post->status }}</option>
                        <option value="success">success</option>
                        <option value="draft">draft</option>
                        <option value="fail">fail</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Url preview картинки</label>
                    <input type="text" class="form-control" name="imagePost" value="{{$post->preview_img}}" required />
                </div>

                <div class="form-group">
                    <label for="title">Url статьи</label>
                    <input type="text" class="form-control" name="url" value="{{$post->slug}}" required />
                </div>

                <div class="form-group">
                    <label for="title">Название</label>
                    <input type="text" class="form-control" name="title" value="{{$post->title}}" required />
                </div>

                <div class="form-group">
                    <label for="title">H1 Заголовок</label>
                    <input type="text" class="form-control" name="h1_title" value="{{$post->h1_title}}" required />
                </div>

                <div class="form-group">
                    <label for="title">Контент записи</label>
                    <textarea id="summernote" class="form-control" rows="30" name="content">{{$post->content}}</textarea>
                </div>

                <div class="form-group">
                    <label for="title">Описание</label>
                    <textarea contenteditable="true" class="form-control" rows="3" name="seo_description">{{$post->meta_description}}</textarea>
                </div>

                <br />

                <button type="submit" class="btn btn-primary">Сохранить</button>
            </form>
        </div>
    </div>
</div>

@endsection