@extends('layouts.admin')

@section('title', 'تعديل موقع ' . $site->business_name)
@section('page_title', 'تعديل الموقع')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('sites.index') }}" class="text-xs text-slate-500 hover:text-slate-900 flex items-center gap-1 font-bold">
                    <i class="fa-solid fa-arrow-right"></i> العودة للمواقع المنشأة
                </a>
            </div>
            <h2 class="text-xl font-black text-slate-900">تعديل موقع: {{ $site->business_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">قم بتحديث النصوص، الألوان، أو تبديل الثيم وسيتم التحديث فوراً على الرابط المباشر.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-900 hover:bg-slate-200 px-4 py-2 rounded-xl text-xs font-bold transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> معاينة الموقع المباشر
            </a>
        </div>
    </div>

    <form action="{{ route('sites.update', $site->id) }}" method="POST" enctype="multipart/form-data" id="editForm" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- STEP 1: Select / Switch Theme -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">1</span>
                    <h3 class="text-base font-bold text-slate-900">تغيير قالب وثيم التصميم (Design Theme)</h3>
                </div>
                <span class="text-xs text-slate-400">انقر على أي ستايل أو قالب لتطبيقه فوراً على نفس البيانات</span>
            </div>

            <input type="hidden" name="theme" id="selectedThemeInput" value="{{ old('theme', $site->theme) }}">

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach($themes as $key => $theme)
                    @php
                        $isSelected = (old('theme', $site->theme) === $key);
                    @endphp
                    <div onclick="selectTheme('{{ $key }}', '{{ $theme['primary_color'] }}', '{{ $theme['secondary_color'] }}')"
                         id="theme-card-{{ $key }}"
                         class="theme-card cursor-pointer rounded-xl p-3 border-2 transition relative flex flex-col justify-between text-right {{ $isSelected ? 'border-slate-900 bg-slate-50' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                        
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-sm" style="background-color: {{ $theme['primary_color'] }}">
                                <i class="fa-solid {{ $theme['icon'] }}"></i>
                            </span>
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-700">
                                {{ $theme['badge'] ?? $theme['category'] }}
                            </span>
                        </div>

                        <div>
                            <h4 class="font-bold text-xs text-slate-900 leading-tight">{{ $theme['style_name'] ?? $theme['name'] }}</h4>
                            <span class="text-[10px] text-slate-500 block mt-0.5">{{ $theme['category'] }}</span>
                            @if(!empty($theme['suitable_label']))
                                <p class="text-[10px] text-slate-600 mt-1.5 leading-relaxed">
                                    <strong class="text-slate-800">مناسب لـ:</strong> {{ $theme['suitable_label'] }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px]">
                            <span class="text-slate-400">اللون المقترح</span>
                            <span class="w-3.5 h-3.5 rounded-full border border-slate-200" style="background-color: {{ $theme['primary_color'] }}"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- STEP 2: Basic Info & Branding -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">2</span>
                <h3 class="text-base font-bold text-slate-900">بيانات النشاط والهوية البصرية</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">اسم النشاط أو الشركة <span class="text-rose-500">*</span></label>
                    <input type="text" name="business_name" id="business_name" value="{{ old('business_name', $site->business_name) }}" required
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">نوع ونشاط المتجر (Business Activity)</label>
                    <select name="business_type" class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none bg-white">
                        @foreach($activities ?? [] as $aKey => $a)
                            <option value="{{ $aKey }}" {{ old('business_type', $site->business_type ?? $site->theme) === $aKey ? 'selected' : '' }}>
                                {{ $a['name'] }} &mdash; ({{ $a['category'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">الرابط المخصص (Slug)</label>
                    <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden focus-within:border-slate-500">
                        <span class="bg-slate-100 text-slate-500 px-3 py-2.5 text-xs dir-ltr">/site/</span>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $site->slug) }}" required
                               class="w-full text-sm px-3 py-2.5 focus:outline-none text-left dir-ltr">
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">الشعار اللفظي أو السلوجان (Tagline)</label>
                    <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $site->tagline) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-slate-700">رفع شعار الموقع (Logo)</label>
                            @if($site->logo)
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-bold cursor-pointer">
                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300">
                                    <span>حذف الشعار</span>
                                </label>
                            @endif
                        </div>
                        <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200 cursor-pointer border border-slate-200 rounded-xl p-1">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">أو رابط شعار الموقع المباشر</label>
                        <input type="text" name="logo" value="{{ old('logo', $site->logo) }}" placeholder="https://domain.com/logo.png" class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">اللون الرئيسي (Primary Color)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="primary_color" id="primary_color" value="{{ old('primary_color', $site->primary_color ?? '#0f172a') }}"
                               class="w-12 h-10 rounded-xl border border-slate-200 cursor-pointer p-0.5">
                        <input type="text" id="primary_color_text" value="{{ old('primary_color', $site->primary_color ?? '#0f172a') }}"
                               oninput="document.getElementById('primary_color').value = this.value"
                               class="w-32 text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">اللون الثانوي (Secondary Color)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="secondary_color" id="secondary_color" value="{{ old('secondary_color', $site->secondary_color ?? '#475569') }}"
                               class="w-12 h-10 rounded-xl border border-slate-200 cursor-pointer p-0.5">
                        <input type="text" id="secondary_color_text" value="{{ old('secondary_color', $site->secondary_color ?? '#475569') }}"
                               oninput="document.getElementById('secondary_color').value = this.value"
                               class="w-32 text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 3: Hero Section & Content -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">3</span>
                <h3 class="text-base font-bold text-slate-900">محتوى الواجهة الرئيسية (Hero Section)</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">الشارة الترويجية (Hero Badge)</label>
                    <input type="text" name="hero_badge" id="hero_badge" value="{{ old('hero_badge', $site->hero_badge) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">نص زر الإجراء (CTA Button)</label>
                    <input type="text" name="cta_text" id="cta_text" value="{{ old('cta_text', $site->cta_text) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">الوصف الرئيسي في الواجهة</label>
                    <textarea name="hero_description" id="hero_description" rows="2"
                              class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">{{ old('hero_description', $site->hero_description) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">رابط صورة الواجهة</label>
                    <input type="url" name="hero_image" id="hero_image" value="{{ old('hero_image', $site->hero_image) }}"
                           placeholder="https://images.unsplash.com/..."
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left">
                </div>
            </div>
        </div>

        <!-- STEP 4: Contact & Channels -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">4</span>
                <h3 class="text-base font-bold text-slate-900">بيانات التواصل وقنوات الاتصال</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-brands fa-whatsapp text-emerald-600"></i> رقم الواتساب
                    </label>
                    <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $site->whatsapp) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-phone text-slate-700"></i> رقم الهاتف للاتصال
                    </label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $site->phone) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $site->email) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">العنوان</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $site->address) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ساعات العمل</label>
                    <input type="text" name="working_hours" id="working_hours" value="{{ old('working_hours', $site->working_hours) }}"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-3">
                <input type="hidden" name="has_social_links" value="1">
                <span class="block text-xs font-bold text-slate-700">حسابات التواصل الاجتماعي (Social Media)</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <input type="text" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="Instagram URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                    <input type="text" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="X / Twitter URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                    <input type="text" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="Snapchat URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                    <input type="text" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="TikTok URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                    <input type="text" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="Facebook URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                    <input type="text" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="LinkedIn URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                    <input type="text" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="YouTube URL" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 dir-ltr text-left">
                </div>
            </div>
        </div>

        <!-- STEP 5: Subscription & Paywall Engine (إدارة الاشتراكات والتجميد) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">5</span>
                    <h3 class="text-base font-bold text-slate-900">إدارة الاشتراك وحالة التفعيل (Subscription & Paywall Engine)</h3>
                </div>
                @php $sub = $site->subscription_info; @endphp
                <span class="text-xs font-bold px-2.5 py-1 rounded-md border {{ $sub['bg'] }}">
                    الحالة الحالية: {{ $sub['label'] }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">نظام الاشتراك</label>
                    <input type="hidden" name="plan" value="{{ old('plan', $site->plan ?? 'lifetime') }}">
                    <div class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 bg-slate-50 text-slate-800 font-bold flex items-center justify-between">
                        <span>اشتراك دائم (مرة واحدة)</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">موحد</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">حالة الموقع (Status)</label>
                    <select name="subscription_status" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 bg-white">
                        <option value="active" {{ old('subscription_status', $site->subscription_status) === 'active' ? 'selected' : '' }}>نشط ويعمل (Active)</option>
                        <option value="suspended" {{ old('subscription_status', $site->subscription_status) === 'suspended' ? 'selected' : '' }}>موقوف ومجمد (Suspended)</option>
                        <option value="expired" {{ old('subscription_status', $site->subscription_status) === 'expired' ? 'selected' : '' }}>منتهي الصلاحية (Expired)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">تاريخ انتهاء التفعيل (اختياري)</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $site->expires_at ? $site->expires_at->format('Y-m-d') : '') }}" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 bg-white dir-ltr text-right tabular-nums">
                    <span class="text-[10px] text-slate-400 block mt-0.5">اتركه فارغاً للتفعيل الدائم (مدى الحياة).</span>
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1">رسالة التجميد للزوار (Suspension Reason)</label>
                    <input type="text" name="suspension_reason" value="{{ old('suspension_reason', $site->suspension_reason) }}" placeholder="الموقع متوقف مؤقتاً لأعمال الصيانة والتحديث" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 bg-white">
                    <span class="text-[10px] text-slate-400 block mt-0.5">تظهر هذه الرسالة في شاشة التوقف للزوار إذا تم تجميد الموقع.</span>
                </div>
            </div>
        </div>

        <!-- Submit Button Bar -->
        <div class="sticky bottom-4 z-20 bg-white border border-slate-200 p-4 rounded-2xl flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" {{ $site->is_published ? 'checked' : '' }} class="w-4 h-4 rounded text-slate-900 border-slate-300">
                    <span>الموقع مفعل ومنشور للعامة</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('sites.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                    إلغاء
                </a>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm px-8 py-3 rounded-xl transition">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> حفظ التعديلات
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function selectTheme(key, primary, secondary) {
        document.getElementById('selectedThemeInput').value = key;
        
        document.querySelectorAll('.theme-card').forEach(el => {
            el.classList.remove('border-slate-900', 'bg-slate-50');
            el.classList.add('border-slate-200', 'bg-white');
        });

        const activeCard = document.getElementById('theme-card-' + key);
        if (activeCard) {
            activeCard.classList.remove('border-slate-200', 'bg-white');
            activeCard.classList.add('border-slate-900', 'bg-slate-50');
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
