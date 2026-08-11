@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">Страницы</div>
    <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
        @endif

        <div class="container-fluid">
            <div class="mb-2">
                <a href="{{route('page.create')}}"><button type="button" class="btn btn-outline-secondary">Создание
                        страницы</button></a>
            </div>
            <h1>Список всех страниц</h1>

            <hr />

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col" style="width: 50px;">#ID</th>
                        <th scope="col" style="width: 50px;">Lang</th>
                        <th scope="col" style="width: 350px;">Additional</th>
                        <th scope="col" style="width: 210px;">Content</th>
                        <th scope="col" style="width: 50px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pages as $page)
                    <tr>
                        <th scope="row">{{ $page->id }}</th>
                        <th scope="row">{{ $page->lang }}</th>
                        <td>
                            Preview img:
                            <img src={{ $page->preview_img }} width="100" style="display: block;" />
                            Title:
                            <b>{{ $page->title }}</b>
                            <hr />
                            Meta tags:
                            <b>{{ $page->meta_tags }}</b>
                            <hr />
                            Slug:
                            <b>{{ $page->slug }}</b>
                            <hr />
                            Status: <b>{{ $page->status }}</b>
                        </td>
                        <td>
                            {{ mb_substr($page->content, 0, 300) }}<br />
                            <a href="#">Просмотреть страницу (на странице шаблона)</a>
                        </td>
                        <td>
                            <a href="{{ route('page.edit', $page->id) }}" class="btn btn-outline-secondary m-1"
                                type="submit">Редактирование</a>
                            <a href="{{ route('page.show', $page->id) }}" class="btn btn-outline-secondary m-1"
                                type="submit">Предпросмотр</a>
                            <form style="display:inline-block;" class="inblock" action="{{ route('page.destroy', $page->id)}}"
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

            {{ $pages->links() }}

        </div>
    </div>
    @endsection