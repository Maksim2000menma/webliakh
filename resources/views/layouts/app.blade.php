<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">

    @yield('metaTags')

    <link href="{{ asset('img/favicon.png') }}" rel="shortcut icon">

    <meta name="google-site-verification" content="qRam4mzzwmlIzzsjXfA-WDTJ-cGxQ4A9wQlebVjp200" />
    <meta name="msvalidate.01" content="8D096A6D9D6ECE61527975EC08B79985" />
    <meta name="yandex-verification" content="0ce51b8e7a1c92f3" />

    <link href="{{ asset('plugins/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <!-- <link href="{{ asset('plugins/magnific-popup/magnific-popup.min.css') }}" rel="stylesheet"> -->
    <!-- <link href="{{ asset('plugins/swiper/swiper-bundle.min.css') }}" rel="stylesheet"> -->
    <!-- <link href="{{ asset('plugins/scrollcue/scrollcue.css') }}" rel="stylesheet"> -->
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">

    <link href="{{ asset('plugins/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/fontawesome/css/all.css') }}" rel="stylesheet">
</head>

<body class="theme-light">
    <header class="header with-placeholder">
        <div class="container-fluid">
            <div class="header-logo">
                <a href="{{ url('/') }}"><span class="h4 letter-spacing-1">Web Liakh</span></a>
            </div>
            <div class="header-menu">
                <ul class="nav">
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/expireddomains') }}" class="nav-link">Expired Domains</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/articles') }}" class="nav-link">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/contact') }}" class="nav-link">Contact Me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"><i style="font-size: 15px;" class="bi bi-globe-americas"></i></a>
                        <ul style="width: 84px;" class="nav-dropdown">
                            <li class="nav-dropdown-item"><a class="nav-dropdown-link" href="{{ url('/ru') }}">RU</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="isMobile">
                    <hr />
                    <p class="mb-3">Hi, I'm Maksim Liakh, an experienced seo engineer and web developer.<br /> I know how to <b>solve any website related problem</b>!</p>
                    <p>Email: <a href="mailto:maksim.liakh.dev@gmail.com">maksim.liakh.dev@gmail.com</a></p>
                </div>
                <button id="menu-close" aria-label="Close menu" class="button-circle button-circle-sm">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <button class="menu-toggle">
                Menu
                <span></span>
            </button>
        </div>
    </header>

    @yield('content')

    <footer>
        <div class="section-box">
            <div class="section-sm bg-lighter border-radius-1">
                <div class="container">
                    <div class="row g-4 g-lg-5">
                        <div class="col-12 col-lg-4">
                            <h2 class="uppercase letter-spacing-1">Web Liakh</h2>
                            <p>Exploring how to build faster, more visible websites that serve business goals and perform in search</p>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <span class="sm-heading">Email:</span>
                            <span class="h3 letter-spacing-1 contact-heading" style="word-break: break-word;">
                                <a href="mailto:maksim.liakh.dev@gmail.com">maksim.liakh.dev@gmail.com</a>
                            </span>
                            <p>I'm always ready to talk</p>
                        </div>
                        <div class="col-12 col-md-6 col-lg-2">
                            <span class="sm-heading">Follow me:</span>
                            <ul class="list-inline mt-2">
                                <li>
                                    <a class="button-circle" href="https://linkedin.com/in/maksim-liakh" target="_blank"><i class="bi bi-linkedin"></i></a>
                                </li>
                                <li>
                                    <a class="button-circle" href="https://www.instagram.com/menma.2000" target="_blank"><i class="bi bi-instagram"></i></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-6 col-lg-2">
                            <span class="sm-heading">Phone:</span>
                            <span class="h3 contact-heading">[null]</span>
                            <p>Sorry, I don't like it when people call me</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="py-4 pb-lg-5">
            <div class="container">
                <div class="row g-2">
                    <div class="col-12 col-md-6 text-center text-md-start">
                        <p>&copy; 2026, All Rights Reserved.</p>
                    </div>
                    <div class="col-12 col-md-6 text-center text-md-end">
                        <ul class="list-inline-dot">
                            <li><a class="link-hover" href="{{ url('/expireddomains') }}">Expired Domains</a></li>
                            <li><a class="link-hover" href="{{ url('/contact') }}">Contact</a></li>
                            <li>| Lang: <a class="link-hover" href="{{ url('/ru') }}">RU</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="scrolltotop">
        <a class="button-circle" href="#">
            <i class="bi bi-arrow-up"></i>
        </a>
    </div>

    <!-- Background Vertical lines -->
    <div class="bg-lines">
        <div class="bg-line-1"></div>
        <div class="bg-line-2"></div>
        <div class="bg-line-3"></div>
        <div class="bg-line-4"></div>
        <div class="bg-line-5"></div>
    </div>
    <!-- end Background Vertical lines -->

    <script src="{{ asset('plugins/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/plugins.js') }}"></script>
    <script src="{{ asset('js/functions.js') }}"></script>

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m, e, t, r, i, k, a) {
            m[i] = m[i] || function() {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
        })(window, document, 'script', 'https://mc.webvisor.org/metrika/tag_ww.js?id=110601472', 'ym');
        ym(110601472, 'init', {
            ssr: true,
            clickmap: true,
            ecommerce: "dataLayer",
            referrer: document.referrer,
            url: location.href,
            accurateTrackBounce: true,
            trackLinks: true
        });
    </script> <noscript>
        <div><img src="https://mc.yandex.ru/watch/110601472" style="position:absolute; left:-9999px;" alt="" /></div>
    </noscript> <!-- /Yandex.Metrika counter -->
</body>

</html>