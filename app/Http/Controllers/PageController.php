<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Models\AvailableDomains;

class PageController extends Controller
{
    public function homepage()
    {
        return view('welcome');
    }

    public function contact()
    {
        return view('contact');
    }

    public function blog()
    {
        $posts = Post::where('status', 'success')->orderBy('created_at', 'desc')->paginate(10);

        return view('blog', compact('posts'));
    }

    public function post($slug)
    {
        $post = Post::where('status', 'success')->where('slug', $slug)->first();

        if (isset($post)) {
            return view('post', compact('post'));
        } else {
            return abort(404);
        }
    }

    public function articles()
    {
        $pages = Page::where('status', 'success')->where('lang', 'en')->get();

        return view('articles', compact('pages'));
    }

    public function page($slug)
    {
        $page = Page::where('status', 'success')->where('lang', 'en')->where('slug', $slug)->first();

        if (isset($page)) {
            return view('page', compact('page'));
        } else {
            return abort(404);
        }
    }

    public function sitemapGeneral()
    {
        $page = Page::where('status', 'success')->where('lang', 'en')->get();
        $pageRu = Page::where('status', 'success')->where('lang', 'ru')->get();

        return response()->view('sitemaps.sitemap', compact('page', 'pageRu'))->header('Content-Type', 'text/xml');
    }

    public function expiredDomains(Request $request)
    {
        $filters = $request->only([
            'domain',
            'sort_by',
            'sort_dir',
            'per_page'
        ]);

        $query = AvailableDomains::query();

        /**
         * Search by domain
         */
        if ($request->filled('domain')) {
            $domain = trim($request->input('domain'));

            $query->where('domain', 'LIKE', '%' . $domain . '%');
        }

        /**
         * Per page
         */
        $allowedPerPage = [15, 30, 50, 100];

        $perPage = (int) $request->input('per_page', 50);

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 50;
        }

        /**
         * Sorting
         */
        $allowedSortBy = [
            'domain',
            'created_at',
        ];

        $sortBy = $request->input('sort_by', 'created_at');

        if (!in_array($sortBy, $allowedSortBy, true)) {
            $sortBy = 'created_at';
        }

        $sortDir = strtolower($request->input('sort_dir', 'desc'));

        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'desc';
        }

        $domains = $query
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->appends($request->query());

        return view('expiredDomains', [
            'domains' => $domains,
            'filters' => [
                'domain' => $request->input('domain'),
                'sort_by' => $sortBy,
                'sort_dir' => $sortDir,
                'per_page' => $perPage,
            ],
        ]);
    }
}
