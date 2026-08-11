@extends('layouts.ruapp')

@section('metaTags')
<title>Техническое SEO & Web разработка - Web Liakh</title>
<meta name="description" content="Узнай практические советы по созданию более быстрых и заметных веб-сайтов, отвечающих бизнес-целям. Технический SEO-эксперт и веб-разработчик делятся мыслями, экспериментами и практическим опытом">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/ru" />

<link rel="alternate" hreflang="en" href="https://webliakh.com" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com" />

<meta property="og:locale" content="ru" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Техническое SEO & Web разработка - Web Liakh" />
<meta property="og:description" content="Узнай практические советы по созданию более быстрых и заметных веб-сайтов, отвечающих бизнес-целям. Технический SEO-эксперт и веб-разработчик делятся мыслями, экспериментами и практическим опытом" />
<meta property="og:url" content="https://webliakh.com/ru" />
<meta property="og:site_name" content="webliakh.com" />
<meta property="og:image" content="{{ asset('img/maksim_liakh.jpeg') }}" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Техническое SEO & Web разработка - Web Liakh">
<meta name="twitter:description" content="Узнай практические советы по созданию более быстрых и заметных веб-сайтов, отвечающих бизнес-целям. Технический SEO-эксперт и веб-разработчик делятся мыслями, экспериментами и практическим опытом">
<meta name="twitter:image" content="{{ asset('img/maksim_liakh.jpeg') }}">
@endsection

@section('content')
<section class="section-lg">
    <div class="container">
        <div class="row g-5">
            <div class="col-12 col-xl-10 col-xxl-8">
                <h1 class="hero-text">
                    <span>Web Liakh</span>
                    <span class="stroke-text">Веб для роста</span>
                </h1>
                <div class="row g-4 mt-md-1 mt-lg-2">
                    <div class="col-12 col-md-8">
                        <p>Личный хаб про WEB и SEO идеи - тренды, технические заметки и полезные комментарии, основанные на реальном опыте. Хочешь пообщатся или поделится своим мнением?</p>
                    </div>
                    <div class="col-12 col-md-4">
                        <a class="button button-lg" href="{{ url('/ru/contact') }}">Связаться</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xxl-4 text-xxl-end">
                <img class="img-mask-1" src="{{ asset('img/maksim_liakh.jpeg') }}" fetchpriority="high" alt="Максим Лях, автор сайта webliakh.com">
            </div>
        </div>
    </div>
</section>

