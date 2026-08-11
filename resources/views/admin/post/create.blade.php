@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">Создание записи</div>
    <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
        @endif
        <div class="col-md-12">
            <form id="formEditor" method="post" action="{{ route('post.store') }}" enctype="multipart/form-data">
                @csrf

                 <div class="form-group">
                    <label for="title">Статус записи (Status)</label>
                    <select class="form-control" id="status" name="status">
                        <option value="success">success</option>
                        <option value="fail">draft</option>
                        <option value="fail">fail</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Заголовок (Title)</label>
                    <input type="text" class="form-control" name="title" required />
                </div>

                <div class="form-group">
                    <label for="title">H1 Заголовок (h1_title)</label>
                    <input type="text" class="form-control" name="h1_title" required />
                </div>

                <div class="form-group">
                    <label for="title">Url статьи (Slug)</label>
                    <input type="text" class="form-control" name="url" required />
                </div>

                <div class="form-group">
                    <label for="title">Url preview картинки</label>
                    <input type="text" class="form-control" name="imagePost" required />
                </div>

                <div class="form-group">
                    <label for="title">Контент записи (Content)</label>
                    <textarea id="summernote" class="form-control" rows="30" name="content"></textarea>
                </div>

                <div class="form-group">
                    <label for="title">Описание (Description)</label>
                    <textarea contenteditable="true" class="form-control" rows="3" name="seo_description"></textarea>
                </div>
                
                <br />

                <button type="submit" class="btn btn-primary">Сохранить</button>
            </form>
        </div>
    </div>
</div>
@endsection