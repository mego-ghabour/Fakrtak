<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | منصة رفاق</title>

    <!-- Refak Core Typography (Alexandria + IBM Plex Sans Arabic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['IBM Plex Sans Arabic', 'sans-serif'],
                        display: ['Alexandria', 'IBM Plex Sans Arabic', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ground: #F6F9FF;
            --surface: #ffffff;
            --raised: #EFE4FF;
            --tint-50: #EFE4FF;
            --tint-100: #E2CEFF;
            --border: #E4EEF0;
            --rule: #EFF3F8;
            --control: #D4DFEC;
            --text: #01003A;
            --muted: #51627A;
            --faint: #64748B;
            --accent: #39176E;
            --accent-ink: #01003A;
            --cta: #FD6903;
            --positive: #157f4b;
            --negative: #c4242a;
            --warning: #b45309;
        }

        body {
            font-family: 'IBM Plex Sans Arabic', sans-serif;
            background-color: var(--ground);
            color: var(--text);
            font-size: 14px;
            line-height: 1.55;
        }

        h1, h2, h3, h4, .font-display, .text-\[28px\] {
            font-family: 'Alexandria', 'IBM Plex Sans Arabic', sans-serif;
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }
        .dir-ltr { direction: ltr; unicode-bidi: embed; }
        .font-alexandria { font-family: 'Alexandria', sans-serif; }
        .font-almarai { font-family: 'Almarai', sans-serif; }
        .font-cairo { font-family: 'Cairo', sans-serif; }
        .font-changa { font-family: 'Changa', sans-serif; }
        .font-ibm { font-family: 'IBM Plex Sans Arabic', sans-serif; }
        .font-readex { font-family: 'Readex Pro', sans-serif; }
        .font-tajawal { font-family: 'Tajawal', sans-serif; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--ground); }
        ::-webkit-scrollbar-thumb { background: var(--control); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--faint); }

        /* Accent Ladder: pale tint fill + full brand hue on icon, zero left bar */
        .nav-item.active {
            background-color: var(--tint-50);
            color: var(--text);
            font-weight: 600;
        }
        .nav-item.active i {
            color: var(--accent);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(57, 23, 110, 0.12);
        }

        .refak-color-swatch {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 46px;
            height: 46px;
            border-radius: 9999px;
            border: 2px solid #E4EEF0;
            background: transparent;
            padding: 0;
            cursor: pointer;
            overflow: hidden;
            box-shadow: 0 4px 12px -4px rgba(1, 0, 58, 0.25);
            transition: transform 150ms ease, border-color 150ms ease;
        }
        .refak-color-swatch:hover {
            transform: scale(1.06);
            border-color: #39176E;
        }
        .refak-color-swatch::-webkit-color-swatch-wrapper {
            padding: 0;
        }
        .refak-color-swatch::-webkit-color-swatch {
            border: none;
            border-radius: 9999px;
        }

        .refak-dropzone.is-dragover {
            border-color: #39176E !important;
            background-color: rgba(239, 228, 255, 0.35) !important;
        }

        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .toast-enter {
            animation: toastSlideIn 180ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="bg-[#F6F9FF] text-[#01003A] min-h-screen antialiased flex flex-col lg:flex-row">

    <!-- Non-blocking Toast Container -->
    <div id="toastContainer" class="fixed top-4 left-4 z-[60] flex flex-col gap-2 max-w-sm pointer-events-none"></div>

    <!-- Mobile Top Navigation Header (<lg, 52px) -->
    <header class="lg:hidden bg-white border-b border-[#e3e9f0] px-4 h-[52px] flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleMobileSidebar()" aria-label="فتح القائمة" class="w-9 h-9 rounded-lg bg-[#f7f9fc] border border-[#cfd9e3] flex items-center justify-center text-[#0f2537] hover:bg-[#eef6fc] transition">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#39176E] to-[#01003A] flex items-center justify-center shadow-xs">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </span>
                <span class="font-extrabold text-sm text-[#01003A] tracking-tight">REFAK</span>
            </div>
        </div>

        @if($site)
            <div class="flex items-center gap-2">
                <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 text-xs text-white font-semibold px-3 py-1.5 rounded-lg bg-[#0f2537] hover:bg-[#1f6fa8] transition">
                    <i class="fa-solid fa-paintbrush text-[11px]"></i>
                    <span>المحرر</span>
                </a>
                <a href="{{ $site->public_url }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-[#0f2537] bg-white font-medium px-2.5 py-1.5 rounded-lg border border-[#cfd9e3] hover:bg-[#f7f9fc] transition">
                    <span>المتجر</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-[#526575]"></i>
                </a>
            </div>
        @endif
    </header>

    <!-- Mobile Sidebar Drawer Backdrop -->
    <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-[#0f2537]/40 z-40 hidden lg:hidden transition-opacity"></div>

    <!-- SIDEBAR (Open Plane: crisp white surface with 1px hairline separation) -->
    <aside id="sidebarDrawer" class="fixed lg:sticky top-0 right-0 z-50 h-screen w-[252px] bg-white border-l border-[#e3e9f0] shrink-0 flex flex-col justify-between transition-transform duration-200 ease-out transform translate-x-full lg:translate-x-0 overflow-y-auto">
        <div>
            <!-- Brand & Workspace Switcher -->
            <div class="px-4 pt-5 pb-4 border-b border-[#eff3f8] space-y-3.5">
                <div class="flex items-center justify-between">
                    <a href="{{ route('welcome') }}" class="flex items-center gap-2.5 group">
                        <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#39176E] to-[#01003A] flex items-center justify-center shadow-xs transition-transform group-hover:scale-105">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </span>
                        <div>
                            <span class="font-extrabold text-sm text-[#01003A] block leading-tight group-hover:text-[#39176E] transition">REFAK</span>
                            <span class="text-[11px] text-[#51627A] block">لوحة تحكم التاجر</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleMobileSidebar()" aria-label="إغلاق القائمة" class="lg:hidden text-[#4a6070] hover:text-[#0f2537] p-1.5">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                @if($site)
                    @php $subInfo = $site->subscription_info; @endphp
                    <div class="bg-[#f7f9fc] border border-[#e3e9f0] rounded-xl p-3 space-y-2.5">
                        <div class="flex items-center gap-2.5">
                            @if($site->logo_url)
                                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-9 h-9 rounded-lg object-cover border border-[#e3e9f0] shrink-0 bg-white">
                            @else
                                <div class="w-9 h-9 rounded-lg text-white font-bold text-sm flex items-center justify-center shrink-0" style="background-color: {{ $site->primary_color ?? '#0f2537' }}">
                                    {{ mb_substr($site->business_name, 0, 1) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <h2 class="text-xs font-bold text-[#0f2537] truncate" title="{{ $site->business_name }}">{{ $site->business_name }}</h2>
                                <span class="inline-block mt-0.5 text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $subInfo['bg'] ?? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' }}">
                                    {{ $subInfo['label'] ?? 'نشط' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-[#4a6070] pt-2 border-t border-[#e3e9f0]">
                            <span class="truncate max-w-[130px] font-mono text-[11px] dir-ltr">{{ $site->display_url }}</span>
                            <a href="{{ $site->public_url }}" target="_blank" class="text-[#1f6fa8] hover:text-[#0f2537] font-semibold inline-flex items-center gap-1 transition shrink-0">
                                <span>معاينة</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                        @if(isset($userSites) && $userSites->count() > 1)
                            <form action="{{ route('tenant.site.switch') }}" method="POST" class="pt-2 border-t border-[#e3e9f0]">
                                @csrf
                                <label class="block text-[10px] font-bold text-[#526575] mb-1">التبديل بين متاجرك ({{ $userSites->count() }}):</label>
                                <select name="site_id" onchange="this.form.submit()" class="w-full h-8 text-xs bg-white border border-[#cfd9e3] rounded-lg px-2 text-[#0f2537] font-semibold">
                                    @foreach($userSites as $uSite)
                                        <option value="{{ $uSite->id }}" {{ (int) $uSite->id === (int) $site->id ? 'selected' : '' }}>
                                            {{ $uSite->business_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    </div>
                @endif

                <!-- Quick Navigation Search -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#526575]"></i>
                    <input type="text" id="sidebarQuickFilter" oninput="filterSidebarNav(this.value)" placeholder="انتقال سريع... ( / )" class="w-full h-8 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg pr-8 pl-2.5 text-[#0f2537] placeholder-[#526575]">
                </div>
            </div>

            <!-- Navigation Sections -->
            <nav class="p-3 space-y-5" id="sidebarNavGroups" aria-label="أقسام لوحة التاجر">
                <div>
                    <span class="px-3 text-[12px] font-medium text-[#526575] block mb-1.5">العمليات اليومية</span>
                    <ul class="space-y-0.5 text-[14px]">
                        <li>
                            <button type="button" onclick="switchTab('overview')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition active" data-tab="overview" data-keywords="نظرة عامة احصائيات زيارات تحويل">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-chart-pie w-4 text-center text-[#526575]"></i>
                                    <span>نظرة عامة</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('orders')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#01003A] hover:bg-[#F6F9FF] transition" data-tab="orders" data-keywords="طلبات السلة مبيعات فواتير تسليم">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-bag-shopping w-4 text-center text-[#526575]"></i>
                                    <span>طلبات السلة</span>
                                </span>
                                @if($site)
                                    @php
                                        $sbNewOrders = (int) ($newOrdersCount ?? 0);
                                        $sbTotalOrders = (int) ($totalOrdersCount ?? 0);
                                    @endphp
                                    <span id="sidebarOrdersBadge"
                                          class="text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums {{ $sbNewOrders > 0 ? 'bg-[#FD6903] text-white' : ($sbTotalOrders > 0 ? 'bg-[#EFE4FF] text-[#39176E]' : 'hidden') }}">
                                        {{ $sbNewOrders > 0 ? $sbNewOrders . ' جديد' : $sbTotalOrders }}
                                    </span>
                                @endif
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('leads')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="leads" data-keywords="الطلبات العملاء رسائل مواعيد اكسل">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-user-group w-4 text-center text-[#526575]"></i>
                                    <span>الطلبات والعملاء</span>
                                </span>
                                @if($site)
                                    @php
                                        $sbNewLeads = (int) ($newLeadsCount ?? $site->leads()->where('status', 'new')->count());
                                        $sbTotalLeads = (int) ($totalLeadsCount ?? $site->leads()->count());
                                    @endphp
                                    <span id="sidebarLeadsBadge"
                                          class="text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums {{ $sbNewLeads > 0 ? 'bg-[#1f6fa8] text-white' : ($sbTotalLeads > 0 ? 'bg-[#eff4f9] text-[#0f2537]' : 'hidden') }}">
                                        {{ $sbNewLeads > 0 ? $sbNewLeads . ' جديد' : $sbTotalLeads }}
                                    </span>
                                @endif
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('products')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="products" data-keywords="المنتجات الكتالوج اصناف اسعار خصم">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-boxes-stacked w-4 text-center text-[#526575]"></i>
                                    <span>المنتجات والكتالوج</span>
                                </span>
                                @if($products->count() > 0)
                                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-[#eff4f9] text-[#0f2537] font-semibold tabular-nums">{{ $products->count() }}</span>
                                @endif
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('commerce')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#01003A] hover:bg-[#F6F9FF] transition" data-tab="commerce" data-keywords="سلة الطلبات كوبونات خصم توصيل شحن">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-cart-shopping w-4 text-center text-[#526575]"></i>
                                    <span>السلة والكوبونات</span>
                                </span>
                                @if($site)
                                    @php $sbCouponsCount = count($site->effective_commerce['coupons'] ?? []); @endphp
                                    @if($sbCouponsCount > 0)
                                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-[#EFE4FF] text-[#39176E] font-bold tabular-nums">{{ $sbCouponsCount }}</span>
                                    @endif
                                @endif
                            </button>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="px-3 text-[12px] font-medium text-[#526575] block mb-1.5">الاستوديو والمحتوى</span>
                    <ul class="space-y-0.5 text-[14px]">
                        <li>
                            <a href="{{ route('tenant.editor') }}" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[#39176E] bg-[#EFE4FF]/70 border border-[#E2CEFF] hover:border-[#39176E] font-bold transition mb-1.5" data-keywords="تصميم المتجر محرر مرئي الوان">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-paintbrush w-4 text-center text-[#39176E]"></i>
                                    <span>المحرر المرئي</span>
                                </span>
                                <span class="text-[11px] px-2 py-0.5 rounded-full bg-white text-[#39176E] font-bold">استوديو</span>
                            </a>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('branding')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="branding" data-keywords="الهوية المظهر ثيم قالب خط الوان شعار">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-palette w-4 text-center text-[#526575]"></i>
                                    <span>الهوية والمظهر</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('header-footer')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="header-footer" data-keywords="الهيدر الفوتر روابط سوشيال">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-sliders w-4 text-center text-[#526575]"></i>
                                    <span>الهيدر والفوتر والروابط</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('sections')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="sections" data-keywords="ترتيب الاقسام اخفاء اظهار">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-layer-group w-4 text-center text-[#526575]"></i>
                                    <span>ترتيب الأقسام</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('gallery')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="gallery" data-keywords="معرض الصور اعمال">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-images w-4 text-center text-[#526575]"></i>
                                    <span>معرض الصور</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('pages')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="pages" data-keywords="الصفحات التعريفية سياسة خصوصية شروط">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-file-lines w-4 text-center text-[#526575]"></i>
                                    <span>الصفحات التعريفية</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('content')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="content" data-keywords="الخدمات اراء العملاء اسئلة شائعة ارقام">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-list-check w-4 text-center text-[#526575]"></i>
                                    <span>الخدمات وآراء العملاء</span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="px-3 text-[12px] font-medium text-[#526575] block mb-1.5">الإعدادات والحساب</span>
                    <ul class="space-y-0.5 text-[14px]">
                        <li>
                            <button type="button" onclick="switchTab('seo')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#01003A] hover:bg-[#F6F9FF] transition" data-tab="seo" data-keywords="سيو seo جوجل بحث كلمات مفتاحية خريطة موقع واتساب">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-magnifying-glass-chart w-4 text-center text-[#526575]"></i>
                                    <span>تحسين السيو (SEO)</span>
                                </span>
                                @if($site)
                                    @php $sbSeoPct = $site->seo_score['score'] ?? 0; @endphp
                                    <span class="text-[11px] px-2 py-0.5 rounded-full font-bold tabular-nums {{ $sbSeoPct >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $sbSeoPct }}%</span>
                                @endif
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('settings')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="settings" data-keywords="الاعدادات بيكسل دومين نطاق واتساب خريطة">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-gear w-4 text-center text-[#526575]"></i>
                                    <span>الإعدادات والبيكسل</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('account')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc] transition" data-tab="account" data-keywords="حسابي كلمة المرور بيانات الدخول">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-user-shield w-4 text-center text-[#526575]"></i>
                                    <span>حسابي وكلمة المرور</span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Sidebar Footer: User Account Row -->
        <div class="p-3 border-t border-[#eff3f8]">
            <div class="flex items-center justify-between p-2 rounded-lg hover:bg-[#f7f9fc] transition">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-8 h-8 rounded-full bg-[#eef6fc] border border-[#dceefb] text-[#0f3d5e] font-bold text-xs flex items-center justify-center shrink-0">
                        {{ mb_substr($user->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <span class="text-xs font-semibold text-[#0f2537] block truncate leading-tight">{{ $user->name }}</span>
                        <span class="text-[11px] text-[#526575] block truncate">{{ $user->email }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline shrink-0">
                    @csrf
                    <button type="submit" class="p-1.5 text-[#4a6070] hover:text-[#c4242a] hover:bg-[#ffedea] rounded-lg transition" title="تسجيل الخروج" aria-label="تسجيل الخروج">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN OPEN-PLANE CANVAS AREA -->
    <main class="flex-1 min-w-0 overflow-y-auto">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-7 lg:px-8 py-6 sm:py-8 min-h-screen flex flex-col justify-between">
            <div>
                <!-- Top Canvas Header (One clear title + scope subtitle + non-redundant primary actions) -->
                <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-[#e3e9f0] mb-6">
                    <div>
                        <nav class="flex items-center gap-1.5 text-xs text-[#526575] mb-1.5" aria-label="مسار لوحة التحكم">
                            <span>لوحة التحكم</span>
                            <i class="fa-solid fa-chevron-left text-[9px] text-[#526575]"></i>
                            <span id="breadcrumbCurrent" class="text-[#0f2537] font-semibold">نظرة عامة</span>
                        </nav>
                        <h1 id="canvasMainTitle" class="text-[24px] font-bold text-[#0f2537] tracking-[-0.015em] leading-tight">نظرة عامة على المتجر</h1>
                        @if($site)
                            <p class="text-[13px] text-[#4a6070] mt-1">
                                {{ $site->business_name }} &middot; {{ $site->business_type_name }} &middot; قالب {{ $site->theme_name }}
                            </p>
                        @endif
                    </div>

                    @if($site)
                        <div class="hidden lg:flex flex-wrap items-center gap-2 shrink-0">
                            <span id="unsavedChangesBadge" class="hidden inline-flex items-center gap-1.5 px-2.5 h-8 rounded-lg text-xs font-semibold bg-[#fffbeb] text-[#92400e] border border-[#fde68a]">
                                <i class="fa-solid fa-circle-dot text-[9px] text-[#b45309]"></i>
                                <span>تعديلات غير محفوظة</span>
                            </span>
                            <button type="button" onclick="switchTab('products')" class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-[13px] font-semibold text-[#0f2537] bg-white border border-[#cfd9e3] hover:border-[#1f6fa8] transition">
                                <i class="fa-solid fa-plus text-[11px] text-[#1f6fa8]"></i>
                                <span>إضافة منتج</span>
                            </button>
                            <button type="button" onclick="copyStoreUrl('{{ $site->public_url }}', this)" class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-[13px] font-medium text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#f7f9fc] transition">
                                <i class="fa-regular fa-copy text-xs text-[#526575]"></i>
                                <span>نسخ الرابط</span>
                            </button>
                            <a href="{{ $site->public_url }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 h-9 rounded-xl text-[13px] font-bold text-white bg-[#FD6903] hover:bg-[#E55D00] shadow-xs transition">
                                <span>زيارة المتجر</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                            </a>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 px-4 h-9 rounded-xl text-[13px] font-bold text-white bg-[#39176E] hover:bg-[#01003A] transition">
                                <i class="fa-solid fa-paintbrush text-[11px]"></i>
                                <span>المحرر المرئي</span>
                            </a>
                        </div>
                        <div class="flex lg:hidden items-center gap-2">
                            <button type="button" onclick="copyStoreUrl('{{ $site->public_url }}', this)" class="inline-flex items-center gap-1.5 px-3 h-9 rounded-lg text-[13px] font-medium text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#f7f9fc] transition">
                                <i class="fa-regular fa-copy text-xs text-[#526575]"></i>
                                <span>نسخ رابط المتجر</span>
                            </button>
                        </div>
                    @endif
                </header>

                <!-- Admin Support Impersonation Banner -->
                @if(session('impersonator_admin_id'))
                    <div class="mb-6 bg-[#fffbeb] border border-[#fde68a] text-[#92400e] px-4 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs font-semibold">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-user-secret text-sm text-[#b45309]"></i>
                            <span>أنت تتصفح لوحة التاجر الآن بوضع الدعم الفني من الإدارة العليا.</span>
                        </div>
                        <form action="{{ route('impersonate.leave') }}" method="POST" class="inline shrink-0">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 bg-[#0f2537] hover:bg-[#1f6fa8] text-white px-3.5 py-1.5 rounded-lg font-bold transition">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                <span>العودة إلى لوحة الإدارة</span>
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Global Flash Alerts -->
                @if(session('success'))
                    <div class="mb-6 bg-[#dcfae5] border border-[#a7f3d0] text-[#04250e] px-4 py-3 rounded-xl flex items-center justify-between text-xs font-semibold">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#047857]"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#04250e] hover:opacity-75"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="mb-6 bg-[#ffedea] border border-[#f5c2ba] text-[#831c1e] px-4 py-3 rounded-xl text-xs flex items-center gap-2 font-semibold">
                        <i class="fa-solid fa-circle-exclamation text-[#b91c1c]"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(!$site)
                    <!-- Setup Wizard if merchant doesn't have site yet -->
                    <div class="text-center py-14 max-w-lg mx-auto space-y-6">
                        <div class="w-12 h-12 bg-[#f7f9fc] border border-[#e3e9f0] rounded-xl flex items-center justify-center text-[#1f6fa8] text-xl mx-auto">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-[#0f2537]">أهلاً بك! لنبدأ بإطلاق موقعك الآن</h2>
                            <p class="text-xs text-[#4a6070] mt-1">اختر قالباً واسماً لنشاطك، وسيتكفل النظام بإنشاء الموقع فوراً.</p>
                        </div>
                        <form action="{{ route('tenant.site.update') }}" method="POST" class="space-y-4 text-right">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">اسم النشاط التجاري</label>
                                <input type="text" name="business_name" required placeholder="مثال: مطعم شاورما الطيب" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-[#cfd9e3] bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">القالب المناسب</label>
                                <select name="theme" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-[#cfd9e3] bg-white">
                                    @foreach($themes as $themeKey => $t)
                                        <option value="{{ $themeKey }}">{{ $t['name'] }} ({{ $t['category'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-[#1f6fa8] hover:bg-[#0f2537] text-white font-bold rounded-lg text-xs transition">إطلاق الموقع وتفعيل اللوحة</button>
                        </form>
                    </div>
                @else
                    @include('tenant.partials.overview')
                    @include('tenant.partials.orders')
                    @include('tenant.partials.products')
                    @include('tenant.partials.commerce')
                    @include('tenant.partials.branding')
                    @include('tenant.partials.sections')
                    @include('tenant.partials.leads')
                    @include('tenant.partials.gallery')
                    @include('tenant.partials.pages')
                    @include('tenant.partials.seo')
                    @include('tenant.partials.settings')
                    @include('tenant.partials.content')
                    @include('tenant.partials.header-footer')
                    @include('tenant.partials.account')
                @endif
            </div>

            @include('tenant.partials.modals')
            <!-- Sheet Footer Info -->
            <footer class="pt-8 mt-10 border-t border-[#e3e9f0] flex flex-col sm:flex-row sm:items-center justify-between text-xs text-[#526575] gap-2">
                <div>
                    منصة رفاق WaaS &copy; {{ date('Y') }} &middot; جميع الحقوق محفوظة
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <a href="{{ route('welcome') }}" class="hover:text-[#0f2537] font-medium transition">الرئيسية</a>
                    <span>&middot;</span>
                    <a href="{{ route('welcome') }}#themes" class="hover:text-[#0f2537] font-medium transition">الثيمات</a>
                    <span>&middot;</span>
                    <a href="{{ route('welcome') }}#pricing" class="hover:text-[#0f2537] font-medium transition">الأسعار</a>
                </div>
            </footer>
        </div>
    </main>

    <!-- Client-side Interactive JavaScript -->
    <script>
        // Tab titles map
        const tabTitles = {
            'overview': 'نظرة عامة على المتجر',
            'orders': 'طلبات السلة الذكية والمبيعات',
            'products': 'المنتجات والكتالوج المصغر',
            'commerce': 'سلة الطلبات، الكوبونات والتوصيل',
            'branding': 'الهوية والمظهر والخطوط',
            'header-footer': 'الهيدر والفوتر والروابط',
            'sections': 'محرك ترتيب الأقسام',
            'leads': 'سجل الطلبات والعملاء',
            'gallery': 'معرض الصور والأعمال',
            'pages': 'الصفحات التعريفية والسياسات',
            'content': 'الخدمات وآراء العملاء',
            'seo': 'استوديو تحسين محركات البحث (SEO)',
            'settings': 'الإعدادات والبيكسل والدومين',
            'account': 'بيانات الحساب وكلمة المرور'
        };

        const breadcrumbs = {
            'overview': 'نظرة عامة',
            'orders': 'طلبات السلة',
            'products': 'المنتجات والكتالوج',
            'commerce': 'السلة والكوبونات',
            'branding': 'الهوية والمظهر',
            'header-footer': 'الهيدر والفوتر',
            'sections': 'ترتيب الأقسام',
            'leads': 'الطلبات والعملاء',
            'gallery': 'معرض الصور',
            'pages': 'الصفحات التعريفية',
            'content': 'الخدمات وآراء العملاء',
            'seo': 'تحسين السيو (SEO)',
            'settings': 'الإعدادات والبيكسل',
            'account': 'بيانات الحساب'
        };

        // Non-blocking Toast Notification
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            const styles = type === 'error'
                ? 'bg-[#ffedea] border-[#f5c2ba] text-[#831c1e]'
                : 'bg-[#0f2537] border-[#0f2537] text-white';
            const icon = type === 'error'
                ? 'fa-circle-exclamation text-[#b91c1c]'
                : 'fa-circle-check text-[#34d399]';
            toast.className = `toast-enter pointer-events-auto flex items-center gap-2.5 px-4 py-2.5 rounded-xl border text-xs font-semibold ${styles}`;
            const iconEl = document.createElement('i');
            iconEl.className = `fa-solid ${icon}`;
            const textEl = document.createElement('span');
            textEl.textContent = message;
            toast.appendChild(iconEl);
            toast.appendChild(textEl);
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 180ms ease';
                setTimeout(() => toast.remove(), 200);
            }, 3000);
        }

        // Custom Confirm Modal
        let pendingConfirmForm = null;
        function confirmDeleteForm(form, title, message) {
            pendingConfirmForm = form;
            const modal = document.getElementById('confirmActionModal');
            document.getElementById('confirmModalTitle').textContent = title || 'تأكيد الحذف';
            document.getElementById('confirmModalMessage').textContent = message || 'هل أنت متأكد من هذا الإجراء؟';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeConfirmModal() {
            pendingConfirmForm = null;
            const modal = document.getElementById('confirmActionModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.getElementById('confirmModalSubmitBtn')?.addEventListener('click', function() {
            if (pendingConfirmForm) {
                const form = pendingConfirmForm;
                closeConfirmModal();
                form.submit();
            }
        });

        // Switch active tab
        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.nav-item').forEach(btn => btn.classList.remove('active'));

            const activeContent = document.getElementById('tab-' + tabId);
            if (activeContent) {
                activeContent.classList.remove('hidden');
            }

            document.querySelectorAll(`.nav-item[data-tab="${tabId}"]`).forEach(btn => {
                btn.classList.add('active');
            });

            const titleEl = document.getElementById('canvasMainTitle');
            const breadcrumbEl = document.getElementById('breadcrumbCurrent');
            if (titleEl && tabTitles[tabId]) titleEl.textContent = tabTitles[tabId];
            if (breadcrumbEl && breadcrumbs[tabId]) breadcrumbEl.textContent = breadcrumbs[tabId];

            if (tabId === 'branding') {
                loadPreviewFonts();
            }

            if (history.pushState) {
                history.pushState(null, null, '#' + tabId);
            } else {
                location.hash = '#' + tabId;
            }

            closeMobileSidebar();
            localStorage.setItem('fekrty_active_tab', tabId);
        }

        // Lazy-load Arabic preview fonts only when Branding tab is opened
        let previewFontsLoaded = false;
        function loadPreviewFonts() {
            if (previewFontsLoaded) return;
            previewFontsLoaded = true;
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://fonts.googleapis.com/css2?family=Alexandria:wght@400;600;700&family=Almarai:wght@400;700&family=Changa:wght@400;600;700&family=Readex+Pro:wght@400;600;700&family=Tajawal:wght@400;500;700&display=swap';
            document.head.appendChild(link);
        }

        // Sidebar Quick Navigation Filter (also hides empty group headers)
        function filterSidebarNav(query) {
            const q = (query || '').trim().toLowerCase();
            const groups = document.querySelectorAll('#sidebarNavGroups > div');
            groups.forEach(group => {
                const items = group.querySelectorAll('li');
                let visibleInGroup = 0;
                items.forEach(li => {
                    const el = li.querySelector('[data-keywords]');
                    const text = (li.textContent + ' ' + (el ? el.getAttribute('data-keywords') : '')).toLowerCase();
                    const match = (!q || text.includes(q));
                    li.style.display = match ? '' : 'none';
                    if (match) visibleInGroup++;
                });
                group.style.display = visibleInGroup > 0 ? '' : 'none';
            });
        }

        // Keyboard Shortcuts: '/' to focus sidebar search, 'Escape' to close modals
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
                e.preventDefault();
                const searchInput = document.getElementById('sidebarQuickFilter');
                if (searchInput) searchInput.focus();
            } else if (e.key === 'Escape') {
                closeEditProductModal();
                closeEditPageModal();
                closeLeadDetailsModal();
                closeConfirmModal();
            }
        });

        // Backdrop click to close modals
        ['editProductModal', 'editPageModal', 'leadDetailsModal', 'confirmActionModal'].forEach(id => {
            const el = document.getElementById(id);
            el?.addEventListener('click', function(e) {
                if (e.target === el) {
                    if (id === 'editProductModal') closeEditProductModal();
                    if (id === 'editPageModal') closeEditPageModal();
                    if (id === 'leadDetailsModal') closeLeadDetailsModal();
                    if (id === 'confirmActionModal') closeConfirmModal();
                }
            });
        });

        // Mobile Sidebar Drawer Toggle
        function toggleMobileSidebar() {
            const drawer = document.getElementById('sidebarDrawer');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (!drawer || !backdrop) return;

            const isClosed = drawer.classList.contains('translate-x-full');
            if (isClosed) {
                drawer.classList.remove('translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                drawer.classList.add('translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function closeMobileSidebar() {
            const drawer = document.getElementById('sidebarDrawer');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (drawer) drawer.classList.add('translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }

        // Track Unsaved Form Edits + Visual Header Badge
        let hasUnsavedFormEdits = false;
        function setUnsavedEdits(dirty) {
            hasUnsavedFormEdits = !!dirty;
            const badge = document.getElementById('unsavedChangesBadge');
            if (badge) badge.classList.toggle('hidden', !hasUnsavedFormEdits);
        }
        window.addEventListener('beforeunload', function(e) {
            if (hasUnsavedFormEdits) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // Instant Image File Preview
        function previewImageFile(input, previewImgId) {
            const img = document.getElementById(previewImgId);
            if (!img || !input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = function(ev) {
                img.src = ev.target.result;
                img.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }

        // On Page Load: Restore active tab (server flash > leads query > hash > localStorage)
        document.addEventListener('DOMContentLoaded', function() {
            const serverTab = @json(session('active_tab'));
            const urlParams = new URLSearchParams(window.location.search);
            const queryTab = urlParams.get('tab');
            const hasLeadsQuery = urlParams.has('lead_status') || urlParams.has('lead_search') || urlParams.has('page');
            const hasOrdersQuery = urlParams.has('order_status') || urlParams.has('order_search') || urlParams.has('orders_page');
            const hash = window.location.hash.replace('#', '');
            const saved = localStorage.getItem('fekrty_active_tab');
            const targetTab = serverTab || queryTab || (hasOrdersQuery ? 'orders' : null) || (hasLeadsQuery ? 'leads' : null) || hash || saved || 'overview';
            if (document.getElementById('tab-' + targetTab)) {
                switchTab(targetTab);
            }

            // Track edits inside POST forms + Smooth AJAX Save on data-ajax-save forms
            document.querySelectorAll('main form[method="POST"]').forEach(form => {
                if (form.querySelector('input[name="_method"][value="DELETE"]')) return;
                form.addEventListener('input', () => setUnsavedEdits(true));
                form.addEventListener('change', () => setUnsavedEdits(true));

                if (form.getAttribute('data-ajax-save') === 'true') {
                    form.addEventListener('submit', async function(e) {
                        // Fall back to full page submit if a file is chosen so new asset URLs refresh cleanly
                        const hasSelectedFile = Array.from(form.querySelectorAll('input[type="file"]')).some(f => f.files && f.files.length > 0);
                        if (hasSelectedFile) {
                            setUnsavedEdits(false);
                            return;
                        }

                        e.preventDefault();
                        const submitBtn = form.querySelector('button[type="submit"]');
                        const prevText = submitBtn ? submitBtn.innerHTML : '';
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-[11px] ml-1.5"></i> جاري الحفظ...';
                        }

                        try {
                            const res = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: new FormData(form)
                            });
                            const data = await res.json();
                            if (res.ok && data.success) {
                                setUnsavedEdits(false);
                                showToast(data.message || 'تم حفظ التعديلات بنجاح');
                            } else {
                                const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
                                showToast(firstErr || data?.message || 'تعذر حفظ التعديلات، يرجى المراجعة', 'error');
                            }
                        } catch (err) {
                            showToast('تعذر الاتصال بالخادم أثناء الحفظ', 'error');
                        } finally {
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = prevText;
                            }
                        }
                    });
                } else {
                    form.addEventListener('submit', () => setUnsavedEdits(false));
                }
            });

            // Initialize Universal Refak Drag & Drop Image Dropzones
            initRefakDropzones();

            // Real Drag & Drop for Gallery
            const galleryForm = document.getElementById('galleryDropForm');
            const galleryInput = document.getElementById('galleryFilesInput');
            if (galleryForm && galleryInput) {
                ['dragenter', 'dragover'].forEach(evtName => {
                    galleryForm.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        galleryForm.classList.add('border-[#1f6fa8]', 'bg-[#eef6fc]/60');
                    });
                });
                ['dragleave', 'drop'].forEach(evtName => {
                    galleryForm.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        galleryForm.classList.remove('border-[#1f6fa8]', 'bg-[#eef6fc]/60');
                    });
                });
                galleryForm.addEventListener('drop', function(e) {
                    const files = e.dataTransfer?.files;
                    if (files && files.length > 0) {
                        const dt = new DataTransfer();
                        Array.from(files).forEach(f => dt.items.add(f));
                        galleryInput.files = dt.files;
                        previewGallerySelection(galleryInput);
                    }
                });
            }
        });

        // AJAX Toggle Product Availability
        async function toggleProductAvailability(btn) {
            const url = btn.getAttribute('data-toggle-url');
            if (!url) return;
            btn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    const active = !!data.is_available;
                    btn.textContent = active ? 'نشط' : 'معطل';
                    btn.className = 'text-xs font-semibold px-2.5 py-1 rounded-md border transition ' + (active
                        ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]'
                        : 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]');
                    const card = btn.closest('.product-card');
                    if (card) {
                        card.setAttribute('data-status', active ? 'active' : 'disabled');
                        filterProducts();
                    }
                    showToast(data.message || 'تم تحديث حالة المنتج');
                } else {
                    showToast('تعذر تحديث حالة المنتج', 'error');
                }
            } catch (e) {
                showToast('حدث خطأ في الاتصال', 'error');
            } finally {
                btn.disabled = false;
            }
        }

        // AJAX Update Lead Status + Update Sidebar New Counter
        async function updateLeadStatusAjax(selectEl) {
            const url = selectEl.getAttribute('data-status-url');
            if (!url) return;
            selectEl.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ status: selectEl.value })
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    const row = selectEl.closest('.lead-row');
                    if (row) {
                        row.setAttribute('data-status', data.status);
                        filterLeads();
                    }
                    const sbBadge = document.getElementById('sidebarLeadsBadge');
                    if (sbBadge && typeof data.new_leads_count === 'number') {
                        if (data.new_leads_count > 0) {
                            sbBadge.textContent = data.new_leads_count + ' جديد';
                            sbBadge.className = 'text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums bg-[#1f6fa8] text-white';
                        } else {
                            sbBadge.className = 'hidden';
                        }
                    }
                    if (data.status_counts) {
                        document.querySelectorAll('[data-lead-pill]').forEach(pill => {
                            const key = pill.getAttribute('data-lead-pill');
                            const lbl = pill.getAttribute('data-lead-label');
                            if (key && lbl && typeof data.status_counts[key] === 'number') {
                                pill.textContent = `${lbl} (${data.status_counts[key]})`;
                            }
                        });
                    }
                    showToast(data.message || 'تم تحديث حالة الطلب');
                } else {
                    showToast('تعذر تحديث حالة الطلب', 'error');
                }
            } catch (e) {
                showToast('حدث خطأ في الاتصال', 'error');
            } finally {
                selectEl.disabled = false;
            }
        }

        // Lead Details Modal
        function openLeadDetailsModal(lead) {
            if (!lead) return;
            document.getElementById('leadDetailName').textContent = lead.name || 'تفاصيل الطلب';
            const badge = document.getElementById('leadDetailStatusBadge');
            badge.textContent = lead.status_label || 'جديد';
            badge.className = 'text-[11px] font-semibold px-2 py-0.5 rounded-md border ' + (lead.status_badge_class || 'bg-[#eef6fc] text-[#0f2537] border-[#e3e9f0]');
            document.getElementById('leadDetailPhone').textContent = lead.phone || '-';
            document.getElementById('leadDetailDate').textContent = lead.created_at || '-';

            const emailWrap = document.getElementById('leadDetailEmailWrap');
            if (lead.email) {
                document.getElementById('leadDetailEmail').textContent = lead.email;
                emailWrap.classList.remove('hidden');
            } else {
                emailWrap.classList.add('hidden');
            }

            const apptWrap = document.getElementById('leadDetailAppointmentWrap');
            if (lead.appointment) {
                document.getElementById('leadDetailAppointment').textContent = lead.appointment;
                apptWrap.classList.remove('hidden');
            } else {
                apptWrap.classList.add('hidden');
            }

            document.getElementById('leadDetailService').textContent = lead.service || 'استفسار عام';
            document.getElementById('leadDetailMessage').textContent = lead.message || 'لم يترك العميل رسالة إضافية.';

            const waBtn = document.getElementById('leadDetailWhatsappBtn');
            if (lead.whatsapp_url) {
                waBtn.href = lead.whatsapp_url;
                waBtn.classList.remove('hidden');
            } else {
                waBtn.classList.add('hidden');
            }

            const modal = document.getElementById('leadDetailsModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLeadDetailsModal() {
            const modal = document.getElementById('leadDetailsModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function resetChartReadout() {
            const el = document.getElementById('chartHoverReadout');
            if (el) el.textContent = 'مرّر المؤشر على أي يوم لعرض التفاصيل الدقيقة للزيارات والطلبات.';
            document.getElementById('tenantChartCrosshair')?.setAttribute('opacity', '0');
            document.getElementById('tenantChartHoverDot')?.setAttribute('opacity', '0');
            const tip = document.getElementById('tenantChartTooltip');
            if (tip) tip.classList.add('opacity-0');
        }

        function updateChartReadout(date, views, wa, leads, cx, vy, svgW) {
            const el = document.getElementById('chartHoverReadout');
            if (el) {
                el.innerHTML = `<strong class="text-[#0f2537] dir-ltr inline-block">${escapeHtml(date)}</strong> — <span class="text-[#0f2537] font-semibold">${views} زيارة</span> &middot; <span class="text-[#1f6fa8] font-semibold">${wa} واتساب</span> &middot; <span class="text-[#c25700] font-semibold">${leads} طلب نموذج</span>`;
            }
            const line = document.getElementById('tenantChartCrosshair');
            const dot = document.getElementById('tenantChartHoverDot');
            const tip = document.getElementById('tenantChartTooltip');
            const wrap = document.getElementById('tenantChartWrap');
            if (line && cx != null) {
                line.setAttribute('x1', cx);
                line.setAttribute('x2', cx);
                line.setAttribute('opacity', '0.65');
            }
            if (dot && cx != null && vy != null) {
                dot.setAttribute('cx', cx);
                dot.setAttribute('cy', vy);
                dot.setAttribute('opacity', '1');
            }
            if (tip && wrap && cx != null && svgW) {
                tip.innerHTML = `<div class="font-mono font-semibold text-[#0f2537] dir-ltr">${escapeHtml(date)}</div><div class="mt-0.5 tabular-nums"><strong class="text-[#0f2537]">${views}</strong> زيارة &middot; <strong class="text-[#1f6fa8]">${wa}</strong> واتساب &middot; <strong class="text-[#b45309]">${leads}</strong> طلب</div>`;
                tip.classList.remove('opacity-0');
                const pct = Math.max(0.08, Math.min(0.92, cx / svgW));
                const leftPx = Math.max(4, Math.min(wrap.clientWidth - tip.offsetWidth - 4, (pct * wrap.clientWidth) - (tip.offsetWidth / 2)));
                tip.style.left = `${leftPx}px`;
            }
        }

        // Verify Custom Domain DNS
        async function verifyCustomDomain() {
            const input = document.getElementById('customDomainInput');
            const btn = document.getElementById('verifyDomainBtn');
            const box = document.getElementById('dnsVerifyResult');
            const domain = (input?.value || '').trim();
            if (!box || !btn) return;
            if (!domain) {
                box.textContent = 'يرجى إدخال اسم الدومين الخاص أولاً (مثال: mycompany.com).';
                box.className = 'mt-2 text-xs px-3 py-2 rounded-lg border bg-[#fffbeb] border-[#fde68a] text-[#92400e]';
                return;
            }
            btn.disabled = true;
            btn.textContent = 'جاري الفحص...';
            try {
                const res = await fetch('{{ route('tenant.domain.verify') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ domain })
                });
                const data = await res.json();
                box.textContent = data.message || 'تم الفحص.';
                box.className = 'mt-2 text-xs px-3 py-2 rounded-lg border ' + (data.connected
                    ? 'bg-[#dcfae5] border-[#a7f3d0] text-[#04250e]'
                    : 'bg-[#fffbeb] border-[#fde68a] text-[#92400e]');
            } catch (e) {
                box.textContent = 'تعذر فحص DNS حالياً. تأكد من الاتصال وحاول مجدداً.';
                box.className = 'mt-2 text-xs px-3 py-2 rounded-lg border bg-[#ffedea] border-[#f5c2ba] text-[#831c1e]';
            } finally {
                btn.disabled = false;
                btn.textContent = 'فحص DNS';
            }
        }

        // Copy Store Public URL with Toast Feedback
        function copyStoreUrl(url, btn) {
            navigator.clipboard.writeText(url).then(() => {
                showToast('تم نسخ رابط المتجر بنجاح');
                if (btn) {
                    const span = btn.querySelector('span');
                    if (span) {
                        const prev = span.textContent;
                        span.textContent = 'تم النسخ';
                        setTimeout(() => span.textContent = prev, 1800);
                    }
                }
            }).catch(() => {
                showToast('تعذر النسخ التلقائي — يرجى النسخ يدوياً', 'error');
            });
        }

        function copyTextValue(val, msg) {
            navigator.clipboard.writeText(val).then(() => {
                showToast(msg || 'تم النسخ');
            }).catch(() => {
                showToast('تعذر النسخ التلقائي', 'error');
            });
        }

        // Products Tab: Collapsible Add Form & Live Filter
        function toggleAddProductPanel() {
            const panel = document.getElementById('addProductFormPanel');
            if (!panel) return;
            panel.classList.toggle('hidden');
        }

        function filterProducts() {
            const q = (document.getElementById('productSearchInput')?.value || '').trim().toLowerCase();
            const cat = document.getElementById('productCategoryFilter')?.value || 'all';
            const status = document.getElementById('productStatusFilter')?.value || 'all';
            const cards = document.querySelectorAll('#productsGridContainer .product-card');
            let visible = 0;

            cards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                const cCat = card.getAttribute('data-category') || '';
                const cStatus = card.getAttribute('data-status') || '';
                const show = (!q || name.includes(q)) && (cat === 'all' || cCat === cat) && (status === 'all' || cStatus === status);
                card.style.display = show ? 'flex' : 'none';
                if (show) visible++;
            });

            const countEl = document.getElementById('productsVisibleCount');
            if (countEl) countEl.textContent = visible;
            const emptyEl = document.getElementById('productsEmptyFilter');
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0 || cards.length === 0);
        }

        // Leads Tab: Live Client Highlight Filter (current page, Desktop + Mobile) paired with Server Search
        let currentLeadStatusFilter = @json($leadStatusFilter ?? request('lead_status', 'all'));
        function filterLeads() {
            const q = (document.getElementById('leadSearchInput')?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('#leadsTableBody .lead-row, #leadsMobileBody .lead-row');
            rows.forEach(row => {
                const rSearch = row.getAttribute('data-search') || '';
                const show = (!q || rSearch.includes(q));
                row.style.display = show ? '' : 'none';
            });
        }

        // Settings Sub-navigation Filter
        function filterSettingsSection(group, btn) {
            document.querySelectorAll('.settings-pill').forEach(p => {
                p.classList.remove('bg-[#0f2537]', 'text-white');
                p.classList.add('text-[#4a6070]');
            });
            if (btn) {
                btn.classList.add('bg-[#0f2537]', 'text-white');
                btn.classList.remove('text-[#4a6070]');
            }
            document.querySelectorAll('.settings-section').forEach(sec => {
                const g = sec.getAttribute('data-settings-group');
                sec.style.display = (group === 'all' || g === group) ? '' : 'none';
            });
        }

        // 2-Way Color Picker <-> Hex Input Sync
        function syncColorHex(pickerId, hexId) {
            const picker = document.getElementById(pickerId);
            const hex = document.getElementById(hexId);
            if (picker && hex) hex.value = picker.value;
        }
        function syncColorPicker(hexId, pickerId) {
            const hex = document.getElementById(hexId);
            const picker = document.getElementById(pickerId);
            if (hex && picker && /^#[0-9a-fA-F]{6}$/.test(hex.value.trim())) {
                picker.value = hex.value.trim();
            }
        }

        function applyBrandColorPreset(primary, secondary) {
            const pPicker = document.getElementById('primaryColorPicker');
            const pHex = document.getElementById('primaryColorHex');
            const sPicker = document.getElementById('secondaryColorPicker');
            const sHex = document.getElementById('secondaryColorHex');
            if (pPicker) pPicker.value = primary;
            if (pHex) pHex.value = primary;
            if (sPicker) sPicker.value = secondary;
            if (sHex) sHex.value = secondary;
            updateBrandLivePreview();
            setUnsavedEdits(true);
            showToast('تم تطبيق الباليت — اضغط حفظ وتطبيق المظهر لتثبيته');
        }

        function updateBrandLivePreview() {
            const pVal = document.getElementById('primaryColorPicker')?.value || '#39176E';
            const sVal = document.getElementById('secondaryColorPicker')?.value || '#FD6903';
            const header = document.getElementById('brandLiveHeader');
            const badge = document.getElementById('brandLiveBadge');
            const btn1 = document.getElementById('brandLivePrimaryBtn');
            const btn2 = document.getElementById('brandLiveSecondaryBtn');
            if (header) header.style.backgroundColor = pVal;
            if (btn1) btn1.style.backgroundColor = pVal;
            if (badge) badge.style.backgroundColor = sVal;
            if (btn2) btn2.style.backgroundColor = sVal;
        }

        function initRefakDropzones() {
            document.querySelectorAll('.refak-dropzone').forEach(zone => {
                const inputId = zone.getAttribute('data-dropzone-target');
                const previewId = zone.getAttribute('data-preview-img');
                const metaId = zone.getAttribute('data-meta-label');
                const fileInput = inputId ? document.getElementById(inputId) : zone.querySelector('input[type="file"]');
                if (!fileInput || zone.dataset.dropzoneBound === '1') return;
                zone.dataset.dropzoneBound = '1';

                const handleFile = (file) => {
                    if (!file || !file.type.startsWith('image/')) return;
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        if (previewId) {
                            const img = document.getElementById(previewId);
                            const fallback = document.getElementById(previewId + 'Fallback');
                            if (img) {
                                img.src = ev.target.result;
                                img.classList.remove('hidden');
                            }
                            if (fallback) fallback.classList.add('hidden');
                        }
                    };
                    reader.readAsDataURL(file);
                    if (metaId) {
                        const metaEl = document.getElementById(metaId);
                        if (metaEl) {
                            const kb = Math.max(1, Math.round(file.size / 1024));
                            metaEl.textContent = `${file.name} (${kb} KB) ✓`;
                            metaEl.classList.add('text-[#39176E]', 'font-semibold');
                        }
                    }
                    setUnsavedEdits(true);
                };

                zone.addEventListener('click', (e) => {
                    if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'LABEL') {
                        fileInput.click();
                    }
                });

                fileInput.addEventListener('change', () => {
                    if (fileInput.files && fileInput.files[0]) {
                        handleFile(fileInput.files[0]);
                    }
                });

                ['dragenter', 'dragover'].forEach(evt => {
                    zone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        zone.classList.add('is-dragover');
                    });
                });
                ['dragleave', 'drop'].forEach(evt => {
                    zone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        zone.classList.remove('is-dragover');
                    });
                });
                zone.addEventListener('drop', (e) => {
                    const files = e.dataTransfer?.files;
                    if (files && files.length > 0) {
                        const dt = new DataTransfer();
                        dt.items.add(files[0]);
                        fileInput.files = dt.files;
                        handleFile(files[0]);
                    }
                });
            });
        }

        // Gallery Selected Files Preview (with thumbnails)
        function previewGallerySelection(input) {
            const info = document.getElementById('gallerySelectionInfo');
            const strip = document.getElementById('galleryPreviewStrip');
            if (!info) return;
            if (input.files && input.files.length > 0) {
                info.textContent = `تم اختيار ${input.files.length} صورة جاهزة للرفع`;
                info.classList.remove('hidden');
                if (strip) {
                    strip.innerHTML = '';
                    strip.classList.remove('hidden');
                    Array.from(input.files).slice(0, 8).forEach(file => {
                        if (!file.type.startsWith('image/')) return;
                        const reader = new FileReader();
                        reader.onload = function(ev) {
                            const thumb = document.createElement('img');
                            thumb.src = ev.target.result;
                            thumb.alt = file.name;
                            thumb.className = 'w-12 h-12 rounded-lg object-cover border border-[#cfd9e3] bg-white';
                            strip.appendChild(thumb);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            } else {
                info.classList.add('hidden');
                if (strip) {
                    strip.innerHTML = '';
                    strip.classList.add('hidden');
                }
            }
        }

        // Print High-Res QR Table Tent Card
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, s => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[s]));
        }

        function printQrCard(qrUrl, businessName, storeUrl) {
            const printWin = window.open('', '_blank', 'width=600,height=700');
            if (!printWin) return;
            const safeName = escapeHtml(businessName);
            const safeUrl = escapeHtml(storeUrl);
            const safeQr = escapeHtml(qrUrl);
            printWin.document.write(`
                <!DOCTYPE html>
                <html dir="rtl" lang="ar">
                <head>
                    <meta charset="utf-8">
                    <title>ملصق QR - ${safeName}</title>
                    <style>
                        body { font-family: system-ui, -apple-system, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; background: #fff; color: #0f2537; text-align: center; }
                        .card { border: 2px solid #0f2537; border-radius: 16px; padding: 36px 28px; width: 340px; box-sizing: border-box; }
                        h1 { font-size: 22px; margin: 0 0 8px; font-weight: 800; }
                        p { font-size: 13px; color: #4a6070; margin: 0 0 24px; }
                        img { width: 220px; height: 220px; margin: 0 auto; display: block; border-radius: 8px; }
                        .footer { margin-top: 20px; font-size: 12px; font-weight: 600; color: #0f2537; word-break: break-all; }
                    </style>
                </head>
                <body>
                    <div class="card">
                        <h1>${safeName}</h1>
                        <p>امسح الرمز لطلب المنتجات مباشرة عبر واتساب</p>
                        <img src="${safeQr}" alt="QR Code">
                        <div class="footer">${safeUrl}</div>
                    </div>
                    <script>
                        window.onload = function() { window.print(); }
                    <\/script>
                </body>
                </html>
            `);
            printWin.document.close();
        }

        // Live Arabic Font Preview
        function previewSelectedFont(fontFamily) {
            loadPreviewFonts();
            const previewSample = document.getElementById('fontPreviewSample');
            const previewSub = document.getElementById('fontPreviewSub');
            if (previewSample) previewSample.style.fontFamily = `'${fontFamily}', sans-serif`;
            if (previewSub) previewSub.style.fontFamily = `'${fontFamily}', sans-serif`;
        }

        // Move Section Order Item Up / Down
        function moveSectionItem(btn, direction) {
            const item = btn.closest('.section-order-item');
            if (!item) return;

            if (direction === -1) {
                const prev = item.previousElementSibling;
                if (prev) item.parentNode.insertBefore(item, prev);
            } else if (direction === 1) {
                const next = item.nextElementSibling;
                if (next) item.parentNode.insertBefore(next, item);
            }

            recalculateOrderBadges();
        }

        function recalculateOrderBadges() {
            const items = document.querySelectorAll('#sectionOrderList .section-order-item');
            items.forEach((el, idx) => {
                const badge = el.querySelector('.order-badge');
                if (badge) badge.textContent = idx + 1;
            });
        }

        function resetDefaultSectionOrder() {
            const defaultOrder = ['hero', 'partners', 'about', 'stats', 'features', 'countdown', 'products', 'services', 'process', 'gallery', 'testimonials', 'faq', 'cta', 'contact', 'map'];
            const container = document.getElementById('sectionOrderList');
            const itemsMap = {};
            document.querySelectorAll('#sectionOrderList .section-order-item').forEach(item => {
                itemsMap[item.getAttribute('data-key')] = item;
            });
            defaultOrder.forEach(key => {
                if (itemsMap[key]) {
                    container.appendChild(itemsMap[key]);
                }
            });
            recalculateOrderBadges();
            showToast('تمت استعادة الترتيب الافتراضي للأقسام');
        }

        // Realtime update of Google SERP & WhatsApp Social Preview Cards
        function updateSocialPreview() {
            const titleInput = document.getElementById('ogTitleInput');
            const descInput = document.getElementById('ogDescInput');
            const liveTitle = document.getElementById('livePreviewTitle');
            const liveDesc = document.getElementById('livePreviewDesc');
            const serpTitle = document.getElementById('serpPreviewTitle');
            const serpDesc = document.getElementById('serpPreviewDesc');
            const titleCount = document.getElementById('seoTitleCount');
            const descCount = document.getElementById('seoDescCount');

            if (titleInput) {
                const tVal = titleInput.value.trim() || titleInput.placeholder;
                if (liveTitle) liveTitle.textContent = tVal;
                if (serpTitle) serpTitle.textContent = tVal;
                if (titleCount) titleCount.textContent = titleInput.value.trim().length + ' حرف';
            }
            if (descInput) {
                const dVal = descInput.value.trim() || descInput.placeholder;
                if (liveDesc) liveDesc.textContent = dVal;
                if (serpDesc) serpDesc.textContent = dVal;
                if (descCount) descCount.textContent = descInput.value.trim().length + ' حرف';
            }
        }

        function previewOgImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const liveImg = document.getElementById('livePreviewImg');
                    if (liveImg) liveImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }

        // AI Copywriter Generation
        async function generateAICopy(type, targetId, btn) {
            const businessName = "{{ $site ? $site->business_name : '' }}";
            const theme = "{{ $site ? $site->theme : 'corporate' }}";

            if (!businessName) {
                showToast('يرجى كتابة اسم النشاط أولاً لتوليد المحتوى المناسب له', 'error');
                return;
            }

            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري الصياغة...';
            btn.disabled = true;

            try {
                const response = await fetch("{{ route('tenant.ai.generate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: type,
                        business_name: businessName,
                        theme: theme
                    })
                });

                const data = await response.json();
                if (data.success && data.text) {
                    const target = document.getElementById(targetId);
                    if (target) {
                        target.value = data.text;
                        updateSocialPreview();
                        showToast('تمت صياغة النص بنجاح');
                    }
                }
            } catch (err) {
                showToast('حدث خطأ أثناء التوليد، يرجى المحاولة لاحقاً', 'error');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }

        // Dynamic Coupon Row Builder
        function addCouponRow() {
            const container = document.getElementById('couponsRowsContainer');
            if (!container) return;
            const hint = document.getElementById('emptyCouponsHint');
            if (hint) hint.remove();
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] items-center';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="coupon_codes[]" placeholder="REFAK15" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white font-mono uppercase dir-ltr text-left"></div>
                <div class="sm:col-span-3">
                    <select name="coupon_types[]" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white">
                        <option value="percent">نسبة مئوية (%)</option>
                        <option value="fixed">مبلغ ثابت</option>
                    </select>
                </div>
                <div class="sm:col-span-2"><input type="number" step="0.5" min="0" name="coupon_values[]" placeholder="15" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white font-mono"></div>
                <div class="sm:col-span-2">
                    <select name="coupon_actives[]" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white">
                        <option value="1" selected>فعّال</option>
                        <option value="0">معطل</option>
                    </select>
                </div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#51627A] hover:text-rose-600" title="حذف الكوبون"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        // One-Click AI Full SEO Suite Optimizer
        async function generateFullSiteSeo(btn) {
            const businessName = "{{ $site ? $site->business_name : '' }}";
            const theme = "{{ $site ? $site->theme : 'corporate' }}";
            if (!businessName) {
                showToast('يرجى تحديد اسم النشاط التجاري أولاً', 'error');
                return;
            }
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>جاري تحسين السيو...</span>';

            try {
                const jobs = [
                    { type: 'og_title', target: 'ogTitleInput' },
                    { type: 'og_description', target: 'ogDescInput' },
                    { type: 'seo_keywords', target: 'seoKeywordsInput' },
                ];
                await Promise.all(jobs.map(async (job) => {
                    const res = await fetch("{{ route('tenant.ai.generate') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ type: job.type, business_name: businessName, theme: theme })
                    });
                    const data = await res.json();
                    const el = document.getElementById(job.target);
                    if (data.success && data.text && el) {
                        el.value = data.text;
                    }
                }));
                updateSocialPreview();
                setUnsavedEdits(true);
                showToast('تم توليد عنوان ووصف وكلمات السيو بنجاح — اضغط حفظ لتطبيقها');
            } catch (err) {
                showToast('تعذر إكمال التوليد الشامل، حاول مجدداً', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        }

        // AI Page Generator
        async function generateAIPage(type, targetId, btn) {
            const businessName = "{{ $site ? $site->business_name : '' }}";
            const theme = "{{ $site ? $site->theme : 'corporate' }}";

            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري الصياغة...';
            btn.disabled = true;

            try {
                const response = await fetch("{{ route('tenant.ai.generate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: type,
                        business_name: businessName,
                        theme: theme
                    })
                });

                const data = await response.json();
                if (data.success && data.text) {
                    document.getElementById(targetId).value = data.text;
                    const pagePresets = {
                        privacy_policy: {
                            title: 'سياسة الخصوصية وسرية المعلومات',
                            slug: 'privacy-policy',
                            metaTitle: 'سياسة الخصوصية | ' + businessName,
                            metaDesc: 'تعرف على سياسة الخصوصية وحماية بيانات العملاء في ' + businessName + '.',
                            keywords: 'سياسة الخصوصية، حماية البيانات، ' + businessName
                        },
                        refund_policy: {
                            title: 'سياسة الاستبدال والاسترجاع',
                            slug: 'refund-policy',
                            metaTitle: 'سياسة الاستبدال والاسترجاع | ' + businessName,
                            metaDesc: 'تفاصيل شروط وإجراءات الاستبدال والاسترجاع لدى ' + businessName + '.',
                            keywords: 'سياسة الاسترجاع، سياسة الاستبدال، ضمان العملاء، ' + businessName
                        },
                        shipping_policy: {
                            title: 'سياسة الشحن والتوصيل',
                            slug: 'shipping-policy',
                            metaTitle: 'سياسة الشحن والتوصيل | ' + businessName,
                            metaDesc: 'مواعيد وتفاصيل التوصيل والشحن لطلبات ' + businessName + '.',
                            keywords: 'الشحن والتوصيل، التوصيل السريع، ' + businessName
                        },
                        terms_conditions: {
                            title: 'الشروط والأحكام العامة',
                            slug: 'terms',
                            metaTitle: 'الشروط والأحكام | ' + businessName,
                            metaDesc: 'شروط وأحكام استخدام الموقع والخدمات المقدمة من ' + businessName + '.',
                            keywords: 'الشروط والأحكام، اتفاقية الاستخدام، ' + businessName
                        },
                        about_page: {
                            title: 'من نحن',
                            slug: 'about-us',
                            metaTitle: 'من نحن | ' + businessName,
                            metaDesc: 'تعرف على قصة ورؤية وخدمات ' + businessName + '.',
                            keywords: 'من نحن، عن المتجر، ' + businessName
                        }
                    };
                    if (pagePresets[type]) {
                        const p = pagePresets[type];
                        document.getElementById('pageTitleInput').value = p.title;
                        document.getElementById('pageSlugInput').value = p.slug;
                        const mt = document.getElementById('pageMetaTitleInput');
                        const md = document.getElementById('pageMetaDescInput');
                        const kw = document.getElementById('pageSeoKeywordsInput');
                        if (mt) mt.value = p.metaTitle;
                        if (md) md.value = p.metaDesc;
                        if (kw) kw.value = p.keywords;
                    }
                    showToast('تم توليد مسودة الصفحة وإعدادات SEO بنجاح');
                }
            } catch (err) {
                showToast('حدث خطأ أثناء الصياغة', 'error');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }

        function openEditProductModal(product) {
            const modal = document.getElementById('editProductModal');
            const form = document.getElementById('editProductForm');
            form.action = '/dashboard/products/' + product.id;
            document.getElementById('editProdName').value = product.name || '';
            document.getElementById('editProdCategory').value = product.category || '';
            document.getElementById('editProdBadge').value = product.badge || '';
            document.getElementById('editProdPrice').value = product.price || 0;
            document.getElementById('editProdSalePrice').value = product.sale_price || '';
            document.getElementById('editProdImage').value = product.image || '';
            const editImgPrev = document.getElementById('editProdImgPreview');
            const editImgFb = document.getElementById('editProdImgPreviewFallback');
            const editImgMeta = document.getElementById('editProdFileMeta');
            if (editImgMeta) {
                editImgMeta.textContent = 'أو لصق رابط URL أدناه';
                editImgMeta.classList.remove('text-[#39176E]', 'font-semibold');
            }
            if (editImgPrev && editImgFb) {
                if (product.image_url || product.image) {
                    editImgPrev.src = product.image_url || product.image;
                    editImgPrev.classList.remove('hidden');
                    editImgFb.classList.add('hidden');
                } else {
                    editImgPrev.src = '';
                    editImgPrev.classList.add('hidden');
                    editImgFb.classList.remove('hidden');
                }
            }
            document.getElementById('editProdDesc').value = product.description || '';
            document.getElementById('editProdAvail').checked = !!product.is_available;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditProductModal() {
            const modal = document.getElementById('editProductModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEditPageModal(page) {
            const modal = document.getElementById('editPageModal');
            const form = document.getElementById('editPageForm');
            form.action = '/dashboard/pages/' + page.id;
            document.getElementById('editPageTitle').value = page.title || '';
            document.getElementById('editPageSlug').value = page.slug || '';
            document.getElementById('editPageContent').value = page.content || '';
            document.getElementById('editPageMetaTitle').value = page.meta_title || '';
            document.getElementById('editPageMetaDesc').value = page.meta_description || '';
            document.getElementById('editPageSeoKeywords').value = page.seo_keywords || '';
            document.getElementById('editPagePublished').checked = !!page.is_published;
            document.getElementById('editPageShowFooter').checked = page.show_in_footer === undefined ? true : !!page.show_in_footer;
            document.getElementById('editPageShowNav').checked = page.show_in_nav === undefined ? true : !!page.show_in_nav;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditPageModal() {
            const modal = document.getElementById('editPageModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function addServiceRow() {
            const container = document.getElementById('servicesRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="services_titles[]" placeholder="اسم الخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-5"><input type="text" name="services_descs[]" placeholder="وصف مختصر للخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-2"><input type="text" name="services_prices[]" placeholder="السعر" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addTestimonialRow() {
            const container = document.getElementById('testimonialsRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-3"><input type="text" name="testimonials_names[]" placeholder="اسم العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-3"><input type="text" name="testimonials_roles[]" placeholder="الصفة / المدينة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-5"><input type="text" name="testimonials_quotes[]" placeholder="نص التقييم" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addStatRow() {
            const container = document.getElementById('statsRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="stats_values[]" placeholder="الرقم (مثال: +150)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-7"><input type="text" name="stats_labels[]" placeholder="الوصف (مثال: مشروع منجز)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addProcessRow() {
            const container = document.getElementById('processRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="process_titles[]" placeholder="عنوان الخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-7"><input type="text" name="process_descs[]" placeholder="شرح مختصر للخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addFaqRow() {
            const container = document.getElementById('faqRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-5"><input type="text" name="faq_questions[]" placeholder="السؤال" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-6"><input type="text" name="faq_answers[]" placeholder="الإجابة الواضحة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addDashLinkRow(containerId, labelName, urlName) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <div class="sm:col-span-5"><input type="text" name="${labelName}" placeholder="اسم الرابط" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white"></div>
                <div class="sm:col-span-6"><input type="text" name="${urlName}" placeholder="#about أو https://..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addPartnerRow() {
            const container = document.getElementById('partnersRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-center';
            row.innerHTML = `
                <div class="sm:col-span-3"><input type="text" name="partners_names[]" placeholder="اسم الشريك أو العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                <div class="sm:col-span-3"><input type="text" name="partners_logos[]" placeholder="رابط الشعار (أو ارفع ملفاً)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left"></div>
                <div class="sm:col-span-3"><input type="file" name="partners_logo_files[]" accept="image/*" class="w-full text-[11px] text-[#4a6070]"></div>
                <div class="sm:col-span-2"><input type="text" name="partners_urls[]" placeholder="رابط الموقع (اختياري)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#4a6070] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        async function updateOrderStatusAjax(selectEl) {
            const url = selectEl?.dataset?.orderStatusUrl;
            if (!url) return;
            const prev = selectEl.dataset.prevValue || selectEl.value;
            selectEl.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: selectEl.value })
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'تعذر تحديث الحالة');
                selectEl.dataset.prevValue = data.status;
                selectEl.dataset.statusLabel = data.status_label || '';
                selectEl.dataset.statusBadgeClass = data.status_badge_class || '';

                const badge = document.getElementById('sidebarOrdersBadge');
                if (badge && typeof data.new_orders_count !== 'undefined') {
                    const nCount = Number(data.new_orders_count);
                    const totalCount = Number(data.status_counts?.all || 0);
                    if (nCount > 0) {
                        badge.textContent = nCount + ' جديد';
                        badge.className = 'text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums bg-[#FD6903] text-white';
                    } else if (totalCount > 0) {
                        badge.textContent = totalCount;
                        badge.className = 'text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums bg-[#EFE4FF] text-[#39176E]';
                    } else {
                        badge.classList.add('hidden');
                    }
                }
                const newKpi = document.getElementById('ordersNewCountKpi');
                if (newKpi && typeof data.new_orders_count !== 'undefined') {
                    newKpi.textContent = Number(data.new_orders_count).toLocaleString();
                }
                const revKpi = document.getElementById('ordersRevenueTotal');
                if (revKpi && typeof data.orders_revenue !== 'undefined') {
                    const curr = data.currency || revKpi.dataset.orderCurrency || 'ر.س';
                    revKpi.textContent = Number(data.orders_revenue).toLocaleString(undefined, { maximumFractionDigits: 0 }) + ' ' + curr;
                }
                const avgKpi = document.getElementById('ordersAvgValueKpi');
                if (avgKpi && typeof data.avg_order_value !== 'undefined') {
                    const curr = data.currency || avgKpi.dataset.orderCurrency || 'ر.س';
                    avgKpi.textContent = Number(data.avg_order_value).toLocaleString(undefined, { maximumFractionDigits: 0 }) + ' ' + curr;
                }
                if (data.status_counts) {
                    document.querySelectorAll('.order-filter-pill').forEach(pill => {
                        const k = pill.getAttribute('data-order-pill');
                        const lbl = pill.getAttribute('data-order-label');
                        if (k && lbl && data.status_counts[k] !== undefined) {
                            pill.textContent = `${lbl} (${data.status_counts[k]})`;
                        }
                    });
                }
                showToast(data.message || 'تم تحديث حالة الطلب بنجاح');
            } catch (err) {
                selectEl.value = prev;
                showToast(err.message || 'حدث خطأ أثناء تحديث الحالة', 'error');
            } finally {
                selectEl.disabled = false;
            }
        }

        function openOrderDetailsModal(order, triggerEl) {
            const modal = document.getElementById('orderDetailsModal');
            if (!modal || !order) return;
            document.getElementById('orderDetailNumber').textContent = order.order_number || '';
            const rowSelect = triggerEl?.closest('tr, .p-4')?.querySelector('select[data-order-status-url]');
            const liveLabel = rowSelect?.dataset?.statusLabel || order.status_label || '';
            const liveBadgeClass = rowSelect?.dataset?.statusBadgeClass || order.status_badge_class || '';
            const statusBadge = document.getElementById('orderDetailStatusBadge');
            statusBadge.textContent = liveLabel;
            statusBadge.className = 'text-[11px] font-bold px-2 py-0.5 rounded-md border ' + liveBadgeClass;
            document.getElementById('orderDetailCustomer').textContent = order.customer_name || '-';
            document.getElementById('orderDetailPhone').textContent = order.customer_phone || '-';
            document.getElementById('orderDetailAddress').textContent = order.customer_address || '-';
            document.getElementById('orderDetailUtm').textContent = (order.utm_label || 'Direct') + (order.utm_campaign ? ' (' + order.utm_campaign + ')' : '');

            const itemsWrap = document.getElementById('orderDetailItems');
            itemsWrap.textContent = '';
            (order.items || []).forEach(it => {
                const row = document.createElement('div');
                row.className = 'py-2 flex items-center justify-between gap-2 text-xs';
                const left = document.createElement('span');
                left.className = 'font-semibold text-[#01003A]';
                left.appendChild(document.createTextNode((it.name || '') + ' '));
                const qtySpan = document.createElement('span');
                qtySpan.className = 'text-[#51627A]';
                qtySpan.textContent = '× ' + (it.qty || 1);
                left.appendChild(qtySpan);

                const right = document.createElement('strong');
                right.className = 'tabular-nums text-[#01003A]';
                right.textContent = Number(it.line_total || (it.price * it.qty) || 0).toFixed(0) + ' ' + (order.currency || 'ر.س');

                row.appendChild(left);
                row.appendChild(right);
                itemsWrap.appendChild(row);
            });

            const curr = order.currency || 'ر.س';
            document.getElementById('orderDetailSubtotal').textContent = Number(order.subtotal || 0).toFixed(0) + ' ' + curr;
            const discWrap = document.getElementById('orderDetailDiscountWrap');
            if (Number(order.discount_amount || 0) > 0) {
                document.getElementById('orderDetailCoupon').textContent = order.coupon_code || 'خصم';
                document.getElementById('orderDetailDiscount').textContent = '-' + Number(order.discount_amount).toFixed(0) + ' ' + curr;
                discWrap.classList.remove('hidden');
            } else {
                discWrap.classList.add('hidden');
            }
            document.getElementById('orderDetailDelivery').textContent = Number(order.delivery_fee || 0) === 0 ? 'مجاني' : (Number(order.delivery_fee).toFixed(0) + ' ' + curr);
            document.getElementById('orderDetailTotal').textContent = Number(order.total || 0).toFixed(0) + ' ' + curr;

            const waBtn = document.getElementById('orderDetailWhatsappBtn');
            if (order.whatsapp_url) {
                waBtn.href = order.whatsapp_url;
                waBtn.classList.remove('hidden');
            } else {
                waBtn.classList.add('hidden');
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeOrderDetailsModal() {
            const modal = document.getElementById('orderDetailsModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function generateUtmLink(baseUrl) {
            const src = (document.getElementById('utmGenSource')?.value || 'instagram').trim();
            const rawCamp = (document.getElementById('utmGenCampaign')?.value || 'launch').trim();
            const camp = rawCamp.replace(/\s+/g, '_');
            const out = document.getElementById('utmGenResult');
            if (!out) return;
            const url = new URL(baseUrl);
            url.searchParams.set('utm_source', src);
            if (camp) url.searchParams.set('utm_campaign', camp);
            out.value = url.toString();
        }

        function copyUtmLink() {
            const out = document.getElementById('utmGenResult');
            if (!out) return;
            navigator.clipboard?.writeText(out.value).then(() => {
                showToast('تم نسخ رابط الحملة التتبعي بنجاح');
            }).catch(() => {
                out.select();
                document.execCommand('copy');
                showToast('تم نسخ رابط الحملة التتبعي');
            });
        }
    </script>
</body>
</html>
