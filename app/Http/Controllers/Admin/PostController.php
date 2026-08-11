<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(10);

        return view('admin/post/index', compact('posts'));
    }

    public function create(Request $request)
    {
        return view('admin.post.create');
    }


    public function store(Request $request)
    {
        $post = Post::create([
            'slug' => $request['url'],
            'title' => $request['title'],
            'h1_title' => $request['h1_title'],
            'content' => $request['content'],
            'preview_img' => $request['imagePost'],
            'meta_description' => $request['seo_description'],
            'status' => $request['status'],
        ]);
        
        return redirect()->route('post.index')->with('status', 'Успешное добавление поста');
    }

    public function show($id)
    {
        $post = Post::find($id);

        return view('post', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::find($id);

        return view('admin.post.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::whereId($id)->update([
            'slug' => $request['url'],
            'title' => $request['title'],
            'h1_title' => $request['h1_title'],
            'content' => $request['content'],
            'preview_img' => $request['imagePost'],
            'meta_description' => $request['seo_description'],
            'status' => $request['status'],
        ]);

        return redirect()->route('post.index')->with('status', 'Успешное редактирование записи');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('post.index')->with('status', 'Пост успешно удален');
    }
}
