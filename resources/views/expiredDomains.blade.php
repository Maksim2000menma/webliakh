@extends('layouts.app')

@section('metaTags')
<title>Expired Domains — Updated Every Day</title>
<meta name="description" content="List of drop domains with filtering and pagination. Search expired domains across multiple TLDs with daily updates. Get the domain metrics you need to decide quickly.">
<meta name="robots" content="index, follow" />

<link rel="canonical" href="https://webliakh.com/expireddomains" />

<link rel="alternate" hreflang="en" href="https://webliakh.com/expireddomains" />
<link rel="alternate" hreflang="ru" href="https://webliakh.com/ru/expireddomains" />
<link rel="alternate" hreflang="x-default" href="https://webliakh.com/expireddomains" />

<meta property="og:locale" content="ru" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Expired Domains — Updated Every Day" />
<meta property="og:description" content="List of drop domains with filtering and pagination. Search expired domains across multiple TLDs with daily updates. Get the domain metrics you need to decide quickly" />
<meta property="og:url" content="https://webliakh.com/expireddomains" />
<meta property="og:site_name" content="webliakh.com" />

<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="webliakh.com">
<meta name="twitter:title" content="Expired Domains — Updated Every Day">
<meta name="twitter:description" content="List of drop domains with filtering and pagination. Search expired domains across multiple TLDs with daily updates. Get the domain metrics you need to decide quickly">
@endsection

@section('content')
<div class="section-sm pt-4">
    <div class="container">
        <div class="swiper-wrapper">
            <div class="swiper-slide swiper-slide-active" role="group">
                <div class="testimonial-box">
                    <div class="testimonial-content">
                        <p class="fs-4 fw-normal fst-italic line-height-140">Hi, <b>this functionality is in the active development phase</b>, additional features will be added soon, so visit the site later and check the updates!</p>
                        <div class="mt-4">
                            <b class="h3 heading">Maksim Liakh</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-box">
    <div class="section bg-lighter border-radius-1">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-12 col-lg-12">
                    <h1 class="mb-4">Expired Domains Search — Find Dropped & Expiring Domain Names Daily</h1>
                    <p class="mb-2">Every day, tens of thousands of domain names expire. Most owners forget to renew, abandon projects, or simply move on. For SEO professionals, marketers, and domain investors, these <strong>expired domains</strong> represent a hidden asset class: built-in backlinks, existing authority, type-in traffic, and brand recognition that would take years to develop from scratch.</p>

                    <p class="mb-4">My expired domain search tool aggregates daily lists of <strong>deleted domains</strong> across multiple TLDs — updated every day so you never miss an opportunity.</p>
                    <hr />


                    @if(!empty($apiError))
                    <div class="alert alert-danger">
                        {{ $apiError }}
                    </div>
                    @endif

                    <form method="GET" action="{{ url()->current() }}" class="mb-4">
                        <div class="row g-3">

                            <div class="col-md-3">
                                <label for="domain" class="form-label">Search</label>
                                <input
                                    type="text"
                                    name="domain"
                                    id="domain"
                                    style="height: 38px; border: 1px solid #dee2e6; box-shadow: none;"
                                    class="form-control mb-0"
                                    placeholder="Text here ..."
                                    value="{{ request('domain', $filters['domain'] ?? '') }}">
                            </div>

                            <div class="col-md-2">
                                <label for="per_page" class="form-label">Item on page</label>
                                <select name="per_page" id="per_page" class="form-select">
                                    @foreach([15, 30, 50, 100] as $perPage)
                                    <option value="{{ $perPage }}" {{ (int)request('per_page', $filters['per_page'] ?? 30) === $perPage ? 'selected' : '' }}>
                                        {{ $perPage }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="sort_by" class="form-label">Sort by</label>
                                <select name="sort_by" id="sort_by" class="form-select">
                                    <option value="domain" {{ request('sort_by', $filters['sort_by'] ?? 'created_at') === 'domain' ? 'selected' : '' }}>Domain</option>
                                    <option value="created_at" {{ request('sort_by', $filters['sort_by'] ?? 'created_at') === 'created_at' ? 'selected' : '' }}>Created at</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="sort_dir" class="form-label mobile-dNone">&nbsp;</label>
                                <select name="sort_dir" id="sort_dir" class="form-select">
                                    <option value="asc" {{ request('sort_dir', $filters['sort_dir'] ?? 'desc') === 'asc' ? 'selected' : '' }}>ASC (ascending)</option>
                                    <option value="desc" {{ request('sort_dir', $filters['sort_dir'] ?? 'desc') === 'desc' ? 'selected' : '' }}>DESC (descending)</option>
                                </select>
                            </div>

                            <div class="col-md-3 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Apply
                                </button>

                                <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <p class="mb-4">
                        @if($domains)
                        Domains found: <strong>{{ $domains->total() }}</strong>
                        @endif
                    </p>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Domain</th>
                                    <th title="Domain Authority" scope="col">DA</th>
                                    <th title="Page Authority" scope="col">PA</th>
                                    <th title="Spam Score" scope="col">SS</th>
                                    <th title="Yandex Iks" scope="col">YI</th>
                                    <th style="min-width: 100px;" title="Link for web archive" scope="col">Archive</th>
                                    <th style="min-width: 120px;" title="Site where it is cheapest to buy a domain name" scope="col">Cheaper in</th>
                                    {{-- <th scope="col">Info</th> --}}
                                    <th style="text-align: right;" title="Date added inside" scope="col">Date added</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($domains as $index => $item)
                                @php
                                $info = $item['info'] ?? null;
                                $decodedInfo = null;

                                if (is_string($info)) {
                                $json = json_decode($info, true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                                $decodedInfo = $json;
                                }
                                } elseif (is_array($info)) {
                                $decodedInfo = $info;
                                }

                                $da = $decodedInfo['da'] ?? $decodedInfo['DA'] ?? '—';
                                $pa = $decodedInfo['pa'] ?? $decodedInfo['PA'] ?? '—';
                                $ss = $decodedInfo['ss'] ?? $decodedInfo['SS'] ?? '—';
                                $archive = $decodedInfo['archive'] ?? $decodedInfo['Archive'] ?? '—';

                                // --- Cheap by logic ---
                                $cheapLink = '';
                                $cheapLogo = '';
                                if (!empty($item['domain'])) {
                                $domainParts = explode('.', $item['domain']);
                                $tld = strtolower(end($domainParts));

                                switch ($tld) {
                                case 'ru':
                                $cheapLink = 'https://www.reg.ru/buy/domains/?query=' . urlencode($item['domain']) . '&place_of_order=main-search';
                                $cheapLogo = '/img/logo/regrulogo.webp';
                                break;
                                case 'com':
                                $cheapLink = 'https://domains.cloudflare.com/?domain=' . urlencode($item['domain']);
                                $cheapLogo = '/img/logo/cloudflare-logo.png';
                                break;
                                case 'by':
                                $cheapLink = 'https://hoster.by/service/domains/?domain_name=' . urlencode($item['domain']);
                                $cheapLogo = '/img/logo/hoster_logo.png';
                                break;
                                case 'kz':
                                $cheapLink = 'https://www.ps.kz/domains/check?domain=' . urlencode($item['domain']);
                                $cheapLogo = '/img/logo/pskz-logo.png';
                                break;
                                case 'info':
                                $cheapLink = 'https://www.namecheap.com/domains/registration/results/?domain=' . urlencode($item['domain']);
                                $cheapLogo = '/img/logo/namecheap_logo.webp';
                                break;
                                case 'org':
                                case 'net':
                                $cheapLink = 'https://www.domain.com/v2/checkout/domain/domain-search-results?domainName=' . urlencode($item['domain']);
                                $cheapLogo = '/img/logo/domain-com-logo.webp';
                                break;
                                default:
                                $cheapLink = 'https://www.godaddy.com/en-ph/domainsearch/find?domainToCheck=' . urlencode($item['domain']);
                                $cheapLogo = '/img/logo/godaddy-logo.png';
                                break;
                                }
                                }
                                @endphp

                                <tr>
                                    <td>
                                        @if(!empty($item['domain']))
                                        {{ $item['domain'] }}
                                        @else
                                        —
                                        @endif
                                    </td>

                                    <td>
                                        @if(isset(json_decode($item['info'])->bulkdapa->domain_authority))
                                        {{ json_decode($item['info'])->bulkdapa->domain_authority }}
                                        @else
                                        —
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset(json_decode($item['info'])->bulkdapa->page_authority))
                                        {{ json_decode($item['info'])->bulkdapa->page_authority }}
                                        @else
                                        —
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset(json_decode($item['info'])->bulkdapa->spam_score))
                                        {{ json_decode($item['info'])->bulkdapa->spam_score }}
                                        @else
                                        —
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset(json_decode($item['info'])->yandexIks))
                                        {{ json_decode($item['info'])->yandexIks }}
                                        @else
                                        —
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($item['domain']))
                                        <a style="text-decoration: underline;" target="_blank" href="https://web.archive.org/web/20260000000000*/{{ $item['domain'] }}">preview</a>
                                        @else
                                        —
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($cheapLink))
                                        <a title="Open the link in a new tab" target="_blank" href="{{ $cheapLink }}">
                                            <img src="{{ asset($cheapLogo) }}" style="height:20px;width:auto;">
                                        </a>
                                        @else
                                        —
                                        @endif
                                    </td>

                                    {{--
                                    <td style="max-width: 300px; white-space: normal; word-break: break-word;">
                                        @if(is_array($decodedInfo))
                                        <pre class="mb-0" style="white-space: pre-wrap;">{{ json_encode($decodedInfo, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                                    @else
                                    {{ $item['info'] ?? '—' }}
                                    @endif
                                    </td> --}}

                                    <td style="text-align: right; min-width: 150px;">
                                        @if(!empty($item['created_at']))
                                        {{ \Carbon\Carbon::parse($item['created_at'])->format('d.m.Y H:i') }}
                                        @else
                                        —
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        No data found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($domains)
                    @if($domains->hasPages())
                    <div class="mt-4">
                        {{ $domains->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 offset-lg-1 col-xl-10">
                <h2 class="mt-4">What Are Expired Domains?</h2>

                <p>An <strong>expired domain</strong> is a previously registered domain name whose owner failed to renew it before the expiration date. Once the registration lapses, the domain enters a grace period, then a redemption phase, and eventually becomes available for re-registration or auction.</p>

                <p>Crucially, an expired domain does not automatically lose its digital footprint. If the site had quality content and earned legitimate backlinks, much of that <strong>SEO value</strong> can persist — even after the domain drops. This is why expired domains are actively hunted by:</p>

                <ul class="m-2">
                  <li><strong>SEO agencies</strong> looking to skip the Google sandbox and accelerate rankings</li>
                  <li><strong>Affiliate marketers</strong> building niche authority sites on aged domains</li>
                  <li><strong>Domain investors</strong> flipping high-metric names for profit</li>
                  <li><strong>Brand owners</strong> reclaiming typo variations and defensive assets</li>
                  <li><strong>Local businesses</strong> acquiring geo-specific domains with existing citations</li>
                </ul>


                <h2 class="mt-5">Why Expired Domains Matter for SEO &amp; Business</h2>

                <p>Launching a brand-new domain means starting at zero: no backlinks, no trust signals, no traffic history. Research shows that <strong>over 80% of websites receive negligible organic traffic</strong>, and only a small fraction break into competitive SERPs within the first year.</p>

                <p>An expired domain with a clean history can change that equation. Here is what a well-chosen expired domain can deliver:</p>

                <ul class="m-2">
                  <li><strong>Existing backlink profile</strong> — Inherit links from news outlets, directories, and industry blogs</li>
                  <li><strong>Domain authority &amp; trust flow</strong> — Search engines already recognize the domain as legitimate</li>
                  <li><strong>Residual traffic</strong> — Direct type-in and referral visitors from old bookmarks and links</li>
                  <li><strong>Faster indexing &amp; ranking</strong> — Skip the sandbox effect common to fresh registrations</li>
                  <li><strong>Archive.org history</strong> — Review past content to ensure topical relevance and clean usage</li>
                  <li><strong>Brand equity</strong> — Short, memorable names that were previously developed carry implicit trust</li>
                </ul>

                <p>The key is <strong>due diligence</strong>. Not every expired domain is valuable — some carry spam penalties, toxic backlinks, or trademark conflicts. Our tool surfaces the data you need to separate quality assets from digital landfill.</p>


                <h2 class="mt-5">Types of Expired Domains We Track</h2>

                <p>Not all expired domains are in the same status. Understanding the lifecycle stage determines how (and when) you can acquire the name.</p>

                <h3 class="mt-3">Deleted Domains</h3>
                <p>These domains have completed the full expiration cycle — grace period, redemption, and pending delete — and are <strong>available for immediate registration</strong> at standard prices. They are first-come, first-served. Deleted domains are ideal for quick acquisitions, but the best names get snapped up within seconds of dropping.</p>

                <h3 class="mt-3">Pending Delete Domains</h3>
                <p>A <strong>pending delete domain</strong> is in its final 5-day window before registry removal. It is no longer recoverable by the previous owner and cannot yet be registered by the public. These domains often have the highest SEO value because they are about to drop, and competition is fierce. Savvy investors use backorder services or monitor drop lists to catch them the moment they become available.</p>

                <h3 class="mt-3">Expiring &amp; Auction Domains</h3>
                <p>Before a domain reaches pending delete status, many registrars place it into <strong>expired domain auctions</strong> — platforms like GoDaddy Auctions, NameJet, SnapNames, and DropCatch. These names can be bid on while still in the grace or redemption period. Auction domains are typically more expensive, but they often come with exceptional metrics, established traffic, and clean histories that justify the premium.</p>


                <h2 class="mt-5">The Domain Expiration Lifecycle</h2>

                <p>When a domain expires, it does not immediately become available. ICANN and individual registries enforce a structured timeline — typically <strong>75 to 90 days</strong> from expiration to public availability:</p>

                <ol class="m-2">
                  <li><strong>Active Registration</strong> — The domain is live. Renewal reminders are sent as the expiration date approaches.</li>
                  <li><strong>Expiration &amp; Grace Period (0–45 days)</strong> — The domain expires but can still be renewed by the original owner at the standard price. The website may go offline.</li>
                  <li><strong>Redemption Period (~30 days)</strong> — Only the previous owner can recover the domain, now at a significantly higher redemption fee.</li>
                  <li><strong>Pending Delete (5 days)</strong> — The domain is queued for permanent deletion. No one can register or recover it during this window.</li>
                  <li><strong>Public Availability</strong> — The domain drops and becomes available for new registration on a first-come, first-served basis.</li>
                </ol>

                <p>ccTLDs (country-code domains like .de, .uk, .nl) and new gTLDs (.app, .io, .tech) may follow different rules. Always verify TLD-specific policies before planning an acquisition strategy.</p>


                <h2 class="mt-5">How to Use Expired Domains</h2>

                <p>The value of an expired domain depends entirely on your goals. Here are the most common professional use cases:</p>

                <h3 class="mt-3">Build Authority Sites</h3>
                <p>Launch a niche website or affiliate project on an aged domain with relevant backlinks and topical history. The inherited authority can significantly reduce the time needed to rank for competitive keywords.</p>

                <h3 class="mt-3">301 Redirects</h3>
                <p>Acquire an expired domain in a related niche and implement a <strong>301 redirect</strong> to your primary website. This passes link equity and can boost the target domain's authority — provided the redirect is contextually relevant and the backlink profile is clean.</p>

                <h3 class="mt-3">Private Blog Networks (PBNs)</h3>
                <p>SEO professionals sometimes build networks of aged, authoritative domains to pass ranking power to a money site. This is a high-risk strategy that requires immaculate execution: unique hosting, distinct content footprints, and natural link patterns. Used carelessly, PBNs trigger manual penalties.</p>

                <h3 class="mt-3">Domain Flipping</h3>
                <p>Buy undervalued expired domains with strong metrics, hold or develop them briefly, and resell on marketplaces like Sedo, Afternic, or Dan.com. The profit margin depends on brandability, TLD desirability, and SEO metrics.</p>

                <h3 class="mt-3">Brand Protection</h3>
                <p>Monitor expired variations of your brand name, common typos, and defensive registrations. Letting these fall into competitor or malicious hands can damage reputation and divert traffic.</p>


                <h2 class="mt-5">How to Find High-Value Expired Domains</h2>

                <p>Finding a diamond in the rough requires filtering, not luck. Here is the checklist professionals use when evaluating expired domain names:</p>

                <ul class="m-2">
                  <li><strong>Backlink quality over quantity</strong> — Prefer links from authoritative, relevant sites over mass directory submissions</li>
                  <li><strong>Clean Archive.org history</strong> — Verify the domain was not used for spam, adult content, or malware distribution</li>
                  <li><strong>Topical consistency</strong> — The domain's historical content should align with your intended niche</li>
                  <li><strong>Natural anchor text distribution</strong> — Avoid domains with over-optimized or foreign-language anchor spam</li>
                  <li><strong>No Google penalties</strong> — Check Search Console and index status to ensure the domain is not deindexed or flagged</li>
                  <li><strong>Stable ownership history</strong> — Frequent drops and re-registrations are a red flag</li>
                  <li><strong>Traffic signals</strong> — Residual organic or direct traffic indicates real-world value beyond raw metrics</li>
                </ul>

                <p>Our expired domain search tool lets you filter by TLD, domain length, drop date, and status — so you can focus on names that match your strategy instead of scrolling through raw zone files.</p>


                <h2 class="mt-5">Red Flags to Avoid</h2>

                <p>Not every expired domain is a bargain. Watch for these warning signs:</p>

                <ul class="m-2">
                  <li>History of spam, pharmaceutical, or adult content</li>
                  <li>Excessive foreign-language backlinks unrelated to your target market</li>
                  <li>Drastic topic pivots in Wayback Machine archives</li>
                  <li>Unnatural anchor text patterns or private blog network footprints</li>
                  <li>Frequent ownership changes or repeated drops</li>
                  <li>Blacklist flags in Google Safe Browsing or Spamhaus</li>
                  <li>Trademark conflicts or UDRP dispute history</li>
                </ul>

                <p>When in doubt, run the domain through backlink analysis tools (Ahrefs, Majestic, Moz) and review WHOIS history before committing capital.</p>


                <h2 class="mt-5">Frequently Asked Questions</h2>

                <h3 class="mt-3">What is an expired domain?</h3>
                <p>An expired domain is a previously registered domain name that was not renewed by its owner. After passing through grace and redemption periods, it becomes available for re-registration or auction — often retaining backlinks, authority, and traffic history from its prior use.</p>

                <h3 class="mt-3">How long before an expired domain is available?</h3>
                <p>Typically <strong>75 to 90 days</strong> after the expiration date. The domain moves through a grace period (up to 45 days), a redemption period (~30 days), and a pending delete phase (5 days) before it drops for public registration.</p>

                <h3 class="mt-3">Do expired domains keep their backlinks?</h3>
                <p>Yes — backlinks do not disappear automatically when a domain expires. If the linking pages still exist and the links are still live, the domain retains that equity. However, links can be removed over time, so speed of acquisition and relevance matter.</p>

                <h3 class="mt-3">Are expired domains good for SEO?</h3>
                <p>They can be, but only with proper vetting. An expired domain with a clean history, relevant backlinks, and no penalties can deliver a significant SEO head start. A spam-ridden or penalized domain will harm your project. Always audit before building.</p>

                <h3 class="mt-3">How do I buy an expired domain?</h3>
                <p>Deleted domains can be registered through any standard registrar once they drop. Pending delete and auction domains require backorder services or direct bidding on platforms like GoDaddy Auctions, NameJet, SnapNames, or DropCatch. Act fast — quality names attract multiple buyers.</p>

                <h3 class="mt-3">What is a pending delete domain?</h3>
                <p>A pending delete domain is in the final 5-day window before registry deletion. It is no longer recoverable by the previous owner and not yet available for public registration. These are high-value targets for drop-catch and backorder services.</p>

                <h3 class="mt-3">Can I check a domain's history before buying?</h3>
                <p>Absolutely. Use the <strong>Wayback Machine</strong> to review historical content, <strong>Ahrefs / Majestic / Moz</strong> for backlink analysis, <strong>Google Safe Browsing</strong> for security flags, and <strong>WHOIS history</strong> tools to review past ownership. Never buy blind.</p>
            </div> 
        </div>
    </div>
</div>
<br />

@endsection