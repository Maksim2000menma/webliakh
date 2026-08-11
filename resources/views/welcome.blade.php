@extends('layouts.app')

@section('metaTags')
<title>Technical SEO & Web Development Insights - Web Liakh</title>
<meta name="description" content="Explore practical insights on building faster, more visible websites that serve business goals. Technical SEO expert and web developer sharing trends, experiments, and real-world takeaways">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com" />

<link rel="alternate" hreflang="en" href="https://webliakh.com" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com" />

<meta property="og:locale" content="en" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Technical SEO & Web Development Insights - Web Liakh" />
<meta property="og:description" content="Explore practical insights on building faster, more visible websites that serve business goals. Technical SEO expert and web developer sharing trends, experiments, and real-world takeaways" />
<meta property="og:url" content="https://webliakh.com" />
<meta property="og:site_name" content="webliakh.com" />
<meta property="og:image" content="{{ asset('img/maksim_liakh.jpeg') }}" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Technical SEO & Web Development Insights - Web Liakh">
<meta name="twitter:description" content="Explore practical insights on building faster, more visible websites that serve business goals. Technical SEO expert and web developer sharing trends, experiments, and real-world takeaways">
<meta name="twitter:image" content="{{ asset('img/maksim_liakh.jpeg') }}">
@endsection

@section('content')
<section class="section-lg">
    <div class="container">
        <div class="row g-5">
            <div class="col-12 col-xl-10 col-xxl-8">
                <h1 class="hero-text">
                    <span>Web Liakh</span>
                    <span class="stroke-text">Web for results</span>
                </h1>
                <div class="row g-4 mt-md-1 mt-lg-2">
                    <div class="col-12 col-md-8">
                        <p>A personal hub for web and SEO thinking - trends, technical notes, and actionable commentary rooted in hands-on experience and curiosity. Interested in a conversation or want to share your perspective?</p>
                    </div>
                    <div class="col-12 col-md-4">
                        <a class="button button-lg" href="{{ url('/contact') }}">Contact</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xxl-4 text-xxl-end">
                <img class="img-mask-1" src="{{ asset('img/maksim_liakh.jpeg') }}" fetchpriority="high" alt="Maxim Liakh, author of the website webliakh.com">
            </div>
        </div>
    </div>
</section>

