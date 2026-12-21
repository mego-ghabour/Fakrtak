{{-- All Tools in One Place - 6 Alternating Animated Rows (Figma node 99:849 & 99:854..859) --}}
@php
    $toolRows = [
        [
            'id' => '99:855',
            'reverse' => false,
            'icon' => 'e4b02153efa12671.svg',
            'title' => 'حرّر موقعك، بدون سطر برمجي.',
            'desc' => 'غيّر النصوص والألوان وترتيب الأقسام، وشاهد أثر تعديلاتك في المعاينة قبل الحفظ.',
            'type' => 'editor',
            'cardTitle' => 'المحرّر المرئي',
            'items' => ['نصوص الصفحة', 'ألوان الهوية', 'ترتيب الأقسام'],
            'previewImg' => '4a36db63f46585a4.png',
        ],
        [
            'id' => '99:856',
            'reverse' => true,
            'icon' => '8c8c8fbb772b1957.svg',
            'title' => 'كتالوج واضح لمنتجاتك وخدماتك.',
            'desc' => 'أضف الصور والأسعار، نظّم الأصناف في تصنيفات، وأظهر أو أخفِ أي منتج أو قسم من لوحة التحكم.',
            'type' => 'list',
            'cardIcon' => '2923a4691079ae13.svg',
            'cardBg' => '#eef2ff',
            'cardTitle' => 'الكتالوج',
            'items' => [
                ['label' => 'المنتجات والخدمات', 'icon' => '5476e4aff9721361.svg'],
                ['label' => 'التصنيفات', 'icon' => '2193ddeb66bc3621.svg'],
                ['label' => 'الصور والأسعار', 'icon' => '2193ddeb66bc3621.svg'],
            ],
        ],
        [
            'id' => '99:857',
            'reverse' => false,
            'icon' => 'd30a8afb56e11b10.svg',
            'title' => 'من المنتج إلى محادثة واتساب.',
            'desc' => 'يفتح زر الطلب محادثةً مع نشاطك على واتساب، برسالة تتضمن اسم الصنف وسعره.',
            'type' => 'list',
            'cardIcon' => '5996335659d1c255.svg',
            'cardBg' => '#e6f7ef',
            'cardTitle' => 'رحلة الطلب',
            'items' => [
                ['label' => 'اختيار المنتج', 'icon' => '9e69e5c7f4966317.svg'],
                ['label' => 'رسالة بتفاصيل الطلب', 'icon' => 'f9973ccedfae297b.svg'],
                ['label' => 'واتساب النشاط', 'icon' => '1e57299898e8e463.svg'],
            ],
        ],
        [
            'id' => '99:854',
            'reverse' => true,
            'icon' => 'fd44ce272f3923d4.svg',
            'title' => 'نطاق باسم نشاطك، واتصال آمن.',
            'desc' => 'استخدم رابطك على رفاق أو اربط نطاقًا تملكه، مع تفعيل شهادة SSL تلقائيًا.',
            'type' => 'list',
            'cardIcon' => '7e146d5ae1e94173.svg',
            'cardBg' => '#eef2ff',
            'cardTitle' => 'إعدادات النطاق',
            'items' => [
                ['label' => 'رابط المنصة', 'icon' => '2193ddeb66bc3621.svg'],
                ['label' => 'النطاق المخصص', 'icon' => '76c837efa2975771.svg'],
                ['label' => 'شهادة SSL', 'icon' => '30562b79bfd9baff.svg'],
            ],
        ],
        [
            'id' => '99:858',
            'reverse' => false,
            'icon' => '74a81337ae7fe34e.svg',
            'title' => 'تتبّع أداء حملاتك.',
            'desc' => 'اربط أدوات التتبع التي تدعمها المنصة لقياس حملاتك وفهم نشاط الزوار على موقعك.',
            'type' => 'grid',
            'cardIcon' => '97748f139e39686a.svg',
            'cardBg' => '#eef2ff',
            'cardTitle' => 'أدوات التتبع',
            'items' => [
                ['label' => 'Google Analytics', 'icon' => '76c837efa2975771.svg'],
                ['label' => 'Meta', 'icon' => 'ef2466b55efcfae1.svg'],
                ['label' => 'TikTok', 'icon' => '76c837efa2975771.svg'],
                ['label' => 'Snapchat', 'icon' => 'ef2466b55efcfae1.svg'],
            ],
        ],
        [
            'id' => '99:859',
            'reverse' => true,
            'icon' => '96e41e6c16c85248.svg',
            'title' => 'إدارة الموقع من لوحة عربية واحدة.',
            'desc' => 'حدّث بيانات النشاط وصفحاته، وراجع الاستفسارات والحجوزات الواردة من نماذج موقعك.',
            'type' => 'list',
            'cardIcon' => '17c3f32579a0714c.svg',
            'cardBg' => '#eef2ff',
            'cardTitle' => 'إعدادات الموقع',
            'items' => [
                ['label' => 'بيانات النشاط', 'icon' => '76c837efa2975771.svg'],
                ['label' => 'الصفحات والأقسام', 'icon' => '5476e4aff9721361.svg'],
                ['label' => 'الطلبات والحجوزات', 'icon' => '2193ddeb66bc3621.svg'],
            ],
        ],
    ];
