<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة إدارة المواقع') - رفاق WaaS</title>
    <!-- Google Fonts: Alexandria + IBM Plex Sans Arabic + IBM Plex Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        ::selection {
            background-color: var(--text);
            color: #ffffff;
        }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--ground); }
        ::-webkit-scrollbar-thumb { background: var(--control); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--faint); }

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
<body class="bg-[#F6F9FF] text-[#01003A] min-h-screen flex flex-col md:flex-row antialiased">

    <!-- Non-blocking Toast Container -->
    <div id="adminToastContainer" class="fixed top-4 left-4 z-[60] flex flex-col gap-2 max-w-sm pointer-events-none"></div>

    <!-- Mobile Top Header (<md, 52px) -->
    <header class="md:hidden bg-white border-b border-[#e3e9f0] px-4 h-[52px] flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleAdminDrawer()" aria-label="فتح قائمة الإدارة" class="w-9 h-9 rounded-lg bg-[#f7f9fc] border border-[#cfd9e3] flex items-center justify-center text-[#0f2537] hover:bg-[#eef6fc] transition">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <a href="{{ route('sites.index') }}" class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#39176E] to-[#01003A] flex items-center justify-center shadow-xs">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </span>
                <span class="font-extrabold text-sm text-[#01003A] tracking-tight">REFAK</span>
            </a>
        </div>
        <a href="{{ route('sites.create') }}" class="inline-flex items-center gap-1.5 bg-[#FD6903] hover:bg-[#E55D00] text-white px-3 py-1.5 rounded-xl text-[13px] font-bold transition">
            <i class="fa-solid fa-plus text-[11px]"></i>
            <span>موقع جديد</span>
        </a>
    </header>

    <!-- Mobile Drawer Overlay -->
    <div id="mobileDrawerOverlay" onclick="toggleAdminDrawer()" class="fixed inset-0 bg-[#0f2537]/40 z-40 hidden md:hidden"></div>

    <!-- Admin Sidebar (Open Plane: crisp white surface with 1px hairline separation) -->
    <aside id="adminSidebar" class="fixed inset-y-0 right-0 w-[248px] bg-white border-l border-[#e3e9f0] z-50 flex flex-col justify-between transition-transform duration-200 md:sticky md:top-0 md:h-screen md:translate-x-0 translate-x-full shrink-0 overflow-y-auto">
        <div>
            <!-- Product Mark & Scope Header -->
            <div class="px-4 pt-5 pb-4 space-y-4">
                <div class="flex items-center justify-between">
                    <a href="{{ route('sites.index') }}" class="flex items-center gap-2.5 group">
                        <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#39176E] to-[#01003A] flex items-center justify-center shadow-xs transition-transform group-hover:scale-105">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </span>
                        <div>
                            <span class="text-sm font-extrabold text-[#01003A] block leading-tight group-hover:text-[#39176E] transition">REFAK WaaS</span>
                            <span class="text-[11px] text-[#51627A] block">إدارة المنصة والمواقع</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleAdminDrawer()" aria-label="إغلاق القائمة" class="md:hidden text-[#4a6070] hover:text-[#0f2537] p-1">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <!-- Workspace Scope Card (Refak Lavender) -->
                <div class="bg-[#EFE4FF]/60 border border-[#DFC9FF] rounded-xl px-3 py-2 flex items-center justify-between">
                    <span class="text-xs font-bold text-[#39176E]">نطاق الإدارة</span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-white text-[#39176E] border border-[#E2CEFF]">الإدارة العليا</span>
                </div>
            </div>

            <!-- Sidebar Navigation Menu (Accent Ladder: tint fill + full blue active icon, no left bar) -->
            <nav class="px-3 pb-4 space-y-6" aria-label="قائمة الإدارة">
                <div>
                    <span class="px-3 text-[12px] font-medium text-[#526575] block mb-1.5">المواقع والمنصة</span>
                    <ul class="space-y-0.5 text-[14px]">
                        <li>
                            @php $isSitesList = request()->routeIs('sites.index') || request()->routeIs('admin.sites.show') || request()->routeIs('sites.edit'); @endphp
                            <a href="{{ route('sites.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ $isSitesList ? 'bg-[#EFE4FF] text-[#39176E] font-bold' : 'text-[#51627A] hover:bg-[#F6F9FF] hover:text-[#01003A]' }}">
                                <i class="fa-solid fa-cubes w-4 text-center text-[14px] {{ $isSitesList ? 'text-[#39176E]' : 'text-[#51627A]' }}"></i>
                                <span>المواقع المنشأة</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sites.create') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('sites.create') ? 'bg-[#EFE4FF] text-[#39176E] font-bold' : 'text-[#51627A] hover:bg-[#F6F9FF] hover:text-[#01003A]' }}">
                                <i class="fa-solid fa-plus w-4 text-center text-[14px] {{ request()->routeIs('sites.create') ? 'text-[#39176E]' : 'text-[#51627A]' }}"></i>
                                <span>إطلاق موقع جديد</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sites.index') }}#themes-catalog" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[#4a6070] hover:bg-[#f7f9fc] hover:text-[#0f2537] transition">
                                <i class="fa-solid fa-palette w-4 text-center text-[14px] text-[#526575]"></i>
                                <span>كتالوج الثيمات</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="px-3 text-[12px] font-medium text-[#526575] block mb-1.5">بوابات المنصة</span>
                    <ul class="space-y-0.5 text-[14px]">
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-[#EFE4FF] text-[#39176E] font-bold' : 'text-[#51627A] hover:bg-[#F6F9FF] hover:text-[#01003A]' }}">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-users-gear w-4 text-center text-[14px] {{ request()->routeIs('admin.users.*') ? 'text-[#39176E]' : 'text-[#51627A]' }}"></i>
                                    <span>التجار والمستخدمون</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('welcome') }}" target="_blank" class="flex items-center justify-between px-3 py-2 rounded-lg text-[#4a6070] hover:bg-[#f7f9fc] hover:text-[#0f2537] transition">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-globe w-4 text-center text-[14px] text-[#526575]"></i>
                                    <span>واجهة المنصة</span>
                                </span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-[#526575]"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Sidebar User Footer -->
        <div class="p-3 border-t border-[#eff3f8]">
            @auth
                <div class="flex items-center justify-between p-2 rounded-lg hover:bg-[#f7f9fc] transition">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#eef6fc] border border-[#dceefb] text-[#0f3d5e] font-bold text-xs flex items-center justify-center shrink-0">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <span class="font-semibold text-xs text-[#0f2537] block truncate">{{ auth()->user()->name }}</span>
                            <span class="text-[11px] text-[#526575] block truncate">{{ auth()->user()->email }}</span>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 text-[#4a6070] hover:text-[#c4242a] rounded-lg hover:bg-[#ffedea] transition" title="تسجيل الخروج" aria-label="تسجيل الخروج">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-xs font-semibold py-2 rounded-lg transition">
                    <i class="fa-solid fa-user"></i>
                    <span>تسجيل الدخول</span>
                </a>
            @endauth
        </div>
    </aside>

    <!-- Main Open-Plane Canvas Area -->
    <div class="flex-1 min-w-0 overflow-y-auto">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-7 lg:px-8 py-6 sm:py-8 min-h-screen flex flex-col justify-between">
            <div>
                <!-- Canvas Title Row -->
                <header class="pb-5 mb-6 border-b border-[#e3e9f0] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <nav class="flex items-center gap-1.5 text-xs text-[#526575] mb-1.5" aria-label="مسار الصفحة">
                            <span>لوحة الإدارة</span>
                            <i class="fa-solid fa-chevron-left text-[9px] text-[#526575]"></i>
                            @hasSection('breadcrumbs')
                                @yield('breadcrumbs')
                            @else
                                <span class="text-[#0f2537] font-semibold">@yield('page_title', 'المواقع المنشأة')</span>
                            @endif
                        </nav>
                        <h1 class="text-[24px] font-bold text-[#0f2537] tracking-[-0.015em] leading-tight">@yield('page_title', 'المواقع المنشأة')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-[13px] text-[#4a6070] mt-1">@yield('page_subtitle')</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @hasSection('header_actions')
                            @yield('header_actions')
                        @else
                            <a href="{{ route('sites.create') }}" class="inline-flex items-center gap-1.5 bg-[#FD6903] hover:bg-[#E55D00] text-white px-4 h-9 rounded-xl text-xs font-bold shadow-xs transition">
                                <i class="fa-solid fa-plus text-[11px]"></i>
                                <span>إطلاق موقع جديد</span>
                            </a>
                        @endif
                    </div>
                </header>

                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="mb-6 bg-[#dcfae5] border border-[#a7f3d0] text-[#04250e] px-4 py-3 rounded-xl flex items-center justify-between text-xs font-semibold">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#157f4b]"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#04250e] hover:opacity-75" aria-label="إغلاق">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="mb-6 bg-[#ffedea] border border-[#f5c2ba] text-[#831c1e] px-4 py-3 rounded-xl text-xs">
                        <div class="flex items-center gap-2 mb-1.5 font-bold">
                            <i class="fa-solid fa-circle-exclamation text-[#c4242a]"></i>
                            <span>يرجى مراجعة وتصحيح التنبيهات التالية:</span>
                        </div>
                        <ul class="list-disc list-inside pr-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Workspace Page Content -->
                <main>
                    @yield('content')
                </main>
            </div>

            <!-- Accessible Confirm Modal for Admin Actions -->
            <div id="adminConfirmModal" class="fixed inset-0 z-[70] bg-[#0f2537]/45 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="bg-white rounded-xl border border-[#e3e9f0] shadow-lg max-w-sm w-full p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#ffedea] text-[#c4242a] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 id="adminConfirmTitle" class="text-sm font-bold text-[#0f2537]">تأكيد الإجراء</h3>
                            <p id="adminConfirmMessage" class="text-xs text-[#4a6070] leading-relaxed">هل أنت متأكد من المتابعة؟</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeAdminConfirmModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-[#4a6070] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eff4f9] transition">إلغاء</button>
                        <button type="button" id="adminConfirmSubmitBtn" class="px-4 py-2 rounded-lg text-xs font-semibold bg-[#c4242a] text-white hover:bg-[#991b1b] transition">تأكيد الحذف</button>
                    </div>
                </div>
            </div>

            <!-- Minimal Footer -->
            <footer class="pt-8 mt-10 border-t border-[#e3e9f0] flex flex-col sm:flex-row sm:items-center justify-between text-xs text-[#526575] gap-2">
                <p>منصة رفاق WaaS &copy; {{ date('Y') }} &middot; نظام إطلاق المواقع السريعة والمتوافقة مع كافة القطاعات</p>
                <a href="{{ route('welcome') }}" target="_blank" class="hover:text-[#0f2537] font-medium transition">واجهة المنصة الرئيسية</a>
            </footer>
        </div>
    </div>

    <script>
        function toggleAdminDrawer() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('mobileDrawerOverlay');
            if (!sidebar || !overlay) return;
            if (sidebar.classList.contains('translate-x-full')) {
                sidebar.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        function showAdminToast(message, type = 'success') {
            const container = document.getElementById('adminToastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            const styles = type === 'error'
                ? 'bg-[#ffedea] border-[#f5c2ba] text-[#831c1e]'
                : 'bg-[#0f2537] border-[#0f2537] text-white';
            const icon = type === 'error'
                ? 'fa-circle-exclamation text-[#c4242a]'
                : 'fa-circle-check text-[#34d399]';
            toast.className = `toast-enter pointer-events-auto flex items-center gap-2.5 px-4 py-2.5 rounded-xl border text-xs font-semibold shadow-sm ${styles}`;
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
            }, 2800);
        }

        let adminPendingForm = null;
        function confirmAdminAction(form, title, message) {
            adminPendingForm = form;
            document.getElementById('adminConfirmTitle').textContent = title || 'تأكيد الحذف';
            document.getElementById('adminConfirmMessage').textContent = message || 'هل أنت متأكد؟';
            const modal = document.getElementById('adminConfirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeAdminConfirmModal() {
            adminPendingForm = null;
            const modal = document.getElementById('adminConfirmModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.getElementById('adminConfirmSubmitBtn')?.addEventListener('click', function() {
            if (adminPendingForm) {
                const f = adminPendingForm;
                closeAdminConfirmModal();
                f.submit();
            }
        });
        document.getElementById('adminConfirmModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeAdminConfirmModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeAdminConfirmModal();
        });
    </script>
    @yield('scripts')
</body>
</html>