<section class="section-lg pt-0">
    <div class="container">
        <h2 class="display-4 mb-4">Чем я занимаюсь</h2>
        <div class="row g-4 g-xxl-5 icon-3xl">
            <div class="col-12 col-lg-6">
                <div class="order-box">
                    <div class="order">
                        <span class="display-4 fw-semi-bold stroke-text">01</span>
                    </div>
                    <div>
                        <h3>SEO</h3>
                        <p>6+ лет продвигаю сайты, оптимизирую структуру, улучшаю индексирование и многое другое. Широкий опыт разных сфер и постоянное изучение тенденций поисковых выдач позволяют решать редкие кейсы и находить точки роста</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="order-box">
                    <div class="order">
                        <span class="display-4 fw-semi-bold stroke-text">02</span>
                    </div>
                    <div>
                        <h3><b>Веб</b> разработка</h3>
                        <p>5+ лет занимаюсь разработкой сайтов: PHP (Laravel, WordPress), HTML, CSS и JavaScript. Реализую комплексные технические решения, которые учитывают бизнес‑цели, улучшают SEO, повышают конверсии и обеспечивают масштабируемость</p>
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
                <h2 class="display-3 fw-medium">Используемые технологии</h2>
                <p>Все перечисленные технологии объединяет одна цель — находить слабые места сайта и конкретные ошибки, невидимые на первый взгляд: от проблем с индексацией до узких мест в скорости загрузки, которые напрямую влияют на позиции в поиске. Будь то отображение контента в выдаче, технический сбой в аналитике или ошибка в коде — каждый инструмент нацелен на выявление своего типа неисправности.</p>
            </div>
        </div>
        <div class="row g-4 g-xxl-5 mt-4">
            <div class="table-responsive-primary">
                <table class="table-primary table-scrollable">
                    <thead>
                        <tr>
                            <th scope="col">Категория</th>
                            <th scope="col">Технологии</th>
                            <th scope="col">Варианты использования</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Производительность и Core Web Vitals</th>
                            <td>PageSpeed Insights, Lighthouse, GTmetrix, Chrome UX Report (CrUX), Cloudflare Observatory</td>
                            <td>Оптимизация "Largest Contentful Paint" (LCP); устранение "Cumulative Layout Shift" (CLS); анализ "Interaction to Next Paint" (INP); корреляция данных реального пользовательского мониторинга (RUM) и лабораторных замеров; контроль бюджета производительности</td>
                        </tr>
                        <tr>
                            <th scope="row">Техническое SEO & Краулинг</th>
                            <td>Screaming Frog, аудит JavaScript рендеринга (Chrome DevTools), Clarity, Логи, W3-валидатор</td>
                            <td>Масштабный анализ краулинга с пользовательскими правилами извлечения данных; аудит индексируемости JavaScript; оптимизация краулингового бюджета; выявление страниц-одиночек и цепочек редиректов; анализ лог-файлов для изучения поведения ботов</td>
                        </tr>
                        <tr>
                            <th scope="row">Аналитика & Работа с данными</th>
                            <td>Google Analytics 4, Google Search Console, Bing Webmaster Tools, Яндекс Вебмастер, Looker Studio, BigQuery</td>
                            <td>Настройка кросс-доменного отслеживания; пользовательские события GA4 для оценки SEO-вовлечённости; объединение данных BigQuery + GSC для анализа CTR на уровне запросов; автоматическое выявление аномалий в органическом трафике; моделирование атрибуции</td>
                        </tr>
                        <tr>
                            <th scope="row">Мониторинг позиций и анализ поисковой выдачи</th>
                            <td>Ahrefs, SEMrush, SERP API</td>
                            <td>Отслеживание расширенных результатов (избранные сниппеты, PAA, видеокарусели); анализ конкурентов в поиске; геозависимый мониторинг позиций; массовое ежедневное отслеживание позиций через API; анализ волатильности выдачи</td>
                        </tr>
                        <tr>
                            <th scope="row">Оптимизация и Исследование контента</th>
                            <td>Ahrefs Content Explorer, SEMrush Topic Research, AlsoAsked, AnswerThePublic</td>
                            <td>Анализ контентных пробелов по сравнению с топовыми конкурентами; создание контент-брифов на основе NLP; создание тематического авторитета; классификация поискового интента; выявление устаревшего контента и приоритизация обновлений</td>
                        </tr>
                        <tr>
                            <th scope="row">Структурированные данные & Семантическое SEO</th>
                            <td>Schema.org vocabulary, JSON-LD, Google's Rich Results Test, Schema Markup Validator, Microdata</td>
                            <td>Реализация кастомной микроразметки (Article, Product, FAQ, HowTo, Event, JobPosting); оптимизация сущностей для Knowledge Graph; динамическая генерация разметки на стороне сервера; мониторинг и валидация ошибок микроразметки в масштабе</td>
                        </tr>
                        <tr>
                            <th scope="row">Автоматизация SEO</th>
                            <td>AI skills, Google Apps Script, Regex, cURL, Postman, Zenno</td>
                            <td>Автоматическая генерация мета-заголовков и описаний; скрипты массовой валидации hreflang; выявление возможностей для внутренней перелинковки через NLP; автоматический мониторинг битых ссылок; SEO-автоматизация тестирования</td>
                        </tr>
                        <tr>
                            <th scope="row">Back-end & CMS</th>
                            <td>PHP, WordPress, Laravel, Node.js, Python, SQL (MySQL, PostgreSQL), REST API, GraphQL</td>
                            <td>Аудит серверного рендеринга (SSR); SEO-оптимизация CMS; анализ контента на основе данных из базы; аудит архитектуры API-first; имплементация динамического рендеринга</td>
                        </tr>
                        <tr>
                            <th scope="row">Front-end & Frameworks</th>
                            <td>HTML5, CSS3, JavaScript (ES6+), TypeScript, React, Vue.js, Next.js</td>
                            <td>SEO-аудит одностраничных приложений (SPA); выявление проблем гидратации; оптимизация критического CSS; имплементация ленивой загрузки; анализ индексируемости JS-фреймворков</td>
                        </tr>
                        <tr>
                            <th scope="row"><em>Другое</em></th>
                            <td>-</td>
                            <td><em>Для различных других целей и задач инструменты и решения подбираются индивидуально в зависимости от требований проекта, инфраструктуры клиента и специфических ситуация</em></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection