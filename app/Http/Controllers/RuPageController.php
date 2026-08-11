<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Models\AvailableDomains;

class RuPageController extends Controller
{
    public function homepage()
    {
        return view('ru.welcome');
    }

    public function contact()
    {
        return view('ru.contact');
    }

    public function page($slug)
    {
        $page = Page::where('status', 'success')->where('lang', 'ru')->where('slug', $slug)->first();

        if (isset($page)) {
            return view('ru.page', compact('page'));
        } else {
            return abort(404);
        }
    }

    public function articles()
    {
        $pages = Page::where('status', 'success')->where('lang', 'ru')->get();

        return view('ru.articles', compact('pages'));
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

        return view('ru.expiredDomains', [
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
