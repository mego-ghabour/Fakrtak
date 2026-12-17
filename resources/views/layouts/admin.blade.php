<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة إدارة المواقع') - فكرتي WaaS</title>
    <!-- Google Fonts: IBM Plex Sans Arabic + Cairo fallback -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['IBM Plex Sans Arabic', 'Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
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
        }
        body {
            font-family: 'IBM Plex Sans Arabic', 'Cairo', sans-serif;
            background-color: var(--ground);
            color: var(--text);
            font-size: 14px;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        ::selection {
            background-color: #103040;
            color: #ffffff;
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
<body class="bg-[#f5f7fa] text-[#103040] min-h-screen flex flex-col md:flex-row antialiased">

    <!-- Non-blocking Toast Container -->
    <div id="adminToastContainer" class="fixed top-4 left-4 z-[60] flex flex-col gap-2 max-w-sm pointer-events-none"></div>

    <!-- Mobile Top Header (<md) -->
    <header class="md:hidden bg-[#f5f7fa] border-b border-[#e2e8f0] px-4 h-14 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleAdminDrawer()" aria-label="فتح قائمة الإدارة" class="w-9 h-9 rounded-lg bg-white border border-[#cbd5e1] flex items-center justify-center text-[#103040] hover:bg-[#e6ecf2] transition">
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
        <a href="{{ route('sites.create') }}" class="inline-flex items-center gap-1.5 bg-[#103040] hover:bg-[#1f6fa8] text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
            <i class="fa-solid fa-plus"></i>
            <span>موقع جديد</span>
        </a>
    </header>

    <!-- Mobile Drawer Overlay -->
    <div id="mobileDrawerOverlay" onclick="toggleAdminDrawer()" class="fixed inset-0 bg-[#103040]/40 z-40 hidden md:hidden"></div>

    <!-- Admin Lateral Sidebar (RTL: right side, framed-sheet ground) -->
    <aside id="adminSidebar" class="fixed inset-y-0 right-0 w-64 bg-[#f5f7fa] border-l border-[#e2e8f0] md:border-l-0 z-50 flex flex-col justify-between transition-transform duration-200 md:sticky md:top-0 md:h-screen md:translate-x-0 translate-x-full shrink-0 overflow-y-auto">
        <div>
            <!-- Top Brand Header -->
            <div class="p-4 border-b border-[#e2e8f0] space-y-3">
                <div class="flex items-center justify-between">
                    <a href="{{ route('sites.index') }}" class="flex items-center gap-2.5">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                            <rect x="2" y="2" width="24" height="24" rx="6" fill="#103040"/>
                            <rect x="6.5" y="7" width="10" height="3.2" rx="1.2" fill="#ffffff"/>
                            <rect x="6.5" y="12.4" width="15" height="3.2" rx="1.2" fill="#1f6fa8"/>
                            <rect x="6.5" y="17.8" width="7" height="3.2" rx="1.2" fill="#ffffff"/>
                        </svg>
                        <div>
                            <span class="text-sm font-extrabold text-[#103040] block leading-tight">فكرتي WaaS</span>
                            <span class="text-xs text-[#475b66] block">إدارة المنصة والمواقع</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleAdminDrawer()" aria-label="إغلاق القائمة" class="md:hidden text-[#475b66] hover:text-[#103040] p-1">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <div class="bg-white border border-[#e2e8f0] rounded-xl px-3 py-2 flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#475b66]">نطاق الإدارة</span>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-md bg-[#e6ecf2] text-[#103040]">الإدارة العليا</span>
                </div>
            </div>

            <!-- Sidebar Navigation Menu (Calm neutral active pill) -->
            <nav class="p-3 space-y-5" aria-label="قائمة الإدارة">
                <div>
                    <span class="px-3 text-xs font-bold text-[#475b66] block mb-1.5">المواقع والمنصة</span>
                    <ul class="space-y-0.5 text-[13px]">
                        <li>
                            <a href="{{ route('sites.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('sites.index') ? 'bg-[#e6ecf2] text-[#103040] font-bold border-r-[3px] border-[#1f6fa8]' : 'text-[#334155] hover:bg-[#e6ecf2]/60 hover:text-[#103040]' }}">
                                <i class="fa-solid fa-cubes w-4 text-center {{ request()->routeIs('sites.index') ? 'text-[#1f6fa8]' : 'text-[#475b66]' }}"></i>
                                <span>المواقع المنشأة</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sites.create') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('sites.create') ? 'bg-[#e6ecf2] text-[#103040] font-bold border-r-[3px] border-[#1f6fa8]' : 'text-[#334155] hover:bg-[#e6ecf2]/60 hover:text-[#103040]' }}">
                                <i class="fa-solid fa-plus w-4 text-center {{ request()->routeIs('sites.create') ? 'text-[#1f6fa8]' : 'text-[#475b66]' }}"></i>
                                <span>إطلاق موقع جديد</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sites.index') }}#themes-catalog" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[#334155] hover:bg-[#e6ecf2]/60 hover:text-[#103040] transition">
                                <i class="fa-solid fa-palette w-4 text-center text-[#475b66]"></i>
                                <span>كتالوج الثيمات</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="px-3 text-xs font-bold text-[#475b66] block mb-1.5">بوابات المنصة</span>
                    <ul class="space-y-0.5 text-[13px]">
                        <li>
                            <a href="{{ route('tenant.dashboard') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:bg-[#e6ecf2]/60 hover:text-[#103040] transition">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-store w-4 text-center text-[#475b66]"></i>
                                    <span>بوابة التاجر</span>
                                </span>
                                <i class="fa-solid fa-arrow-left text-xs text-[#475b66]"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('welcome') }}" target="_blank" class="flex items-center justify-between px-3 py-2 rounded-lg text-[#334155] hover:bg-[#e6ecf2]/60 hover:text-[#103040] transition">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-globe w-4 text-center text-[#475b66]"></i>
                                    <span>واجهة المنصة</span>
                                </span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs text-[#475b66]"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Sidebar User Footer -->
        <div class="p-3 border-t border-[#e2e8f0] bg-[#f5f7fa]">
            @auth
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-[#e2e8f0]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-[#e6ecf2] text-[#103040] font-bold text-xs flex items-center justify-center shrink-0">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <span class="font-bold text-xs text-[#103040] block truncate">{{ auth()->user()->name }}</span>
                            <span class="text-xs text-[#475b66] block truncate">{{ auth()->user()->email }}</span>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 text-[#475b66] hover:text-[#b91c1c] rounded-lg hover:bg-[#ffedea] transition" title="تسجيل الخروج" aria-label="تسجيل الخروج">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#103040] text-white text-xs font-bold py-2 rounded-xl transition">
                    <i class="fa-solid fa-user"></i>
                    <span>تسجيل الدخول</span>
                </a>
            @endauth
        </div>
    </aside>

    <!-- Main Sheet Workspace Area -->
    <div class="flex-1 min-w-0 bg-[#f5f7fa] p-2 sm:p-3 overflow-y-auto">
        <div class="bg-white border border-[#e2e8f0] rounded-2xl min-h-[calc(100vh-1.5rem)] p-4 sm:p-6 lg:p-7 flex flex-col justify-between">
            <div>
                <!-- Sheet Header -->
                <header class="pb-5 border-b border-[#edf2f7] mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-xs text-[#475b66] mb-1">
                            <span>لوحة الإدارة</span>
                            <span>/</span>
                            <span class="text-[#103040] font-semibold">@yield('page_title', 'المواقع المنشأة')</span>
                        </div>
                        <h1 class="text-[22px] font-bold text-[#103040] tracking-tight">@yield('page_title', 'المواقع المنشأة')</h1>
                    </div>

                    <div class="hidden md:flex items-center gap-2">
                        <a href="{{ route('sites.create') }}" class="inline-flex items-center gap-1.5 bg-[#103040] hover:bg-[#1f6fa8] text-white px-4 py-2 rounded-lg text-xs font-bold transition">
                            <i class="fa-solid fa-plus"></i>
                            <span>إطلاق موقع جديد</span>
                        </a>
                    </div>
                </header>

                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="mb-6 bg-[#dcfae5] border border-[#a7f3d0] text-[#04250e] px-4 py-3 rounded-xl flex items-center justify-between text-xs font-semibold">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#047857]"></i>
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
                            <i class="fa-solid fa-circle-exclamation text-[#b91c1c]"></i>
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
            <div id="adminConfirmModal" class="fixed inset-0 z-[70] bg-[#103040]/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="bg-white rounded-2xl border border-[#e2e8f0] max-w-sm w-full p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#ffedea] text-[#b91c1c] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 id="adminConfirmTitle" class="text-sm font-bold text-[#103040]">تأكيد الإجراء</h3>
                            <p id="adminConfirmMessage" class="text-xs text-[#475b66] leading-relaxed">هل أنت متأكد من المتابعة؟</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeAdminConfirmModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-[#475b66] bg-[#f5f7fa] hover:bg-[#e6ecf2] transition">إلغاء</button>
                        <button type="button" id="adminConfirmSubmitBtn" class="px-4 py-2 rounded-lg text-xs font-semibold bg-[#b91c1c] text-white hover:bg-[#991b1b] transition">تأكيد الحذف</button>
                    </div>
                </div>
            </div>

            <!-- Minimal Footer -->
            <footer class="pt-8 mt-10 border-t border-[#edf2f7] flex flex-col sm:flex-row sm:items-center justify-between text-xs text-[#475b66] gap-2">
                <p>منصة فكرتي WaaS &copy; {{ date('Y') }} &middot; نظام إطلاق المواقع السريعة والمتوافقة مع كافة القطاعات</p>
                <a href="{{ route('welcome') }}" target="_blank" class="hover:text-[#103040] font-medium">واجهة المنصة الرئيسية</a>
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
