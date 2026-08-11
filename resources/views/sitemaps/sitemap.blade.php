<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://webliakh.com</loc>
        <lastmod>2026-06-13</lastmod>
    </url>
    <url>
        <loc>https://webliakh.com/expireddomains</loc>
        <lastmod>2026-06-13</lastmod>
    </url>
    <url>
        <loc>https://webliakh.com/contact</loc>
        <lastmod>2026-06-13</lastmod>
    </url>
    <url>
        <loc>https://webliakh.com/articles</loc>
        <lastmod>2026-07-05</lastmod>
    </url>
    @foreach($page as $item)
    <url>
        <loc>https://webliakh.com/{{ $item->slug }}</loc>
        <lastmod>{{ $item->updated_at->format('Y-m-d') }}</lastmod>
    </url>
    @endforeach
    <url>
        <loc>https://webliakh.com/ru</loc>
        <lastmod>2026-06-13</lastmod>
    </url>
    <url>
        <loc>https://webliakh.com/ru/expireddomains</loc>
        <lastmod>2026-06-13</lastmod>
    </url>
    <url>
        <loc>https://webliakh.com/ru/contact</loc>
        <lastmod>2026-06-13</lastmod>
    </url>
    <url>
        <loc>https://webliakh.com/ru/articles</loc>
        <lastmod>2026-07-05</lastmod>
    </url>
    @foreach($pageRu as $item)
    <url>
        <loc>https://webliakh.com/ru/{{ $item->slug }}</loc>
        <lastmod>{{ $item->updated_at->format('Y-m-d') }}</lastmod>
    </url>
    @endforeach
</urlset>