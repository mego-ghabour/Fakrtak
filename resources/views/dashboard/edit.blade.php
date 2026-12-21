@extends('layouts.admin')

@section('title', 'تعديل الموقع: ' . $site->business_name)
@section('page_title', 'تعديل بيانات الموقع: ' . $site->business_name)

@section('breadcrumbs')
    <a href="{{ route('sites.index') }}" class="hover:text-[#0f2537] transition">المواقع المنشأة</a>
    <i class="fa-solid fa-chevron-left text-[9px] text-[#526575]"></i>
    <a href="{{ route('admin.sites.show', $site->id) }}" class="hover:text-[#0f2537] transition truncate max-w-[160px]">{{ $site->business_name }}</a>
    <i class="fa-solid fa-chevron-left text-[9px] text-[#526575]"></i>
    <span class="text-[#0f2537] font-semibold">تعديل</span>
@endsection

@section('header_actions')
    <a href="{{ route('admin.sites.show', $site->id) }}" class="inline-flex items-center gap-1.5 bg-[#EFE4FF]/65 hover:bg-[#EFE4FF] border border-[#E2CEFF] text-[#39176E] text-xs font-bold px-3.5 h-9 rounded-xl transition">
        <i class="fa-solid fa-sliders text-[11px]"></i>
        <span>غرفة تحكم المتجر</span>
    </a>
    <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-[#39176E] hover:bg-[#01003A] text-white text-xs font-bold px-3.5 h-9 rounded-xl transition">
        <span>معاينة حية</span>
        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
    </a>
@endsection

@section('content')
@php
    $currentThemeKey = old('theme', $site->theme);
    $social = $site->social_links ?? [];
@endphp

@if ($errors->any())
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl text-xs space-y-1" role="alert">
        <strong class="block font-bold">يرجى مراجعة الأخطاء التالية:</strong>
        <ul class="list-disc pr-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sites.update', $site->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')
    <input type="hidden" name="theme" id="selectedThemeInput" value="{{ $currentThemeKey }}">
    <input type="hidden" name="has_social_links" value="1">

    <!-- Section 1: Owner, Domain, Status & Theme -->
    <section class="bg-white border border-[#e3e9f0] rounded-xl p-5 sm:p-6 space-y-5">
        <div class="pb-3 border-b border-[#eff3f8]">
            <h2 class="text-sm font-bold text-[#0f2537]">الهوية، الملكية، والنطاقات</h2>
            <p class="text-xs text-[#4a6070]">ربط التاجر، النطاق الفرعي والدومين الخاص، وحالة الاشتراك</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label for="business_name" class="block text-xs font-bold text-[#103040] mb-1.5">اسم النشاط التجاري *</label>
                <input type="text" id="business_name" name="business_name" value="{{ old('business_name', $site->business_name) }}" required class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>

            <div>
                <label for="user_id" class="block text-xs font-bold text-[#103040] mb-1.5">المالك (حساب التاجر)</label>
                <select id="user_id" name="user_id" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2.5 text-[#103040]">
                    <option value="">بدون مالك محدد (تحت إدارة المنصة)</option>
                    @foreach($users ?? [] as $u)
                        <option value="{{ $u->id }}" {{ (string) old('user_id', $site->user_id) === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="business_type" class="block text-xs font-bold text-[#103040] mb-1.5">القطاع / النشاط</label>
                <select id="business_type" name="business_type" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2.5 text-[#103040]">
                    @foreach($activities as $aKey => $aVal)
                        <option value="{{ $aKey }}" {{ old('business_type', $site->business_type) === $aKey ? 'selected' : '' }}>
                            {{ $aVal['name'] ?? $aKey }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="slug" class="block text-xs font-bold text-[#103040] mb-1.5">المعرّف المختصر (Slug) *</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $site->slug) }}" required class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>

            <div>
                <label for="subdomain" class="block text-xs font-bold text-[#103040] mb-1.5">النطاق الفرعي (Subdomain)</label>
                <input type="text" id="subdomain" name="subdomain" value="{{ old('subdomain', $site->subdomain) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>

            <div>
                <label for="custom_domain" class="block text-xs font-bold text-[#103040] mb-1.5">الدومين الخاص (Custom Domain)</label>
                <input type="text" id="custom_domain" name="custom_domain" value="{{ old('custom_domain', $site->custom_domain) }}" placeholder="example.com" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>

            <div>
                <label for="subscription_status" class="block text-xs font-bold text-[#103040] mb-1.5">حالة التشغيل</label>
                <select id="subscription_status" name="subscription_status" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2.5 text-[#103040]">
                    <option value="active" {{ old('subscription_status', $site->subscription_status) === 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="suspended" {{ old('subscription_status', $site->subscription_status) === 'suspended' ? 'selected' : '' }}>مجمد</option>
                    <option value="expired" {{ old('subscription_status', $site->subscription_status) === 'expired' ? 'selected' : '' }}>منتهي</option>
                </select>
            </div>

            <div>
                <label for="plan" class="block text-xs font-bold text-[#103040] mb-1.5">الخطة المسجلة</label>
                <select id="plan" name="plan" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2.5 text-[#103040]">
                    <option value="lifetime" {{ old('plan', $site->plan) === 'lifetime' ? 'selected' : '' }}>مدى الحياة (Lifetime)</option>
                    <option value="free" {{ old('plan', $site->plan) === 'free' ? 'selected' : '' }}>تجريبية (Free)</option>
                    <option value="basic" {{ old('plan', $site->plan) === 'basic' ? 'selected' : '' }}>أساسية (Basic)</option>
                    <option value="pro" {{ old('plan', $site->plan) === 'pro' ? 'selected' : '' }}>احترافية (Pro)</option>
                    <option value="enterprise" {{ old('plan', $site->plan) === 'enterprise' ? 'selected' : '' }}>شركات (Enterprise)</option>
                </select>
            </div>

            <div>
                <label for="expires_at" class="block text-xs font-bold text-[#103040] mb-1.5">تاريخ انتهاء الصلاحية</label>
                <input type="date" id="expires_at" name="expires_at" value="{{ old('expires_at', optional($site->expires_at)->format('Y-m-d')) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>

            <div class="md:col-span-3">
                <label for="suspension_reason" class="block text-xs font-bold text-[#103040] mb-1.5">سبب التجميد (إن وجد)</label>
                <input type="text" id="suspension_reason" name="suspension_reason" value="{{ old('suspension_reason', $site->suspension_reason) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
        </div>

        <!-- Theme Picker -->
        <div class="pt-3 border-t border-[#e2e8f0]">
            <label class="block text-xs font-bold text-[#103040] mb-2.5">قالب المتجر *</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                @foreach($themes as $tKey => $theme)
                    @php
                        $isSelected = $currentThemeKey === $tKey;
                        $pColor = $theme['primary_color'] ?? '#103040';
                        $sColor = $theme['secondary_color'] ?? '#1f6fa8';
                    @endphp
                    <button type="button"
                            id="theme-card-{{ $tKey }}"
                            onclick="selectTheme('{{ $tKey }}', '{{ $pColor }}', '{{ $sColor }}')"
                            class="theme-card text-right rounded-xl border p-3.5 transition {{ $isSelected ? 'border-[#103040] bg-[#e6ecf2]/60 ring-2 ring-[#103040]/15' : 'border-[#e2e8f0] bg-white hover:border-[#cbd5e1]' }}">
                        <div class="h-1 w-full rounded-full mb-2.5" style="background-color: {{ $pColor }}"></div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#103040] truncate">{{ $theme['name'] }}</span>
                            <span class="w-3 h-3 rounded-full shrink-0 border border-black/10" style="background-color: {{ $pColor }}"></span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 2: Hero, About, Colors & Assets -->
    <section class="bg-white border border-[#e3e9f0] rounded-xl p-5 sm:p-6 space-y-5">
        <div class="pb-3 border-b border-[#eff3f8]">
            <h2 class="text-sm font-bold text-[#0f2537]">المحتوى والألوان والملفات</h2>
            <p class="text-xs text-[#4a6070]">نصوص الواجهة، من نحن، لوحة الألوان، والشعار</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="tagline" class="block text-xs font-bold text-[#103040] mb-1.5">الشعار اللفظي (Tagline)</label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $site->tagline) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
            <div>
                <label for="hero_badge" class="block text-xs font-bold text-[#103040] mb-1.5">شارة الترحيب (Badge)</label>
                <input type="text" id="hero_badge" name="hero_badge" value="{{ old('hero_badge', $site->hero_badge) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
            <div class="md:col-span-2">
                <label for="hero_description" class="block text-xs font-bold text-[#103040] mb-1.5">الوصف الترحيبي الرئيسي</label>
                <textarea id="hero_description" name="hero_description" rows="2" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">{{ old('hero_description', $site->hero_description) }}</textarea>
            </div>
            <div>
                <label for="cta_text" class="block text-xs font-bold text-[#103040] mb-1.5">نص زر الإجراء (CTA)</label>
                <input type="text" id="cta_text" name="cta_text" value="{{ old('cta_text', $site->cta_text) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
            <div>
                <label for="cta_url" class="block text-xs font-bold text-[#103040] mb-1.5">رابط زر الإجراء</label>
                <input type="text" id="cta_url" name="cta_url" value="{{ old('cta_url', $site->cta_url) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>
            <div>
                <label for="about_title" class="block text-xs font-bold text-[#103040] mb-1.5">عنوان قسم من نحن</label>
                <input type="text" id="about_title" name="about_title" value="{{ old('about_title', $site->about_title) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
            <div>
                <label for="hero_image" class="block text-xs font-bold text-[#103040] mb-1.5">رابط صورة الواجهة</label>
                <input type="text" id="hero_image" name="hero_image" value="{{ old('hero_image', $site->hero_image) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>
            <div class="md:col-span-2">
                <label for="about_text" class="block text-xs font-bold text-[#103040] mb-1.5">نص قسم من نحن</label>
                <textarea id="about_text" name="about_text" rows="2" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">{{ old('about_text', $site->about_text) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="logo_file" class="block text-xs font-bold text-[#103040] mb-1.5">تحديث الشعار (Logo)</label>
                <input type="file" id="logo_file" name="logo_file" accept="image/*" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
                @if($site->logo)
                    <label class="inline-flex items-center gap-1.5 mt-1.5 text-[11px] text-[#b91c1c] font-semibold cursor-pointer">
                        <input type="checkbox" name="remove_logo" value="1" class="rounded border-[#cbd5e1]">
                        <span>إزالة الشعار الحالي</span>
                    </label>
                @endif
            </div>
            <div>
                <label for="hero_image_file" class="block text-xs font-bold text-[#103040] mb-1.5">رفع صورة واجهة جديدة</label>
                <input type="file" id="hero_image_file" name="hero_image_file" accept="image/*" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
            </div>
            <div>
                <label for="favicon_file" class="block text-xs font-bold text-[#103040] mb-1.5">أيقونة المتصفح (Favicon)</label>
                <input type="file" id="favicon_file" name="favicon_file" accept="image/*" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="primary_color" class="block text-xs font-bold text-[#103040] mb-1.5">اللون الأساسي</label>
                <div class="flex items-center gap-2">
                    <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', $site->primary_color ?? '#103040') }}" class="h-9 w-12 rounded border border-[#cbd5e1] bg-white cursor-pointer">
                    <input type="text" id="primary_color_text" value="{{ old('primary_color', $site->primary_color ?? '#103040') }}" readonly class="flex-1 text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040] dir-ltr font-mono">
                </div>
            </div>
            <div>
                <label for="secondary_color" class="block text-xs font-bold text-[#103040] mb-1.5">اللون الثانوي</label>
                <div class="flex items-center gap-2">
                    <input type="color" id="secondary_color" name="secondary_color" value="{{ old('secondary_color', $site->secondary_color ?? '#1f6fa8') }}" class="h-9 w-12 rounded border border-[#cbd5e1] bg-white cursor-pointer">
                    <input type="text" id="secondary_color_text" value="{{ old('secondary_color', $site->secondary_color ?? '#1f6fa8') }}" readonly class="flex-1 text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040] dir-ltr font-mono">
                </div>
            </div>
            <div>
                <label for="font_family" class="block text-xs font-bold text-[#103040] mb-1.5">خط الموقع</label>
                <select id="font_family" name="font_family" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2.5 text-[#103040]">
                    @foreach(['IBM Plex Sans Arabic', 'Cairo', 'Tajawal', 'Almarai'] as $font)
                        <option value="{{ $font }}" {{ old('font_family', $site->font_family) === $font ? 'selected' : '' }}>{{ $font }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </section>

    <!-- Section 3: Contact & Social Links -->
    <section class="bg-white border border-[#e3e9f0] rounded-xl p-5 sm:p-6 space-y-5">
        <div class="pb-3 border-b border-[#eff3f8]">
            <h2 class="text-sm font-bold text-[#0f2537]">بيانات التواصل والشبكات الاجتماعية</h2>
            <p class="text-xs text-[#4a6070]">أرقام التواصل، الخريطة، وحسابات التواصل الاجتماعي</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label for="phone" class="block text-xs font-bold text-[#103040] mb-1.5">رقم الهاتف</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $site->phone) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>
            <div>
                <label for="whatsapp" class="block text-xs font-bold text-[#103040] mb-1.5">رقم الواتساب</label>
                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $site->whatsapp) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>
            <div>
                <label for="email" class="block text-xs font-bold text-[#103040] mb-1.5">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" value="{{ old('email', $site->email) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr text-right">
            </div>
            <div>
                <label for="address" class="block text-xs font-bold text-[#103040] mb-1.5">العنوان</label>
                <input type="text" id="address" name="address" value="{{ old('address', $site->address) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
            <div class="md:col-span-2">
                <label for="working_hours" class="block text-xs font-bold text-[#103040] mb-1.5">ساعات العمل</label>
                <input type="text" id="working_hours" name="working_hours" value="{{ old('working_hours', $site->working_hours) }}" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040]">
            </div>
            <div class="md:col-span-3">
                <label for="map_iframe" class="block text-xs font-bold text-[#103040] mb-1.5">رابط/كود خريطة Google Maps</label>
                <textarea id="map_iframe" name="map_iframe" rows="2" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3.5 py-2.5 text-[#103040] dir-ltr">{{ old('map_iframe', $site->map_iframe) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2 border-t border-[#e2e8f0]">
            @foreach([
                'instagram' => 'Instagram',
                'snapchat' => 'Snapchat',
                'tiktok' => 'TikTok',
                'twitter' => 'X / Twitter',
                'facebook' => 'Facebook',
                'linkedin' => 'LinkedIn',
                'youtube' => 'YouTube',
            ] as $sKey => $sLabel)
                <div>
                    <label class="block text-[11px] font-bold text-[#103040] mb-1">{{ $sLabel }}</label>
                    <input type="text" name="social_{{ $sKey }}" value="{{ old('social_' . $sKey, $social[$sKey] ?? '') }}" placeholder="https://..." class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040] dir-ltr text-right">
                </div>
            @endforeach
        </div>
    </section>

    <!-- Submit Button Bar -->
    <div class="sticky bottom-3 z-20 bg-white border border-[#E4EEF0] rounded-2xl px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#01003A]">
            <input type="checkbox" name="is_published" value="1" {{ $site->is_published ? 'checked' : '' }} class="w-4 h-4 rounded text-[#39176E] border-[#D4DFEC]">
            <span>الموقع مفعل ومنشور للعامة</span>
        </label>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('sites.index') }}" class="px-4 h-9 inline-flex items-center rounded-xl text-xs font-semibold text-[#51627A] hover:bg-[#F6F9FF] border border-[#D4DFEC] transition">
                إلغاء
            </a>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs px-6 h-9 rounded-xl shadow-xs transition">
                <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                <span>حفظ التعديلات</span>
            </button>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    function selectTheme(key, primary, secondary) {
        document.getElementById('selectedThemeInput').value = key;

        document.querySelectorAll('.theme-card').forEach(el => {
            el.classList.remove('border-[#103040]', 'bg-[#e6ecf2]/60', 'ring-2', 'ring-[#103040]/15');
            el.classList.add('border-[#e2e8f0]', 'bg-white');
        });

        const activeCard = document.getElementById('theme-card-' + key);
        if (activeCard) {
            activeCard.classList.remove('border-[#e2e8f0]', 'bg-white');
            activeCard.classList.add('border-[#103040]', 'bg-[#e6ecf2]/60', 'ring-2', 'ring-[#103040]/15');
        }

        document.getElementById('primary_color').value = primary;
        document.getElementById('primary_color_text').value = primary;
        document.getElementById('secondary_color').value = secondary;
        document.getElementById('secondary_color_text').value = secondary;
    }

    document.getElementById('primary_color').addEventListener('input', function() {
        document.getElementById('primary_color_text').value = this.value;
    });
    document.getElementById('secondary_color').addEventListener('input', function() {
        document.getElementById('secondary_color_text').value = this.value;
    });
</script>
@endsection
