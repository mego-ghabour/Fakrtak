<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | منصة فكرتي</title>

    <!-- Fast Core Fonts (only IBM Plex Sans Arabic + Cairo upfront; preview fonts lazy-loaded in Branding tab) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['IBM Plex Sans Arabic', 'Cairo', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ground: #f5f7fa;
            --surface: #ffffff;
            --raised: #f0f4f8;
            --active: #e6ecf2;
            --border: #e2e8f0;
            --rule: #edf2f7;
            --control: #cbd5e1;
            --text: #103040;
            --muted: #475b66;
            --accent: #1f6fa8;
            --accent-dark: #103040;
            --signal: #c25700;
            --positive: #047857;
            --negative: #b91c1c;
        }

        body {
            font-family: 'IBM Plex Sans Arabic', 'Cairo', sans-serif;
            background-color: var(--ground);
            color: var(--text);
            font-size: 14px;
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }
        .font-alexandria { font-family: 'Alexandria', sans-serif; }
        .font-almarai { font-family: 'Almarai', sans-serif; }
        .font-cairo { font-family: 'Cairo', sans-serif; }
        .font-changa { font-family: 'Changa', sans-serif; }
        .font-ibm { font-family: 'IBM Plex Sans Arabic', sans-serif; }
        .font-readex { font-family: 'Readex Pro', sans-serif; }
        .font-tajawal { font-family: 'Tajawal', sans-serif; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .nav-item.active {
            background-color: var(--active);
            color: var(--accent-dark);
            font-weight: 700;
            border-right: 3px solid var(--accent);
        }
        .nav-item.active i {
            color: var(--accent);
        }

        input:focus, select:focus, textarea:focus {
            outline: 1.5px solid var(--accent);
            outline-offset: -1px;
            border-color: var(--accent);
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
<body class="min-h-screen antialiased flex flex-col lg:flex-row text-[#103040]">

    <!-- Non-blocking Toast Container -->
    <div id="toastContainer" class="fixed top-4 left-4 z-[60] flex flex-col gap-2 max-w-sm pointer-events-none"></div>

    <!-- Mobile Top Navigation Header (<lg) -->
    <header class="lg:hidden bg-[#f5f7fa] border-b border-[#e2e8f0] px-4 h-14 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleMobileSidebar()" aria-label="فتح القائمة" class="w-9 h-9 rounded-lg bg-white border border-[#cbd5e1] flex items-center justify-center text-[#103040] hover:bg-[#e6ecf2] transition">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2">
                <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <rect x="2" y="2" width="24" height="24" rx="6" fill="#103040"/>
                    <rect x="6.5" y="7" width="10" height="3.2" rx="1.2" fill="#ffffff"/>
                    <rect x="6.5" y="12.4" width="15" height="3.2" rx="1.2" fill="#1f6fa8"/>
                    <rect x="6.5" y="17.8" width="7" height="3.2" rx="1.2" fill="#ffffff"/>
                </svg>
                <span class="font-extrabold text-sm text-[#103040]">فكرتي</span>
            </div>
        </div>

        @if($site)
            <div class="flex items-center gap-2">
                <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 text-xs text-white font-semibold px-3 py-1.5 rounded-lg bg-[#103040] hover:bg-[#1f6fa8] transition">
                    <i class="fa-solid fa-paintbrush"></i>
                    <span>المحرر</span>
                </a>
                <a href="{{ $site->public_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-[#103040] bg-white font-semibold px-2.5 py-1.5 rounded-lg border border-[#cbd5e1] hover:bg-[#e6ecf2] transition">
                    <span>المتجر</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        @endif
    </header>

    <!-- Mobile Sidebar Drawer Backdrop -->
    <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-[#103040]/40 z-40 hidden lg:hidden transition-opacity"></div>

    <!-- SIDEBAR (RTL: right side on desktop) -->
    <aside id="sidebarDrawer" class="fixed lg:sticky top-0 right-0 z-50 h-screen w-64 bg-[#f5f7fa] border-l border-[#e2e8f0] shrink-0 flex flex-col justify-between transition-transform duration-200 ease-out transform translate-x-full lg:translate-x-0 overflow-y-auto">
        <div>
            <!-- Brand & Workspace Switcher -->
            <div class="p-4 border-b border-[#e2e8f0] space-y-3">
                <div class="flex items-center justify-between">
                    <a href="{{ route('welcome') }}" class="flex items-center gap-2.5">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                            <rect x="2" y="2" width="24" height="24" rx="6" fill="#103040"/>
                            <rect x="6.5" y="7" width="10" height="3.2" rx="1.2" fill="#ffffff"/>
                            <rect x="6.5" y="12.4" width="15" height="3.2" rx="1.2" fill="#1f6fa8"/>
                            <rect x="6.5" y="17.8" width="7" height="3.2" rx="1.2" fill="#ffffff"/>
                        </svg>
                        <div>
                            <span class="font-extrabold text-sm text-[#103040] block leading-tight">فكرتي</span>
                            <span class="text-xs text-[#475b66] block">لوحة التاجر</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleMobileSidebar()" aria-label="إغلاق القائمة" class="lg:hidden text-[#475b66] hover:text-[#103040] p-1.5">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                @if($site)
                    @php $subInfo = $site->subscription_info; @endphp
                    <div class="bg-white border border-[#e2e8f0] rounded-xl p-3 space-y-2.5">
                        <div class="flex items-center gap-2.5">
                            @if($site->logo_url)
                                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-9 h-9 rounded-lg object-cover border border-[#e2e8f0] shrink-0 bg-white">
                            @else
                                <div class="w-9 h-9 rounded-lg text-white font-extrabold text-sm flex items-center justify-center shrink-0" style="background-color: {{ $site->primary_color ?? '#103040' }}">
                                    {{ mb_substr($site->business_name, 0, 1) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <h2 class="text-xs font-bold text-[#103040] truncate" title="{{ $site->business_name }}">{{ $site->business_name }}</h2>
                                <span class="inline-block mt-0.5 text-[11px] font-semibold px-2 py-0.5 rounded border {{ $subInfo['bg'] ?? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' }}">
                                    {{ $subInfo['label'] ?? 'نشط' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-[#475b66] pt-1.5 border-t border-[#edf2f7]">
                            <span class="truncate max-w-[130px] dir-ltr">{{ $site->display_url }}</span>
                            <a href="{{ $site->public_url }}" target="_blank" class="text-[#1f6fa8] hover:text-[#103040] font-semibold inline-flex items-center gap-1 transition shrink-0">
                                <span>معاينة</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Quick Navigation Search (Jump to any section fast) -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#475b66]"></i>
                    <input type="text" id="sidebarQuickFilter" oninput="filterSidebarNav(this.value)" placeholder="انتقال سريع... ( / )" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg pr-8 pl-2.5 py-2 text-[#103040] placeholder-[#475b66]">
                </div>
            </div>

            <!-- Navigation Sections -->
            <nav class="p-3 space-y-5" id="sidebarNavGroups">
                <div>
                    <span class="px-3 text-[11px] font-bold text-[#475b66] block mb-1.5">العمليات اليومية</span>
                    <ul class="space-y-1 text-[13px]">
                        <li>
                            <button type="button" onclick="switchTab('overview')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition active" data-tab="overview" data-keywords="نظرة عامة احصائيات زيارات تحويل">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-chart-pie w-4 text-center text-[#475b66]"></i>
                                    <span>نظرة عامة</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('leads')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="leads" data-keywords="الطلبات العملاء رسائل مواعيد اكسل">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-user-group w-4 text-center text-[#475b66]"></i>
                                    <span>الطلبات والعملاء</span>
                                </span>
                                @if($site)
                                    @php
                                        $sbNewLeads = (int) ($newLeadsCount ?? $site->leads()->where('status', 'new')->count());
                                        $sbTotalLeads = (int) ($totalLeadsCount ?? $site->leads()->count());
                                    @endphp
                                    <span id="sidebarLeadsBadge"
                                          class="text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums {{ $sbNewLeads > 0 ? 'bg-[#1f6fa8] text-white' : ($sbTotalLeads > 0 ? 'bg-[#e2e8f0] text-[#103040]' : 'hidden') }}">
                                        {{ $sbNewLeads > 0 ? $sbNewLeads . ' جديد' : $sbTotalLeads }}
                                    </span>
                                @endif
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('products')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="products" data-keywords="المنتجات الكتالوج اصناف اسعار خصم">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-boxes-stacked w-4 text-center text-[#475b66]"></i>
                                    <span>المنتجات والكتالوج</span>
                                </span>
                                @if($products->count() > 0)
                                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-[#e2e8f0] text-[#103040] font-semibold tabular-nums">{{ $products->count() }}</span>
                                @endif
                            </button>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="px-3 text-[11px] font-bold text-[#475b66] block mb-1.5">الاستوديو والمحتوى</span>
                    <ul class="space-y-1 text-[13px]">
                        <li>
                            <a href="{{ route('tenant.editor') }}" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#103040] bg-white border border-[#e2e8f0] hover:border-[#1f6fa8] font-semibold transition mb-1.5" data-keywords="تصميم المتجر محرر مرئي الوان">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-paintbrush w-4 text-center text-[#1f6fa8]"></i>
                                    <span>المحرر المرئي</span>
                                </span>
                                <span class="text-[11px] px-2 py-0.5 rounded bg-[#e6ecf2] text-[#103040] font-semibold">استوديو</span>
                            </a>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('branding')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="branding" data-keywords="الهوية المظهر ثيم قالب خط الوان شعار">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-palette w-4 text-center text-[#475b66]"></i>
                                    <span>الهوية والمظهر</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('header-footer')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="header-footer" data-keywords="الهيدر الفوتر روابط سوشيال">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-sliders w-4 text-center text-[#475b66]"></i>
                                    <span>الهيدر والفوتر والروابط</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('sections')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="sections" data-keywords="ترتيب الاقسام اخفاء اظهار">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-layer-group w-4 text-center text-[#475b66]"></i>
                                    <span>ترتيب الأقسام</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('gallery')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="gallery" data-keywords="معرض الصور اعمال">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-images w-4 text-center text-[#475b66]"></i>
                                    <span>معرض الصور</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('pages')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="pages" data-keywords="الصفحات التعريفية سياسة خصوصية شروط">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-file-lines w-4 text-center text-[#475b66]"></i>
                                    <span>الصفحات التعريفية</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('content')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="content" data-keywords="الخدمات اراء العملاء اسئلة شائعة ارقام">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-list-check w-4 text-center text-[#475b66]"></i>
                                    <span>الخدمات وآراء العملاء</span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="px-3 text-xs font-bold text-[#475b66] block mb-1.5">الإعدادات والحساب</span>
                    <ul class="space-y-0.5 text-[13px]">
                        <li>
                            <button type="button" onclick="switchTab('settings')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="settings" data-keywords="الاعدادات بيكسل دومين نطاق واتساب خريطة">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-gear w-4 text-center text-[#475b66]"></i>
                                    <span>الإعدادات والبيكسل</span>
                                </span>
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="switchTab('account')" class="nav-item w-full flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:text-[#103040] hover:bg-[#e6ecf2]/60 transition" data-tab="account" data-keywords="حسابي كلمة المرور بيانات الدخول">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-user-shield w-4 text-center text-[#475b66]"></i>
                                    <span>حسابي وكلمة المرور</span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Sidebar Footer: User Account Row -->
        <div class="p-3 border-t border-[#e2e8f0] bg-[#f5f7fa]">
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-[#e2e8f0]">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-8 h-8 rounded-lg bg-[#e6ecf2] text-[#103040] font-bold text-xs flex items-center justify-center shrink-0">
                        {{ mb_substr($user->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <span class="text-xs font-bold text-[#103040] block truncate leading-tight">{{ $user->name }}</span>
                        <span class="text-xs text-[#475b66] block truncate">{{ $user->email }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline shrink-0">
                    @csrf
                    <button type="submit" class="p-1.5 text-[#475b66] hover:text-[#b91c1c] hover:bg-[#ffedea] rounded-lg transition" title="تسجيل الخروج">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN SHEET CANVAS AREA -->
    <main class="flex-1 min-w-0 bg-[#f5f7fa] p-2 sm:p-3 lg:p-3 overflow-y-auto">
        <div class="bg-white border border-[#e2e8f0] rounded-2xl min-h-[calc(100vh-1.5rem)] p-4 sm:p-6 lg:p-7 flex flex-col justify-between">
            <div>
                <!-- Top Canvas Header (One clear title + primary workspace actions) -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-[#edf2f7] mb-6">
                    <div>
                        <div class="flex items-center gap-2 text-xs text-[#475b66] mb-1">
                            <span>لوحة التحكم</span>
                            <span>/</span>
                            <span id="breadcrumbCurrent" class="text-[#103040] font-semibold">نظرة عامة</span>
                        </div>
                        <h1 id="canvasMainTitle" class="text-[22px] font-bold text-[#103040] tracking-tight">نظرة عامة على المتجر</h1>
                    </div>

                    @if($site)
                        <div class="hidden lg:flex flex-wrap items-center gap-2">
                            <button type="button" onclick="copyStoreUrl('{{ $site->public_url }}', this)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-[#103040] bg-[#f5f7fa] border border-[#e2e8f0] hover:bg-[#e6ecf2] transition">
                                <i class="fa-regular fa-copy text-xs text-[#475b66]"></i>
                                <span>نسخ الرابط</span>
                            </button>
                            <a href="{{ $site->public_url }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-[#103040] bg-white border border-[#cbd5e1] hover:bg-[#f5f7fa] transition">
                                <span>زيارة الموقع</span>
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold text-white bg-[#103040] hover:bg-[#1f6fa8] transition">
                                <i class="fa-solid fa-paintbrush"></i>
                                <span>تصميم المتجر (محرر مرئي)</span>
                            </a>
                        </div>
                        <div class="flex lg:hidden items-center gap-2">
                            <button type="button" onclick="copyStoreUrl('{{ $site->public_url }}', this)" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#103040] bg-[#f5f7fa] border border-[#e2e8f0] hover:bg-[#e6ecf2] transition">
                                <i class="fa-regular fa-copy text-xs text-[#475b66]"></i>
                                <span>نسخ رابط المتجر</span>
                            </button>
                        </div>
                    @endif
                </div>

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
                        <div class="w-12 h-12 bg-[#f5f7fa] border border-[#e2e8f0] rounded-xl flex items-center justify-center text-[#1f6fa8] text-xl mx-auto">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-[#103040]">أهلاً بك! لنبدأ بإطلاق موقعك الآن</h2>
                            <p class="text-xs text-[#475b66] mt-1">اختر قالباً واسماً لنشاطك، وسيتكفل النظام بإنشاء الموقع فوراً.</p>
                        </div>
                        <form action="{{ route('tenant.site.update') }}" method="POST" class="space-y-4 text-right">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-[#103040] mb-1">اسم النشاط التجاري</label>
                                <input type="text" name="business_name" required placeholder="مثال: مطعم شاورما الطيب" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-[#cbd5e1] bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#103040] mb-1">القالب المناسب</label>
                                <select name="theme" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-[#cbd5e1] bg-white">
                                    @foreach($themes as $themeKey => $t)
                                        <option value="{{ $themeKey }}">{{ $t['name'] }} ({{ $t['category'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-[#1f6fa8] hover:bg-[#103040] text-white font-bold rounded-lg text-xs transition">إطلاق الموقع وتفعيل اللوحة</button>
                        </form>
                    </div>
                @else
                    <!-- TAB 1: OVERVIEW (نظرة عامة ومؤشرات الأداء) -->
                    @php
                        $viewsCount = (int) ($site->views_count ?? 0);
                        $waClicks = (int) ($site->whatsapp_clicks ?? 0);
                        $leadsCount = (int) ($totalLeadsCount ?? $site->leads()->count());
                        $newLeadsBadgeCount = (int) ($newLeadsCount ?? $site->leads()->where('status', 'new')->count());
                        $productsCount = (int) $products->count();
                        $maxBar = max(1, $viewsCount, $waClicks, $leadsCount);
                        $viewsPct = round(($viewsCount / $maxBar) * 100);
                        $waPct = round(($waClicks / $maxBar) * 100);
                        $leadsPct = round(($leadsCount / $maxBar) * 100);
                        $waViewShare = $viewsCount > 0 ? round(($waClicks / $viewsCount) * 100, 1) : 0;
                        $leadViewShare = $viewsCount > 0 ? round(($leadsCount / $viewsCount) * 100, 1) : 0;
                        $readinessChecks = [
                            ['done' => !empty($site->whatsapp), 'label' => 'ربط رقم الواتساب لاستقبال الطلبات', 'tab' => 'settings'],
                            ['done' => $productsCount > 0, 'label' => "إضافة المنتجات للكتالوج ({$productsCount})", 'tab' => 'products'],
                            ['done' => !empty($site->logo), 'label' => 'رفع شعار النشاط التجاري', 'tab' => 'branding'],
                            ['done' => !empty($site->about_text) || !empty($site->tagline), 'label' => 'تحديث وصف المتجر والشعار اللفظي', 'tab' => 'settings'],
                        ];
                        $completedChecks = collect($readinessChecks)->where('done', true)->count();
                    @endphp
                    <div id="tab-overview" class="tab-content space-y-6">
                        @if($newLeadsBadgeCount > 0)
                            <div class="bg-[#e0f2fe] border border-[#bae6fd] rounded-xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2 text-[#0c4a6e] font-semibold">
                                    <i class="fa-solid fa-bell text-[#0284c7]"></i>
                                    <span>لديك <strong class="tabular-nums">{{ $newLeadsBadgeCount }}</strong> {{ $newLeadsBadgeCount === 1 ? 'طلب جديد بانتظار التواصل' : 'طلبات جديدة بانتظار التواصل' }} من عملاء متجرك.</span>
                                </div>
                                <button type="button" onclick="switchTab('leads')" class="inline-flex items-center gap-1.5 font-bold text-[#0369a1] hover:text-[#103040] self-start sm:self-auto shrink-0">
                                    <span>مراجعة الطلبات الجديدة</span>
                                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                                </button>
                            </div>
                        @endif

                        <!-- Compact Workspace Command Strip (Store Meta + Fast Actions, no bloat) -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl px-4 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($site->logo_url)
                                    <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-10 h-10 rounded-xl object-cover border border-[#e2e8f0] bg-white shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-xl text-white font-extrabold text-sm flex items-center justify-center shrink-0" style="background-color: {{ $site->primary_color ?? '#103040' }}">
                                        {{ mb_substr($site->business_name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-sm sm:text-base font-bold text-[#103040] truncate">{{ $site->business_name }}</h2>
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $subInfo['bg'] ?? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' }}">
                                            {{ $subInfo['label'] ?? 'نشط' }}
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[#475b66] mt-0.5">
                                        <span>النشاط: <strong class="text-[#103040]">{{ $site->business_type_name }}</strong></span>
                                        <span class="text-[#cbd5e1]">|</span>
                                        <span>القالب: <strong class="text-[#103040]">{{ $site->theme_name }}</strong></span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button" onclick="switchTab('products')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-[#103040] hover:bg-[#1f6fa8] transition">
                                    <i class="fa-solid fa-plus text-[11px]"></i>
                                    <span>إضافة منتج</span>
                                </button>
                                <button type="button" onclick="switchTab('settings')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-[#103040] bg-white border border-[#cbd5e1] hover:border-[#1f6fa8] transition">
                                    <i class="fa-solid fa-sliders text-[#475b66]"></i>
                                    <span>الإعدادات</span>
                                </button>
                                <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-[#1f6fa8] bg-[#e6ecf2]/60 border border-[#cbd5e1] hover:bg-[#e6ecf2] transition">
                                    <i class="fa-solid fa-paintbrush"></i>
                                    <span>المحرر المرئي</span>
                                </a>
                            </div>
                        </div>

                        <!-- Interactive KPI Strip (Type-led, 28px figures, actionable links) -->
                        <div class="bg-white border border-[#e2e8f0] rounded-2xl grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#edf2f7]">
                            <div class="p-4 sm:p-5 flex flex-col justify-between gap-2">
                                <div class="flex items-center justify-between text-xs font-semibold text-[#475b66]">
                                    <span>إجمالي الزيارات</span>
                                    <i class="fa-regular fa-eye text-[#94a3b8]"></i>
                                </div>
                                <div class="text-2xl sm:text-[28px] font-extrabold text-[#103040] tabular-nums leading-none">{{ number_format($viewsCount) }}</div>
                                <a href="{{ $site->public_url }}" target="_blank" class="text-[11px] font-semibold text-[#475b66] hover:text-[#1f6fa8] inline-flex items-center gap-1 transition">
                                    <span>معاينة المتجر الحي</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                </a>
                            </div>

                            <div class="p-4 sm:p-5 flex flex-col justify-between gap-2">
                                <div class="flex items-center justify-between text-xs font-semibold text-[#475b66]">
                                    <span>نقرات الواتساب</span>
                                    <i class="fa-brands fa-whatsapp text-[#047857]"></i>
                                </div>
                                <div class="text-2xl sm:text-[28px] font-extrabold text-[#103040] tabular-nums leading-none">{{ number_format($waClicks) }}</div>
                                <button type="button" onclick="switchTab('settings')" class="text-right text-[11px] font-semibold text-[#475b66] hover:text-[#1f6fa8] transition">
                                    {{ $site->whatsapp ? 'ضبط رقم الطلبات ←' : 'أضف رقم الواتساب الآن ←' }}
                                </button>
                            </div>

                            <div class="p-4 sm:p-5 flex flex-col justify-between gap-2">
                                <div class="flex items-center justify-between text-xs font-semibold text-[#475b66]">
                                    <span>استفسارات النماذج</span>
                                    @if($newLeadsBadgeCount > 0)
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#e0f2fe] text-[#0369a1] border border-[#bae6fd] tabular-nums">{{ $newLeadsBadgeCount }} جديد</span>
                                    @else
                                        <i class="fa-regular fa-envelope text-[#94a3b8]"></i>
                                    @endif
                                </div>
                                <div class="text-2xl sm:text-[28px] font-extrabold text-[#103040] tabular-nums leading-none">{{ number_format($leadsCount) }}</div>
                                <button type="button" onclick="switchTab('leads')" class="text-right text-[11px] font-semibold text-[#1f6fa8] hover:text-[#103040] transition">
                                    إدارة سجل العملاء &larr;
                                </button>
                            </div>

                            <div class="p-4 sm:p-5 flex flex-col justify-between gap-2">
                                <div class="flex items-center justify-between text-xs font-semibold text-[#475b66]">
                                    <span>معدل التحويل البيعي</span>
                                    <i class="fa-solid fa-arrow-trend-up text-[#1f6fa8]"></i>
                                </div>
                                <div class="text-2xl sm:text-[28px] font-extrabold text-[#1f6fa8] tabular-nums leading-none">{{ $site->conversion_rate }}%</div>
                                <span class="text-[11px] text-[#475b66]">من إجمالي زوار المتجر</span>
                            </div>
                        </div>

                        <!-- Balanced 2-Column Workspace Grid (8 cols Main Data + 4 cols Action Rail) -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            <!-- Main Column (8 cols) -->
                            <div class="lg:col-span-8 space-y-6">
                                <!-- 14-Day Daily Performance SVG Chart -->
                                @php
                                    $chartSeries = $dailySeries ?? [];
                                    $chartMaxVal = !empty($chartSeries)
                                        ? max(1, ...array_map(fn ($d) => max($d['views'], $d['whatsapp_clicks'] + $d['leads_count']), $chartSeries))
                                        : 1;
                                    $views14d = array_sum(array_column($chartSeries, 'views'));
                                    $actions14d = array_sum(array_column($chartSeries, 'whatsapp_clicks')) + array_sum(array_column($chartSeries, 'leads_count'));
                                    $svgW = 640;
                                    $svgH = 160;
                                    $padX = 16;
                                    $padY = 14;
                                    $plotW = $svgW - ($padX * 2);
                                    $plotH = $svgH - ($padY * 2);
                                    $ptsCount = max(1, count($chartSeries));
                                    $stepX = $ptsCount > 1 ? ($plotW / ($ptsCount - 1)) : 0;
                                    $linePoints = [];
                                    foreach ($chartSeries as $idx => $d) {
                                        $x = round($padX + ($idx * $stepX), 1);
                                        $y = round($padY + $plotH - (($d['views'] / $chartMaxVal) * $plotH), 1);
                                        $linePoints[] = "{$x},{$y}";
                                    }
                                    $polylineStr = implode(' ', $linePoints);
                                    $areaStr = !empty($linePoints)
                                        ? ($padX . ',' . ($padY + $plotH) . ' ' . $polylineStr . ' ' . round($padX + (($ptsCount - 1) * $stepX), 1) . ',' . ($padY + $plotH))
                                        : '';
                                @endphp
                                <div class="border border-[#e2e8f0] rounded-2xl p-5 bg-white space-y-4">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div>
                                            <h3 class="text-sm font-bold text-[#103040]">الأداء اليومي للمتجر (آخر 14 يوماً)</h3>
                                            <p id="chartHoverReadout" class="text-xs text-[#475b66]">مرّر المؤشر على أي يوم لعرض التفاصيل الدقيقة للزيارات والطلبات.</p>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold shrink-0">
                                            <span class="inline-flex items-center gap-1.5 text-[#103040]">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#103040] inline-block"></span>
                                                <span>زيارات ({{ number_format($views14d) }})</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 text-[#1f6fa8]">
                                                <span class="w-2.5 h-2.5 rounded-sm bg-[#1f6fa8] inline-block"></span>
                                                <span>تفاعل وطلبات ({{ number_format($actions14d) }})</span>
                                            </span>
                                        </div>
                                    </div>

                                    @if(!empty($chartSeries))
                                        <div class="relative">
                                            <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-40 overflow-visible" aria-label="رسم بياني للأداء اليومي">
                                                <defs>
                                                    <linearGradient id="viewsAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                                        <stop offset="0%" stop-color="#103040" stop-opacity="0.14"/>
                                                        <stop offset="100%" stop-color="#103040" stop-opacity="0.01"/>
                                                    </linearGradient>
                                                </defs>
                                                <!-- Subtle Gridlines -->
                                                @foreach([0, 0.33, 0.66, 1] as $g)
                                                    @php $gy = round($padY + ($plotH * $g), 1); @endphp
                                                    <line x1="{{ $padX }}" y1="{{ $gy }}" x2="{{ $svgW - $padX }}" y2="{{ $gy }}" stroke="#edf2f7" stroke-width="1" stroke-dasharray="{{ $g < 1 ? '3 3' : '0' }}"/>
                                                @endforeach

                                                <!-- Area & Line for Daily Views -->
                                                @if($areaStr !== '')
                                                    <polygon points="{{ $areaStr }}" fill="url(#viewsAreaGrad)"/>
                                                    <polyline points="{{ $polylineStr }}" fill="none" stroke="#103040" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                @endif

                                                <!-- Interactive Day Bars (Actions) + Hover Targets -->
                                                @foreach($chartSeries as $idx => $day)
                                                    @php
                                                        $cx = round($padX + ($idx * $stepX), 1);
                                                        $vy = round($padY + $plotH - (($day['views'] / $chartMaxVal) * $plotH), 1);
                                                        $aCount = $day['whatsapp_clicks'] + $day['leads_count'];
                                                        $barH = $aCount > 0 ? max(5, round(($aCount / $chartMaxVal) * $plotH, 1)) : 0;
                                                        $barY = round($padY + $plotH - $barH, 1);
                                                    @endphp
                                                    @if($barH > 0)
                                                        <rect x="{{ $cx - 5 }}" y="{{ $barY }}" width="10" height="{{ $barH }}" rx="2.5" fill="#1f6fa8" fill-opacity="0.85"/>
                                                    @endif
                                                    <circle cx="{{ $cx }}" cy="{{ $vy }}" r="3.5" fill="#ffffff" stroke="#103040" stroke-width="2"/>
                                                    <rect x="{{ $cx - 18 }}" y="0" width="36" height="{{ $svgH }}" fill="transparent" class="cursor-pointer"
                                                          onmouseenter="updateChartReadout('{{ $day['date'] }}', {{ $day['views'] }}, {{ $day['whatsapp_clicks'] }}, {{ $day['leads_count'] }})"
                                                          onmouseleave="resetChartReadout()"/>
                                                @endforeach
                                            </svg>
                                            <div class="flex items-center justify-between px-2 pt-1 text-[11px] text-[#475b66] tabular-nums dir-ltr">
                                                @foreach($chartSeries as $idx => $day)
                                                    @if($idx === 0 || $idx === 4 || $idx === 9 || $idx === count($chartSeries) - 1)
                                                        <span>{{ $day['label'] }}</span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Channel Share Summary -->
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 text-xs">
                                        <div class="p-3 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex items-center justify-between">
                                            <span class="text-[#475b66]">إجمالي الزيارات</span>
                                            <strong class="text-[#103040] tabular-nums">{{ number_format($viewsCount) }}</strong>
                                        </div>
                                        <div class="p-3 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex items-center justify-between">
                                            <span class="text-[#475b66]">نقرات واتساب</span>
                                            <strong class="text-[#1f6fa8] tabular-nums">{{ number_format($waClicks) }} ({{ $waViewShare }}%)</strong>
                                        </div>
                                        <div class="p-3 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex items-center justify-between">
                                            <span class="text-[#475b66]">طلبات النماذج</span>
                                            <strong class="text-[#c25700] tabular-nums">{{ number_format($leadsCount) }} ({{ $leadViewShare }}%)</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Leads Table -->
                                <div class="border border-[#e2e8f0] rounded-xl overflow-hidden bg-white">
                                    <div class="px-5 py-4 border-b border-[#edf2f7] flex items-center justify-between">
                                        <div>
                                            <h3 class="text-sm font-bold text-[#103040]">أحدث الاستفسارات وطلبات العملاء</h3>
                                            <p class="text-xs text-[#475b66]">آخر العملاء المتواصلين عبر الموقع</p>
                                        </div>
                                        <button type="button" onclick="switchTab('leads')" class="text-xs font-bold text-[#1f6fa8] hover:text-[#103040]">
                                            عرض كافة الطلبات &larr;
                                        </button>
                                    </div>

                                    <div class="overflow-x-auto">
                                        <table class="w-full text-right text-xs">
                                            <thead>
                                                <tr class="border-b border-[#edf2f7] text-[#475b66] bg-[#f8fafc]">
                                                    <th class="py-3 px-4 font-semibold">العميل</th>
                                                    <th class="py-3 px-4 font-semibold">رقم الهاتف</th>
                                                    <th class="py-3 px-4 font-semibold">الخدمة / الطلب</th>
                                                    <th class="py-3 px-4 font-semibold">الحالة</th>
                                                    <th class="py-3 px-4 font-semibold text-left">تواصل</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-[#edf2f7]">
                                                @forelse(($recentLeads ?? $leads)->take(5) as $lead)
                                                    @php
                                                        $leadPayload = [
                                                            'id' => $lead->id,
                                                            'name' => $lead->name,
                                                            'phone' => $lead->phone,
                                                            'email' => $lead->email,
                                                            'service' => $lead->service,
                                                            'message' => $lead->message,
                                                            'appointment' => $lead->formatted_appointment,
                                                            'status_label' => $lead->status_label,
                                                            'status_badge_class' => $lead->status_badge_class,
                                                            'created_at' => $lead->created_at ? $lead->created_at->format('Y-m-d H:i') : '-',
                                                            'whatsapp_url' => $lead->phone ? ('https://api.whatsapp.com/send?phone=' . preg_replace('/[^0-9]/', '', $lead->phone) . '&text=' . urlencode('مرحباً أخي ' . $lead->name . '، بخصوص استفسارك على ' . $site->business_name)) : null,
                                                        ];
                                                    @endphp
                                                    <tr class="hover:bg-[#f5f7fa] transition">
                                                        <td class="py-3 px-4 font-bold text-[#103040]">{{ $lead->name }}</td>
                                                        <td class="py-3 px-4 dir-ltr text-right text-[#475b66] tabular-nums">{{ $lead->phone }}</td>
                                                        <td class="py-3 px-4 text-[#103040] truncate max-w-xs">{{ $lead->service ?? $lead->message ?? 'استفسار عام' }}</td>
                                                        <td class="py-3 px-4 whitespace-nowrap">
                                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $lead->status_badge_class }}">
                                                                {{ $lead->status_label }}
                                                            </span>
                                                        </td>
                                                        <td class="py-3 px-4 text-left whitespace-nowrap">
                                                            <div class="inline-flex items-center gap-1.5">
                                                                <button type="button" onclick='openLeadDetailsModal(@json($leadPayload))' class="px-2 py-1 rounded-md text-[11px] font-semibold text-[#103040] bg-[#f5f7fa] border border-[#e2e8f0] hover:bg-[#e6ecf2] transition" title="عرض تفاصيل الطلب">
                                                                    التفاصيل
                                                                </button>
                                                                @if($lead->phone)
                                                                    <a href="{{ $leadPayload['whatsapp_url'] }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                                                                        <i class="fa-brands fa-whatsapp"></i>
                                                                        <span>واتساب</span>
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="py-8 px-4 text-center text-xs text-[#475b66]">
                                                            <span>لا توجد استفسارات جديدة مسجلة حالياً — شارك رابط متجرك لتبدأ باستقبال الطلبات.</span>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Side Rail (4 cols): Store Readiness + QR & Instant Share -->
                            <div class="lg:col-span-4 space-y-5">
                                <!-- Readiness Checklist -->
                                @php $readinessPct = count($readinessChecks) > 0 ? round(($completedChecks / count($readinessChecks)) * 100) : 0; @endphp
                                <div class="border border-[#e2e8f0] rounded-xl p-5 bg-[#f5f7fa] space-y-3">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-bold text-[#103040]">جاهزية المتجر</h3>
                                        <span class="text-xs font-bold text-[#1f6fa8] tabular-nums">{{ $completedChecks }} من {{ count($readinessChecks) }}</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-[#e2e8f0] rounded-full overflow-hidden">
                                        <div class="h-full bg-[#1f6fa8] rounded-full transition-all" style="width: {{ $readinessPct }}%"></div>
                                    </div>
                                    <ul class="space-y-2 text-xs">
                                        @foreach($readinessChecks as $chk)
                                            <li>
                                                <button type="button" onclick="switchTab('{{ $chk['tab'] }}')" class="w-full flex items-center justify-between gap-2 p-2.5 rounded-lg bg-white border border-[#e2e8f0] hover:border-[#1f6fa8] text-right transition">
                                                    <span class="flex items-center gap-2 {{ $chk['done'] ? 'text-[#103040] font-semibold' : 'text-[#475b66]' }}">
                                                        <i class="fa-solid {{ $chk['done'] ? 'fa-circle-check text-[#047857]' : 'fa-circle text-[#cbd5e1]' }}"></i>
                                                        <span>{{ $chk['label'] }}</span>
                                                    </span>
                                                    <i class="fa-solid fa-chevron-left text-[#475b66]"></i>
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- QR & Share Toolkit -->
                                <div class="border border-[#e2e8f0] rounded-xl p-5 bg-white space-y-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $site->qr_code_url }}" alt="QR Code" class="w-16 h-16 rounded-lg border border-[#e2e8f0] bg-white p-1 shrink-0">
                                        <div class="space-y-1.5 flex-1 min-w-0">
                                            <h3 class="text-xs font-bold text-[#103040]">رمز QR ومشاركة المتجر</h3>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <a href="{{ $site->qr_code_url }}" download="qr-{{ $site->slug }}.png" target="_blank" class="px-2.5 py-1 rounded-md text-xs font-semibold text-white bg-[#103040] hover:bg-[#1f6fa8] transition">
                                                    تحميل PNG
                                                </a>
                                                <button type="button" onclick="printQrCard('{{ $site->qr_code_url }}', '{{ addslashes($site->business_name) }}', '{{ $site->public_url }}')" class="px-2.5 py-1 rounded-md text-xs font-semibold text-[#103040] bg-[#f5f7fa] border border-[#cbd5e1] hover:bg-[#e6ecf2] transition">
                                                    طباعة ملصق
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-2 pt-2 border-t border-[#edf2f7]">
                                        <button type="button" onclick="copyStoreUrl('{{ $site->public_url }}')" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs text-[#103040] bg-[#f5f7fa] border border-[#cbd5e1] hover:bg-[#e6ecf2] transition">
                                            <span class="truncate dir-ltr text-left">{{ $site->public_url }}</span>
                                            <i class="fa-regular fa-copy text-[#475b66] shrink-0 mr-2"></i>
                                        </button>
                                        <div class="grid grid-cols-2 gap-2">
                                            <a href="https://api.whatsapp.com/send?text={{ urlencode('تفضل بزيارة متجرنا واطلب عبر واتساب مباشرة: ' . $site->public_url) }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-lg text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                                                <i class="fa-brands fa-whatsapp"></i>
                                                <span>واتساب</span>
                                            </a>
                                            <a href="https://twitter.com/intent/tweet?text={{ urlencode('تفضل بزيارة متجرنا: ' . $site->public_url) }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-lg text-xs font-semibold text-[#103040] bg-white border border-[#cbd5e1] hover:bg-[#f5f7fa] transition">
                                                <i class="fa-brands fa-x-twitter"></i>
                                                <span>X (تويتر)</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mini Catalog Snapshot (Real Product Thumbnails & Prices) -->
                                @if($products->isNotEmpty())
                                    <div class="border border-[#e2e8f0] rounded-2xl p-5 bg-white space-y-3">
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-xs font-bold text-[#103040]">منتجات الكتالوج ({{ $products->count() }})</h3>
                                            <button type="button" onclick="switchTab('products')" class="text-xs font-semibold text-[#1f6fa8] hover:text-[#103040]">
                                                إدارة الكل &larr;
                                            </button>
                                        </div>
                                        <div class="space-y-2.5">
                                            @foreach($products->take(3) as $miniProd)
                                                <div class="flex items-center justify-between gap-2.5 p-2 rounded-xl bg-[#f8fafc] border border-[#edf2f7]">
                                                    <div class="flex items-center gap-2.5 min-w-0">
                                                        @if($miniProd->image)
                                                            <img src="{{ $miniProd->image_url }}" alt="{{ $miniProd->name }}" class="w-9 h-9 rounded-lg object-cover border border-[#e2e8f0] shrink-0">
                                                        @else
                                                            <div class="w-9 h-9 rounded-lg bg-[#e6ecf2] text-[#475b66] flex items-center justify-center shrink-0">
                                                                <i class="fa-solid fa-box text-xs"></i>
                                                            </div>
                                                        @endif
                                                        <div class="min-w-0">
                                                            <span class="text-xs font-bold text-[#103040] block truncate">{{ $miniProd->name }}</span>
                                                            <span class="text-[11px] text-[#475b66] block truncate">{{ $miniProd->category ?? 'عام' }}</span>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs font-bold text-[#103040] tabular-nums shrink-0">{{ number_format($miniProd->effective_price, 0) }} ر.س</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(isset($topServices) && $topServices->isNotEmpty())
                                    <div class="border border-[#e2e8f0] rounded-xl p-5 bg-white space-y-3">
                                        <h3 class="text-xs font-bold text-[#103040]">أكثر الخدمات والطلبات تكراراً</h3>
                                        <ul class="space-y-2 text-xs">
                                            @foreach($topServices as $srv)
                                                <li class="flex items-center justify-between gap-2 pb-2 border-b border-[#edf2f7] last:border-b-0 last:pb-0">
                                                    <span class="text-[#103040] font-medium truncate">{{ $srv->service }}</span>
                                                    <span class="px-2 py-0.5 rounded bg-[#f0f4f8] text-[#1f6fa8] font-bold tabular-nums shrink-0">{{ $srv->total }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: PRODUCTS (المنتجات والكتالوج المصغر) -->
                    @php
                        $activeProdCount = $products->where('is_available', true)->count();
                        $disabledProdCount = $products->where('is_available', false)->count();
                        $discountProdCount = $products->filter(fn ($p) => $p->has_discount)->count();
                    @endphp
                    <div id="tab-products" class="tab-content hidden space-y-6">
                        <!-- Products Quick Summary Strip -->
                        <div class="bg-white border border-[#e2e8f0] rounded-2xl grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[#edf2f7]">
                            <div class="p-4">
                                <span class="text-xs font-semibold text-[#475b66] block">إجمالي الكتالوج</span>
                                <span class="text-xl font-extrabold text-[#103040] tabular-nums mt-0.5 block">{{ $products->count() }}</span>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-semibold text-[#475b66] block">متاح للطلب</span>
                                <span class="text-xl font-extrabold text-[#047857] tabular-nums mt-0.5 block">{{ $activeProdCount }}</span>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-semibold text-[#475b66] block">معطل / مخفي</span>
                                <span class="text-xl font-extrabold text-[#92400e] tabular-nums mt-0.5 block">{{ $disabledProdCount }}</span>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-semibold text-[#475b66] block">عليه عرض خصم</span>
                                <span class="text-xl font-extrabold text-[#1f6fa8] tabular-nums mt-0.5 block">{{ $discountProdCount }}</span>
                            </div>
                        </div>

                        <!-- Add Product Inline Card (Collapsible when products already exist) -->
                        <div class="border border-[#e2e8f0] rounded-xl bg-[#f5f7fa] overflow-hidden">
                            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">إضافة منتج جديد إلى الكتالوج</h3>
                                    <p class="text-xs text-[#475b66]">يظهر المنتج مباشرة في صفحة الموقع مع زر طلب فوري بالواتساب محمل بالسعر والاسم.</p>
                                </div>
                                @if($products->count() > 0)
                                    <button type="button" onclick="toggleAddProductPanel()" id="toggleAddProductBtn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-white bg-[#103040] hover:bg-[#1f6fa8] transition shrink-0">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>إضافة منتج جديد</span>
                                    </button>
                                @endif
                            </div>

                            <form id="addProductFormPanel" action="{{ route('tenant.products.store') }}" method="POST" enctype="multipart/form-data" class="px-5 pb-5 pt-4 border-t border-[#e2e8f0] bg-white space-y-4 {{ $products->count() > 0 ? 'hidden' : '' }}">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">اسم المنتج / الخدمة *</label>
                                        <input type="text" name="name" required placeholder="مثال: باقة الاستشارات الهندسية" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">تصنيف المنتج</label>
                                        <input type="text" name="category" placeholder="مثال: استشارات، مقبلات، فلل" list="categorySuggestions" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                        <datalist id="categorySuggestions">
                                            @foreach($site->productCategories() as $cat)
                                                <option value="{{ $cat }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">السعر الأصلي (ر.س) *</label>
                                        <input type="number" step="0.01" name="price" required placeholder="150" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white tabular-nums">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">سعر الخصم (اختياري)</label>
                                        <input type="number" step="0.01" name="sale_price" placeholder="99" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white tabular-nums">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">صورة المنتج</label>
                                        <input type="file" name="image_file" accept="image/*" onchange="previewImageFile(this, 'addProductImgPreview')" class="w-full text-xs text-[#475b66] mb-1">
                                        <input type="url" name="image" placeholder="أو رابط URL..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#cbd5e1] bg-white dir-ltr text-left">
                                        <img id="addProductImgPreview" src="" alt="معاينة" class="hidden w-14 h-14 rounded-lg object-cover border border-[#e2e8f0] mt-1.5">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-[#103040] mb-1">وصف مختصر للمنتج أو العرض</label>
                                    <textarea name="description" rows="2" placeholder="اكتب نبذة سريعة أو مواصفات العرض..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white"></textarea>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer text-xs text-[#103040]">
                                        <input type="checkbox" name="is_available" value="1" checked class="rounded border-[#cbd5e1]">
                                        <span>تفعيل العرض فوراً في الصفحة الرئيسية</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        @if($products->count() > 0)
                                            <button type="button" onclick="toggleAddProductPanel()" class="px-3.5 py-2 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-[#f5f7fa] transition">إلغاء</button>
                                        @endif
                                        <button type="submit" class="px-4 py-2 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                            حفظ وإضافة المنتج
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Current Products Grid with Live Search & Category Filter -->
                        <div class="space-y-4">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">
                                        المنتجات المعروضة حالياً (<span id="productsVisibleCount" class="tabular-nums">{{ $products->count() }}</span>)
                                    </h3>
                                    <p class="text-xs text-[#475b66]">تظهر في قسم الكتالوج في موقعك مع زر طلب واتساب مباشر</p>
                                </div>

                                @if($products->count() > 0)
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="relative w-full sm:w-56">
                                            <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#475b66]"></i>
                                            <input type="text" id="productSearchInput" oninput="filterProducts()" placeholder="ابحث عن منتج..." class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg pr-8 pl-3 py-2 text-[#103040]">
                                        </div>
                                        <select id="productCategoryFilter" onchange="filterProducts()" class="text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
                                            <option value="all">كل التصنيفات</option>
                                            @foreach($site->productCategories() as $cat)
                                                <option value="{{ mb_strtolower($cat) }}">{{ $cat }}</option>
                                            @endforeach
                                        </select>
                                        <select id="productStatusFilter" onchange="filterProducts()" class="text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
                                            <option value="all">كل الحالات</option>
                                            <option value="active">نشط فقط</option>
                                            <option value="disabled">معطل فقط</option>
                                        </select>
                                    </div>
                                @endif
                            </div>

                            @if($products->count() > 0)
                                <div id="productsGridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($products as $product)
                                        <div class="product-card border border-[#e2e8f0] rounded-xl p-4 bg-white space-y-3 flex flex-col justify-between hover:border-[#cbd5e1] transition"
                                             data-name="{{ mb_strtolower($product->name . ' ' . ($product->description ?? '')) }}"
                                             data-category="{{ mb_strtolower($product->category ?? 'عام') }}"
                                             data-status="{{ $product->is_available ? 'active' : 'disabled' }}">
                                            <div class="space-y-2">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div>
                                                        <div class="flex items-center gap-1.5 flex-wrap">
                                                            <h4 class="text-xs font-bold text-[#103040]">{{ $product->name }}</h4>
                                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#f0f4f8] text-[#475b66]">{{ $product->category ?? 'عام' }}</span>
                                                        </div>
                                                        <div class="flex items-baseline gap-2 mt-1.5">
                                                            <span class="text-sm font-bold text-[#103040] tabular-nums">{{ number_format($product->effective_price, 2) }} ر.س</span>
                                                            @if($product->has_discount)
                                                                <span class="text-xs text-[#475b66] line-through tabular-nums">{{ number_format($product->price, 2) }}</span>
                                                                <span class="text-[11px] font-bold text-[#831c1e] bg-[#ffedea] px-1.5 py-0.5 rounded">خصم {{ $product->discount_percentage }}%</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($product->image)
                                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-14 h-14 rounded-xl object-cover border border-[#e2e8f0] shrink-0">
                                                    @else
                                                        <div class="w-14 h-14 rounded-xl bg-[#f5f7fa] border border-[#e2e8f0] text-[#94a3b8] flex items-center justify-center shrink-0">
                                                            <i class="fa-solid fa-box text-base"></i>
                                                        </div>
                                                    @endif
                                                </div>

                                                @if($product->description)
                                                    <p class="text-xs text-[#475b66] line-clamp-2">{{ $product->description }}</p>
                                                @endif
                                            </div>

                                            <div class="pt-3 border-t border-[#edf2f7] flex items-center justify-between gap-2 text-xs">
                                                <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#047857] hover:underline">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                    <span>تجربة الطلب</span>
                                                </a>

                                                <div class="flex items-center gap-1.5">
                                                    <button type="button"
                                                            onclick='openEditProductModal(@json($product))'
                                                            class="text-xs font-medium px-2.5 py-1 rounded-md bg-[#f5f7fa] border border-[#e2e8f0] text-[#103040] hover:bg-[#e6ecf2] transition"
                                                            title="تعديل المنتج">
                                                        <i class="fa-regular fa-pen-to-square"></i> تعديل
                                                    </button>
                                                    <button type="button"
                                                            data-toggle-url="{{ route('tenant.products.toggle', $product->id) }}"
                                                            onclick="toggleProductAvailability(this)"
                                                            class="text-xs font-semibold px-2.5 py-1 rounded-md border transition {{ $product->is_available ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]' }}"
                                                            title="تغيير حالة التوفر">
                                                        {{ $product->is_available ? 'نشط' : 'معطل' }}
                                                    </button>
                                                    <form action="{{ route('tenant.products.destroy', $product->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف المنتج', 'هل أنت متأكد من حذف «{{ addslashes($product->name) }}» نهائياً؟')" class="text-[#475b66] hover:text-[#b91c1c] p-1.5 rounded-md hover:bg-[#ffedea] transition" title="حذف المنتج" aria-label="حذف المنتج">
                                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="productsEmptyFilter" class="hidden text-center py-8 border border-dashed border-[#cbd5e1] rounded-xl text-xs text-[#475b66]">
                                    لا توجد منتجات مطابقة لخيارات البحث الحالية.
                                </div>
                            @else
                                <div class="text-center py-10 border border-dashed border-[#cbd5e1] rounded-xl text-xs text-[#475b66]">
                                    لم تقم بإضافة أي منتجات حتى الآن. استخدم النموذج أعلاه لإضافة أول منتج.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB 3: BRANDING (الهوية والمظهر والخطوط) -->
                    <div id="tab-branding" class="tab-content hidden space-y-6">
                        <div class="bg-[#f5f7fa] border border-[#e2e8f0] rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <span class="text-[#475b66]"><strong class="text-[#103040]">نصيحة:</strong> لمشاهدة تغييرات القالب والألوان والخطوط مباشرة أثناء التعديل، جرّب استوديو التصميم.</span>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 font-bold text-[#1f6fa8] hover:text-[#103040] shrink-0">
                                <span>فتح المحرر المرئي</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                        <form action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <!-- Business Activity Selector -->
                            <div class="space-y-3 pb-6 border-b border-[#edf2f7]">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">نوع ونشاط المتجر</h3>
                                    <p class="text-xs text-[#475b66]">اختر القطاع الذي ينتمي إليه متجرك، لتحديد طبيعة عملك ونوعية البيانات والخدمات.</p>
                                </div>

                                <div class="relative max-w-md">
                                    <select name="business_type" class="w-full text-xs sm:text-sm font-semibold text-[#103040] bg-white border border-[#cbd5e1] rounded-xl px-4 py-2.5 pl-10 cursor-pointer">
                                        @foreach($activities ?? [] as $aKey => $a)
                                            <option value="{{ $aKey }}" {{ ($site->business_type ?? $site->theme) === $aKey ? 'selected' : '' }}>
                                                {{ $a['name'] }} ({{ $a['category'] }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Design Theme Selector (No icon-chips, clean swatch dot) -->
                            <div class="space-y-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">قالب وثيم التصميم للمتجر</h3>
                                    <p class="text-xs text-[#475b66]">اختر الستايل البصري والقالب التصميمي المناسب لذوقك. متاح التبديل الفوري دون فقدان بياناتك.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3" data-ui>
                                    @foreach($themes as $themeKey => $t)
                                        <label class="cursor-pointer flex">
                                            <input type="radio" name="theme" value="{{ $themeKey }}" {{ $site->theme === $themeKey ? 'checked' : '' }} class="peer sr-only">
                                            <div class="w-full border border-[#e2e8f0] peer-checked:border-[#1f6fa8] peer-checked:bg-[#f0f4f8] p-3.5 rounded-xl transition flex flex-col justify-between gap-2 hover:bg-[#f5f7fa]">
                                                <div class="space-y-2">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center gap-2">
                                                            <span class="w-3 h-3 rounded-full shrink-0 border border-black/10" style="background-color: {{ $t['primary_color'] ?? '#103040' }}"></span>
                                                            <span class="text-xs font-semibold text-[#475b66]">{{ $t['category'] }}</span>
                                                        </div>
                                                        <span class="w-3.5 h-3.5 rounded-full border border-[#cbd5e1] peer-checked:border-[#1f6fa8] peer-checked:bg-[#1f6fa8]"></span>
                                                    </div>
                                                    <span class="font-bold text-xs text-[#103040] block">{{ $t['name'] }}</span>
                                                </div>
                                                @if(!empty($t['suitable_label']))
                                                    <div class="pt-2 border-t border-[#edf2f7] text-xs text-[#475b66] leading-relaxed">
                                                        <strong class="text-[#103040] block mb-0.5">مناسب لـ:</strong>
                                                        <span>{{ $t['suitable_label'] }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Typography & Arabic Font Picker with Live Preview -->
                            <div class="border-t border-[#edf2f7] pt-6 space-y-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">الخط العربي الرئيسي للموقع</h3>
                                    <p class="text-xs text-[#475b66]">اختر نوع الخط العربي المناسب لهوية نشاطك التجاري وعاينه فوراً.</p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                                    <div>
                                        <select name="font_family" id="fontSelector" onchange="previewSelectedFont(this.value)" class="w-full text-xs px-3 py-2.5 rounded-lg border border-[#cbd5e1] bg-white">
                                            @php
                                                $availableFonts = [
                                                    'Cairo' => 'خط كايرو (Cairo) - عصري ومتوازن',
                                                    'IBM Plex Sans Arabic' => 'آي بي إم بلكس (IBM Plex Sans) - رقمي ومهني',
                                                    'Alexandria' => 'الإسكندرية (Alexandria) - فخم وجذاب',
                                                    'Almarai' => 'المراعي (Almarai) - أنيق ومقروء',
                                                    'Tajawal' => 'تجوال (Tajawal) - هندسي وواضح',
                                                    'Readex Pro' => 'ريدكس برو (Readex Pro) - تقني وعصري',
                                                    'Changa' => 'شانجا (Changa) - جريء للمطاعم والرياضة'
                                                ];
                                                $currentFont = $site->font_family ?? 'Cairo';
                                            @endphp
                                            @foreach($availableFonts as $fontKey => $fontLabel)
                                                <option value="{{ $fontKey }}" {{ $currentFont === $fontKey ? 'selected' : '' }}>
                                                    {{ $fontLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Live Font Preview Box -->
                                    <div id="fontPreviewBox" class="border border-[#e2e8f0] rounded-xl p-4 bg-[#f5f7fa] space-y-1">
                                        <span class="text-xs text-[#475b66] block font-semibold">معاينة مباشرة للخط المختار:</span>
                                        <p id="fontPreviewSample" class="text-base font-bold text-[#103040]" style="font-family: '{{ $currentFont }}', sans-serif;">
                                            {{ $site->business_name }}
                                        </p>
                                        <p id="fontPreviewSub" class="text-xs text-[#475b66]" style="font-family: '{{ $currentFont }}', sans-serif;">
                                            أفضل الحلول والمنتجات بجودة عالية وسرعة تواصل عبر واتساب.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Colors & Branding (2-way Color Picker <-> Hex Input Sync) -->
                            <div class="border-t border-[#edf2f7] pt-6 space-y-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">ألوان الهوية والبراند</h3>
                                    <p class="text-xs text-[#475b66]">اللون الأساسي للأزرار والروابط، واللون الثانوي للعناصر المميزة.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" data-ui>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">اللون الأساسي (Primary Color)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="color" id="primaryColorPicker" name="primary_color" value="{{ $site->primary_color ?? '#103040' }}" oninput="syncColorHex('primaryColorPicker', 'primaryColorHex')" class="w-10 h-10 rounded-lg border border-[#cbd5e1] cursor-pointer p-0.5">
                                            <input type="text" id="primaryColorHex" value="{{ $site->primary_color ?? '#103040' }}" oninput="syncColorPicker('primaryColorHex', 'primaryColorPicker')" maxlength="7" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">اللون الثانوي (Secondary Color)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="color" id="secondaryColorPicker" name="secondary_color" value="{{ $site->secondary_color ?? '#1f6fa8' }}" oninput="syncColorHex('secondaryColorPicker', 'secondaryColorHex')" class="w-10 h-10 rounded-lg border border-[#cbd5e1] cursor-pointer p-0.5">
                                            <input type="text" id="secondaryColorHex" value="{{ $site->secondary_color ?? '#1f6fa8' }}" oninput="syncColorPicker('secondaryColorHex', 'secondaryColorPicker')" maxlength="7" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Logo & Favicon -->
                            <div class="border-t border-[#edf2f7] pt-6 space-y-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">الشعار (Logo) وأيقونة المتصفح (Favicon)</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="border border-[#e2e8f0] rounded-xl p-4 bg-white space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-semibold text-[#103040] block">شعار الموقع (Logo)</span>
                                            @if($site->logo)
                                                <label class="inline-flex items-center gap-1 text-xs text-[#b91c1c] font-semibold cursor-pointer">
                                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-[#cbd5e1]">
                                                    <span>حذف الشعار</span>
                                                </label>
                                            @endif
                                        </div>
                                        <input type="text" name="logo" value="{{ $site->logo }}" placeholder="رابط مباشر للشعار (اختياري)" class="w-full text-xs px-3 py-1.5 rounded-lg border border-[#cbd5e1] bg-white dir-ltr text-left">
                                        <input type="file" name="logo_file" accept="image/*" onchange="previewImageFile(this, 'brandingLogoPreview')" class="w-full text-xs text-[#475b66] file:mr-0 file:ml-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#f0f4f8] file:text-[#103040] hover:file:bg-[#e6ecf2]">
                                        <img id="brandingLogoPreview" src="{{ $site->logo ? $site->logo_url : '' }}" alt="Logo" class="{{ $site->logo ? '' : 'hidden' }} h-10 object-contain mt-2">
                                    </div>

                                    <div class="border border-[#e2e8f0] rounded-xl p-4 bg-white space-y-2">
                                        <span class="text-xs font-semibold text-[#103040] block">أيقونة المتصفح (Favicon)</span>
                                        <input type="file" name="favicon_file" accept="image/*" class="w-full text-xs text-[#475b66] file:mr-0 file:ml-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#f0f4f8] file:text-[#103040] hover:file:bg-[#e6ecf2]">
                                        @if($site->favicon)
                                            <img src="{{ $site->favicon_url }}" alt="Favicon" class="w-6 h-6 object-contain mt-2">
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button type="submit" class="px-5 py-2.5 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                    حفظ وتطبيق المظهر
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 4: SECTIONS (ترتيب الأقسام) -->
                    <div id="tab-sections" class="tab-content hidden space-y-6">
                        <div class="bg-[#f5f7fa] border border-[#e2e8f0] rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <span class="text-[#475b66]">يمكنك أيضاً ترتيب الأقسام ومعاينة النتيجة حياً داخل المحرر المرئي.</span>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 font-bold text-[#1f6fa8] hover:text-[#103040] shrink-0">
                                <span>معاينة وتعديل في المحرر</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-[#103040]">محرك ترتيب وإظهار أقسام الموقع</h3>
                                <p class="text-xs text-[#475b66]">تحكم بالترتيب التنازلي لظهور الأقسام في الصفحة الرئيسية، وقم بإخفاء أي قسم غير مرغوب فيه.</p>
                            </div>
                            <button type="button" onclick="resetDefaultSectionOrder()" class="text-xs font-semibold text-[#1f6fa8] hover:text-[#103040] self-start sm:self-auto">
                                إعادة الترتيب الافتراضي
                            </button>
                        </div>

                        <form action="{{ route('tenant.site.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="has_section_toggles" value="1">
                            <input type="hidden" name="business_name" value="{{ $site->business_name }}">
                            <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                            <input type="hidden" name="theme" value="{{ $site->theme }}">
                            <div id="sectionOrderList" class="space-y-2">
                                @php
                                    $allSections = $site->sectionDefinitions();
                                    $currentOrder = $site->effective_section_order;
                                @endphp

                                @foreach($currentOrder as $index => $secKey)
                                    @php
                                        $secInfo = $allSections[$secKey] ?? [
                                            'name' => $secKey,
                                            'en_name' => '',
                                            'icon' => 'fa-square'
                                        ];
                                        $toggleField = match($secKey) {
                                            'partners' => 'toggle_partners',
                                            'about' => 'toggle_about',
                                            'stats' => 'toggle_stats',
                                            'features' => 'toggle_features',
                                            'countdown' => 'toggle_countdown',
                                            'services' => 'toggle_services',
                                            'process' => 'toggle_process',
                                            'gallery' => 'toggle_gallery',
                                            'testimonials' => 'toggle_testimonials',
                                            'faq' => 'toggle_faq',
                                            'cta' => 'toggle_cta',
                                            'contact' => 'toggle_contact_form',
                                            'map' => 'toggle_map',
                                            default => null,
                                        };
                                        $isEnabled = $site->isSectionEnabled($secKey);
                                    @endphp
                                    <div class="section-order-item border border-[#e2e8f0] rounded-xl p-3.5 bg-white flex items-center justify-between gap-3 hover:border-[#cbd5e1] transition" data-key="{{ $secKey }}">
                                        <div class="flex items-center gap-3">
                                            <div class="flex flex-col gap-1 text-[#475b66]">
                                                <button type="button" onclick="moveSectionItem(this, -1)" class="hover:text-[#103040] p-0.5" title="تحريك لأعلى" aria-label="تحريك لأعلى"><i class="fa-solid fa-chevron-up text-xs"></i></button>
                                                <button type="button" onclick="moveSectionItem(this, 1)" class="hover:text-[#103040] p-0.5" title="تحريك لأسفل" aria-label="تحريك لأسفل"><i class="fa-solid fa-chevron-down text-xs"></i></button>
                                            </div>

                                            <span class="order-badge w-6 h-6 rounded-md bg-[#f0f4f8] text-[#103040] font-bold text-xs flex items-center justify-center tabular-nums">
                                                {{ $index + 1 }}
                                            </span>

                                            <i class="fa-solid {{ $secInfo['icon'] ?? 'fa-square' }} w-4 text-center text-[#475b66] text-xs"></i>

                                            <div>
                                                <h4 class="text-xs font-bold text-[#103040]">{{ $secInfo['name'] ?? $secKey }}</h4>
                                                <p class="text-xs text-[#475b66]">{{ $secInfo['en_name'] ?? '' }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            @if($toggleField)
                                                <label class="flex items-center gap-2 cursor-pointer text-xs text-[#103040] font-medium">
                                                    <input type="checkbox" name="{{ $toggleField }}" value="1" {{ $isEnabled ? 'checked' : '' }} class="rounded border-[#cbd5e1]">
                                                    <span>تفعيل القسم</span>
                                                </label>
                                            @else
                                                <span class="text-xs text-[#475b66] font-semibold px-2.5 py-0.5 rounded bg-[#f0f4f8]">أساسي</span>
                                            @endif
                                            <input type="hidden" name="section_order[]" value="{{ $secKey }}" class="section-order-input">
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-5 flex justify-end">
                                <button type="submit" class="px-5 py-2.5 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                    حفظ الترتيب والتفعيل
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 5: LEADS (الطلبات والعملاء) -->
                    <div id="tab-leads" class="tab-content hidden space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-[#103040]">سجل طلبات واستفسارات العملاء</h3>
                                <p class="text-xs text-[#475b66]">كل عميل قام بإرسال استفسار عبر نموذج الموقع أو طلب خدمة مسجل هنا.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('tenant.leads.export') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#103040] bg-white border border-[#cbd5e1] hover:bg-[#f5f7fa] transition" title="تنزيل ملف إكسل متوافق">
                                    <i class="fa-solid fa-file-excel text-[#047857]"></i>
                                    <span>تصدير إلى Excel</span>
                                </a>
                                <span class="text-xs font-bold px-3 py-2 rounded-lg bg-[#f0f4f8] text-[#103040] tabular-nums">
                                    الإجمالي: <span id="leadsVisibleCount">{{ (int) ($totalLeadsCount ?? $site->leads()->count()) }}</span>
                                </span>
                            </div>
                        </div>

                        <!-- Leads Search & Status Filter Bar (Server-side across all pages + Live Pill Counts) -->
                        @php
                            $lCounts = $leadStatusCounts ?? ['all' => (int) ($totalLeadsCount ?? 0), 'new' => (int) ($newLeadsCount ?? 0), 'contacted' => 0, 'completed' => 0, 'cancelled' => 0];
                            $activeLeadStatus = $leadStatusFilter ?? request('lead_status', 'all');
                            $activeLeadSearch = $leadSearch ?? request('lead_search', '');
                            $leadFilterTabs = [
                                'all' => 'الكل',
                                'new' => 'جديد',
                                'contacted' => 'تم التواصل',
                                'completed' => 'مكتمل',
                                'cancelled' => 'ملغي',
                            ];
                        @endphp
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-[#f5f7fa] border border-[#e2e8f0] rounded-2xl p-3">
                            <div class="flex flex-wrap items-center gap-1.5" id="leadStatusFilterPills">
                                @foreach($leadFilterTabs as $stKey => $stLabel)
                                    @php
                                        $isStActive = $activeLeadStatus === $stKey;
                                        $pillUrl = route('tenant.dashboard', array_filter([
                                            'lead_status' => $stKey !== 'all' ? $stKey : null,
                                            'lead_search' => $activeLeadSearch !== '' ? $activeLeadSearch : null,
                                        ])) . '#leads';
                                    @endphp
                                    <a href="{{ $pillUrl }}"
                                       data-lead-pill="{{ $stKey }}"
                                       data-lead-label="{{ $stLabel }}"
                                       class="lead-filter-pill px-3 py-1.5 rounded-lg text-xs font-semibold transition tabular-nums {{ $isStActive ? 'active bg-[#103040] text-white' : 'bg-white border border-[#e2e8f0] text-[#475b66] hover:text-[#103040]' }}">
                                        {{ $stLabel }} ({{ $lCounts[$stKey] ?? 0 }})
                                    </a>
                                @endforeach
                            </div>
                            <form action="{{ route('tenant.dashboard') }}#leads" method="GET" class="flex items-center gap-2 w-full lg:w-auto">
                                @if($activeLeadStatus !== 'all')
                                    <input type="hidden" name="lead_status" value="{{ $activeLeadStatus }}">
                                @endif
                                <div class="relative flex-1 lg:w-64">
                                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#475b66]"></i>
                                    <input type="text" id="leadSearchInput" name="lead_search" value="{{ $activeLeadSearch }}" oninput="filterLeads()" placeholder="ابحث بالاسم أو الهاتف أو الرسالة..." class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg pr-8 pl-3 py-2 text-[#103040]">
                                </div>
                                <button type="submit" class="px-3 py-2 rounded-lg text-xs font-semibold bg-[#103040] hover:bg-[#1f6fa8] text-white transition shrink-0">
                                    بحث
                                </button>
                                @if($activeLeadSearch !== '' || $activeLeadStatus !== 'all')
                                    <a href="{{ route('tenant.dashboard') }}#leads" class="px-2.5 py-2 rounded-lg text-xs font-semibold bg-white border border-[#cbd5e1] text-[#475b66] hover:text-[#103040] transition shrink-0" title="إلغاء التصفية">
                                        إعادة
                                    </a>
                                @endif
                            </form>
                        </div>

                        <div class="border border-[#e2e8f0] rounded-xl overflow-hidden bg-white">
                            <div class="overflow-x-auto">
                                <table class="w-full text-right text-xs">
                                    <thead>
                                        <tr class="border-b border-[#edf2f7] text-[#475b66]">
                                            <th class="py-3.5 px-4 font-semibold">اسم العميل</th>
                                            <th class="py-3.5 px-4 font-semibold">رقم الهاتف</th>
                                            <th class="py-3.5 px-4 font-semibold">الطلب / الاستفسار</th>
                                            <th class="py-3.5 px-4 font-semibold">تاريخ الطلب</th>
                                            <th class="py-3.5 px-4 font-semibold">الحالة</th>
                                            <th class="py-3.5 px-4 font-semibold text-left">إجراء</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#edf2f7]" id="leadsTableBody">
                                        @forelse($leads as $lead)
                                            @php
                                                $leadRowPayload = [
                                                    'id' => $lead->id,
                                                    'name' => $lead->name,
                                                    'phone' => $lead->phone,
                                                    'email' => $lead->email,
                                                    'service' => $lead->service,
                                                    'message' => $lead->message,
                                                    'appointment' => $lead->formatted_appointment,
                                                    'status_label' => $lead->status_label,
                                                    'status_badge_class' => $lead->status_badge_class,
                                                    'created_at' => $lead->created_at ? $lead->created_at->format('Y-m-d H:i') : '-',
                                                    'whatsapp_url' => $lead->phone ? ('https://api.whatsapp.com/send?phone=' . preg_replace('/[^0-9]/', '', $lead->phone) . '&text=' . urlencode('مرحباً أخي ' . $lead->name . '، بخصوص استفسارك على ' . $site->business_name)) : null,
                                                ];
                                            @endphp
                                            <tr class="lead-row hover:bg-[#f5f7fa] transition"
                                                data-status="{{ $lead->status ?? 'new' }}"
                                                data-search="{{ mb_strtolower($lead->name . ' ' . $lead->phone . ' ' . ($lead->service ?? '') . ' ' . ($lead->message ?? '')) }}">
                                                <td class="py-3.5 px-4 font-bold text-[#103040]">
                                                    <span>{{ $lead->name }}</span>
                                                    @if($lead->email)
                                                        <span class="block text-[11px] font-normal text-[#475b66] dir-ltr text-right">{{ $lead->email }}</span>
                                                    @endif
                                                </td>
                                                <td class="py-3.5 px-4 dir-ltr text-right text-[#475b66] tabular-nums">{{ $lead->phone }}</td>
                                                <td class="py-3.5 px-4 text-[#475b66] max-w-sm">
                                                    <div class="font-bold text-[#103040] truncate max-w-[260px]">{{ $lead->service ?? $lead->message ?? 'استفسار عام' }}</div>
                                                    @if($lead->message && $lead->service)
                                                        <p class="text-[11px] text-[#475b66] truncate max-w-[260px] mt-0.5">{{ $lead->message }}</p>
                                                    @endif
                                                    @if($lead->formatted_appointment)
                                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#92400e] bg-[#fffbeb] border border-[#fde68a] px-2 py-0.5 rounded-md mt-1">
                                                            <i class="fa-regular fa-calendar-check"></i>
                                                            <span>موعد: {{ $lead->formatted_appointment }}</span>
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="py-3.5 px-4 text-[#475b66] text-xs tabular-nums whitespace-nowrap">{{ $lead->created_at ? $lead->created_at->diffForHumans() : '-' }}</td>
                                                <td class="py-3.5 px-4">
                                                    <select name="status"
                                                            aria-label="تحديث حالة {{ $lead->name }}"
                                                            data-status-url="{{ route('tenant.leads.status', $lead->id) }}"
                                                            onchange="updateLeadStatusAjax(this)"
                                                            class="text-xs py-1 px-2 rounded-lg border border-[#cbd5e1] bg-white font-semibold text-[#103040]">
                                                        <option value="new" {{ ($lead->status ?? 'new') === 'new' ? 'selected' : '' }}>جديد</option>
                                                        <option value="contacted" {{ ($lead->status ?? '') === 'contacted' ? 'selected' : '' }}>تم التواصل</option>
                                                        <option value="completed" {{ ($lead->status ?? '') === 'completed' ? 'selected' : '' }}>مكتمل</option>
                                                        <option value="cancelled" {{ ($lead->status ?? '') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                                    </select>
                                                </td>
                                                <td class="py-3.5 px-4 text-left whitespace-nowrap">
                                                    <div class="inline-flex items-center gap-1.5">
                                                        <button type="button" onclick='openLeadDetailsModal(@json($leadRowPayload))' class="px-2.5 py-1 rounded-md text-xs font-semibold text-[#103040] bg-[#f5f7fa] border border-[#e2e8f0] hover:bg-[#e6ecf2] transition" title="عرض تفاصيل الرسالة">
                                                            التفاصيل
                                                        </button>
                                                        @if($lead->phone)
                                                            <a href="{{ $leadRowPayload['whatsapp_url'] }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                                                                <i class="fa-brands fa-whatsapp"></i>
                                                                <span>واتساب</span>
                                                            </a>
                                                        @endif
                                                        <form action="{{ route('tenant.leads.destroy', $lead->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف سجل العميل', 'هل أنت متأكد من حذف طلب العميل «{{ addslashes($lead->name) }}»؟')" class="p-1.5 text-[#475b66] hover:text-[#b91c1c] rounded-md hover:bg-[#ffedea] transition" title="حذف الطلب" aria-label="حذف الطلب">
                                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-12 text-center text-[#475b66] text-xs">
                                                    لا توجد طلبات عملاء حتى الآن.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if(method_exists($leads, 'links'))
                            <div class="pt-2">
                                {{ $leads->fragment('leads')->links() }}
                            </div>
                        @endif
                    </div>

                    <!-- TAB 6: GALLERY (معرض الصور) -->
                    <div id="tab-gallery" class="tab-content hidden space-y-6">
                        <div>
                            <h3 class="text-sm font-bold text-[#103040]">معرض الصور والأعمال</h3>
                            <p class="text-xs text-[#475b66]">ارفع صور أعمالك أو صور المنتجات لتعرض في قسم المعرض على موقعك.</p>
                        </div>

                        <!-- Drag and drop upload card -->
                        <form id="galleryDropForm" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-[#cbd5e1] hover:border-[#1f6fa8] rounded-2xl p-8 text-center bg-[#f5f7fa] space-y-3 transition">
                            @csrf
                            <input type="hidden" name="business_name" value="{{ $site->business_name }}">
                            <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                            <input type="hidden" name="theme" value="{{ $site->theme }}">
                            <div class="w-11 h-11 rounded-xl bg-white border border-[#e2e8f0] text-[#1f6fa8] flex items-center justify-center mx-auto text-lg">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-[#103040] block">اسحب الصور وأفلتها هنا أو اخترها من جهازك</span>
                                <span class="text-xs text-[#475b66] block mt-0.5">يدعم JPG, PNG, WEBP (حتى 5 ميجابايت لكل صورة)</span>
                            </div>
                            <input type="file" id="galleryFilesInput" name="gallery_files[]" multiple accept="image/*" required onchange="previewGallerySelection(this)" class="sr-only">
                            <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                                <label for="galleryFilesInput" class="cursor-pointer inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-[#cbd5e1] hover:border-[#1f6fa8] text-xs font-semibold text-[#103040] transition">
                                    <i class="fa-regular fa-images text-[#1f6fa8]"></i>
                                    <span>اختيار صور</span>
                                </label>
                                <button type="submit" class="px-5 py-2 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                    بدء رفع الصور
                                </button>
                            </div>
                            <div id="gallerySelectionInfo" class="hidden text-xs font-semibold text-[#1f6fa8]"></div>
                            <div id="galleryPreviewStrip" class="hidden flex flex-wrap items-center justify-center gap-2 pt-2"></div>
                        </form>

                        <!-- Existing Gallery Grid -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-[#103040]">الصور الحالية بالمعرض ({{ count($site->gallery_items) }})</h4>

                            @if(!empty($site->gallery_items))
                                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                                    @foreach($site->gallery_items as $photo)
                                        <div class="group relative rounded-xl overflow-hidden border border-[#e2e8f0] bg-[#f5f7fa] aspect-square">
                                            <img src="{{ $photo['url'] }}" alt="Gallery Image" class="w-full h-full object-cover">
                                            <form action="{{ route('tenant.gallery.destroy', $photo['index']) }}" method="POST" class="absolute top-1.5 left-1.5 opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف الصورة', 'هل أنت متأكد من حذف هذه الصورة من المعرض؟')" class="w-7 h-7 bg-white text-[#b91c1c] hover:bg-[#ffedea] border border-[#e2e8f0] rounded-md text-xs flex items-center justify-center" title="حذف الصورة" aria-label="حذف الصورة">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-xs text-[#475b66] border border-dashed border-[#cbd5e1] rounded-xl">
                                    لا توجد صور مضافة بالمعرض بعد.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB 7: PAGES (الصفحات والسياسات بالذكاء الاصطناعي) -->
                    <div id="tab-pages" class="tab-content hidden space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-[#103040]">الصفحات التعريفية والسياسات القانونية</h3>
                                <p class="text-xs text-[#475b66]">أنشئ صفحات مثل (سياسة الخصوصية، الشروط والأحكام، من نحن) مع ميزة الصياغة الذكية.</p>
                            </div>
                        </div>

                        <!-- Create Page with AI Helpers -->
                        <div class="border border-[#e2e8f0] rounded-xl p-5 bg-[#f5f7fa] space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#e2e8f0]">
                                <span class="text-xs font-bold text-[#103040]">إنشاء صفحة جديدة</span>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs text-[#475b66]">توليد بالذكاء الاصطناعي:</span>
                                    <button type="button" onclick="generateAIPage('privacy_policy', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cbd5e1] hover:bg-[#e6ecf2] text-xs font-medium text-[#103040] transition">
                                        سياسة الخصوصية
                                    </button>
                                    <button type="button" onclick="generateAIPage('terms_conditions', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cbd5e1] hover:bg-[#e6ecf2] text-xs font-medium text-[#103040] transition">
                                        الشروط والأحكام
                                    </button>
                                </div>
                            </div>

                            <form action="{{ route('tenant.pages.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">عنوان الصفحة *</label>
                                        <input type="text" name="title" id="pageTitleInput" required placeholder="مثال: سياسة الخصوصية" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">الرابط المباشر (Slug)</label>
                                        <input type="text" name="slug" id="pageSlugInput" placeholder="privacy-policy" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-[#103040] mb-1">محتوى الصفحة *</label>
                                    <textarea name="content" id="pageContentInput" rows="5" required placeholder="اكتب نصوص الصفحة أو انقر على أزرار التوليد بالذكاء الاصطناعي أعلاه..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white leading-relaxed"></textarea>
                                </div>

                                <div class="flex items-center justify-between pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer text-xs text-[#103040]">
                                        <input type="checkbox" name="is_published" value="1" checked class="rounded border-[#cbd5e1]">
                                        <span>نشر الصفحة فوراً</span>
                                    </label>
                                    <button type="submit" class="px-4 py-2 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                        حفظ ونشر الصفحة
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Existing Pages List -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-[#103040]">الصفحات المنشورة ({{ $pages->count() }})</h4>
                            @if($pages->count() > 0)
                                <div class="border border-[#e2e8f0] rounded-xl overflow-hidden bg-white">
                                    <table class="w-full text-right text-xs">
                                        <thead>
                                            <tr class="border-b border-[#edf2f7] text-[#475b66]">
                                                <th class="py-3 px-4 font-semibold">العنوان</th>
                                                <th class="py-3 px-4 font-semibold">الرابط</th>
                                                <th class="py-3 px-4 font-semibold">الحالة</th>
                                                <th class="py-3 px-4 font-semibold text-left">إجراء</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#edf2f7]">
                                            @foreach($pages as $page)
                                                <tr class="hover:bg-[#f5f7fa]">
                                                    <td class="py-3 px-4 font-bold text-[#103040]">{{ $page->title }}</td>
                                                    <td class="py-3 px-4 font-mono text-xs text-[#475b66] dir-ltr text-right">/p/{{ $page->slug }}</td>
                                                    <td class="py-3 px-4">
                                                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $page->is_published ? 'bg-[#dcfae5] text-[#04250e]' : 'bg-[#e6ecf2] text-[#103040]' }}">
                                                            {{ $page->is_published ? 'منشور' : 'مسودة' }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 text-left whitespace-nowrap">
                                                        <div class="inline-flex items-center gap-1.5">
                                                            @if($page->is_published)
                                                                <a href="{{ $page->url }}" target="_blank" class="px-2 py-1 rounded-md text-[11px] font-semibold text-[#103040] bg-[#f5f7fa] border border-[#e2e8f0] hover:border-[#1f6fa8] transition" title="معاينة الصفحة">
                                                                    معاينة
                                                                </a>
                                                            @endif
                                                            <button type="button" onclick="copyTextValue('{{ $page->url }}', 'تم نسخ رابط الصفحة بنجاح')" class="text-[#475b66] hover:text-[#1f6fa8] p-1.5 rounded hover:bg-[#e6ecf2] text-xs transition" title="نسخ رابط الصفحة" aria-label="نسخ رابط الصفحة">
                                                                <i class="fa-regular fa-copy"></i>
                                                            </button>
                                                            <button type="button"
                                                                    onclick='openEditPageModal(@json($page))'
                                                                    class="text-[#475b66] hover:text-[#103040] p-1.5 rounded hover:bg-[#e6ecf2] text-xs transition"
                                                                    title="تعديل الصفحة" aria-label="تعديل الصفحة">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                            </button>
                                                            <form action="{{ route('tenant.pages.destroy', $page->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف الصفحة', 'هل أنت متأكد من حذف صفحة «{{ addslashes($page->title) }}»؟')" class="text-[#475b66] hover:text-[#b91c1c] p-1.5 rounded hover:bg-[#ffedea] transition" title="حذف الصفحة" aria-label="حذف الصفحة">
                                                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-8 text-xs text-[#475b66] border border-dashed border-[#cbd5e1] rounded-xl">
                                    لا توجد صفحات مخصصة بعد.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB 8: SETTINGS & PIXELS (الإعدادات والدومين وأكواد التتبع) -->
                    <div id="tab-settings" class="tab-content hidden space-y-6">
                        <!-- Settings Quick Sub-navigation Pills -->
                        <div class="flex flex-wrap items-center gap-1.5 bg-[#f5f7fa] border border-[#e2e8f0] rounded-xl p-2">
                            <button type="button" onclick="filterSettingsSection('all', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#103040] text-white transition">عرض الكل</button>
                            <button type="button" onclick="filterSettingsSection('contact', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-white transition">بيانات التواصل</button>
                            <button type="button" onclick="filterSettingsSection('social', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-white transition">السوشيال ميديا</button>
                            <button type="button" onclick="filterSettingsSection('domains', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-white transition">النطاقات والـ DNS</button>
                            <button type="button" onclick="filterSettingsSection('og', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-white transition">بطاقة الواتساب</button>
                            <button type="button" onclick="filterSettingsSection('pixels', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-white transition">أكواد البيكسل</button>
                            <button type="button" onclick="filterSettingsSection('announcement', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#475b66] hover:text-[#103040] hover:bg-white transition">شريط الإعلانات</button>
                        </div>

                        <form action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <!-- Basic Store Identity -->
                            <div class="settings-section space-y-3" data-settings-group="contact">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">بيانات النشاط والتواصل</h3>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">اسم النشاط التجاري *</label>
                                        <input type="text" name="business_name" value="{{ $site->business_name }}" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">الشعار اللفظي (Tagline)</label>
                                        <input type="text" name="tagline" value="{{ $site->tagline }}" placeholder="خبرة تفوق التوقعات" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">رقم الواتساب المباشر للطلبات *</label>
                                        <input type="text" name="whatsapp" value="{{ $site->whatsapp }}" placeholder="+966500000000" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">رقم هاتف الاتصال</label>
                                        <input type="text" name="phone" value="{{ $site->phone }}" placeholder="+966500000000" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">البريد الإلكتروني للنشاط</label>
                                        <input type="email" name="email" value="{{ $site->email }}" placeholder="info@domain.com" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">المدينة / العنوان</label>
                                        <input type="text" name="address" value="{{ $site->address }}" placeholder="الرياض، المملكة العربية السعودية" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">ساعات العمل</label>
                                        <input type="text" name="working_hours" value="{{ $site->working_hours }}" placeholder="يومياً: 9 صباحاً - 11 مساءً" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">خريطة جوجل (رابط التضمين Embed URL أو كود iframe)</label>
                                        <input type="text" name="map_iframe" value="{{ $site->map_iframe }}" placeholder="https://www.google.com/maps/embed?..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                </div>

                                <input type="hidden" name="has_publish_settings" value="1">
                                <div class="pt-2">
                                    <label class="inline-flex items-center gap-2.5 cursor-pointer text-xs font-semibold text-[#103040]">
                                        <input type="checkbox" name="is_published" value="1" {{ $site->is_published ? 'checked' : '' }} class="rounded border-[#cbd5e1]">
                                        <span>الموقع منشور ومتاح للزوار (ألغِ التحديد لإيقاف الموقع مؤقتاً للصيانة)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Social Media Links -->
                            <div class="settings-section border-t border-[#edf2f7] pt-6 space-y-3" data-settings-group="social">
                                <input type="hidden" name="has_social_links" value="1">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">حسابات التواصل الاجتماعي</h3>
                                    <p class="text-xs text-[#475b66]">تظهر أيقونات حساباتك أسفل صفحات موقعك تلقائياً.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">Instagram</label>
                                        <input type="url" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="https://instagram.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">Snapchat</label>
                                        <input type="url" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="https://snapchat.com/add/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">TikTok</label>
                                        <input type="url" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">X (Twitter)</label>
                                        <input type="url" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="https://x.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">Facebook</label>
                                        <input type="url" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="https://facebook.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">LinkedIn</label>
                                        <input type="url" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">YouTube</label>
                                        <input type="url" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="https://youtube.com/@..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                </div>
                            </div>

                            <!-- Domains & Custom Domain Setup -->
                            <div class="settings-section border-t border-[#edf2f7] pt-6 space-y-4" data-settings-group="domains">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">النطاقات (Subdomain & Custom Domain)</h3>
                                    <p class="text-xs text-[#475b66]">اربط دومينك الخاص أو استخدم النطاق الفرعي السريع المتاح مجاناً.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">النطاق الفرعي المجاني (Subdomain)</label>
                                        <div class="flex items-center gap-1.5 dir-ltr">
                                            <input type="text" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono">
                                            <span class="text-xs text-[#475b66] font-mono">.{{ config('app.main_domain', 'fakrtak.com') }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">الدومين الخاص (Custom Domain)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="text" id="customDomainInput" name="custom_domain" value="{{ $site->custom_domain }}" placeholder="mycompany.com" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                            <button type="button" id="verifyDomainBtn" onclick="verifyCustomDomain()" class="px-3 py-2 rounded-lg text-xs font-semibold text-[#103040] bg-white border border-[#cbd5e1] hover:border-[#1f6fa8] hover:bg-[#f5f7fa] transition whitespace-nowrap shrink-0">
                                                فحص DNS
                                            </button>
                                        </div>
                                        <div id="dnsVerifyResult" class="hidden mt-2 text-xs px-3 py-2 rounded-lg border"></div>
                                    </div>
                                </div>

                                <!-- DNS Setup Helper Card -->
                                <div class="p-4 rounded-xl bg-[#f5f7fa] border border-[#e2e8f0] text-xs space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2 font-bold text-[#103040]">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-network-wired text-[#1f6fa8]"></i>
                                            <span>إرشادات ربط الدومين الخاص عبر مزود النطاق:</span>
                                        </span>
                                        <span class="text-xs px-2.5 py-0.5 rounded bg-[#dcfae5] text-[#04250e]">SSL تلقائي مجاني</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 font-mono text-xs dir-ltr text-left">
                                        <div class="bg-white p-3 rounded-lg border border-[#e2e8f0] flex items-center justify-between gap-2">
                                            <div>
                                                <span class="text-[#475b66] block text-[11px] font-sans">Type / Host:</span>
                                                <strong class="text-[#103040]">CNAME &bull; www</strong>
                                                <span class="text-[#475b66] block text-[11px] font-sans mt-1">Points to:</span>
                                                <span class="text-[#047857] font-bold">{{ $site->subdomain ?? $site->slug }}.{{ config('app.main_domain', 'fakrtak.com') }}</span>
                                            </div>
                                            <button type="button" onclick="copyTextValue('{{ $site->subdomain ?? $site->slug }}.{{ config('app.main_domain', 'fakrtak.com') }}', 'تم نسخ قيمة CNAME')" class="p-2 rounded-lg border border-[#e2e8f0] text-[#475b66] hover:text-[#103040] hover:bg-[#f5f7fa]" title="نسخ القيمة"><i class="fa-regular fa-copy"></i></button>
                                        </div>
                                        @php $serverIp = config('app.server_ip'); @endphp
                                        <div class="bg-white p-3 rounded-lg border border-[#e2e8f0] flex items-center justify-between gap-2">
                                            <div>
                                                <span class="text-[#475b66] block text-[11px] font-sans">Type / Host:</span>
                                                <strong class="text-[#103040]">A Record &bull; @</strong>
                                                <span class="text-[#475b66] block text-[11px] font-sans mt-1">Points to:</span>
                                                @if(!empty($serverIp))
                                                    <span class="text-[#047857] font-bold">{{ $serverIp }}</span>
                                                @else
                                                    <span class="text-[#475b66] font-sans">يُفضّل استخدام CNAME أعلاه أو مراجعة الدعم لطلب الـ IP</span>
                                                @endif
                                            </div>
                                            @if(!empty($serverIp))
                                                <button type="button" onclick="copyTextValue('{{ $serverIp }}', 'تم نسخ عنوان الـ IP')" class="p-2 rounded-lg border border-[#e2e8f0] text-[#475b66] hover:text-[#103040] hover:bg-[#f5f7fa]" title="نسخ الـ IP"><i class="fa-regular fa-copy"></i></button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- WhatsApp OpenGraph Social Preview Simulator -->
                            <div class="settings-section border-t border-[#edf2f7] pt-6 space-y-3" data-settings-group="og">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">محاكي بطاقة مشاركة الواتساب والسوشيال ميديا</h3>
                                    <p class="text-xs text-[#475b66]">هكذا سيظهر رابط متجرك عندما يرسله أي شخص في محادثة واتساب أو تويتر أو فيسبوك.</p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                                    <div class="space-y-3">
                                        <div>
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-xs font-semibold text-[#103040]">عنوان المشاركة (OG Title)</label>
                                                <button type="button" onclick="generateAICopy('og_title', 'ogTitleInput', this)" class="text-xs font-semibold text-[#1f6fa8] hover:text-[#103040]">
                                                    توليد بالذكاء الاصطناعي
                                                </button>
                                            </div>
                                            <input type="text" name="og_title" id="ogTitleInput" oninput="updateSocialPreview()" value="{{ $site->og_title ?? $site->business_name }}" placeholder="{{ $site->business_name }}" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">
                                        </div>

                                        <div>
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-xs font-semibold text-[#103040]">وصف المشاركة (OG Description)</label>
                                                <button type="button" onclick="generateAICopy('og_description', 'ogDescInput', this)" class="text-xs font-semibold text-[#1f6fa8] hover:text-[#103040]">
                                                    توليد بالذكاء الاصطناعي
                                                </button>
                                            </div>
                                            <textarea name="og_description" id="ogDescInput" oninput="updateSocialPreview()" rows="2" placeholder="اطلب الآن عبر واتساب مباشرة واستفد من عروضنا الحصرية..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white">{{ $site->og_description ?? $site->tagline }}</textarea>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-[#103040] mb-1">صورة المشاركة المخصصة (OG Image)</label>
                                            <input type="file" name="og_image_file" accept="image/*" onchange="previewOgImage(event)" class="w-full text-xs text-[#475b66]">
                                        </div>
                                    </div>

                                    <!-- WhatsApp Simulator Preview Box -->
                                    <div class="border border-[#e2e8f0] rounded-xl p-4 bg-[#f5f7fa] space-y-2">
                                        <span class="text-xs text-[#475b66] font-semibold block">معاينة بطاقة الواتساب الحية:</span>
                                        <div class="bg-white border border-[#e2e8f0] rounded-xl overflow-hidden max-w-sm">
                                            <div class="bg-[#e6ecf2] aspect-[16/9] w-full overflow-hidden relative">
                                                <img id="livePreviewImg" src="{{ $site->og_image_url }}" alt="Preview" class="w-full h-full object-cover">
                                            </div>
                                            <div class="p-3 space-y-1">
                                                <h4 id="livePreviewTitle" class="text-xs font-bold text-[#103040] line-clamp-1">
                                                    {{ $site->og_title ?? $site->business_name }}
                                                </h4>
                                                <p id="livePreviewDesc" class="text-xs text-[#475b66] line-clamp-2">
                                                    {{ $site->og_description ?? $site->tagline ?? 'تواصل معنا مباشرة عبر واتساب واستفد من خدماتنا.' }}
                                                </p>
                                                <span class="text-[11px] font-mono text-[#475b66] dir-ltr block pt-1">{{ $site->display_url }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tracking Pixels -->
                            <div class="settings-section border-t border-[#edf2f7] pt-6 space-y-3" data-settings-group="pixels">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">أكواد التتبع وبيكسل الإعلانات (Pixels)</h3>
                                    <p class="text-xs text-[#475b66]">أدخل معرّف البيكسل (ID) فقط، وسيقوم النظام بتضمين كود التتبع تلقائياً في صفحات موقعك.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">
                                            <i class="fa-brands fa-snapchat text-[#92400e]"></i> Snapchat Pixel ID
                                        </label>
                                        <input type="text" name="snapchat_pixel_id" value="{{ $site->snapchat_pixel_id }}" placeholder="XXXXXXXX-XXXX-..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">
                                            <i class="fa-brands fa-tiktok text-[#103040]"></i> TikTok Pixel ID
                                        </label>
                                        <input type="text" name="tiktok_pixel_id" value="{{ $site->tiktok_pixel_id }}" placeholder="CXXXXXXXXXXXXXXX" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">
                                            <i class="fa-brands fa-facebook text-[#1f6fa8]"></i> Meta (Facebook) Pixel ID
                                        </label>
                                        <input type="text" name="meta_pixel_id" value="{{ $site->meta_pixel_id }}" placeholder="123456789012345" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#103040] mb-1">
                                            <i class="fa-brands fa-google text-[#b91c1c]"></i> Google Analytics 4 (GA4)
                                        </label>
                                        <input type="text" name="google_analytics_id" value="{{ $site->google_analytics_id }}" placeholder="G-XXXXXXXXXX" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white font-mono dir-ltr">
                                    </div>
                                </div>
                            </div>

                            <!-- Announcement / Promo Bar -->
                            <div class="settings-section border-t border-[#edf2f7] pt-6 space-y-3" data-settings-group="announcement">
                                <div>
                                    <h3 class="text-sm font-bold text-[#103040]">شريط العروض الترويجية والإعلانات (Announcement Bar)</h3>
                                    <p class="text-xs text-[#475b66]">شريط إعلاني رفيع يظهر في أعلى كافة صفحات موقعك لإبراز الخصومات، التنبيهات، أو العروض الخاصة.</p>
                                </div>

                                <input type="hidden" name="has_announcement_settings" value="1">
                                <div class="border border-[#e2e8f0] rounded-xl p-4 bg-white space-y-4">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" name="announcement_enabled" value="1" {{ $site->hasAnnouncement() ? 'checked' : '' }} class="rounded border-[#cbd5e1]">
                                        <span class="text-xs font-semibold text-slate-800">تفعيل ظهور الشريط الإعلاني في أعلى صفحات المتجر</span>
                                    </label>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-[#f0f1f2]">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">نص العرض أو الإعلان</label>
                                            <input type="text" name="announcement_text" value="{{ $site->getAnnouncementText() }}" placeholder="مثال: خصم 20% لفترة محدودة، اطلب الآن عبر واتساب مباشرة!" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">رابط التوجيه (اختياري)</label>
                                            <input type="url" name="announcement_link" value="{{ $site->getAnnouncementLink() }}" placeholder="https://wa.me/... أو رابط صفحة أخرى" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white font-mono dir-ltr">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white/95 backdrop-blur border border-[#e2e8f0] rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#475b66] hidden sm:inline">احفظ تعديلات الإعدادات والبيكسل والنطاقات لتطبيقها فوراً.</span>
                                <button type="submit" class="px-5 py-2.5 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                    حفظ كافة الإعدادات
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 9: SERVICES, TESTIMONIALS & EXTRA SECTIONS CONTENT -->
                    <div id="tab-content" class="tab-content hidden space-y-6">
                        <form action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <input type="hidden" name="has_services_settings" value="1">
                            <input type="hidden" name="has_testimonials_settings" value="1">
                            <input type="hidden" name="has_extra_sections_content" value="1">
                            <input type="hidden" name="has_partners_settings" value="1">
                            <input type="hidden" name="has_countdown_settings" value="1">

                            <!-- Services List -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">قائمة الخدمات والباقات</h3>
                                        <p class="text-xs text-slate-500">تظهر في قسم «الخدمات / الأسعار» على موقعك.</p>
                                    </div>
                                    <button type="button" onclick="addServiceRow()" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                                        + إضافة خدمة
                                    </button>
                                </div>

                                <div id="servicesRowsContainer" class="space-y-3">
                                    @php $siteServices = is_array($site->services) ? $site->services : []; @endphp
                                    @forelse($siteServices as $srv)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-4">
                                                <input type="text" name="services_titles[]" value="{{ $srv['title'] ?? '' }}" placeholder="اسم الخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-5">
                                                <input type="text" name="services_descs[]" value="{{ $srv['description'] ?? '' }}" placeholder="وصف مختصر للخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <input type="text" name="services_prices[]" value="{{ $srv['price'] ?? '' }}" placeholder="السعر (اختياري)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="services_titles[]" placeholder="اسم الخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-5"><input type="text" name="services_descs[]" placeholder="وصف مختصر للخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-2"><input type="text" name="services_prices[]" placeholder="السعر" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Testimonials List -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">آراء وتجارب العملاء</h3>
                                        <p class="text-xs text-slate-500">تزيد من ثقة الزوار عند استعراض موقعك.</p>
                                    </div>
                                    <button type="button" onclick="addTestimonialRow()" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                                        + إضافة رأي عميل
                                    </button>
                                </div>

                                <div id="testimonialsRowsContainer" class="space-y-3">
                                    @php $siteTestimonials = is_array($site->testimonials) ? $site->testimonials : []; @endphp
                                    @forelse($siteTestimonials as $tst)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-3">
                                                <input type="text" name="testimonials_names[]" value="{{ $tst['name'] ?? '' }}" placeholder="اسم العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <input type="text" name="testimonials_roles[]" value="{{ $tst['role'] ?? '' }}" placeholder="الصفة / المدينة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-5">
                                                <input type="text" name="testimonials_quotes[]" value="{{ $tst['quote'] ?? $tst['text'] ?? '' }}" placeholder="نص التقييم أو الشهادة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-3"><input type="text" name="testimonials_names[]" placeholder="اسم العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-3"><input type="text" name="testimonials_roles[]" placeholder="الصفة / المدينة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-5"><input type="text" name="testimonials_quotes[]" placeholder="نص التقييم" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Stats & Milestones -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">الأرقام والإنجازات القياسية</h3>
                                        <p class="text-xs text-slate-500">تظهر في شريط الإحصائيات (اتركها فارغة لاستخدام القيم الافتراضية المناسبة لنشاطك).</p>
                                    </div>
                                    <button type="button" onclick="addStatRow()" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                                        + إضافة رقم
                                    </button>
                                </div>
                                <div id="statsRowsContainer" class="space-y-3">
                                    @php $customStats = $site->custom_fields['stats'] ?? []; @endphp
                                    @forelse($customStats as $st)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="stats_values[]" value="{{ $st['value'] ?? '' }}" placeholder="الرقم (مثال: +150)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="stats_labels[]" value="{{ $st['label'] ?? '' }}" placeholder="الوصف (مثال: مشروع منجز بنجاح)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="stats_values[]" placeholder="الرقم (مثال: +150)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="stats_labels[]" placeholder="الوصف (مثال: مشروع منجز)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Process Steps -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">آلية العمل وخطوات الطلب</h3>
                                        <p class="text-xs text-slate-500">خطوات واضحة تشرح للعميل كيف يبدأ معك (اتركها فارغة للافتراضي).</p>
                                    </div>
                                    <button type="button" onclick="addProcessRow()" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                                        + إضافة خطوة
                                    </button>
                                </div>
                                <div id="processRowsContainer" class="space-y-3">
                                    @php $customProcess = $site->custom_fields['process'] ?? []; @endphp
                                    @forelse($customProcess as $pr)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="process_titles[]" value="{{ $pr['title'] ?? '' }}" placeholder="عنوان الخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="process_descs[]" value="{{ $pr['description'] ?? '' }}" placeholder="شرح مختصر للخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="process_titles[]" placeholder="عنوان الخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="process_descs[]" placeholder="شرح مختصر للخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- FAQ Items -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">الأسئلة الشائعة (FAQ)</h3>
                                        <p class="text-xs text-slate-500">أجب عن أسئلة عملائك المتكررة قبل تواصلهم (اتركها فارغة للافتراضي).</p>
                                    </div>
                                    <button type="button" onclick="addFaqRow()" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                                        + إضافة سؤال
                                    </button>
                                </div>
                                <div id="faqRowsContainer" class="space-y-3">
                                    @php $customFaqs = $site->custom_fields['faqs'] ?? []; @endphp
                                    @forelse($customFaqs as $fq)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-5"><input type="text" name="faq_questions[]" value="{{ $fq['question'] ?? '' }}" placeholder="السؤال" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-6"><input type="text" name="faq_answers[]" value="{{ $fq['answer'] ?? '' }}" placeholder="الإجابة الواضحة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-start">
                                            <div class="sm:col-span-5"><input type="text" name="faq_questions[]" placeholder="السؤال" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-6"><input type="text" name="faq_answers[]" placeholder="الإجابة الواضحة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Promotional CTA Banner -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">بانر العرض الخاص والدعوة للطلب (CTA)</h3>
                                    <p class="text-xs text-slate-500">يظهر في قسم الدعوة لاتخاذ إجراء (اترك الحقول فارغة للافتراضي).</p>
                                </div>
                                @php $customCta = $site->custom_fields['cta'] ?? []; @endphp
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">العنوان المصغر</label>
                                        <input type="text" name="cta_banner_badge" value="{{ $customCta['badge'] ?? '' }}" placeholder="مثال: عرض خاص لفترة محدودة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نص الزر</label>
                                        <input type="text" name="cta_banner_button" value="{{ $customCta['button_text'] ?? '' }}" placeholder="مثال: احصل على العرض عبر واتساب" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">العنوان الرئيسي للبانر</label>
                                        <input type="text" name="cta_banner_title" value="{{ $customCta['title'] ?? '' }}" placeholder="مثال: جاهز للبدء معنا اليوم؟" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">الوصف المختصر</label>
                                        <input type="text" name="cta_banner_subtitle" value="{{ $customCta['subtitle'] ?? '' }}" placeholder="تفاصيل مشجعة تدعو العميل للتواصل..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                </div>
                            </div>

                            <!-- Partners & Clients Slider -->
                            @php
                                $customPartners = is_array($site->custom_fields['partners'] ?? null) ? $site->custom_fields['partners'] : [];
                                $partnerRows = is_array($customPartners['items'] ?? null) ? $customPartners['items'] : [];
                            @endphp
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">شركاء النجاح وشعارات العملاء (Partners)</h3>
                                        <p class="text-xs text-slate-500">يظهر كسلايدر متجاوب في موقعك (اترك القائمة فارغة لاستخدام القيم الافتراضية).</p>
                                    </div>
                                    <button type="button" onclick="addPartnerRow()" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition shrink-0">
                                        + إضافة شريك
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">عنوان القسم</label>
                                        <input type="text" name="partners_title" value="{{ $customPartners['title'] ?? '' }}" placeholder="شركاء النجاح والعملاء" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">الوصف المختصر</label>
                                        <input type="text" name="partners_subtitle" value="{{ $customPartners['subtitle'] ?? '' }}" placeholder="نفخر بثقة نخبة من المؤسسات والعلامات التجارية..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                </div>

                                <div id="partnersRowsContainer" class="space-y-3">
                                    @forelse($partnerRows as $pt)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-center">
                                            <div class="sm:col-span-3">
                                                <input type="text" name="partners_names[]" value="{{ $pt['name'] ?? '' }}" placeholder="اسم الشريك أو العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <input type="text" name="partners_logos[]" value="{{ $pt['logo'] ?? '' }}" placeholder="رابط الشعار (أو ارفع ملفاً)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <input type="file" name="partners_logo_files[]" accept="image/*" class="w-full text-[11px] text-slate-500">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <input type="text" name="partners_urls[]" value="{{ $pt['url'] ?? '' }}" placeholder="رابط الموقع (اختياري)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left">
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-center">
                                            <div class="sm:col-span-3"><input type="text" name="partners_names[]" placeholder="اسم الشريك أو العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                            <div class="sm:col-span-3"><input type="text" name="partners_logos[]" placeholder="رابط الشعار (أو ارفع ملفاً)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left"></div>
                                            <div class="sm:col-span-3"><input type="file" name="partners_logo_files[]" accept="image/*" class="w-full text-[11px] text-slate-500"></div>
                                            <div class="sm:col-span-2"><input type="text" name="partners_urls[]" placeholder="رابط الموقع (اختياري)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Countdown Flash Offer Banner -->
                            @php $customCountdown = is_array($site->custom_fields['countdown'] ?? null) ? $site->custom_fields['countdown'] : []; @endphp
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">العرض المؤقت والعدّاد التنازلي (Countdown Offer)</h3>
                                    <p class="text-xs text-slate-500">بانر عدّاد تنازلي حي مع كود خصم قابل للنسخ (اترك الحقول فارغة لاستخدام القيم الافتراضية).</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">شارة العرض</label>
                                        <input type="text" name="countdown_badge" value="{{ $customCountdown['badge'] ?? '' }}" placeholder="مثال: عرض موسمي لفترة محدودة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">كود الخصم</label>
                                        <input type="text" name="countdown_discount_code" value="{{ $customCountdown['discount_code'] ?? '' }}" placeholder="مثال: SAVE25" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white font-mono dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">موعد انتهاء العدّاد</label>
                                        <input type="datetime-local" name="countdown_end_at" value="{{ $customCountdown['end_at'] ?? '' }}" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white font-mono dir-ltr text-left">
                                    </div>
                                    <div class="sm:col-span-2 lg:col-span-3">
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">عنوان العرض الرئيسي</label>
                                        <input type="text" name="countdown_title" value="{{ $customCountdown['title'] ?? '' }}" placeholder="مثال: احصل على خصم 25% عند الطلب قبل انتهاء العدّاد" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div class="sm:col-span-2 lg:col-span-3">
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">وصف العرض</label>
                                        <input type="text" name="countdown_subtitle" value="{{ $customCountdown['subtitle'] ?? '' }}" placeholder="تفاصيل إضافية عن العرض..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نص زر العرض</label>
                                        <input type="text" name="countdown_button_text" value="{{ $customCountdown['button_text'] ?? '' }}" placeholder="مثال: اغتنم العرض الآن" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div class="sm:col-span-1 lg:col-span-2">
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">رابط الزر (اختياري)</label>
                                        <input type="text" name="countdown_button_url" value="{{ $customCountdown['button_url'] ?? '' }}" placeholder="#contact أو https://wa.me/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white/95 backdrop-blur border border-[#e2e8f0] rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#475b66] hidden sm:inline">تُطبق تحديثات الخدمات والتقييمات والأسئلة الشائعة مباشرة على موقعك.</span>
                                <button type="submit" class="px-5 py-2.5 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                    حفظ كافة المحتويات والأقسام
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB: HEADER, FOOTER, LINKS & SOCIAL SETTINGS -->
                    @php
                        $dashHeader = $site->effective_header;
                        $dashFooter = $site->effective_footer;
                    @endphp
                    <div id="tab-header-footer" class="tab-content hidden space-y-6">
                        <div class="bg-[#f5f7fa] border border-[#e2e8f0] rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <span class="text-[#475b66]">يمكنك معاينة تغييرات الهيدر والفوتر بشكل فوري داخل المحرر المرئي.</span>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 font-bold text-[#1f6fa8] hover:text-[#103040] shrink-0">
                                <span>فتح المحرر المرئي</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                        <form action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <input type="hidden" name="has_header_settings" value="1">
                            <input type="hidden" name="has_footer_settings" value="1">
                            <input type="hidden" name="has_social_links" value="1">

                            <!-- Header Settings Card -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">إعدادات الهيدر والقائمة العلوية</h3>
                                    <p class="text-xs text-slate-500">تحكم في شكل الهيدر، حجم الشعار، زر الإجراء، وروابط القائمة العلوية.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نمط الهيدر</label>
                                        <select name="header_style" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                            <option value="light" {{ $dashHeader['style'] === 'light' ? 'selected' : '' }}>فاتح احترافي (Light)</option>
                                            <option value="dark" {{ $dashHeader['style'] === 'dark' ? 'selected' : '' }}>داكن فاخر (Dark)</option>
                                            <option value="accent" {{ $dashHeader['style'] === 'accent' ? 'selected' : '' }}>بلون الهوية (Accent)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">حجم الشعار</label>
                                        <select name="header_logo_size" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                            <option value="sm" {{ $dashHeader['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                            <option value="md" {{ $dashHeader['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                            <option value="lg" {{ $dashHeader['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نص زر الهيدر</label>
                                        <input type="text" name="header_cta_text" value="{{ $site->custom_fields['header']['cta_text'] ?? '' }}" placeholder="تواصل معنا" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">رابط زر الهيدر</label>
                                        <input type="text" name="header_cta_url" value="{{ $site->custom_fields['header']['cta_url'] ?? '' }}" placeholder="#contact أو https://..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-xs pt-2">
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_sticky" value="1" {{ $dashHeader['sticky'] ? 'checked' : '' }} class="rounded border-slate-300"><span>تثبيت الهيدر</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_top_bar" value="1" {{ $dashHeader['show_top_bar'] ? 'checked' : '' }} class="rounded border-slate-300"><span>الشريط العلوي</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_social" value="1" {{ $dashHeader['show_social'] ? 'checked' : '' }} class="rounded border-slate-300"><span>سوشيال الشريط</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_logo" value="1" {{ $dashHeader['show_logo'] ? 'checked' : '' }} class="rounded border-slate-300"><span>إظهار الشعار</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_brand_name" value="1" {{ $dashHeader['show_brand_name'] ? 'checked' : '' }} class="rounded border-slate-300"><span>اسم النشاط</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_tagline" value="1" {{ $dashHeader['show_tagline'] ? 'checked' : '' }} class="rounded border-slate-300"><span>الوصف المختصر</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_phone" value="1" {{ $dashHeader['show_phone'] ? 'checked' : '' }} class="rounded border-slate-300"><span>رقم الهاتف</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_cta" value="1" {{ $dashHeader['show_cta'] ? 'checked' : '' }} class="rounded border-slate-300"><span>زر الإجراء</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_section_links" value="1" {{ $dashHeader['show_section_links'] ? 'checked' : '' }} class="rounded border-slate-300"><span>روابط الأقسام</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_pages" value="1" {{ $dashHeader['show_pages'] ? 'checked' : '' }} class="rounded border-slate-300"><span>الصفحات التعريفية</span></label>
                                </div>

                                <div class="pt-3 border-t border-[#e8eaec] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-slate-800">روابط الهيدر المخصصة</span>
                                        <button type="button" onclick="addDashLinkRow('dashHeaderLinks', 'header_link_labels[]', 'header_link_urls[]')" class="text-xs font-bold text-slate-800 bg-white border border-[#cdced1] px-3 py-1 rounded-lg hover:bg-slate-50">
                                            + إضافة رابط
                                        </button>
                                    </div>
                                    <div id="dashHeaderLinks" class="space-y-2">
                                        @foreach($dashHeader['links'] as $hl)
                                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                                <div class="sm:col-span-5"><input type="text" name="header_link_labels[]" value="{{ $hl['label'] }}" placeholder="اسم الرابط" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white"></div>
                                                <div class="sm:col-span-6"><input type="text" name="header_link_urls[]" value="{{ $hl['url'] }}" placeholder="#about أو https://..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left"></div>
                                                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Settings & Links Card -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">إعدادات الفوتر، الشعار، واللينكات المخصصة</h3>
                                    <p class="text-xs text-slate-500">تخصيص شامل لتصميم الفوتر، شعار الفوتر، أعمدة اللينكات، وبانر الدعوة.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نمط الفوتر</label>
                                        <select name="footer_style" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                            <option value="dark" {{ $dashFooter['style'] === 'dark' ? 'selected' : '' }}>داكن تنفيذي (Dark)</option>
                                            <option value="light" {{ $dashFooter['style'] === 'light' ? 'selected' : '' }}>فاتح أنيق (Light)</option>
                                            <option value="brand" {{ $dashFooter['style'] === 'brand' ? 'selected' : '' }}>بلون الهوية الثانوي</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">حجم الشعار بالفوتر</label>
                                        <select name="footer_logo_size" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                            <option value="sm" {{ $dashFooter['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                            <option value="md" {{ $dashFooter['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                            <option value="lg" {{ $dashFooter['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نص حقوق الملكية</label>
                                        <input type="text" name="footer_copyright" value="{{ $site->custom_fields['footer']['copyright_text'] ?? '' }}" placeholder="جميع الحقوق محفوظة © {{ date('Y') }}" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="border border-[#e8eaec] rounded-xl p-3 bg-white space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-semibold text-slate-800">شعار خاص بالفوتر (اختياري)</span>
                                            @if(!empty($dashFooter['logo']))
                                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-semibold cursor-pointer">
                                                    <input type="checkbox" name="remove_footer_logo" value="1" class="rounded border-slate-300">
                                                    <span>إزالة</span>
                                                </label>
                                            @endif
                                        </div>
                                        <input type="text" name="footer_logo" value="{{ $dashFooter['logo'] }}" placeholder="رابط الشعار (أو يترك فارغاً لاستخدام الشعار الرئيسي)" class="w-full text-xs px-3 py-1.5 rounded-lg border border-[#cdced1] dir-ltr text-left">
                                        <input type="file" name="footer_logo_file" accept="image/*" class="w-full text-xs text-slate-500">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">نبذة الفوتر التعريفية</label>
                                        <textarea name="footer_description" rows="3" placeholder="نبذة تعريفية تظهر تحت الشعار في الفوتر..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">{{ $site->custom_fields['footer']['description'] ?? '' }}</textarea>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_logo" value="1" {{ $dashFooter['show_logo'] ? 'checked' : '' }} class="rounded border-slate-300"><span>إظهار الشعار</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_social" value="1" {{ $dashFooter['show_social'] ? 'checked' : '' }} class="rounded border-slate-300"><span>أيقونات السوشيال</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_contact" value="1" {{ $dashFooter['show_contact'] ? 'checked' : '' }} class="rounded border-slate-300"><span>بيانات التواصل</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_pages" value="1" {{ $dashFooter['show_pages'] ? 'checked' : '' }} class="rounded border-slate-300"><span>الصفحات التعريفية</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_cta_strip" value="1" {{ $dashFooter['show_cta_strip'] ? 'checked' : '' }} class="rounded border-slate-300"><span>بانر دعوة الفوتر</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_newsletter" value="1" {{ $dashFooter['show_newsletter'] ? 'checked' : '' }} class="rounded border-slate-300"><span>نموذج تواصل سريع</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_payment_badges" value="1" {{ $dashFooter['show_payment_badges'] ? 'checked' : '' }} class="rounded border-slate-300"><span>شارات الدفع والثقة</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_back_to_top" value="1" {{ $dashFooter['show_back_to_top'] ? 'checked' : '' }} class="rounded border-slate-300"><span>زر العودة للأعلى</span></label>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-3 border-t border-[#e8eaec]">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">عنوان بانر الفوتر</label>
                                        <input type="text" name="footer_cta_title" value="{{ $site->custom_fields['footer']['cta_title'] ?? '' }}" placeholder="هل تبحث عن شريك موثوق؟" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">وصف بانر الفوتر</label>
                                        <input type="text" name="footer_cta_subtitle" value="{{ $site->custom_fields['footer']['cta_subtitle'] ?? '' }}" placeholder="تواصل معنا اليوم..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">نص زر بانر الفوتر</label>
                                        <input type="text" name="footer_cta_button_text" value="{{ $site->custom_fields['footer']['cta_button_text'] ?? '' }}" placeholder="تواصل عبر واتساب" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">عنوان التواصل السريع بالفوتر</label>
                                        <input type="text" name="footer_newsletter_title" value="{{ $site->custom_fields['footer']['newsletter_title'] ?? '' }}" placeholder="اشترك للحصول على أحدث العروض" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                </div>

                                <!-- Footer Link Columns -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-3 border-t border-[#e8eaec]">
                                    <div class="bg-white border border-[#e8eaec] rounded-xl p-4 space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <input type="text" name="footer_col1_title" value="{{ $site->custom_fields['footer']['col1_title'] ?? 'روابط سريعة' }}" placeholder="عنوان العمود الأول" class="text-xs font-bold px-3 py-1.5 rounded-lg border border-[#cdced1]">
                                            <button type="button" onclick="addDashLinkRow('dashFooterCol1', 'footer_col1_labels[]', 'footer_col1_urls[]')" class="text-xs font-bold text-slate-800 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg shrink-0">+ إضافة لينك</button>
                                        </div>
                                        <div id="dashFooterCol1" class="space-y-2">
                                            @foreach($dashFooter['col1_links'] as $fl1)
                                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                                    <div class="sm:col-span-5"><input type="text" name="footer_col1_labels[]" value="{{ $fl1['label'] }}" placeholder="اسم الرابط" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                                    <div class="sm:col-span-6"><input type="text" name="footer_col1_urls[]" value="{{ $fl1['url'] }}" placeholder="#about أو https://..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left"></div>
                                                    <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="bg-white border border-[#e8eaec] rounded-xl p-4 space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <input type="text" name="footer_col2_title" value="{{ $site->custom_fields['footer']['col2_title'] ?? 'معلومات وروابط' }}" placeholder="عنوان العمود الثاني" class="text-xs font-bold px-3 py-1.5 rounded-lg border border-[#cdced1]">
                                            <button type="button" onclick="addDashLinkRow('dashFooterCol2', 'footer_col2_labels[]', 'footer_col2_urls[]')" class="text-xs font-bold text-slate-800 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg shrink-0">+ إضافة لينك</button>
                                        </div>
                                        <div id="dashFooterCol2" class="space-y-2">
                                            @foreach($dashFooter['col2_links'] as $fl2)
                                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                                    <div class="sm:col-span-5"><input type="text" name="footer_col2_labels[]" value="{{ $fl2['label'] }}" placeholder="اسم الرابط" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                                                    <div class="sm:col-span-6"><input type="text" name="footer_col2_urls[]" value="{{ $fl2['url'] }}" placeholder="#faq أو https://..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left"></div>
                                                    <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-slate-400 hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Media Quick Access -->
                            <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-3">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">حسابات التواصل الاجتماعي</h3>
                                    <p class="text-xs text-slate-500">تظهر في الفوتر والشريط العلوي للهيدر تلقائياً.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Instagram</label>
                                        <input type="text" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="https://instagram.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">X (Twitter)</label>
                                        <input type="text" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="https://x.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Snapchat</label>
                                        <input type="text" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="https://snapchat.com/add/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">TikTok</label>
                                        <input type="text" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Facebook</label>
                                        <input type="text" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="https://facebook.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">LinkedIn</label>
                                        <input type="text" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">YouTube</label>
                                        <input type="text" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="https://youtube.com/@..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr text-left">
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white/95 backdrop-blur border border-[#e2e8f0] rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#475b66] hidden sm:inline">احفظ تغييرات الهيدر والفوتر وروابط التواصل الاجتماعي.</span>
                                <button type="submit" class="px-5 py-2.5 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                    حفظ إعدادات الهيدر والفوتر والروابط
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 10: ACCOUNT PROFILE & PASSWORD -->
                    <div id="tab-account" class="tab-content hidden space-y-6">
                        <div class="border border-[#e8eaec] rounded-xl p-5 bg-[#f9fbfc] space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">بيانات الحساب وكلمة المرور</h3>
                                <p class="text-xs text-slate-500">قم بتحديث بيانات دخولك أو تغيير كلمة المرور الخاصة بحسابك.</p>
                            </div>
                            <form action="{{ route('tenant.profile.update') }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">الاسم *</label>
                                        <input type="text" name="name" value="{{ $user->name }}" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">البريد الإلكتروني للدخول *</label>
                                        <input type="email" name="email" value="{{ $user->email }}" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">رقم الجوال</label>
                                        <input type="text" name="phone" value="{{ $user->phone }}" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white font-mono dir-ltr">
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-[#e8eaec] grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">كلمة المرور الحالية</label>
                                        <input type="password" name="current_password" placeholder="اتركها فارغة إذا لم ترغب بالتغيير" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">كلمة المرور الجديدة</label>
                                        <input type="password" name="new_password" placeholder="6 أحرف على الأقل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">تأكيد كلمة المرور الجديدة</label>
                                        <input type="password" name="new_password_confirmation" placeholder="أعد كتابة كلمة المرور" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] bg-white dir-ltr">
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-lg transition">
                                        تحديث بيانات الحساب
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Edit Product Modal -->
            <div id="editProductModal" class="fixed inset-0 z-50 bg-slate-950/60 hidden items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-lg w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-900">تعديل بيانات المنتج</h3>
                        <button type="button" onclick="closeEditProductModal()" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form id="editProductForm" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">اسم المنتج *</label>
                                <input type="text" name="name" id="editProdName" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">تصنيف المنتج (Category)</label>
                                <input type="text" name="category" id="editProdCategory" placeholder="مثال: مقبلات، مشاوي" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">الشارة (Badge)</label>
                                <input type="text" name="badge" id="editProdBadge" placeholder="الأكثر طلباً" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">السعر الأصلي *</label>
                                <input type="number" step="0.01" name="price" id="editProdPrice" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] font-mono">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">سعر الخصم</label>
                                <input type="number" step="0.01" name="sale_price" id="editProdSalePrice" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">رابط الصورة أو رفع صورة جديدة</label>
                            <input type="text" name="image" id="editProdImage" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] font-mono dir-ltr mb-1">
                            <input type="file" name="image_file" accept="image/*" class="w-full text-[11px] text-slate-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">الوصف</label>
                            <textarea name="description" id="editProdDesc" rows="2" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></textarea>
                        </div>
                        <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_available" id="editProdAvail" value="1" class="rounded border-[#cdced1]">
                            <span>متاح للعرض في المتجر</span>
                        </label>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="closeEditProductModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100">إلغاء</button>
                            <button type="submit" class="px-5 py-2 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Page Modal -->
            <div id="editPageModal" class="fixed inset-0 z-50 bg-slate-950/60 hidden items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-lg w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-900">تعديل الصفحة التعريفية</h3>
                        <button type="button" onclick="closeEditPageModal()" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form id="editPageForm" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">عنوان الصفحة *</label>
                                <input type="text" name="title" id="editPageTitle" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">الرابط (Slug)</label>
                                <input type="text" name="slug" id="editPageSlug" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] font-mono dir-ltr">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">المحتوى *</label>
                            <textarea name="content" id="editPageContent" rows="5" required class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></textarea>
                        </div>
                        <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_published" id="editPagePublished" value="1" class="rounded border-[#cdced1]">
                            <span>منشورة للعامة</span>
                        </label>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="closeEditPageModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100">إلغاء</button>
                            <button type="submit" class="px-5 py-2 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lead Details Modal -->
            <div id="leadDetailsModal" class="fixed inset-0 z-[70] bg-[#103040]/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="bg-white rounded-2xl border border-[#e2e8f0] max-w-md w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#edf2f7] pb-3">
                        <div class="flex items-center gap-2">
                            <h3 id="leadDetailName" class="text-sm font-bold text-[#103040]">تفاصيل الطلب</h3>
                            <span id="leadDetailStatusBadge" class="text-[11px] font-semibold px-2 py-0.5 rounded-md border"></span>
                        </div>
                        <button type="button" onclick="closeLeadDetailsModal()" class="text-[#475b66] hover:text-[#103040]" aria-label="إغلاق">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="space-y-3 text-xs">
                        <div class="grid grid-cols-2 gap-3 bg-[#f5f7fa] p-3 rounded-xl border border-[#e2e8f0]">
                            <div>
                                <span class="text-[#475b66] block">رقم الهاتف</span>
                                <strong id="leadDetailPhone" class="text-[#103040] dir-ltr inline-block tabular-nums mt-0.5">-</strong>
                            </div>
                            <div>
                                <span class="text-[#475b66] block">تاريخ الإرسال</span>
                                <strong id="leadDetailDate" class="text-[#103040] tabular-nums mt-0.5 block">-</strong>
                            </div>
                            <div id="leadDetailEmailWrap" class="col-span-2 hidden">
                                <span class="text-[#475b66] block">البريد الإلكتروني</span>
                                <strong id="leadDetailEmail" class="text-[#103040] dir-ltr inline-block mt-0.5">-</strong>
                            </div>
                            <div id="leadDetailAppointmentWrap" class="col-span-2 hidden">
                                <span class="text-[#475b66] block">موعد الحجز</span>
                                <strong id="leadDetailAppointment" class="text-[#92400e] mt-0.5 block">-</strong>
                            </div>
                        </div>
                        <div>
                            <span class="text-[#475b66] block mb-1 font-semibold">الخدمة / الموضوع</span>
                            <div id="leadDetailService" class="text-[#103040] font-bold bg-white border border-[#e2e8f0] rounded-lg px-3 py-2">-</div>
                        </div>
                        <div>
                            <span class="text-[#475b66] block mb-1 font-semibold">نص الرسالة والتفاصيل</span>
                            <div id="leadDetailMessage" class="text-[#103040] leading-relaxed bg-white border border-[#e2e8f0] rounded-lg px-3 py-2.5 whitespace-pre-line min-h-[60px]">-</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#edf2f7]">
                        <button type="button" onclick="closeLeadDetailsModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-[#475b66] bg-[#f5f7fa] hover:bg-[#e6ecf2] transition">إغلاق</button>
                        <a id="leadDetailWhatsappBtn" href="#" target="_blank" class="hidden inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>مراسلة عبر واتساب</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Accessible Confirmation Modal (Replaces native confirm()) -->
            <div id="confirmActionModal" class="fixed inset-0 z-[70] bg-[#103040]/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
                <div class="bg-white rounded-2xl border border-[#e2e8f0] max-w-sm w-full p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#ffedea] text-[#b91c1c] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 id="confirmModalTitle" class="text-sm font-bold text-[#103040]">تأكيد الإجراء</h3>
                            <p id="confirmModalMessage" class="text-xs text-[#475b66] leading-relaxed">هل أنت متأكد من المتابعة؟</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-[#475b66] bg-[#f5f7fa] hover:bg-[#e6ecf2] transition">إلغاء</button>
                        <button type="button" id="confirmModalSubmitBtn" class="px-4 py-2 rounded-lg text-xs font-semibold bg-[#b91c1c] text-white hover:bg-[#991b1b] transition">تأكيد الحذف</button>
                    </div>
                </div>
            </div>

            <!-- Sheet Footer Info -->
            <div class="pt-8 mt-10 border-t border-[#edf2f7] flex flex-col sm:flex-row sm:items-center justify-between text-xs text-[#475b66] gap-2">
                <div>
                    منصة فكرتي WaaS &copy; {{ date('Y') }} &middot; جميع الحقوق محفوظة
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <a href="{{ route('welcome') }}" class="hover:text-[#103040] font-medium">الرئيسية</a>
                    <span>&middot;</span>
                    <a href="{{ route('welcome') }}#themes" class="hover:text-[#103040] font-medium">الثيمات</a>
                    <span>&middot;</span>
                    <a href="{{ route('welcome') }}#pricing" class="hover:text-[#103040] font-medium">الأسعار</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Client-side Interactive JavaScript -->
    <script>
        // Tab titles map
        const tabTitles = {
            'overview': 'نظرة عامة على المتجر',
            'products': 'المنتجات والكتالوج المصغر',
            'branding': 'الهوية والمظهر والخطوط',
            'header-footer': 'الهيدر والفوتر والروابط',
            'sections': 'محرك ترتيب الأقسام',
            'leads': 'سجل الطلبات والعملاء',
            'gallery': 'معرض الصور والأعمال',
            'pages': 'الصفحات التعريفية والسياسات',
            'content': 'الخدمات وآراء العملاء',
            'settings': 'الإعدادات والبيكسل والدومين',
            'account': 'بيانات الحساب وكلمة المرور'
        };

        const breadcrumbs = {
            'overview': 'نظرة عامة',
            'products': 'المنتجات والكتالوج',
            'branding': 'الهوية والمظهر',
            'header-footer': 'الهيدر والفوتر',
            'sections': 'ترتيب الأقسام',
            'leads': 'الطلبات والعملاء',
            'gallery': 'معرض الصور',
            'pages': 'الصفحات التعريفية',
            'content': 'الخدمات وآراء العملاء',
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
                : 'bg-[#103040] border-[#103040] text-white';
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

        // Track Unsaved Form Edits
        let hasUnsavedFormEdits = false;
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
            const hasLeadsQuery = urlParams.has('lead_status') || urlParams.has('lead_search') || urlParams.has('page');
            const hash = window.location.hash.replace('#', '');
            const saved = localStorage.getItem('fekrty_active_tab');
            const targetTab = serverTab || (hasLeadsQuery ? 'leads' : null) || hash || saved || 'overview';
            if (document.getElementById('tab-' + targetTab)) {
                switchTab(targetTab);
            }

            // Track edits inside POST forms
            document.querySelectorAll('main form[method="POST"]').forEach(form => {
                if (form.querySelector('input[name="_method"][value="DELETE"]')) return;
                form.addEventListener('input', () => { hasUnsavedFormEdits = true; });
                form.addEventListener('change', () => { hasUnsavedFormEdits = true; });
                form.addEventListener('submit', () => { hasUnsavedFormEdits = false; });
            });

            // Real Drag & Drop for Gallery
            const galleryForm = document.getElementById('galleryDropForm');
            const galleryInput = document.getElementById('galleryFilesInput');
            if (galleryForm && galleryInput) {
                ['dragenter', 'dragover'].forEach(evtName => {
                    galleryForm.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        galleryForm.classList.add('border-[#1f6fa8]', 'bg-[#e6ecf2]/60');
                    });
                });
                ['dragleave', 'drop'].forEach(evtName => {
                    galleryForm.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        galleryForm.classList.remove('border-[#1f6fa8]', 'bg-[#e6ecf2]/60');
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
            badge.className = 'text-[11px] font-semibold px-2 py-0.5 rounded-md border ' + (lead.status_badge_class || 'bg-[#f0f4f8] text-[#103040] border-[#e2e8f0]');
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
        }

        function updateChartReadout(date, views, wa, leads) {
            const el = document.getElementById('chartHoverReadout');
            if (el) {
                el.innerHTML = `<strong class="text-[#103040] dir-ltr inline-block">${escapeHtml(date)}</strong> — <span class="text-[#103040] font-semibold">${views} زيارة</span> &middot; <span class="text-[#1f6fa8] font-semibold">${wa} واتساب</span> &middot; <span class="text-[#c25700] font-semibold">${leads} طلب نموذج</span>`;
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

        // Leads Tab: Live Client Highlight Filter (current page) paired with Server Search
        let currentLeadStatusFilter = @json($leadStatusFilter ?? request('lead_status', 'all'));
        function filterLeads() {
            const q = (document.getElementById('leadSearchInput')?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('#leadsTableBody .lead-row');
            let visible = 0;
            rows.forEach(row => {
                const rSearch = row.getAttribute('data-search') || '';
                const show = (!q || rSearch.includes(q));
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
        }

        // Settings Sub-navigation Filter
        function filterSettingsSection(group, btn) {
            document.querySelectorAll('.settings-pill').forEach(p => {
                p.classList.remove('bg-[#103040]', 'text-white');
                p.classList.add('text-[#475b66]');
            });
            if (btn) {
                btn.classList.add('bg-[#103040]', 'text-white');
                btn.classList.remove('text-[#475b66]');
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
                            thumb.className = 'w-12 h-12 rounded-lg object-cover border border-[#cbd5e1] bg-white';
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
                        body { font-family: system-ui, -apple-system, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; background: #fff; color: #103040; text-align: center; }
                        .card { border: 2px solid #103040; border-radius: 16px; padding: 36px 28px; width: 340px; box-sizing: border-box; }
                        h1 { font-size: 22px; margin: 0 0 8px; font-weight: 800; }
                        p { font-size: 13px; color: #475b66; margin: 0 0 24px; }
                        img { width: 220px; height: 220px; margin: 0 auto; display: block; border-radius: 8px; }
                        .footer { margin-top: 20px; font-size: 12px; font-weight: 600; color: #103040; word-break: break-all; }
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

        // Realtime update of WhatsApp Social Preview Card
        function updateSocialPreview() {
            const titleInput = document.getElementById('ogTitleInput');
            const descInput = document.getElementById('ogDescInput');
            const liveTitle = document.getElementById('livePreviewTitle');
            const liveDesc = document.getElementById('livePreviewDesc');

            if (titleInput && liveTitle) {
                liveTitle.textContent = titleInput.value.trim() || titleInput.placeholder;
            }
            if (descInput && liveDesc) {
                liveDesc.textContent = descInput.value.trim() || descInput.placeholder;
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
                    if (type === 'privacy_policy') {
                        document.getElementById('pageTitleInput').value = 'سياسة الخصوصية وسرية المعلومات';
                        document.getElementById('pageSlugInput').value = 'privacy-policy';
                    } else if (type === 'terms_conditions') {
                        document.getElementById('pageTitleInput').value = 'الشروط والأحكام العامة';
                        document.getElementById('pageSlugInput').value = 'terms';
                    }
                    showToast('تم توليد مسودة الصفحة بنجاح');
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
            document.getElementById('editPagePublished').checked = !!page.is_published;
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
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e2e8f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="services_titles[]" placeholder="اسم الخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-5"><input type="text" name="services_descs[]" placeholder="وصف مختصر للخدمة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-2"><input type="text" name="services_prices[]" placeholder="السعر" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addTestimonialRow() {
            const container = document.getElementById('testimonialsRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e2e8f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-3"><input type="text" name="testimonials_names[]" placeholder="اسم العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-3"><input type="text" name="testimonials_roles[]" placeholder="الصفة / المدينة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-5"><input type="text" name="testimonials_quotes[]" placeholder="نص التقييم" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addStatRow() {
            const container = document.getElementById('statsRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e2e8f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="stats_values[]" placeholder="الرقم (مثال: +150)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-7"><input type="text" name="stats_labels[]" placeholder="الوصف (مثال: مشروع منجز)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addProcessRow() {
            const container = document.getElementById('processRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e2e8f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-4"><input type="text" name="process_titles[]" placeholder="عنوان الخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-7"><input type="text" name="process_descs[]" placeholder="شرح مختصر للخطوة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addFaqRow() {
            const container = document.getElementById('faqRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e2e8f0] rounded-xl items-start';
            row.innerHTML = `
                <div class="sm:col-span-5"><input type="text" name="faq_questions[]" placeholder="السؤال" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-6"><input type="text" name="faq_answers[]" placeholder="الإجابة الواضحة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1]"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addDashLinkRow(containerId, labelName, urlName) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <div class="sm:col-span-5"><input type="text" name="${labelName}" placeholder="اسم الرابط" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white"></div>
                <div class="sm:col-span-6"><input type="text" name="${urlName}" placeholder="#about أو https://..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cbd5e1] bg-white dir-ltr text-left"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }

        function addPartnerRow() {
            const container = document.getElementById('partnersRowsContainer');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e8eaec] rounded-xl items-center';
            row.innerHTML = `
                <div class="sm:col-span-3"><input type="text" name="partners_names[]" placeholder="اسم الشريك أو العميل" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1]"></div>
                <div class="sm:col-span-3"><input type="text" name="partners_logos[]" placeholder="رابط الشعار (أو ارفع ملفاً)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left"></div>
                <div class="sm:col-span-3"><input type="file" name="partners_logo_files[]" accept="image/*" class="w-full text-[11px] text-slate-500"></div>
                <div class="sm:col-span-2"><input type="text" name="partners_urls[]" placeholder="رابط الموقع (اختياري)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cdced1] dir-ltr text-left"></div>
                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#475b66] hover:text-[#b91c1c]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
            `;
            container.appendChild(row);
        }
    </script>
</body>
</html>
