<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Site;
use App\Models\User;
use App\Services\BusinessActivityManager;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    protected const RESERVED_SUBDOMAINS = [
        'www', 'admin', 'app', 'api', 'mail', 'localhost', '127', 'fakrtak', 'fekrty', 'refak', 'dashboard', 'login', 'register',
    ];

    /**
     * Real-time availability check for site subdomain / slug
     */
    public function checkSubdomain(Request $request)
    {
        $raw = (string) $request->query('subdomain', '');
        $normalized = Str::slug($raw);

        if (mb_strlen($normalized) < 2) {
            return response()->json([
                'available' => false,
                'normalized' => $normalized,
                'message' => 'أدخل حرفين إنجليزيين على الأقل.',
            ]);
        }

        if (in_array($normalized, self::RESERVED_SUBDOMAINS, true)) {
            return response()->json([
                'available' => false,
                'normalized' => $normalized,
                'message' => 'هذا الرابط محجوز للنظام، يرجى اختيار رابط آخر.',
                'suggestion' => $normalized . '-store',
            ]);
        }

        $exists = Site::where('subdomain', $normalized)->orWhere('slug', $normalized)->exists();
        if ($exists) {
            $candidate = $normalized . '-' . rand(10, 99);
            return response()->json([
                'available' => false,
                'normalized' => $normalized,
                'message' => 'الرابط مستخدم بالفعل.',
                'suggestion' => $candidate,
            ]);
        }

        return response()->json([
            'available' => true,
            'normalized' => $normalized,
            'message' => 'الرابط متاح للحجز الفوري ✓',
        ]);
    }
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            if (Auth::user()->is_active === false) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'تم تعطيل هذا الحساب مؤقتاً، يرجى التواصل مع الدعم الفني.',
                ])->onlyInput('email');
            }
            $request->session()->regenerate();
            return $this->redirectUser(Auth::user());
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->onlyInput('email');
    }

    /**
     * Show registration form for new clients/tenants (Self-Service Onboarding)
     */
    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        $activities = BusinessActivityManager::all();
        $themes = ThemeManager::all();
        $selectedActivity = $request->query('activity', $request->query('theme', 'restaurant'));
        $selectedTheme = $request->query('design', $activities[$selectedActivity]['default_theme'] ?? 'corporate');

        return view('auth.register', compact('activities', 'themes', 'selectedActivity', 'selectedTheme'));
    }

    /**
     * Handle registration and instant site launch
     */
    public function register(Request $request)
    {
        if ($request->filled('subdomain')) {
            $normalizedSubdomain = Str::slug((string) $request->input('subdomain'));
            $request->merge(['subdomain' => $normalizedSubdomain]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'password' => 'required|string|min:6|confirmed',
            'business_name' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:50',
            'theme' => 'nullable|string|max:50',
            'custom_activity_name' => 'nullable|string|max:255',
            'subdomain' => [
                'nullable',
                'string',
                'min:2',
                'max:80',
                Rule::notIn(self::RESERVED_SUBDOMAINS),
                'unique:sites,subdomain',
                'unique:sites,slug',
            ],
        ], [
            'subdomain.unique' => 'عذراً، رابط الموقع المختار مستخدم بالفعل. يرجى اختيار رابط آخر.',
            'subdomain.not_in' => 'عذراً، هذا الرابط محجوز للنظام. يرجى اختيار رابط آخر.',
            'subdomain.min' => 'يجب أن يحتوي رابط الموقع على حرفين إنجليزيين على الأقل.',
        ]);

        [$user, $site] = DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'tenant_owner',
            ]);

            // Instant Site Provisioning
            $activities = BusinessActivityManager::all();
            $themes = ThemeManager::all();

            $businessType = $request->input('business_type', $request->input('theme', 'restaurant'));
            $customActivity = trim((string) $request->input('custom_activity_name'));

            // Resolve design theme (uncoupled from business activity)
            $theme = $request->input('theme');
            if (!$theme || !isset($themes[$theme])) {
                $theme = $activities[$businessType]['default_theme'] ?? 'corporate';
            }
            if (!isset($themes[$theme])) {
                $theme = 'corporate';
            }

            $businessName = trim($request->input('business_name') ?: ($customActivity ?: $user->name . ' للأعمال'));
            $slugBase = !empty($validated['subdomain']) ? $validated['subdomain'] : Str::slug($businessName);
            if (empty($slugBase) || in_array($slugBase, self::RESERVED_SUBDOMAINS, true)) {
                $slugBase = 'store-' . Str::lower(Str::random(5));
            }
            if (empty($validated['subdomain'])) {
                $attempt = 0;
                $originalBase = $slugBase;
                while (Site::where('slug', $slugBase)->orWhere('subdomain', $slugBase)->exists()) {
                    $attempt++;
                    $slugBase = $originalBase . '-' . ($attempt < 4 ? rand(10, 99) : Str::lower(Str::random(4)));
                }
            }

            $site = Site::create([
                'user_id' => $user->id,
                'business_name' => $businessName,
                'business_type' => $businessType,
                'slug' => $slugBase,
                'subdomain' => $slugBase,
                'theme' => $theme,
                'phone' => $user->phone,
                'whatsapp' => $user->phone,
                'primary_color' => $themes[$theme]['primary_color'] ?? '#0f172a',
                'is_published' => true,
                'subscription_status' => 'active',
                'plan' => 'lifetime',
                'expires_at' => null, // Permanent lifetime activation (one-time subscription)
            ]);

            // Seed 3 specialized starter items for this business activity
            $this->seedStarterItemsForSite($site, $businessType);

            return [$user, $site];
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard')->with('success', "مبروك يا {$user->name}! تم إطلاق موقعك بنجاح على رابط: {$site->public_url} باشتراك دائم ومباشر.");
    }

    /**
     * Seed initial starter products / items for the chosen business vertical
     */
    protected function seedStarterItemsForSite(Site $site, string $theme): void
    {
        $starters = [
            'restaurant' => [
                ['name' => 'صينية مشويات ملكية عائلية (4-5 أفراد)', 'category' => 'مشويات وأطباق رئيسية', 'price' => 199, 'sale_price' => 179, 'badge' => 'الأكثر طلباً', 'desc' => 'تشكيلة كباب، أوصال نعيمي، وشيش طاووق مع المقبلات والأرز.', 'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'كيلو كباب نعيمي طازج على الفحم', 'category' => 'مشويات وأطباق رئيسية', 'price' => 150, 'sale_price' => null, 'badge' => 'لحم طازج 100%', 'desc' => 'متبل بالخلطة الشامية الأصلية مع الخبز المحمص والصلصة.', 'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'بوكس ساندوتشات عائلي مشكل', 'category' => 'ساندوتشات ومقبلات', 'price' => 75, 'sale_price' => 59, 'badge' => 'عرض توفير', 'desc' => '6 ساندوتشات صاج مع بطاطس مقرمشة ومشروب لتر.', 'image' => 'https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=800&q=80'],
            ],
            'realestate' => [
                ['name' => 'فيلا مودرن فاخرة درج صالة بحي النرجس', 'category' => 'فلل وقصور', 'price' => 2850000, 'sale_price' => 2700000, 'badge' => 'للبيع - إفراغ فوري', 'desc' => 'مساحة 375 م² مع مسبح ومصعد وتكييف مركزي وتشطيبات ألترا ديلوكس.', 'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'شقة تمليك 4 غرف مع تراس إطلالة مفتوحة', 'category' => 'شقق وتمليك', 'price' => 850000, 'sale_price' => 820000, 'badge' => 'الأكثر طلباً', 'desc' => 'مساحة 165 م² بحي راقي، موقف خاص ودخول ذكي وضمانات شاملة.', 'image' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'أرض تجارية استثمارية على شارع رئيسي 60م', 'category' => 'أراضي واستثمار', 'price' => 4200000, 'sale_price' => null, 'badge' => 'فرصة استثمارية', 'desc' => 'مساحة 900 م² مناسبة لمجمع مكاتب أو معارض تجارية بعائد مميز.', 'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80'],
            ],
            'law' => [
                ['name' => 'باقة الاستشارات القانونية السنوية للشركات', 'category' => 'عقود سنوية', 'price' => 4500, 'sale_price' => 3900, 'badge' => 'عقد سنوي شامل', 'desc' => 'مراجعة العقود الدورية وتقديم الرأي القانوني وحوكمة الشركات.', 'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'صياغة وتدقيق العقود والاتفاقيات التجارية', 'category' => 'صياغة واتفاقيات', 'price' => 1200, 'sale_price' => 950, 'badge' => 'إنجاز 48 ساعة', 'desc' => 'صياغة قانونية متخصصة تحمي حقوق الشركاء وفق الأنظمة السعودية.', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'التمثيل القضائي والترافع بالقضايا التجارية', 'category' => 'ترافع وقضايا', 'price' => 8000, 'sale_price' => null, 'badge' => 'تمثيل نخبوي', 'desc' => 'إعداد اللوائح الاعتراضية والترافع أمام المحاكم ولجان التحكيم.', 'image' => 'https://images.unsplash.com/photo-1479142506502-19b3a3b7ff33?auto=format&fit=crop&w=800&q=80'],
            ],
            'beauty' => [
                ['name' => 'باقة العروس الملكية الشاملة للتجهيز والعناية', 'category' => 'باقات العروس', 'price' => 1499, 'sale_price' => 1299, 'badge' => 'الأكثر طلباً', 'desc' => 'تنظيف بشرة هيدرافيشل، معالجة شعر، حمام ملكي، ومكياج وتسريحة.', 'image' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'جلسة تنظيف بشرة هيدرافيشل عميق مع ماسك الذهب', 'category' => 'عناية بالبشرة', 'price' => 350, 'sale_price' => 290, 'badge' => 'نضارة فورية', 'desc' => 'إزالة الرؤوس السوداء وترطيب عميق بحمض الهيالورونيك والكولاجين.', 'image' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'جلسة علاج وترميم الشعر بالبروتين والكولاجين', 'category' => 'عناية بالشعر', 'price' => 450, 'sale_price' => null, 'badge' => 'علاج فوري', 'desc' => 'خالي من الفورمالين يعيد للشعر التالف لمعانه ونعومته الحريرية.', 'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=800&q=80'],
            ],
            'medical' => [
                ['name' => 'جلسة تبييض الأسنان بالليزر Zoom4 المتقدم', 'category' => 'طب وتجميل الأسنان', 'price' => 950, 'sale_price' => 650, 'badge' => 'عرض الموسم', 'desc' => 'ابتسامة أكثر بياضاً حتى 8 درجات في جلسة واحدة خلال 45 دقيقة.', 'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'تنظيف الجير وإزالة التصبغات مع الفلورايد', 'category' => 'رعاية وقائية', 'price' => 250, 'sale_price' => 180, 'badge' => 'رعاية وقائية', 'desc' => 'تنظيف بالموجات فوق الصوتية وتلميع طبي لكافة الأسنان.', 'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'زراعة الأسنان الفورية بالغرسات السويسرية', 'category' => 'زراعة وجراحة', 'price' => 3200, 'sale_price' => 2490, 'badge' => 'ضمان مدى الحياة', 'desc' => 'غرسة تيتانيوم أصلية مع التاج التجميلي بتقنية ثلاثية الأبعاد.', 'image' => 'https://images.unsplash.com/photo-1629909615184-74f495363b67?auto=format&fit=crop&w=800&q=80'],
            ],
            'fitness' => [
                ['name' => 'اشتراك سنوي بلاتيني غير محدود مع مسبح', 'category' => 'اشتراكات سنوية', 'price' => 2200, 'sale_price' => 1899, 'badge' => 'الأفضل قيمة', 'desc' => 'دخول غير محدود للصالة والمسبح والساونا مع 4 جلسات تدريب شخصي.', 'image' => 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'اشتراك 3 أشهر لياقة مع قياسات InBody', 'category' => 'اشتراكات موسمية', 'price' => 900, 'sale_price' => 750, 'badge' => 'الأكثر طلباً', 'desc' => 'يشمل حصص اللياقة الجماعية الكارديو وبناء العضلات والساونا.', 'image' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'باقة التدريب الشخصي الخاص 12 جلسة', 'category' => 'تدريب شخصي', 'price' => 800, 'sale_price' => 600, 'badge' => 'نتائج مضمونة', 'desc' => 'مدرب خاص يتابع أداءك خطوة بخطوة مع تصميم نظام غذائي وتدريبي.', 'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=800&q=80'],
            ],
            'portfolio' => [
                ['name' => 'باقة تغطية وتصوير الأعراس والمناسبات VIP', 'category' => 'أعراس ومناسبات', 'price' => 4200, 'sale_price' => 3500, 'badge' => 'الأكثر طلباً', 'desc' => 'مصوران فوتوغرافي وفيديو، ألبوم فاخر، درون، وفيديو سينمائي.', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'جلسة تصوير منتجات وإعلانات تجارية', 'category' => 'تصوير منتجات', 'price' => 1500, 'sale_price' => 1200, 'badge' => 'لأصحاب المتاجر', 'desc' => 'تصوير 25 منتج بخلفية بيضاء وبصرية مع ريتاتش احترافي كامل.', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'جلسة تصوير بورتريه شخصي في الاستوديو', 'category' => 'جلسات استوديو', 'price' => 650, 'sale_price' => 550, 'badge' => 'للمحترفين', 'desc' => 'صور شخصية لملف لينكد إن والموقع والمؤتمرات بإضاءة سينمائية.', 'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80'],
            ],
            'corporate' => [
                ['name' => 'باقة التصميم المعماري والديكور الداخلي VIP', 'category' => 'تصميم وديكور', 'price' => 4500, 'sale_price' => 3800, 'badge' => 'الأكثر طلباً', 'desc' => 'مخططات تنفيذية ثلاثية الأبعاد 3D مع جداول المواد والمواصفات.', 'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'الإشراف الهندسي المعتمد على أعمال العظم', 'category' => 'إشراف هندسي', 'price' => 7500, 'sale_price' => null, 'badge' => 'خدمة مميزة', 'desc' => 'زيارات دورية استشارية مع إصدار تقارير هندسية معتمدة.', 'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'إصدار رخص البناء والشهادات البلدية الفورية', 'category' => 'رخص وتراخيص', 'price' => 2200, 'sale_price' => 1850, 'badge' => 'إنجاز سريع', 'desc' => 'إنهاء كافة المعاملات والموافقات الرسمية عبر منصة بلدي.', 'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80'],
            ],
            'tech' => [
                ['name' => 'اشتراك نظام نقاط البيع والفواتير السحابي Pro', 'category' => 'اشتراكات سحابية', 'price' => 299, 'sale_price' => 199, 'badge' => 'الأكثر طلباً', 'desc' => 'يدعم الربط مع هيئة الزكاة والضريبة وطابعات الإيصالات والمنافذ.', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'ترخيص نظام إدارة المخزون والمشتريات السحابي', 'category' => 'تراخيص مؤسسية', 'price' => 1800, 'sale_price' => 1499, 'badge' => 'للشركات', 'desc' => 'تتبع المخزون لحظياً، تحويلات الفروع، وتقارير أرباح متقدمة.', 'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'باقة الربط البرمجي الكامل API والتكامل السحابي', 'category' => 'ربط وتكامل API', 'price' => 3500, 'sale_price' => 2800, 'badge' => 'للمطورين', 'desc' => 'واجهات برمجية RESTful API موثقة للربط مع بوابات الدفع والشحن.', 'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80'],
            ],
            'services' => [
                ['name' => 'صيانة وتنظيف مكيفات سبليت ومركزي مع الفحص', 'category' => 'تكييف وتبريد', 'price' => 150, 'sale_price' => 120, 'badge' => 'عرض الصيف', 'desc' => 'غسيل بمضخة ضغط عالي، تنظيف الفلاتر، وقياس ضغط الفريون.', 'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'كشف تسربات المياه بالموجات الصوتية دون تكسير', 'category' => 'كشف تسربات وسباكة', 'price' => 350, 'sale_price' => 250, 'badge' => 'تقرير معتمد', 'desc' => 'فحص إلكتروني دقيق لشبكات المياه والخزانات مع تقرير فني.', 'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'باقة الصيانة الشاملة الوقائية السنوية للمنازل', 'category' => 'صيانة شاملة', 'price' => 1600, 'sale_price' => 1200, 'badge' => 'راحة بال تامة', 'desc' => 'زيارات دورية ربع سنوية لفحص وصيانة الكهرباء والسباكة والتكييف.', 'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=800&q=80'],
            ],
            'other' => [
                ['name' => 'باقة الخدمات والمنتجات الرئيسية المميزة', 'category' => 'باقات رئيسية', 'price' => 500, 'sale_price' => 450, 'badge' => 'الأكثر طلباً', 'desc' => 'عرض متكامل يشمل تقديم خدماتنا ومنتجاتنا الأساسية بجودة عالية وتجهيز احترافي.', 'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'طلب استشارة أو عرض سعر مخصص', 'category' => 'استشارات وطلبات', 'price' => 0, 'sale_price' => null, 'badge' => 'مجاناً', 'desc' => 'تواصل معنا للحصول على دراسة تفصيلية لمتطلبات نشاطك مع عرض سعر خاص وتنافسي.', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=800&q=80'],
                ['name' => 'باقة التعاقد والدعم والمتابعة الشاملة', 'category' => 'عقود ودعم', 'price' => 1200, 'sale_price' => 990, 'badge' => 'ضمان ورضا تام', 'desc' => 'خدمة متابعة مستمرة تلبي احتياجات عملائنا بأعلى معايير الجودة والسرعة.', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80'],
            ],
        ];

        $items = $starters[$theme] ?? $starters['corporate'];
        foreach ($items as $idx => $item) {
            Product::create([
                'site_id' => $site->id,
                'name' => $item['name'],
                'category' => $item['category'] ?? 'عام',
                'price' => $item['price'],
                'sale_price' => $item['sale_price'],
                'badge' => $item['badge'],
                'description' => $item['desc'],
                'image' => $item['image'],
                'is_available' => true,
                'sort_order' => $idx + 1,
            ]);
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'تم تسجيل الخروج بنجاح.');
    }

    /**
     * Show Forgot Password form
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send Password Reset Link
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'تم إرسال رابط استعادة كلمة المرور إلى بريدك الإلكتروني.');
        }

        return back()->withErrors(['email' => 'تعذر إرسال رابط الاستعادة، تأكد من صحة البريد الإلكتروني.']);
    }

    /**
     * Show Reset Password form
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Handle Password Reset
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'تم تحديث كلمة المرور بنجاح! يمكنك تسجيل الدخول الآن.');
        }

        return back()->withErrors(['email' => 'رمز الاستعادة غير صالح أو منتهي الصلاحية.']);
    }

    /**
     * Route user based on their role
     */
    protected function redirectUser(User $user)
    {
        if ($user->isSuperAdmin()) {
            return redirect()->route('sites.index');
        }
        return redirect()->route('tenant.dashboard');
    }
}
