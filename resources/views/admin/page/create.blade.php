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
            <form id="formEditor" method="post" action="{{ route('page.store') }}" enctype="multipart/form-data">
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
                    <label for="title">Язык</label>
                    <select class="form-control" id="lang" name="lang">
                        <option value="en">en</option>
                        <option value="ru">ru</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" class="form-control" name="title" required />
                </div>

                <div class="form-group">
                    <label for="title">Description (meta)</label>
                    <textarea contenteditable="true" class="form-control" rows="3" name="description"></textarea>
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
                    <label for="title">Мета теги (дополнительные)</label>
                    <textarea contenteditable="true" class="form-control" rows="3" name="meta_tags"></textarea>
                </div>
                
                <br />

                <button type="submit" class="btn btn-primary">Сохранить</button>
            </form>
        </div>
    </div>
</div>
@endsection