<section class="section-lg pt-0">
    <div class="container">
        <h2 class="display-4 mb-4">Areas of expertise</h2>
        <div class="row g-4 g-xxl-5 icon-3xl">
            <div class="col-12 col-lg-6">
                <div class="order-box">
                    <div class="order">
                        <span class="display-4 fw-semi-bold stroke-text">01</span>
                    </div>
                    <div>
                        <h3>SEO</h3>
                        <p>Technical SEO is my core — six+ years optimizing architecture, indexing, and site moves through data-led experiments. Broad domain experience and hands-on migrations mean I tackle both routine issues and unusual edge cases, identify growth points for projects</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="order-box">
                    <div class="order">
                        <span class="display-4 fw-semi-bold stroke-text">02</span>
                    </div>
                    <div>
                        <h3>Web Dev</h3>
                        <p>I’ve been building websites for over five years, developing in PHP (Laravel, WordPress), HTML, CSS, and JavaScript. I design and implement solutions that both serve business goals and support strong SEO performance, boost conversions, and scalability</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-lg pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                <h2 class="display-3 fw-medium">My stack and technologies</h2>
                <p>Every tool in this stack shares a single purpose: uncovering a website's weak spots and specific issues hidden from plain sight — from indexing problems to loading speed bottlenecks that directly affect search rankings. Whether it's content rendering in search results, a technical failure in analytics, or a bug in the code, each one is designed to detect its own type of malfunction</p>
            </div>
        </div>
        <div class="row g-4 g-xxl-5 mt-4">
            <div class="table-responsive-primary">
                <table class="table-primary table-scrollable">
                    <thead>
                        <tr>
                            <th scope="col">Category</th>
                            <th scope="col">Technologies</th>
                            <th scope="col">Use cases</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Performance & Core Web Vitals</th>
                            <td>PageSpeed Insights, Lighthouse, GTmetrix, Chrome UX Report (CrUX), Cloudflare Observatory</td>
                            <td>Largest Contentful Paint (LCP) optimization; Cumulative Layout Shift (CLS) remediation; Interaction to Next Paint (INP) analysis; real-user monitoring (RUM) vs lab data correlation; performance budget enforcement</td>
                        </tr>
                        <tr>
                            <th scope="row">Technical SEO & Crawling</th>
                            <td>Screaming Frog, JavaScript rendering audit (Chrome DevTools), Clarity, Logs, W3 validator</td>
                            <td>Scale crawl analysis with custom extraction rules; JavaScript indexability audit; crawl budget optimization; identification of orphan pages and redirect chains; log file analysis for bot behavior patterns</td>
                        </tr>
                        <tr>
                            <th scope="row">Analytics & Data Intelligence</th>
                            <td>Google Analytics 4, Google Search Console, Bing Webmaster Tools, Yandex Webmaster, Looker Studio, BigQuery</td>
                            <td>Cross-domain tracking setup; custom GA4 events for SEO engagement; BigQuery + GSC data blending for query-level CTR analysis; automated anomaly detection in organic traffic; attribution modeling</td>
                        </tr>
                        <tr>
                            <th scope="row">Rank Tracking & SERP Intelligence</th>
                            <td>Ahrefs, SEMrush, SERP API</td>
                            <td>SERP feature tracking (featured snippets, PAA, video carousels); competitor SERP share of voice analysis; geo-specific rank monitoring; API-driven daily position tracking at scale; SERP volatility analysis</td>
                        </tr>
                        <tr>
                            <th scope="row">Content Optimization & Research</th>
                            <td>Ahrefs Content Explorer, SEMrush Topic Research, AlsoAsked, AnswerThePublic</td>
                            <td>Content gap analysis against top-ranking competitors; NLP-driven content brief creation; topical authority mapping; search intent classification; content decay detection and refresh prioritization</td>
                        </tr>
                        <tr>
                            <th scope="row">Structured Data & Semantic SEO</th>
                            <td>Schema.org vocabulary, JSON-LD, Google's Rich Results Test, Schema Markup Validator, Microdata</td>
                            <td>Custom schema implementation (Article, Product, FAQ, HowTo, Event, JobPosting); entity optimization for Knowledge Graph; dynamic schema generation server-side; schema error monitoring and validation at scale</td>
                        </tr>
                        <tr>
                            <th scope="row">SEO Automation & Engineering</th>
                            <td>AI skills, Google Apps Script, Regex, cURL, Postman, Zenno</td>
                            <td>Automated meta title/description generation; bulk hreflang validation scripts; internal linking opportunity detection via NLP; automated broken link monitoring; SEO test automation in CI/CD pipelines</td>
                        </tr>
                        <tr>
                            <th scope="row">Back-end & CMS</th>
                            <td>PHP, WordPress, Laravel, Node.js, Python, SQL (MySQL, PostgreSQL), REST API, GraphQL</td>
                            <td>Server-side rendering (SSR) audit, CMS SEO-optimization, database-driven content analysis, API-first architecture review, dynamic rendering implementation</td>
                        </tr>
                        <tr>
                            <th scope="row">Front-end & Frameworks</th>
                            <td>HTML5, CSS3, JavaScript (ES6+), TypeScript, React, Vue.js, Next.js</td>
                            <td>SPA SEO audit, hydration issues detection, critical CSS optimization, lazy loading implementation, JS-framework indexability analysis</td>
                        </tr>
                        <tr class="gray">
                            <th scope="row"><em>Other</em></th>
                            <td>-</td>
                            <td><em>For various other goals and tasks, tools and solutions are selected on a case-by-case basis depending on project requirements, client infrastructure, and specific SEO challenges</em></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection