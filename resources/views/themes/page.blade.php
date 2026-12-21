@extends('themes.layout')

@section('seo_title', $page->effective_meta_title)
@section('seo_description', $page->effective_meta_description)
@section('seo_keywords', $page->seo_keywords ?: $site->effective_seo_keywords)
@section('canonical_url', $page->url)
@section('og_type', 'article')

@section('json_ld')
@php
    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => $page->effective_meta_title,
        'description' => $page->effective_meta_description,
        'url' => $page->url,
        'inLanguage' => 'ar',
        'dateModified' => $page->updated_at?->toIso8601String(),
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => $site->business_name,
            'url' => $site->public_url,
        ],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'الرئيسية',
                'item' => $site->public_url,
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $page->title,
                'item' => $page->url,
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($pageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<!-- Page Navbar -->
<nav class="bg-white sticky top-0 z-30 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <div class="flex items-center gap-3">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-10 w-auto">
            @else
                <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center font-bold text-lg">
                    {{ mb_substr($site->business_name, 0, 1) }}
                </div>
            @endif
            <div>
                <a href="{{ $site->public_url }}" class="font-extrabold text-lg text-slate-900 block leading-tight hover:text-slate-700 transition">{{ $site->business_name }}</a>
                @if($site->tagline)
                    <span class="text-[11px] text-slate-500 block">{{ Str::limit($site->tagline, 45) }}</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden md:flex items-center gap-4 text-xs font-semibold text-slate-600 ml-2">
                <a href="{{ $site->public_url }}#about" class="hover:text-primary transition">من نحن</a>
                <a href="{{ $site->public_url }}#products" class="hover:text-primary transition">المنتجات والخدمات</a>
                <a href="{{ $site->public_url }}#contact" class="hover:text-primary transition">تواصل معنا</a>
                @foreach($site->publishedPages->where('show_in_nav', true)->take(3) as $navPage)
                    <a href="{{ $navPage->url }}" class="{{ $navPage->id === $page->id ? 'text-primary font-bold' : 'hover:text-primary' }} transition">{{ $navPage->title }}</a>
                @endforeach
            </div>

            <a href="{{ $site->public_url }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 px-3 py-2 rounded-xl transition">
                <i class="fa-solid fa-house text-[11px]"></i>
                <span>العودة للرئيسية</span>
            </a>

            @if($site->whatsapp)
                <a href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>واتساب</span>
                </a>
            @endif
        </div>
    </div>
</nav>

<!-- Page Content Section -->
<div class="py-12 lg:py-16 bg-slate-50 min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="{{ $site->public_url }}" class="hover:text-slate-700 transition">الرئيسية</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">{{ $page->title }}</span>
        </div>

        <!-- Article Card -->
        <article class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 space-y-8">
            <header class="border-b border-slate-100 pb-6 space-y-2">
                <h1 class="text-2xl sm:text-4xl font-black text-slate-900 leading-tight">
                    {{ $page->title }}
                </h1>
                <div class="flex items-center gap-4 text-xs text-slate-400">
                    <span><i class="fa-regular fa-clock ml-1"></i> آخر تحديث: {{ $page->updated_at->format('Y-m-d') }}</span>
                    <span><i class="fa-solid fa-globe ml-1"></i> {{ $site->business_name }}</span>
                </div>
            </header>

            <!-- Body text with formatted paragraphs -->
            <div class="prose max-w-none text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
                {!! nl2br(e($page->content)) !!}
            </div>
        </article>

        <!-- Other Pages in Site -->
        @php
            $otherPages = $site->pages()->where('id', '!=', $page->id)->where('is_published', true)->get();
        @endphp
        @if($otherPages->count() > 0)
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80">
                <h4 class="font-bold text-xs text-slate-900 mb-3">صفحات تعريفية أخرى:</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($otherPages as $op)
                        <a href="{{ $op->url }}" class="text-xs text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-xl font-semibold transition">
                            {{ $op->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Footer -->
<footer class="bg-slate-950 text-slate-500 text-xs py-8 border-t border-slate-900 text-center">
    <div class="max-w-7xl mx-auto px-4 space-y-2">
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ $site->business_name }}</p>
    </div>
</footer>
@endsection
