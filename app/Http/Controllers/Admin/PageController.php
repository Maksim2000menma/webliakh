<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('created_at', 'desc')->paginate(10);

        return view('admin/page/index', compact('pages'));
    }

    public function create()
    {
        return view('admin.page.create');
    }

    public function store(Request $request)
    {
        $page = Page::create([
            'slug' => $request['url'],
            'title' => $request['title'],
            'description' => $request['description'],
            'lang' => $request['lang'],
            'h1_title' => $request['h1_title'],
            'content' => $request['content'],
            'preview_img' => $request['imagePost'],
            'meta_tags' => $request['meta_tags'],
            'status' => $request['status'],
        ]);
        
        return redirect()->route('page.index')->with('status', 'Успешное добавление страницы');
    }

    public function show($id)
    {
        $page = Page::find($id);

        return view('page', compact('page'));
    }

    public function edit($id)
    {
        $page = Page::find($id);

        return view('admin.page.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $page = Page::whereId($id)->update([
            'slug' => $request['url'],
            'title' => $request['title'],
            'description' => $request['description'],
            'lang' => $request['lang'],
            'h1_title' => $request['h1_title'],
            'content' => $request['content'],
            'preview_img' => $request['imagePost'],
            'meta_tags' => $request['meta_tags'],
            'status' => $request['status'],
        ]);

        return redirect()->route('page.index')->with('status', 'Успешное редактирование записи');
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        return redirect()->route('page.index')->with('status', 'Страница успешно удалена');
    }
}
