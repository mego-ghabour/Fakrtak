{{-- Bento 4-Card Feature Grid (Figma node 99:964) --}}
<section id="results" class="bg-white py-12 sm:py-16 lg:py-24 px-4 sm:px-8">
    <div class="max-w-[1440px] mx-auto">
        <h2 class="text-center font-bold text-[#01003a] text-[28px] sm:text-4xl lg:text-[56.7px] leading-[1.6] sm:leading-[1.97] lg:leading-[1.97] tracking-[-0.04em] mb-8 sm:mb-10 lg:mb-14">
            كل ما يحتاجه مشروعك عندنا
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
            {{-- Card 1 (Top Right in RTL): ظهور أقوى في محركات البحث --}}
            <div class="reveal-card bg-[#f6f9ff] border border-[#e5e5e5] rounded-[22px] sm:rounded-[25px] p-5 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
                <div class="text-right space-y-2.5 sm:space-y-3 mb-4 sm:mb-6">
                    <h3 class="font-bold text-[#1e293b] text-[21px] sm:text-[30px] leading-[1.5] sm:leading-[40px] tracking-[-0.02em]">ظهور أقوى في محركات البحث</h3>
                    <p class="font-medium text-[#39176e] text-[15px] sm:text-[20px] leading-[1.75] sm:leading-[31.5px] tracking-[-0.02em]">
                        عزّز فرص وصول العملاء إليك من خلال أدوات تحسين محركات البحث SEO، واجعل موقعك أكثر قابلية للاكتشاف.
                    </p>
                </div>
                <div class="relative w-full aspect-[717/478] overflow-visible select-none [container-type:inline-size]" dir="ltr">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e7dcd83d1eade888.svg') }}" alt="" class="absolute inset-[12.75%_24.83%_11.75%_24.83%] w-[50.34%] h-[75.5%] object-contain">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('47d1ddc6606cc39f.svg') }}" alt="" class="absolute inset-[19.75%_29.5%_18.75%_29.5%] w-[41%] h-[61.5%] object-contain">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1e5bfeed2c676ca8.svg') }}" alt="" class="absolute inset-[8%_21.67%_7%_21.67%] w-[56.66%] h-[85%] object-contain">
                    @foreach([
                        ['17.25%_46.33%_16%_7.33%', 'b452c25c867746b5.svg'],
                        ['17.5%_46.17%_15.5%_7.17%', '57054c9bfbfea75e.svg'],
                        ['17.75%_46%_15%_7%', '523480efa0e37369.svg'],
                        ['18%_45.83%_14.5%_6.83%', '72dcecdfccb3fd40.svg'],
                        ['18.25%_45.67%_14%_6.67%', 'f3cbaa0f46d24acd.svg'],
                        ['18.5%_45.5%_13.5%_6.5%', '361838a489898a40.svg'],
                        ['18.75%_45.33%_13%_6.33%', '3a8fa0e6be96e70e.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute inset-[{{ $inset }}] w-auto h-auto max-w-none" style="inset: {{ str_replace('_', ' ', $inset) }}; width: 46.34%; height: 66.75%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('6746e085a896d82c.svg') }}" alt="" class="absolute" style="inset: 16.25% 46.83% 18% 7.83%; width: 45.34%; height: 65.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('f0c5899d50b01927.svg') }}" alt="" class="absolute" style="inset: 16.5% 47% 74.5% 8%; width: 45%; height: 9%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('5f383777fc5414ad.svg') }}" alt="" class="absolute" style="inset: 25.5% 47% 74.5% 8%; width: 45%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('df8e942fd402b4e3.svg') }}" alt="" class="absolute" style="inset: 19.95% 88.97% 78.45% 9.97%; width: 1.06%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('29c49c83c03a8b6d.svg') }}" alt="" class="absolute" style="inset: 19.95% 86.97% 78.45% 11.97%; width: 1.06%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('29c49c83c03a8b6d.svg') }}" alt="" class="absolute" style="inset: 19.95% 84.97% 78.45% 13.97%; width: 1.06%; height: 1.6%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.65cqw] text-center whitespace-nowrap" style="inset: 19.25% 61.35% 77.82% 22.33%;">Discover your website</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('a09d1a0f7ce159b1.svg') }}" alt="" class="absolute" style="inset: 28.25% 49.67% 64% 10.33%; width: 40%; height: 7.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('2967df35ba60236c.svg') }}" alt="" class="absolute" style="inset: 30.5% 85.67% 66.5% 12.33%; width: 2%; height: 3%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('feaf6adfac95fd6e.svg') }}" alt="" class="absolute" style="inset: 33% 85.17% 65.75% 14%; width: 0.83%; height: 1.25%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.8cqw] whitespace-nowrap" style="inset: 30.25% 73.68% 66.61% 16%;">Roast coffee</p>
                    {{-- Search results --}}
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('16f2bc8bc38650f8.svg') }}" alt="" class="absolute" style="inset: 39% 49.67% 49.5% 10.33%; width: 40%; height: 11.5%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.35cqw] whitespace-nowrap" style="inset: 40.25% 79.21% 57.45% 12%;">roast.refak.site</p>
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.8cqw] whitespace-nowrap" style="inset: 43.5% 69.03% 53.36% 12%;">Fresh coffee | ROAST</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('65dafc82cbc66714.svg') }}" alt="" class="absolute" style="inset: 47.75% 62% 51.5% 12%; width: 26%; height: 0.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('16f2bc8bc38650f8.svg') }}" alt="" class="absolute" style="inset: 52.5% 49.67% 36% 10.33%; width: 40%; height: 11.5%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.35cqw] whitespace-nowrap" style="inset: 53.75% 79.21% 43.95% 12%;">roast.refak.site</p>
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.8cqw] whitespace-nowrap" style="inset: 57% 70.84% 39.86% 12%;">Discover our coffee</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('f35f4fe0e179eca7.svg') }}" alt="" class="absolute" style="inset: 61.25% 64.5% 38% 12%; width: 23.5%; height: 0.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('16f2bc8bc38650f8.svg') }}" alt="" class="absolute" style="inset: 66% 49.67% 22.5% 10.33%; width: 40%; height: 11.5%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.35cqw] whitespace-nowrap" style="inset: 67.25% 79.21% 30.45% 12%;">roast.refak.site</p>
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.8cqw] whitespace-nowrap" style="inset: 70.5% 74.19% 26.36% 12%;">Contact ROAST</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3ff6ca19c9e67cbb.svg') }}" alt="" class="absolute" style="inset: 74.75% 67% 24.5% 12%; width: 21%; height: 0.75%;">
                    {{-- SEO Settings card --}}
                    @foreach([
                        ['26.75%_7.17%_11.75%_50.67%', '6ce19f93b4df3c64.svg'],
                        ['27%_7%_11.25%_50.5%', '361039906010a45b.svg'],
                        ['27.25%_6.83%_10.75%_50.33%', '24dc41c564a7ef72.svg'],
                        ['27.5%_6.67%_10.25%_50.17%', 'ffbd01440bbc57e9.svg'],
                        ['27.75%_6.5%_9.75%_50%', '412d9c7b40bccf36.svg'],
                        ['28%_6.33%_9.25%_49.83%', 'a39423e6bf009e5c.svg'],
                        ['28.25%_6.17%_8.75%_49.67%', 'cf73e23ed01ae962.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ str_replace('_', ' ', $inset) }}; width: 42.16%; height: 61.5%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e5e7b09b5ab19805.svg') }}" alt="" class="absolute" style="inset: 25.75% 7.67% 13.75% 51.17%; width: 41.16%; height: 60.5%;">
                    <p class="absolute font-sans font-bold text-[#010039] text-[2.8cqw] whitespace-nowrap" style="inset: 28% 27.84% 67.19% 54.17%;">SEO Settings</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('68a929299cf55ad5.svg') }}" alt="" class="absolute" style="inset: 28.75% 10.33% 67.25% 87%; width: 2.67%; height: 4%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('bf1416465f8512a8.svg') }}" alt="" class="absolute" style="inset: 32.25% 9.83% 66.5% 89.33%; width: 0.84%; height: 1.25%;">
                    <p class="absolute font-sans font-bold text-[#6c6681] text-[1.65cqw] whitespace-nowrap" style="inset: 34.25% 38.3% 62.82% 54.17%;">Page title</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('03eb9a97fec1f52e.svg') }}" alt="" class="absolute" style="inset: 38.75% 10.67% 54.25% 54.17%; width: 35.16%; height: 7%;">
                    <p class="absolute font-sans text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 40.75% 28.02% 56.32% 55.67%;">ROAST | Fresh coffee</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('55d8a494c1523d4c.svg') }}" alt="" class="absolute" style="inset: 41% 11.83% 56.75% 86.17%; width: 2%; height: 2.25%;">
                    <p class="absolute font-sans font-bold text-[#6c6681] text-[1.65cqw] whitespace-nowrap" style="inset: 46.25% 34.95% 50.82% 54.17%;">Page address</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('03eb9a97fec1f52e.svg') }}" alt="" class="absolute" style="inset: 50.75% 10.67% 42.25% 54.17%; width: 35.16%; height: 7%;">
                    <p class="absolute font-sans text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 52.75% 33.32% 44.32% 55.67%;">roast.refak.site</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('55d8a494c1523d4c.svg') }}" alt="" class="absolute" style="inset: 53% 11.83% 44.75% 86.17%; width: 2%; height: 2.25%;">
                    <p class="absolute font-sans font-bold text-[#6c6681] text-[1.65cqw] whitespace-nowrap" style="inset: 58.25% 36.63% 38.82% 54.17%;">Description</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('03eb9a97fec1f52e.svg') }}" alt="" class="absolute" style="inset: 62.75% 10.67% 30.25% 54.17%; width: 35.16%; height: 7%;">
                    <p class="absolute font-sans text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 64.75% 27.74% 32.32% 55.67%;">Freshly roasted beans</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('55d8a494c1523d4c.svg') }}" alt="" class="absolute" style="inset: 65% 11.83% 32.75% 86.17%; width: 2%; height: 2.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e884c79544d09de2.svg') }}" alt="" class="absolute" style="inset: 74.5% 29.83% 18.25% 54.17%; width: 16%; height: 7.25%;">
                    <p class="absolute font-sans font-bold text-white text-[1.65cqw] text-center whitespace-nowrap" style="inset: 76.75% 32.37% 20.32% 56.75%;">Save settings</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ab78f5bcd81f2ed7.svg') }}" alt="" class="absolute" style="inset: 74.5% 10.67% 18.25% 72%; width: 17.33%; height: 7.25%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.65cqw] text-center whitespace-nowrap" style="inset: 76.75% 16.08% 20.32% 77.5%;">Preview</p>
                    {{-- Floating Search badge --}}
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('aadc973e7fe1ba1e.svg') }}" alt="" class="absolute" style="inset: 12% 46.5% 74.75% 44.67%; width: 8.83%; height: 13.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('854faaee05608291.svg') }}" alt="" class="absolute" style="inset: 10.75% 46.67% 76% 44.5%; width: 8.83%; height: 13.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('59cd8a235ae9d9e3.svg') }}" alt="" class="absolute" style="inset: 14.62% 50.25% 81.38% 47.08%; width: 2.67%; height: 4%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('5ba956c884ff77de.svg') }}" alt="" class="absolute" style="inset: 18.13% 49.08% 79.62% 49.42%; width: 1.5%; height: 2.25%;">
                </div>
            </div>

            {{-- Card 2 (Top Left in RTL): تصميم يتألق على كل شاشة --}}
            <div class="reveal-card bg-[#f6f9ff] border border-[#e5e5e5] rounded-[22px] sm:rounded-[25px] p-5 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
                <div class="text-right space-y-2.5 sm:space-y-3 mb-4 sm:mb-6">
                    <h3 class="font-bold text-[#1e293b] text-[21px] sm:text-[30px] leading-[1.5] sm:leading-[40px] tracking-[-0.02em]">تصميم يتألق على كل شاشة</h3>
                    <p class="font-normal text-[#39176e] text-[15px] sm:text-[20px] leading-[1.75] sm:leading-[31.5px] tracking-[-0.02em]">
                        امنح عملاءك تجربة تصفح سلسة ومتكاملة، مع تصاميم متجاوبة تتكيف تلقائيًا مع مختلف الأجهزة وأحجام الشاشات.
                    </p>
                </div>
                <div class="relative w-full aspect-[718/479] overflow-visible select-none [container-type:inline-size]" dir="ltr">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('8ed2a5fe2278b6ca.svg') }}" alt="" class="absolute" style="inset: 12.75% 24.83% 11.75% 24.83%; width: 50.34%; height: 75.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('b6c0ec7c3f71e95b.svg') }}" alt="" class="absolute" style="inset: 19.75% 29.5% 18.75% 29.5%; width: 41%; height: 61.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d1792d7aebacbc03.svg') }}" alt="" class="absolute" style="inset: 8% 21.67% 7% 21.67%; width: 56.66%; height: 85%;">
                    @foreach([
                        ['21.5% 23.67% 12% 8.5%', '091ea2c9682e9160.svg'],
                        ['21.75% 23.5% 11.5% 8.33%', '12bb0ef2a574623b.svg'],
                        ['22% 23.33% 11% 8.17%', '31f6f9a4af4780f1.svg'],
                        ['22.25% 23.17% 10.5% 8%', '3fb48743a761c324.svg'],
                        ['22.5% 23% 10% 7.83%', 'c3f278ea52c5adaf.svg'],
                        ['22.75% 22.83% 9.5% 7.67%', '62ed81aede675e73.svg'],
                        ['23% 22.67% 9% 7.5%', '99dcbf26ddfd70d4.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 67.83%; height: 66.5%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3608daff17b41390.svg') }}" alt="" class="absolute" style="inset: 20.5% 24.17% 14% 9%; width: 66.83%; height: 65.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('7db3bfaf139e12c9.svg') }}" alt="" class="absolute" style="inset: 20.75% 24.33% 70.25% 9.17%; width: 66.5%; height: 9%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('13ae9dd0e23324a2.svg') }}" alt="" class="absolute" style="inset: 29.75% 24.33% 70.25% 9.17%; width: 66.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4a9b184fde30627c.svg') }}" alt="" class="absolute" style="inset: 24.2% 87.8% 74.2% 11.13%; width: 1.07%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ae1544e20db5e194.svg') }}" alt="" class="absolute" style="inset: 24.2% 85.8% 74.2% 13.13%; width: 1.07%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ae1544e20db5e194.svg') }}" alt="" class="absolute" style="inset: 24.2% 83.8% 74.2% 15.13%; width: 1.07%; height: 1.6%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.4cqw] text-center whitespace-nowrap" style="inset: 23.5% 51.58% 73.75% 36.42%;">refak.site / roast</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('6f3b3176e47692dd.svg') }}" alt="" class="absolute" style="inset: 30% 25.5% 16.5% 10.33%; width: 64.17%; height: 53.5%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[2.1cqw]" style="inset: 32% 78.33% 63.75% 12.83%;">ROAST</p>
                    <p class="absolute font-sans text-[#6c6681] text-[1.4cqw] text-right whitespace-nowrap" style="inset: 33% 33.17% 64.25% 51.83%;">Shop About Contact</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ba7b2a0fbb3399d6.svg') }}" alt="" class="absolute" style="inset: 39.75% 27.5% 29.5% 12.33%; width: 60.17%; height: 30.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('c9df9462cc343d73.svg') }}" alt="" class="absolute" style="inset: 41.75% 29.99% 31.25% 48.19%; width: 21.82%; height: 27%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ceb01c44541870bb.svg') }}" alt="" class="absolute" style="inset: 41.91% 32.56% 31.84% 52.39%; width: 15.05%; height: 26.25%;">
                    <p class="absolute font-sans font-bold text-[#010039] text-[2.9cqw]" style="inset: 43% 73.17% 51% 14.83%;">Coffee,</p>
                    <p class="absolute font-sans font-bold text-[#010039] text-[2.9cqw]" style="inset: 49.25% 67% 44.75% 14.83%;">done right.</p>
                    <p class="absolute font-sans text-[#6c6681] text-[1.15cqw]" style="inset: 57% 69.17% 40.75% 14.83%;">Fresh beans. Crafted daily.</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('9bdfad7228012ea5.svg') }}" alt="" class="absolute" style="inset: 62% 69.33% 31.75% 14.83%; width: 15.84%; height: 6.25%;">
                    <p class="absolute font-sans font-bold text-white text-[1.4cqw] text-center" style="inset: 63.5% 73.75% 33.75% 19.08%;">Discover</p>
                    <p class="absolute font-sans font-bold text-[#010039] text-[1.55cqw]" style="inset: 71.5% 69.83% 25.25% 13.17%;">Your daily favorites</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d8dfe3bb241b143f.svg') }}" alt="" class="absolute" style="inset: 76.75% 68% 18.75% 13.17%; width: 18.83%; height: 4.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('f1716eabe6f8790e.svg') }}" alt="" class="absolute" style="inset: 76.75% 48.5% 18.75% 32.67%; width: 18.83%; height: 4.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('529633a43f063e6f.svg') }}" alt="" class="absolute" style="inset: 76.75% 29% 18.75% 52.17%; width: 18.83%; height: 4.5%;">
                    {{-- Mobile phone preview --}}
                    @foreach([
                        ['28.75% 9% 3.5% 68%', '6c5c8bfc8f62c454.svg'],
                        ['29% 8.83% 3% 67.83%', 'eefe569ff48b3e6d.svg'],
                        ['29.25% 8.67% 2.5% 67.67%', '45a1cc5aec796e7f.svg'],
                        ['29.5% 8.5% 2% 67.5%', 'afe0555a0f6a216d.svg'],
                        ['29.75% 8.33% 1.5% 67.33%', '71198cc51f015903.svg'],
                        ['30% 8.17% 1% 67.17%', '087821edd0e510d6.svg'],
                        ['30.25% 8% 0.5% 67%', 'e2b9326cd3b2d237.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 23%; height: 67.75%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d2c690152d8e7d1d.svg') }}" alt="" class="absolute" style="inset: 27.75% 9.5% 5.5% 68.5%; width: 22%; height: 66.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('594973cd60ef5622.svg') }}" alt="" class="absolute" style="inset: 29.5% 10.5% 7.25% 69.5%; width: 20%; height: 63.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d373c2f3486fb9c5.svg') }}" alt="" class="absolute" style="inset: 30.5% 16.67% 67.75% 75.67%; width: 7.66%; height: 1.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3d625cf4f33767d1.svg') }}" alt="" class="absolute" style="inset: 33.5% 11% 8.5% 70%; width: 19%; height: 58%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.4cqw]" style="inset: 36% 22.33% 61.25% 71.67%;">ROAST</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('fe578e75a828149a.svg') }}" alt="" class="absolute" style="inset: 36.5% 12.67% 61.5% 85.83%; width: 1.5%; height: 2%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4d7a5c5934e00908.svg') }}" alt="" class="absolute" style="inset: 41.25% 12% 35.25% 71%; width: 17%; height: 23.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1c888c8582feb259.svg') }}" alt="" class="absolute" style="inset: 42.15% 15.87% 38.6% 73.09%; width: 11.04%; height: 19.25%;">
                    <p class="absolute font-sans font-bold text-[#010039] text-[1.4cqw] text-center" style="inset: 67% 14.25% 30.25% 73.25%;">Freshly roasted</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('c1d665e749668076.svg') }}" alt="" class="absolute" style="inset: 72% 14% 27% 73%; width: 13%; height: 1%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('14d79781da07daab.svg') }}" alt="" class="absolute" style="inset: 75.25% 14% 19.25% 73%; width: 13%; height: 5.5%;">
                    <p class="absolute font-sans font-bold text-white text-[1.25cqw] text-center" style="inset: 76.75% 17.67% 20.75% 76.67%;">Explore</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('7abd5d1239834ffe.svg') }}" alt="" class="absolute" style="inset: 83.25% 20.83% 8.25% 71.33%; width: 7.84%; height: 8.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1b908d9e5854d270.svg') }}" alt="" class="absolute" style="inset: 82.99% 23.91% 9.76% 71.93%; width: 4.16%; height: 7.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('7abd5d1239834ffe.svg') }}" alt="" class="absolute" style="inset: 83.25% 11.67% 8.25% 80.5%; width: 7.83%; height: 8.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('7165eed2cc26b1d1.svg') }}" alt="" class="absolute" style="inset: 82.99% 14.75% 9.76% 81.1%; width: 4.15%; height: 7.25%;">
                    {{-- Top device switcher pill --}}
                    @foreach([
                        ['11% 37% 78.75% 36.33%', '941d0d57f88644f3.svg'],
                        ['11.25% 36.83% 78.25% 36.17%', 'df4b85c9065937d2.svg'],
                        ['11.5% 36.67% 77.75% 36%', 'bda8f5624e40db4d.svg'],
                        ['11.75% 36.5% 77.25% 35.83%', '0e0cfbbd01e5e387.svg'],
                        ['12% 36.33% 76.75% 35.67%', 'e647d3dd24ed65e1.svg'],
                        ['12.25% 36.17% 76.25% 35.5%', '8c54305a57ca7008.svg'],
                        ['12.5% 36% 75.75% 35.33%', '896afc2f0aaa12e8.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 26.67%; height: 10.25%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('9a8310cf9de14ecd.svg') }}" alt="" class="absolute" style="inset: 10% 37.5% 80.75% 36.83%; width: 25.67%; height: 9.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('0cd205414c2f2a1a.svg') }}" alt="" class="absolute" style="inset: 12.5% 56.67% 83% 39.67%; width: 3.66%; height: 4.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1c54a10ccbd7ed03.svg') }}" alt="" class="absolute" style="inset: 12% 50.83% 83% 47.33%; width: 1.84%; height: 5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('056b454f542c3640.svg') }}" alt="" class="absolute" style="inset: 12.75% 44% 83.75% 53.17%; width: 2.83%; height: 3.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('f5f1b21f1ee1564d.svg') }}" alt="" class="absolute" style="inset: 18.25% 50.17% 81.25% 46.67%; width: 3.16%; height: 0.5%;">
                    {{-- Bottom-left check badge --}}
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1e5b15a463afc208.svg') }}" alt="" class="absolute" style="inset: 72.25% 87.83% 17.25% 5.17%; width: 7%; height: 10.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('87f365bf8294b7d3.svg') }}" alt="" class="absolute" style="inset: 71% 88% 18.5% 5%; width: 7%; height: 10.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('fd8eaf24aa3a62e4.svg') }}" alt="" class="absolute" style="inset: 74.25% 89.83% 22% 6.83%; width: 3.34%; height: 3.75%;">
                </div>
            </div>

            {{-- Card 3 (Bottom Right in RTL): بيانات أوضح وقرارات أذكى --}}
            <div class="reveal-card bg-[#f6f9ff] border border-[#e5e5e5] rounded-[22px] sm:rounded-[25px] p-5 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
                <div class="text-right space-y-2.5 sm:space-y-3 mb-4 sm:mb-6">
                    <h3 class="font-bold text-[#1e293b] text-[21px] sm:text-[30px] leading-[1.5] sm:leading-[40px] tracking-[-0.02em]">بيانات أوضح وقرارات أذكى</h3>
                    <p class="font-medium text-[#39176e] text-[15px] sm:text-[20px] leading-[1.75] sm:leading-[31.5px] tracking-[-0.02em]">
                        افهم سلوك عملائك، وتابع أداء موقعك، وطوّر حملاتك التسويقية باستخدام أدوات التحليل وإعادة الاستهداف.
                    </p>
                </div>
                <div class="relative w-full aspect-[724/483] overflow-visible select-none [container-type:inline-size]" dir="ltr">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4cc6368e0db99c2d.svg') }}" alt="" class="absolute" style="inset: 12.75% 24.83% 11.75% 24.83%; width: 50.34%; height: 75.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('5f330dd15b2da2f3.svg') }}" alt="" class="absolute" style="inset: 19.75% 29.5% 18.75% 29.5%; width: 41%; height: 61.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1a8eec73a2ffea7e.svg') }}" alt="" class="absolute" style="inset: 8% 21.67% 7% 21.67%; width: 56.66%; height: 85%;">
                    @foreach([
                        ['16.25% 15% 13.25% 12.17%', '02791c129cf8fa16.svg'],
                        ['16.5% 14.83% 12.75% 12%', '7d01ecb1fbd5a341.svg'],
                        ['16.75% 14.67% 12.25% 11.83%', '6cff8a80f0e00c56.svg'],
                        ['17% 14.5% 11.75% 11.67%', '4f8ad78b474cd516.svg'],
                        ['17.25% 14.33% 11.25% 11.5%', '89519af6b85ccc50.svg'],
                        ['17.5% 14.17% 10.75% 11.33%', '6ea5ef08be5dd196.svg'],
                        ['17.75% 14% 10.25% 11.17%', 'dda1d031c4ea1edc.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 72.83%; height: 70.5%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('f128b89c5488469f.svg') }}" alt="" class="absolute" style="inset: 15.25% 15.5% 15.25% 12.67%; width: 71.83%; height: 69.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('9cb91307dba9ba86.svg') }}" alt="" class="absolute" style="inset: 15.5% 15.67% 75.5% 12.83%; width: 71.5%; height: 9%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1423393600d016a6.svg') }}" alt="" class="absolute" style="inset: 24.5% 15.67% 75.5% 12.83%; width: 71.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d11b8ac31cd1d797.svg') }}" alt="" class="absolute" style="inset: 18.95% 84.13% 79.45% 14.8%; width: 1.07%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('0115cd6848a52325.svg') }}" alt="" class="absolute" style="inset: 18.95% 82.13% 79.45% 16.8%; width: 1.07%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('0115cd6848a52325.svg') }}" alt="" class="absolute" style="inset: 18.95% 80.13% 79.45% 18.8%; width: 1.07%; height: 1.6%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.65cqw] text-center whitespace-nowrap" style="inset: 18.25% 45.77% 78.85% 42.92%;">Refak analytics</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3471a793bdf34ee4.svg') }}" alt="" class="absolute" style="inset: 24.75% 71.67% 15.5% 12.83%; width: 15.5%; height: 59.75%;">
                    <p class="absolute font-sans font-bold text-white text-[1.8cqw] whitespace-nowrap" style="inset: 27.75% 76.72% 69.14% 15%;">Overview</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('8a33d8283cb30e0a.svg') }}" alt="" class="absolute" style="inset: 33.25% 73% 60.75% 14.33%; width: 12.67%; height: 6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('74fa6bcf9a10f7a6.svg') }}" alt="" class="absolute" style="inset: 35.25% 83.5% 63.25% 15.5%; width: 1%; height: 1.5%;">
                    <p class="absolute font-sans text-white text-[1.5cqw] whitespace-nowrap" style="inset: 34.5% 77.36% 63.02% 17.67%;">Visitors</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('94e0c31a31a97679.svg') }}" alt="" class="absolute" style="inset: 41% 73% 53% 14.33%; width: 12.67%; height: 6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('171b1dba6603f503.svg') }}" alt="" class="absolute" style="inset: 43% 83.5% 55.5% 15.5%; width: 1%; height: 1.5%;">
                    <p class="absolute font-sans text-white text-[1.5cqw] whitespace-nowrap" style="inset: 42.25% 77.64% 55.27% 17.67%;">Events</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('94e0c31a31a97679.svg') }}" alt="" class="absolute" style="inset: 48.75% 73% 45.25% 14.33%; width: 12.67%; height: 6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('171b1dba6603f503.svg') }}" alt="" class="absolute" style="inset: 50.75% 83.5% 47.75% 15.5%; width: 1%; height: 1.5%;">
                    <p class="absolute font-sans text-white text-[1.5cqw] whitespace-nowrap" style="inset: 50% 76.81% 47.52% 17.67%;">Sources</p>
                    <p class="absolute font-sans font-bold text-[#010039] text-[2.8cqw] whitespace-nowrap" style="inset: 27.25% 45.51% 67.78% 31.17%;">Audience activity</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('5edcd5cce0016957.svg') }}" alt="" class="absolute" style="inset: 27.75% 18.83% 66.25% 69%; width: 12.17%; height: 6%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.5cqw] text-center whitespace-nowrap" style="inset: 29.25% 21.49% 68.27% 71.33%;">This week</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('135a8681dbf7a246.svg') }}" alt="" class="absolute" style="inset: 35.75% 18.83% 36.5% 30.83%; width: 50.34%; height: 27.75%;">
                    @foreach([40.75, 46.75, 52.75, 58.75] as $topPct)
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('5753f1a08ca70578.svg') }}" alt="" class="absolute" style="inset: {{ $topPct }}% 21% {{ $topPct }}% 33%; width: 46%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('59a8436f0c450e6e.svg') }}" alt="" class="absolute" style="inset: 37.23% 21% 39% 33%; width: 46%; height: 23.77%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('06419fab129c60ad.svg') }}" alt="" class="absolute" style="inset: 37.23% 21% 42% 33%; width: 46%; height: 20.77%;">
                    @foreach([
                        '49.5% 56.83% 48.5% 41.83%',
                        '47.5% 48% 50.5% 50.67%',
                        '43.25% 38.83% 54.75% 59.83%',
                        '40% 28% 58% 70.67%',
                    ] as $dotInset)
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('bc5ddf92e5551842.svg') }}" alt="" class="absolute" style="inset: {{ $dotInset }}; width: 1.34%; height: 2%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('28d62d7630cb7576.svg') }}" alt="" class="absolute" style="inset: 66.25% 45.83% 19.75% 30.83%; width: 23.34%; height: 14%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 68% 55.13% 29.1% 33%;">Traffic sources</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('b26b53f3207f07dc.svg') }}" alt="" class="absolute" style="inset: 72.25% 55.33% 26.75% 33%; width: 11.67%; height: 1%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('06ef93dab66518f5.svg') }}" alt="" class="absolute" style="inset: 74.25% 59% 24.75% 33%; width: 8%; height: 1%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3d2fcc87d0512ac5.svg') }}" alt="" class="absolute" style="inset: 76.25% 61.5% 22.75% 33%; width: 5.5%; height: 1%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('07c99c6d2bc0acc9.svg') }}" alt="" class="absolute" style="inset: 66.25% 18.83% 19.75% 56.33%; width: 24.84%; height: 14%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 68% 31.29% 29.1% 58.5%;">Conversions</p>
                    @foreach([
                        ['75.75% 39.67% 22% 59%', 'e583aab2063ffacd.svg', '2.25%'],
                        ['74% 37% 22% 61.67%', '2760333ec7832c70.svg', '4%'],
                        ['74.75% 34.33% 22% 64.33%', '1a88558bbb9919d2.svg', '3.25%'],
                        ['72.75% 31.67% 22% 67%', '4687d3ce93037d5d.svg', '5.25%'],
                        ['71.75% 29% 22% 69.67%', 'ad00be8b29f4037c.svg', '6.25%'],
                        ['73.25% 26.33% 22% 72.33%', '3633c40ed1d18e43.svg', '4.75%'],
                        ['70.5% 23.67% 22% 75%', '1311686f9cf1c9cc.svg', '7.5%'],
                    ] as [$inset, $svg, $hPct])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 1.33%; height: {{ $hPct }};">
                    @endforeach
                    {{-- Floating icons & Event captured pill --}}
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('933e7854e4cdff8f.svg') }}" alt="" class="absolute" style="inset: 53.75% 83.67% 32% 6.83%; width: 9.5%; height: 14.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('791e1b25d2ba9811.svg') }}" alt="" class="absolute" style="inset: 52.5% 83.83% 33.25% 6.67%; width: 9.5%; height: 14.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('590bc02cf90f105b.svg') }}" alt="" class="absolute" style="inset: 60.12% 89.58% 37.13% 9.42%; width: 1%; height: 2.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d2d2021edfe13fea.svg') }}" alt="" class="absolute" style="inset: 58.38% 88.08% 37.12% 10.92%; width: 1%; height: 4.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('b736b1ea5f269b75.svg') }}" alt="" class="absolute" style="inset: 56.38% 86.58% 37.12% 12.42%; width: 1%; height: 6.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('d83fb29033b22463.svg') }}" alt="" class="absolute" style="inset: 11% 10.67% 75.75% 80.5%; width: 8.83%; height: 13.25%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('c7372a41ae2f7204.svg') }}" alt="" class="absolute" style="inset: 9.75% 10.83% 77% 80.33%; width: 8.84%; height: 13.25%;">
                    @foreach(['13.38% 15.58% 84.12% 82.75%', '16.62% 15.58% 80.88% 82.75%', '13.38% 13.42% 84.12% 84.92%', '16.62% 13.42% 80.88% 84.92%'] as $gInset)
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1ab6eba1c1faaf44.svg') }}" alt="" class="absolute" style="inset: {{ $gInset }}; width: 1.67%; height: 2.5%;">
                    @endforeach
                    @foreach([
                        ['79.75% 5.17% 9.25% 67.33%', '88afcf223a6095a8.svg'],
                        ['80% 5% 8.75% 67.17%', '812893cc5a28d75a.svg'],
                        ['80.25% 4.83% 8.25% 67%', '2297f6b6c0cf4057.svg'],
                        ['80.5% 4.67% 7.75% 66.83%', '8dcaedf93a6f64d4.svg'],
                        ['80.75% 4.5% 7.25% 66.67%', 'eb355884a9597299.svg'],
                        ['81% 4.33% 6.75% 66.5%', '40b25669e4ad3821.svg'],
                        ['81.25% 4.17% 6.25% 66.33%', 'c6598e7f2d514add.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 27.5%; height: 11%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('09efe41930db5c79.svg') }}" alt="" class="absolute" style="inset: 78.75% 5.67% 11.25% 67.83%; width: 26.5%; height: 10%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1c3698b96e840602.svg') }}" alt="" class="absolute" style="inset: 81.5% 27.67% 14% 69.33%; width: 3%; height: 4.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ac54be44773686b4.svg') }}" alt="" class="absolute" style="inset: 82.5% 28% 15.25% 70%; width: 2%; height: 2.25%;">
                    <p class="absolute font-sans font-bold text-[#39176e] text-[1.8cqw] whitespace-nowrap" style="inset: 81.75% 13.28% 15.14% 73.33%;">Event captured</p>
                </div>
            </div>

            {{-- Card 4 (Bottom Left in RTL): رفاق معك في كل خطوة --}}
            <div class="reveal-card bg-[#f6f9ff] border border-[#e5e5e5] rounded-[22px] sm:rounded-[25px] p-5 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
                <div class="text-right space-y-2.5 sm:space-y-3 mb-4">
                    <h3 class="font-bold text-[#1e293b] text-[21px] sm:text-[30px] leading-[1.5] sm:leading-[40px] tracking-[-0.02em]">رفاق معك في كل خطوة</h3>
                    <div class="font-medium text-[#39176e] text-[15px] sm:text-[20px] leading-[1.75] sm:leading-[31.5px] tracking-[-0.02em]">
                        <p>تواجه مشكلة؟ الحل موجود!</p>
                        <p>لست وحدك في رحلتك الرقمية، فريق دعم متخصص يساندك ويساعدك على تجاوز التحديات وتحقيق أهدافك.</p>
                    </div>
                </div>
                <div class="relative w-full aspect-[748/499] overflow-visible select-none [container-type:inline-size]" dir="ltr">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ccc36f374fe7aebc.svg') }}" alt="" class="absolute" style="inset: 12.75% 24.83% 11.75% 24.83%; width: 50.34%; height: 75.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('93f1c46743f4e821.svg') }}" alt="" class="absolute" style="inset: 19.75% 29.5% 18.75% 29.5%; width: 41%; height: 61.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4e7b56999da89e1c.svg') }}" alt="" class="absolute" style="inset: 8% 21.67% 7% 21.67%; width: 56.66%; height: 85%;">
                    @foreach([
                        ['20.25% 12% 13% 12%', '62eb47f2e2c659d7.svg'],
                        ['20.5% 11.83% 12.5% 11.83%', '2c2705016a301ae8.svg'],
                        ['20.75% 11.67% 12% 11.67%', '068b1b86a463fff4.svg'],
                        ['21% 11.5% 11.5% 11.5%', 'd1d6cb59b623d968.svg'],
                        ['21.25% 11.33% 11% 11.33%', 'a9e10a907653c5d8.svg'],
                        ['21.5% 11.17% 10.5% 11.17%', '14f8107d8a2f9946.svg'],
                        ['21.75% 11% 10% 11%', '523850fb8857f88c.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 76%; height: 66.75%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('0e0c6ee9cd5c17ec.svg') }}" alt="" class="absolute" style="inset: 19.25% 12.5% 15% 12.5%; width: 75%; height: 65.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4540f67b421a5251.svg') }}" alt="" class="absolute" style="inset: 19.5% 12.67% 71.5% 12.67%; width: 74.66%; height: 9%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('6d15b5721ad05683.svg') }}" alt="" class="absolute" style="inset: 28.5% 12.67% 71.5% 12.67%; width: 74.66%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e68bd5b8911e7fea.svg') }}" alt="" class="absolute" style="inset: 22.95% 84.3% 75.45% 14.63%; width: 1.07%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e9bc305f56a24586.svg') }}" alt="" class="absolute" style="inset: 22.95% 82.3% 75.45% 16.63%; width: 1.07%; height: 1.6%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e9bc305f56a24586.svg') }}" alt="" class="absolute" style="inset: 22.95% 80.3% 75.45% 18.63%; width: 1.07%; height: 1.6%;">
                    <p class="absolute font-sans text-[#6c6681] text-[1.65cqw] text-center whitespace-nowrap" style="inset: 22.25% 42.74% 74.94% 42.83%;">Refak • Help center</p>
                    <p class="absolute font-sans font-bold text-[#010039] text-[3.1cqw] whitespace-nowrap" style="inset: 29% 56.81% 65.59% 15.67%;">How can we help?</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3eb79a2bfefce907.svg') }}" alt="" class="absolute" style="inset: 36.75% 50.5% 55.75% 15.67%; width: 33.83%; height: 7.5%;">
                    <p class="absolute font-sans text-[#9386b9] text-[1.65cqw] whitespace-nowrap" style="inset: 39% 67.64% 58.19% 17.67%;">Search help articles</p>
                    @foreach([
                        ['47.5% 50.5% 44.5% 15.67%', '49.75% 80.67% 46.75% 17%', '50.25% 80.67% 47.5% 17.33%', '50% 67.61% 47.19% 20.5%', 'Getting started'],
                        ['57.25% 50.5% 34.75% 15.67%', '59.5% 80.67% 37% 17%', '60% 80.67% 37.75% 17.33%', '59.75% 62.53% 37.44% 20.5%', 'Manage your website'],
                        ['67% 50.5% 25% 15.67%', '69.25% 80.67% 27.25% 17%', '69.75% 80.67% 28% 17.33%', '69.5% 66.54% 27.69% 20.5%', 'Contact support'],
                    ] as [$rowInset, $boxInset, $chkInset, $lblInset, $label])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('e98c2158db9f0f3a.svg') }}" alt="" class="absolute" style="inset: {{ $rowInset }}; width: 33.83%; height: 8%;">
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('de2425a31f83048c.svg') }}" alt="" class="absolute" style="inset: {{ $boxInset }}; width: 2.33%; height: 3.5%;">
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('dbdd02374b92328a.svg') }}" alt="" class="absolute" style="inset: {{ $chkInset }}; width: 2%; height: 2.25%;">
                        <p class="absolute font-sans font-bold text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: {{ $lblInset }};">{{ $label }}</p>
                    @endforeach
                    {{-- Agent avatar --}}
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('af7f57cf042902e6.svg') }}" alt="" class="absolute" style="inset: 24.25% 22% 46.25% 58.33%; width: 19.67%; height: 29.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('3fe2eafa4c6318cc.svg') }}" alt="" class="absolute" style="inset: 42% 24.17% 49.5% 60.5%; width: 15.33%; height: 8.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('81a58cac4b4e89cb.svg') }}" alt="" class="absolute" style="inset: 43% 30.17% 52% 66.5%; width: 3.33%; height: 5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('918af7c7a3ae7b4d.svg') }}" alt="" class="absolute" style="inset: 29.25% 27.17% 56.75% 63.5%; width: 9.33%; height: 14%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('a938680b8f1f684f.svg') }}" alt="" class="absolute" style="inset: 27.61% 27% 63% 63.27%; width: 9.73%; height: 9.39%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('56c68d50df82ede4.svg') }}" alt="" class="absolute" style="inset: 29.25% 26.5% 62.75% 62.83%; width: 10.67%; height: 8%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1d6b475a0471e4c3.svg') }}" alt="" class="absolute" style="inset: 36.25% 36.17% 58% 62.17%; width: 1.66%; height: 5.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('1d6b475a0471e4c3.svg') }}" alt="" class="absolute" style="inset: 36.25% 25.83% 58% 72.5%; width: 1.67%; height: 5.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4d5939885351cf30.svg') }}" alt="" class="absolute" style="inset: 40.75% 26.67% 55.75% 70.5%; width: 2.83%; height: 3.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('621cb8de4583e23f.svg') }}" alt="" class="absolute" style="inset: 43.5% 29.17% 55% 69.83%; width: 1%; height: 1.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('09561ff59044d4fc.svg') }}" alt="" class="absolute" style="inset: 39.5% 30.5% 59.75% 66.83%; width: 2.67%; height: 0.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('7b7de2d9546024f0.svg') }}" alt="" class="absolute" style="inset: 36.87% 33.08% 62.38% 66.42%; width: 0.5%; height: 0.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('7b7de2d9546024f0.svg') }}" alt="" class="absolute" style="inset: 36.87% 30.08% 62.38% 69.42%; width: 0.5%; height: 0.75%;">
                    {{-- Chat popup --}}
                    @foreach([
                        ['53% 9.17% 7.5% 45.67%', '5efd814e6d87cb48.svg'],
                        ['53.25% 9% 7% 45.5%', '99d6dd8e27902574.svg'],
                        ['53.5% 8.83% 6.5% 45.33%', '91ccffe834ec3f70.svg'],
                        ['53.75% 8.67% 6% 45.17%', '216b8246fe4bfeff.svg'],
                        ['54% 8.5% 5.5% 45%', 'fbca6a0c7e8d4472.svg'],
                        ['54.25% 8.33% 5% 44.83%', 'e7fe0e3c3d1d0082.svg'],
                        ['54.5% 8.17% 4.5% 44.67%', 'd44fe92159ee3176.svg'],
                    ] as [$inset, $svg])
                        <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak($svg) }}" alt="" class="absolute" style="inset: {{ $inset }}; width: 45.16%; height: 39.5%;">
                    @endforeach
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('2c4dd3d2377bf967.svg') }}" alt="" class="absolute" style="inset: 52% 9.67% 9.5% 46.17%; width: 44.16%; height: 38.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('9f1f8f594bcb2d2c.svg') }}" alt="" class="absolute" style="inset: 52.25% 9.83% 39.75% 46.33%; width: 43.84%; height: 8%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('835d6379467661c6.svg') }}" alt="" class="absolute" style="inset: 54.75% 49.67% 42.25% 48.33%; width: 2%; height: 3%;">
                    <p class="absolute font-sans font-bold text-white text-[1.8cqw] whitespace-nowrap" style="inset: 54.5% 36.24% 42.29% 51.33%;">Refak support</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('cd641b81088b3081.svg') }}" alt="" class="absolute" style="inset: 55.5% 12% 43% 87%; width: 1%; height: 1.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('4cf4e209a97aebff.svg') }}" alt="" class="absolute" style="inset: 62.5% 22% 30.75% 48.5%; width: 29.5%; height: 6.75%;">
                    <p class="absolute font-sans text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 64.25% 28.79% 32.94% 50.5%;">Hi! How can we help today?</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('9480b4a12ae54bd7.svg') }}" alt="" class="absolute" style="inset: 71.25% 12% 22.25% 58.83%; width: 29.17%; height: 6.5%;">
                    <p class="absolute font-sans text-white text-[1.65cqw] whitespace-nowrap" style="inset: 73% 22.47% 24.19% 60.83%;">I need help publishing.</p>
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('84600adeeb683c22.svg') }}" alt="" class="absolute" style="inset: 79.5% 22.17% 13.5% 48.5%; width: 29.33%; height: 7%;">
                    <p class="absolute font-sans text-[#39176e] text-[1.65cqw] whitespace-nowrap" style="inset: 81.25% 28.93% 15.94% 50.5%;">Of course! Let’s get started.</p>
                    {{-- Bottom-left chat bubble badge --}}
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ae67f5375b76c2bc.svg') }}" alt="" class="absolute" style="inset: 76.75% 82.67% 10.5% 8.83%; width: 8.5%; height: 12.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('528a95f36c2ae2bf.svg') }}" alt="" class="absolute" style="inset: 75.5% 82.83% 11.75% 8.67%; width: 8.5%; height: 12.75%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('ee9d03995091a87e.svg') }}" alt="" class="absolute" style="inset: 79.62% 85.08% 14.88% 10.92%; width: 4%; height: 5.5%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('711f68306f5de7c2.svg') }}" alt="" class="absolute" style="inset: 81.22% 87.82% 17.98% 11.65%; width: 0.53%; height: 0.8%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('711f68306f5de7c2.svg') }}" alt="" class="absolute" style="inset: 81.22% 86.82% 17.98% 12.65%; width: 0.53%; height: 0.8%;">
                    <img loading="lazy" decoding="async" src="{{ \App\Services\LandingAsset::refak('711f68306f5de7c2.svg') }}" alt="" class="absolute" style="inset: 81.22% 85.82% 17.98% 13.65%; width: 0.53%; height: 0.8%;">
                </div>
            </div>
        </div>
    </div>
</section>
