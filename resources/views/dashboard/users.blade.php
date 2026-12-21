@extends('layouts.admin')

@section('title', 'إدارة التجار والمستخدمين')
@section('page_title', 'إدارة التجار والمستخدمين')
@section('page_subtitle', 'دليل حسابات التجار ومدراء المنصة المرتبطة بالمتاجر')

@section('breadcrumbs')
    <a href="{{ route('sites.index') }}" class="hover:text-[#0f2537] transition">المواقع المنشأة</a>
    <i class="fa-solid fa-chevron-left text-[9px] text-[#526575]"></i>
    <span class="text-[#0f2537] font-semibold">التجار والمستخدمون</span>
@endsection

@section('header_actions')
    <button type="button" onclick="document.getElementById('newUserPanel').classList.toggle('hidden')" class="inline-flex items-center gap-1.5 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs px-4 h-9 rounded-xl shadow-xs transition">
        <i class="fa-solid fa-user-plus text-[11px]"></i>
        <span>إضافة مستخدم جديد</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Unified KPI Strip -->
    <section class="bg-white border border-[#E4EEF0] rounded-2xl overflow-hidden shadow-[0_12px_32px_-22px_rgba(1,0,58,0.16)]" aria-label="إحصائيات الحسابات">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#EFF3F8]">
            <div class="p-5 space-y-1.5">
                <span class="text-xs font-medium text-[#51627A] block">إجمالي الحسابات</span>
                <div class="text-[28px] font-extrabold text-[#01003A] tabular-nums leading-none">{{ number_format($totalUsers) }}</div>
                <span class="text-xs text-[#64748B] block">حساب مسجل بالمنصة</span>
            </div>
            <div class="p-5 space-y-1.5">
                <span class="text-xs font-medium text-[#51627A] block">حسابات التجار</span>
                <div class="text-[28px] font-extrabold text-[#39176E] tabular-nums leading-none">{{ number_format($merchantsCount) }}</div>
                <span class="text-xs text-[#64748B] block">صاحب متجر</span>
            </div>
            <div class="p-5 space-y-1.5">
                <span class="text-xs font-medium text-[#51627A] block">الحسابات النشطة</span>
                <div class="text-[28px] font-extrabold text-emerald-700 tabular-nums leading-none">{{ number_format($activeUsers) }}</div>
                <span class="text-xs text-[#64748B] block">تعمل بصلاحية كاملة</span>
            </div>
            <div class="p-5 space-y-1.5">
                <span class="text-xs font-medium text-[#51627A] block">الحسابات المعطلة</span>
                <div class="text-[28px] font-extrabold {{ $disabledUsers > 0 ? 'text-rose-600' : 'text-[#01003A]' }} tabular-nums leading-none">{{ number_format($disabledUsers) }}</div>
                <span class="text-xs text-[#64748B] block">{{ $disabledUsers === 0 ? 'لا توجد حسابات موقوفة' : 'مقيدة عن الدخول' }}</span>
            </div>
        </div>
    </section>

    <!-- Quick Add User Form -->
    <div id="newUserPanel" class="{{ $errors->any() ? '' : 'hidden' }} bg-white border border-[#e3e9f0] rounded-xl p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#eff3f8]">
            <div>
                <h3 class="text-sm font-bold text-[#0f2537]">إنشاء حساب تاجر أو مدير جديد</h3>
                <p class="text-xs text-[#4a6070]">يمكن ربط أي متجر بهذا الحساب فور إنشائه</p>
            </div>
            <button type="button" onclick="document.getElementById('newUserPanel').classList.add('hidden')" class="text-xs font-medium text-[#4a6070] hover:text-[#0f2537] px-2.5 py-1 rounded-md hover:bg-[#f7f9fc]">إغلاق</button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">الاسم الكامل *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full h-9 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">البريد الإلكتروني *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full h-9 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537] font-mono dir-ltr text-right">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">رقم الجوال</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="9665..." class="w-full h-9 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537] font-mono dir-ltr text-right">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">كلمة المرور *</label>
                <input type="password" name="password" required minlength="6" class="w-full h-9 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">الدور</label>
                    <select name="role" class="w-full h-9 text-xs bg-white border border-[#cfd9e3] rounded-lg px-2.5 text-[#0f2537]">
                        <option value="tenant_owner">تاجر</option>
                        <option value="admin">مدير منصة</option>
                    </select>
                </div>
                <button type="submit" class="h-9 bg-[#39176E] hover:bg-[#01003A] text-white text-xs font-bold px-4 rounded-xl transition shrink-0">
                    إنشاء
                </button>
            </div>
        </form>
    </div>

    <!-- Search & Filters -->
    <form action="{{ route('admin.users.index') }}" method="GET" class="bg-white border border-[#e3e9f0] rounded-xl p-3 flex flex-col lg:flex-row lg:items-center gap-2.5">
        <div class="relative flex-1 min-w-[220px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث بالاسم أو البريد أو الجوال..." class="w-full h-9 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg pr-9 pl-3 text-[#0f2537]">
            <i class="fa-solid fa-magnifying-glass text-[#526575] text-xs absolute right-3 top-2.5"></i>
        </div>
        <select name="role" class="h-9 text-xs bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
            <option value="all" {{ request('role', 'all') === 'all' ? 'selected' : '' }}>كل الأدوار</option>
            <option value="tenant_owner" {{ request('role') === 'tenant_owner' ? 'selected' : '' }}>التجار فقط</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>المدراء فقط</option>
        </select>
        <select name="status" class="h-9 text-xs bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
            <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>كل الحالات</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
            <option value="disabled" {{ request('status') === 'disabled' ? 'selected' : '' }}>معطل</option>
        </select>
        <button type="submit" class="h-9 bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-xs font-semibold px-4 rounded-lg transition">تصفية</button>
        @if(request()->filled('search') || (request('role', 'all') !== 'all') || (request('status', 'all') !== 'all'))
            <a href="{{ route('admin.users.index') }}" class="h-9 inline-flex items-center text-xs font-semibold text-[#4a6070] hover:text-[#0f2537] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">إلغاء</a>
        @endif
    </form>

    <!-- Users Table (Desktop Table + Mobile Two-Line List) -->
    <div class="bg-white border border-[#e3e9f0] rounded-xl overflow-hidden">
        <!-- Mobile Two-Line User Rows (<sm) -->
        <div class="sm:hidden divide-y divide-[#eff3f8]">
            @forelse($users as $user)
                <div class="p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-[#eef6fc] border border-[#dceefb] text-[#0f3d5e] font-bold text-xs flex items-center justify-center shrink-0">
                                {{ mb_substr($user->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-[13px] font-semibold text-[#0f2537] truncate">{{ $user->name }}</div>
                                <div class="text-xs font-mono text-[#526575] truncate dir-ltr text-right">{{ $user->email }}</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border shrink-0 {{ $user->is_active ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]' }}">
                            {{ $user->is_active ? 'نشط' : 'معطل' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="text-[#4a6070]">{{ $user->sites->count() }} متجر &middot; {{ in_array($user->role, ['super_admin', 'admin']) ? 'مدير' : 'تاجر' }}</span>
                        @if(auth()->id() !== $user->id)
                            <div class="inline-flex items-center gap-1.5">
                                @if($user->is_active)
                                    <form action="{{ route('admin.users.impersonate', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 h-7 rounded-md bg-[#0f2537] text-white font-semibold">دخول كالتاجر</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 h-7 rounded-md border font-semibold {{ $user->is_active ? 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]' : 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' }}">{{ $user->is_active ? 'تعطيل' : 'تفعيل' }}</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-[13px] text-[#526575]">لا يوجد مستخدمون مطابقون للبحث.</div>
            @endforelse
        </div>

        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="border-b border-[#e3e9f0] text-xs font-medium text-[#4a6070]">
                        <th class="py-3 px-4 font-medium">المستخدم</th>
                        <th class="py-3 px-4 font-medium">بيانات التواصل</th>
                        <th class="py-3 px-4 font-medium">المتاجر المرتبطة</th>
                        <th class="py-3 px-4 font-medium">الدور</th>
                        <th class="py-3 px-4 font-medium">الحالة</th>
                        <th class="py-3 px-4 font-medium text-left">إجراءات الإدارة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eff3f8] text-[13px]">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#f7f9fc] transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-[#eef6fc] border border-[#dceefb] text-[#0f3d5e] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-[#0f2537] text-xs">{{ $user->name }}</div>
                                        <div class="text-[11px] text-[#526575] tabular-nums">منذ {{ $user->created_at?->format('Y/m/d') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-[#0f2537] dir-ltr text-right font-mono text-xs">{{ $user->email }}</div>
                                @if($user->phone)
                                    <div class="text-[11px] text-[#526575] dir-ltr text-right font-mono tabular-nums">{{ $user->phone }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($user->sites->count() > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($user->sites as $uSite)
                                            <a href="{{ route('admin.sites.show', $uSite->id) }}" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-[#f7f9fc] border border-[#e3e9f0] hover:border-[#1f6fa8] text-[#0f2537] font-medium text-[11px] transition">
                                                <i class="fa-solid fa-store text-[10px] text-[#1f6fa8]"></i>
                                                <span>{{ $uSite->business_name }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-[#526575]">لا يوجد متجر</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if(in_array($user->role, ['super_admin', 'admin']))
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#eef6fc] text-[#0f3d5e] border border-[#dceefb]">
                                        {{ $user->role === 'super_admin' ? 'مدير عام' : 'مدير منصة' }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-[#eff4f9] text-[#4a6070]">تاجر</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $user->is_active ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]' }}">
                                    {{ $user->is_active ? 'نشط' : 'معطل' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-left whitespace-nowrap">
                                @if(auth()->id() === $user->id)
                                    <span class="text-[11px] text-[#526575] font-medium">حسابك الحالي</span>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($user->is_active)
                                            <form action="{{ route('admin.users.impersonate', $user->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 h-7 rounded-md bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-xs font-semibold transition">
                                                    <i class="fa-solid fa-user-secret text-[10px]"></i>
                                                    <span>دخول كالتاجر</span>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 h-7 rounded-md text-xs font-semibold border transition {{ $user->is_active ? 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba] hover:bg-[#fbd5cf]' : 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' }}">
                                                {{ $user->is_active ? 'تعطيل' : 'تفعيل' }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-[#526575]">لا يوجد مستخدمون مطابقون للبحث.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-4 border-t border-[#e3e9f0]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