@endphp

<section id="services" class="bg-white py-12 sm:py-16 lg:py-24 overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8">
        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14 lg:mb-20 space-y-4 sm:space-y-5">
            <h2 class="font-bold text-[#14243a] text-[28px] sm:text-5xl lg:text-[56px] leading-[1.55] sm:leading-[1.62] lg:leading-[1.62]">
                كل أدواتك في مكان واحد.
            </h2>
            <p class="font-normal text-[#51627a] text-[15px] sm:text-[20px] leading-[1.85] sm:leading-[42px]">
                من التصميم وإدارة المحتوى إلى استقبال العملاء وقياس الأداء.
            </p>
        </div>

        {{-- 6 Alternating Rows with 0.8s Ease-Out Smart Animate Slide-In --}}
        <div class="space-y-10 sm:space-y-12 lg:space-y-16">
            @foreach($toolRows as $row)
                <div class="tool-row grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-12 items-center" data-reverse="{{ $row['reverse'] ? '1' : '0' }}">
                    {{-- Text Side --}}
                    <div class="lg:col-span-5 {{ $row['reverse'] ? 'lg:order-2' : 'lg:order-1' }} tool-slide-text text-right space-y-3 sm:space-y-4">
                        <div class="inline-flex items-center justify-center w-11 h-11 sm:w-[52px] sm:h-[52px] rounded-[10px] bg-[#eef2ff]">
                            <img src="{{ \App\Services\LandingAsset::refak($row['icon']) }}" alt="" loading="lazy" decoding="async" class="w-5 h-5 sm:w-[26px] sm:h-[26px]">
                        </div>
                        <h3 class="font-bold text-[#14243a] text-[22px] sm:text-[31.46px] leading-[1.6] sm:leading-[52px]">
                            {{ $row['title'] }}
                        </h3>
                        <p class="font-normal text-[#51627a] text-[15px] sm:text-[20px] leading-[1.85] sm:leading-[42px]">
                            {{ $row['desc'] }}
                        </p>
                    </div>

                    {{-- Graphic Card Side --}}
                    <div class="lg:col-span-7 {{ $row['reverse'] ? 'lg:order-1' : 'lg:order-2' }} tool-slide-card">
                        <div class="relative bg-[#eef2ff] border border-[#e0e7f1] rounded-[18px] sm:rounded-[21px] p-3.5 sm:p-8 overflow-hidden" style="background-image: linear-gradient(90deg, rgba(66,99,235,0.06) 1px, transparent 1px), linear-gradient(180deg, rgba(66,99,235,0.06) 1px, transparent 1px); background-size: 28px 28px;">
                            @if($row['type'] === 'editor')
                                <div class="bg-white border border-[#e0e7f1] rounded-[16px] shadow-[0_16px_40px_rgba(38,63,125,0.12)] overflow-hidden">
                                    {{-- Mini Browser Top --}}
                                    <div class="bg-[#f7f9fd] border-b border-[#e0e7f1] px-4 py-3 flex items-center justify-between" dir="ltr">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#f1a7a1]"></span>
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#e8c780]"></span>
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#a6cdb0]"></span>
                                        </div>
                                        <div class="bg-white px-4 py-1 rounded-[8px] border border-[#e0e7f1] flex items-center gap-2 text-xs text-[#51627a]">
                                            <img src="{{ \App\Services\LandingAsset::refak('379c8a61c89175bc.svg') }}" alt="" loading="lazy" decoding="async" class="w-3.5 h-3.5">
                                            <span>fakrtak.com</span>
                                        </div>
                                        <div class="w-10"></div>
                                    </div>
                                    {{-- Editor Body --}}
                                    <div class="grid grid-cols-1 sm:grid-cols-12">
                                        <div class="sm:col-span-5 p-4 border-b sm:border-b-0 sm:border-l border-[#e0e7f1] space-y-2.5 text-center">
                                            <p class="font-bold text-[#14243a] text-xs mb-2">{{ $row['cardTitle'] }}</p>
                                            @foreach($row['items'] as $item)
                                                <div class="border border-[#e0e7f1] rounded-[8px] py-2 px-3 text-[13px] text-[#51627a] bg-[#fcfdff]">
                                                    {{ $item }}
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="sm:col-span-7 relative min-h-[190px] bg-[#f8fafc] flex items-center justify-center overflow-hidden">
                                            <img src="{{ \App\Services\LandingAsset::refak($row['previewImg']) }}" alt="معاينة المحرر المرئي" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                            <span class="absolute bottom-3 left-3 bg-[#14243a] text-white text-xs font-medium px-3 py-1.5 rounded-[6px] shadow">
                                                معاينة الصفحة
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="bg-white border border-[#e0e7f1] rounded-[16px] shadow-[0_16px_40px_rgba(38,63,125,0.12)] p-5 sm:p-6 max-w-[500px] mx-auto">
                                    <div class="flex items-center justify-between border-b border-[#e0e7f1] pb-3.5 mb-4">
                                        <span class="font-bold text-[#14243a] text-sm">{{ $row['cardTitle'] }}</span>
                                        <span class="w-10 h-10 rounded-[8px] flex items-center justify-center" style="background-color: {{ $row['cardBg'] }};">
                                            <img src="{{ \App\Services\LandingAsset::refak($row['cardIcon']) }}" alt="" loading="lazy" decoding="async" class="w-5 h-5">
                                        </span>
                                    </div>

                                    @if($row['type'] === 'grid')
                                        <div class="grid grid-cols-2 gap-3" dir="ltr">
                                            @foreach($row['items'] as $item)
                                                <div class="bg-[#f8fafc] border border-[#e0e7f1] rounded-[8px] px-3.5 py-3 flex items-center justify-between">
                                                    <img src="{{ \App\Services\LandingAsset::refak($item['icon']) }}" alt="" loading="lazy" decoding="async" class="w-[18px] h-[18px]">
                                                    <span class="text-xs font-medium text-[#51627a]">{{ $item['label'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="space-y-2.5">
                                            @foreach($row['items'] as $item)
                                                <div class="bg-[#f8fafc] border border-[#e0e7f1] rounded-[8px] px-4 py-2.5 flex items-center justify-between">
                                                    <span class="text-sm text-[#51627a]">{{ $item['label'] }}</span>
                                                    <img src="{{ \App\Services\LandingAsset::refak($item['icon']) }}" alt="" loading="lazy" decoding="async" class="w-[18px] h-[18px]">
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
