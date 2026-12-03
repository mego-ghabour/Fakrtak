@if($site->isSectionVisible('gallery', true) && !empty($site->gallery_items))
@php
    $skin = $site->theme_skin;
    $galleryItems = $site->gallery_items;
    $isFeatured = ($skin['gallery_variant'] ?? 'grid') === 'featured' && count($galleryItems) >= 3;
@endphp
<!-- Gallery Section -->
<section id="gallery" class="py-16 lg:py-24 relative" style="background-color: var(--gallery-bg); color: var(--gallery-text); border-top: 1px solid var(--gallery-border);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 text-right">
            <div class="space-y-2 max-w-2xl">
                <span class="text-xs font-bold text-primary block">معرض الصور والأعمال</span>
                <h2 class="text-2xl sm:text-3xl font-black" style="color: var(--gallery-text);">
                    جولة مصورة في أعمالنا وخدماتنا
                </h2>
            </div>
            <p class="text-sm max-w-md" style="color: var(--gallery-muted);">
                لقطات واقعية من أحدث مشاريعنا وتجهيزاتنا، اضغط على أي صورة للتكبير.
            </p>
        </div>

        @if($isFeatured)
            <!-- Asymmetric Featured Bento Gallery -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                @php $firstPhoto = $galleryItems[0]; @endphp
                <div class="lg:col-span-6 group relative {{ $skin['radius'] }} overflow-hidden aspect-[4/3] lg:aspect-auto lg:min-h-[380px] cursor-pointer"
                     style="background-color: var(--gallery-card); border: 1px solid var(--gallery-border);"
                     onclick="openLightbox('{{ $firstPhoto['url'] }}', '{{ addslashes($firstPhoto['caption'] ?? $site->business_name) }}')">
                    <img src="{{ $firstPhoto['url'] }}"
                         alt="{{ $firstPhoto['caption'] ?? $site->business_name }}"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-5">
                        <div class="flex items-center justify-between text-white gap-2">
                            <span class="text-sm font-bold truncate">{{ $firstPhoto['caption'] ?? $site->business_name }}</span>
                            <span class="w-9 h-9 {{ $skin['btn_radius'] }} bg-white/20 flex items-center justify-center text-xs shrink-0">
                                <i class="fa-solid fa-expand"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 grid grid-cols-2 gap-5">
                    @foreach(array_slice($galleryItems, 1) as $photo)
                        <div class="group relative {{ $skin['radius'] }} overflow-hidden aspect-[4/3] cursor-pointer transition-transform duration-300 hover:-translate-y-0.5"
                             style="background-color: var(--gallery-card); border: 1px solid var(--gallery-border);"
                             onclick="openLightbox('{{ $photo['url'] }}', '{{ addslashes($photo['caption'] ?? $site->business_name) }}')">
                            <img src="{{ $photo['url'] }}"
                                 alt="{{ $photo['caption'] ?? $site->business_name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4">
                                <div class="flex items-center justify-between text-white gap-2">
                                    <span class="text-xs font-semibold truncate">{{ $photo['caption'] ?? $site->business_name }}</span>
                                    <span class="w-8 h-8 {{ $skin['btn_radius'] }} bg-white/20 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-expand"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- Standard Grid Gallery -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($galleryItems as $photo)
                    <div class="group relative {{ $skin['radius'] }} overflow-hidden aspect-[4/3] cursor-pointer transition-transform duration-300 hover:-translate-y-0.5"
                         style="background-color: var(--gallery-card); border: 1px solid var(--gallery-border);"
                         onclick="openLightbox('{{ $photo['url'] }}', '{{ addslashes($photo['caption'] ?? $site->business_name) }}')">

                        <img src="{{ $photo['url'] }}"
                             alt="{{ $photo['caption'] ?? $site->business_name }}"
                             loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">

                        <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4">
                            <div class="flex items-center justify-between text-white gap-2">
                                <span class="text-xs font-semibold truncate">
                                    {{ $photo['caption'] ?? $site->business_name }}
                                </span>
                                <span class="w-8 h-8 {{ $skin['btn_radius'] }} bg-white/20 flex items-center justify-center text-xs shrink-0">
                                    <i class="fa-solid fa-expand"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Lightbox Modal -->
<div id="gallery-lightbox" class="fixed inset-0 z-50 bg-slate-950/95 hidden items-center justify-center p-4 transition-opacity duration-300">
    <button type="button" onclick="closeLightbox()" aria-label="إغلاق" class="absolute top-6 left-6 text-white/80 hover:text-white text-xl w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="max-w-5xl max-h-[90vh] flex flex-col items-center">
        <img id="lightbox-img" src="" alt="Gallery Image" class="max-w-full max-h-[80vh] object-contain rounded-2xl border border-white/10">
        <p id="lightbox-caption" class="text-slate-200 text-sm font-semibold mt-4 text-center"></p>
    </div>
</div>

<script>
    function openLightbox(url, caption) {
        var modal = document.getElementById('gallery-lightbox');
        var img = document.getElementById('lightbox-img');
        var cap = document.getElementById('lightbox-caption');
        img.src = url;
        cap.textContent = caption || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        var modal = document.getElementById('gallery-lightbox');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });

    document.getElementById('gallery-lightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });
</script>
@endif
