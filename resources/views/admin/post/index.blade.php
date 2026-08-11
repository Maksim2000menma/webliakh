@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">Посты</div>
    <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
        @endif

        <div class="container-fluid">
            <div class="mb-2">
                <a href="{{route('post.create')}}"><button type="button" class="btn btn-outline-secondary">Создание
                        записи</button></a>
            </div>
            <h1>Список всех постов</h1>

            <hr />

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col" style="width: 50px;">#ID</th>
                        <th scope="col" style="width: 350px;">Additional</th>
                        <th scope="col" style="width: 210px;">Content</th>
                        <th scope="col" style="width: 50px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                    <tr>
                        <th scope="row">{{ $post->id }}</th>
                        <td>
                            Preview img:
                            <img src={{ $post->preview_img }} width="100" style="display: block;" />
                            Title:
                            <b>{{ $post->title }}</b>
                            <hr />
                            Description:
                            <b>{{ $post->meta_description }}</b>
                            <hr />
                            Slug:
                            <b>{{ $post->slug }}</b>
                            <hr />
                            Status: <b>{{ $post->status }}</b>
                        </td>
                        <td>
                            {{ mb_substr($post->content, 0, 300) }}<br />
                            <a href="#">Прсомтреть пост (на странице шаблона)</a>
                        </td>
                        <td>
                            <a href="{{ route('post.edit', $post->id) }}" class="btn btn-outline-secondary m-1"
                                type="submit">Редактирование</a>
                            <a href="{{ route('post.show', $post->id) }}" class="btn btn-outline-secondary m-1"
                                type="submit">Предпросмотр</a>
                            <form style="display:inline-block;" class="inblock" action="{{ route('post.destroy', $post->id)}}"
                                method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-secondary m-1" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $posts->links() }}

        </div>
    </div>
    @endsection