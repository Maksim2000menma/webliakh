<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Image;

class ImageController extends Controller
{
    public function index()
    {
        $images = Image::orderBy('created_at', 'desc')->get();

        return view('admin/image/index', compact('images'));
    }

    public function store(Request $request)
    {
        $fileName = $request->image->getClientOriginalName();

        $existImg = Image::where('path', '/img/blog/list/' . $fileName)->first();

        if (!$existImg) {
            $request->image->move(public_path('/img/blog/list/'), $fileName);

            $image = Image::create([
                'path' => '/img/blog/list/' . $fileName
            ]);

            return redirect()->route('image.index')->with('status', 'Успешное добавление изображения');
        } else {
            return redirect()->route('image.index')->with('status', 'Изображение с таким именем существует');
        }
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);

        //Удаление картинки с сервера
        $imagePath = public_path() . $image->path;
        if (file_exists($imagePath)) {
            unlink($imagePath); //DELETE OLD IMAGE
        }

        $image->delete();

        return redirect()->route('image.index')->with('status', 'Картинка успешно удалена');
    }
}
