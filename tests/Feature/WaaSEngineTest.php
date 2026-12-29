<?php

namespace Tests\Feature;

use App\Mail\NewLeadNotification;
use App\Models\Site;
use App\Models\User;
use App\Services\ThemeManager;
use Database\Seeders\SampleSitesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WaaSEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SampleSitesSeeder::class);
    }

    public function test_welcome_page_renders(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('منصة رفاق');
        $response->assertSee('موقعك يستحق');
        $response->assertSee('اكتشف المزيد');
        $response->assertSee('احجز استشارة مجانية');
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('نموذج مطاعم بان تيبا الفاخر');
        $response->assertSee('/site/baantepa-demo');
        $response->assertSee('data:image/svg+xml;base64,', false);
        $this->assertDoesNotMatchRegularExpression('#/images/refak/[^"\']+\.svg#i', $response->getContent());
        $this->assertStringStartsWith('data:image/svg+xml;base64,', \App\Services\LandingAsset::refak('3e36cee1f19804f8.svg'));
        $this->assertStringEndsWith('/images/refak/84ea0b3bcab415ac.webp', \App\Services\LandingAsset::refak('84ea0b3bcab415ac.png'));
        $this->assertStringEndsWith('/images/refak/missing-fallback.png', \App\Services\LandingAsset::refak('missing-fallback.png'));
        $this->assertArrayHasKey('restaurant', \App\Services\LandingAsset::themeThumbnails());
        $this->assertStringNotContainsString('data:image/svg+xml', \App\Services\LandingAsset::refak('../test.svg'));

        $oldResponse = $this->get('/home-old');
        $oldResponse->assertStatus(200);
        $oldResponse->assertSee('منصة فكرتي');
        $oldResponse->assertSee('noindex, nofollow', false);
    }

    public function test_all_10_themes_render_successfully(): void
    {
        $site = Site::first();
        $this->assertNotNull($site, 'Sample site should exist');

        foreach (array_keys(ThemeManager::all()) as $themeKey) {
            $site->theme = $themeKey;
            $viewName = ThemeManager::getView($themeKey);
            $content = view($viewName, compact('site'))->render();
            $this->assertNotEmpty($content, "Theme {$themeKey} failed to render");
            $this->assertStringContainsString($site->business_name, $content, "Theme {$themeKey} missing business name");
            if ($themeKey === 'corporate') {
                file_put_contents(base_path('.taste-skill/site.html'), $content);
            }
        }
    }

    public function test_baantepa_restaurant_theme_renders_with_figma_assets_and_interactions(): void
    {
        $response = $this->get('/site/baantepa-demo');
        $response->assertStatus(200);
        $response->assertSee('طعام شهي. لحظات لا تُنسى.');
        $response->assertSee('مصممة لكل رغبة');
        $response->assertSee('الأكثر مبيعاً');
        $response->assertSee('كاري السلطعون المقرمش');
        $response->assertSee('100% من المزرعة إلى المائدة');
        $response->assertSee('لماذا تختارنا؟');
        $response->assertSee('استكشف المطعم');
        $response->assertSee('images/themes/baantepa/floorplan-base.png');
        $response->assertSee('images/themes/baantepa/pov-table-01.png');
        $response->assertSee('images/themes/baantepa/gallery-1-chef.png');
        $response->assertSee('btTestimonialsMarquee');
        $response->assertSee('bt-why-card');

        // Also verify auto-provisioning when baantepa-demo is missing from DB
        Site::where('slug', 'baantepa-demo')->delete();
        $autoResp = $this->get('/site/baantepa-demo');
        $autoResp->assertStatus(200);
        $autoResp->assertSee('كاري السلطعون المقرمش');
    }

    public function test_products_exist_and_have_whatsapp_links(): void
    {
        $site = Site::first();
        $this->assertGreaterThan(0, $site->products()->count(), 'Site should have products');

        $firstProduct = $site->products()->first();
        $this->assertNotEmpty($firstProduct->whatsapp_order_url);
        $this->assertStringContainsString('api.whatsapp.com', $firstProduct->whatsapp_order_url);
    }

    public function test_tenant_dashboard_renders(): void
    {
        $user = \App\Models\User::where('email', 'rowad@corp.com')->first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('لوحة التحكم');
        $response->assertSee('المنتجات والكتالوج');
        $response->assertSee('ترتيب الأقسام');
    }

    public function test_site_resolve_image_url_helper(): void
    {
        $site = Site::first();
        $this->assertNotNull($site);

        // Test with full URL
        $url = 'https://images.unsplash.com/photo-sample';
        $this->assertEquals($url, $site->resolveImageUrl($url));

        // Test with local relative storage path
        $this->assertStringContainsString('storage/uploads/test.jpg', $site->resolveImageUrl('uploads/test.jpg'));

        // Test with null/empty fallback
        $this->assertNotEmpty($site->resolveImageUrl(null));

        // Test with array entry
        $this->assertEquals($url, $site->resolveImageUrl(['url' => $url]));
    }

    public function test_admin_sites_dashboard_renders_successfully()
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin_test@fekrty.com'],
            ['name' => 'Admin Tester', 'password' => bcrypt('password'), 'role' => 'admin']
        );

        $response = $this->actingAs($admin)->get(route('sites.index'));
        $response->assertStatus(200);
        $response->assertSee('المواقع المنشأة');
        $response->assertSee('إجمالي المواقع');
        $response->assertSee('كتالوج الثيمات');
    }

    public function test_admin_sites_filtering_and_search()
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin_test@fekrty.com'],
            ['name' => 'Admin Tester', 'password' => bcrypt('password'), 'role' => 'admin']
        );

        $site = Site::first();
        if ($site) {
            $response = $this->actingAs($admin)->get(route('sites.index', ['search' => $site->business_name]));
            $response->assertStatus(200);
            $response->assertSee($site->business_name);

            $responseTheme = $this->actingAs($admin)->get(route('sites.index', ['theme' => $site->theme]));
            $responseTheme->assertStatus(200);
            $responseTheme->assertSee($site->business_name);
        }
    }

    public function test_tenant_visual_editor_renders_successfully(): void
    {
        $user = User::where('email', 'rowad@corp.com')->first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->get(route('tenant.editor'));
        $response->assertStatus(200);
        $response->assertSee('تصميم المتجر');
        $response->assertSee('قالب وثيم المتجر');
        $response->assertSee('الألوان والخط العربي');
        $response->assertSee('الواجهة الرئيسية');
        $response->assertSee('ترتيب الأقسام والظهور');
        $response->assertSee('viewportContainer');
    }

    public function test_tenant_visual_editor_ajax_save(): void
    {
        $user = User::where('email', 'rowad@corp.com')->first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->postJson(route('tenant.site.update'), [
            'business_name' => 'شركة رواد المستقبل الحديثة',
            'primary_color' => '#1e3a8a',
            'secondary_color' => '#0f172a',
            'font_family' => 'Alexandria',
            'theme' => 'tech',
            'has_announcement_settings' => 1,
            'announcement_enabled' => 1,
            'announcement_text' => 'خصم الافتتاح 30% لفترة محدودة',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $user->site->refresh();
        $this->assertEquals('شركة رواد المستقبل الحديثة', $user->site->business_name);
        $this->assertEquals('#1e3a8a', $user->site->primary_color);
        $this->assertEquals('tech', $user->site->theme);
        $this->assertTrue($user->site->hasAnnouncement());
        $this->assertEquals('خصم الافتتاح 30% لفترة محدودة', $user->site->getAnnouncementText());
    }

    public function test_registration_page_renders_select_with_other_option(): void
    {
        $response = $this->get('/register?theme=restaurant');
        $response->assertStatus(200);
        $response->assertSee('id="themeSelect"', false);
        $response->assertSee('value="restaurant"', false);
        $response->assertSee('value="other"', false);
        $response->assertSee('أخرى (نشاط تجاري مخصص / غير مدرج بالقائمة)');
    }

    public function test_self_service_registration_provisions_vertical_starter_items(): void
    {
        $response = $this->post('/register', [
            'name' => 'طارق العقاري',
            'email' => 'tariq@realestate.sa',
            'phone' => '+966509988776',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'business_name' => 'مكتب إعمار العقاري',
            'theme' => 'realestate',
        ]);

        $response->assertRedirect(route('tenant.dashboard'));
        $user = User::where('email', 'tariq@realestate.sa')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->site);
        $this->assertEquals('realestate', $user->site->theme);
        $this->assertEquals('lifetime', $user->site->plan);
        $this->assertEquals('active', $user->site->subscription_status);
        $this->assertNull($user->site->expires_at);
        $this->assertEquals('اشتراك دائم (مرة واحدة)', $user->site->plan_name);
        $this->assertGreaterThanOrEqual(3, $user->site->products()->count());
        $this->assertTrue($user->site->products()->where('name', 'like', '%فيلا%')->exists());
    }

    public function test_registration_with_other_theme_provisions_custom_starter_items(): void
    {
        $response = $this->post('/register', [
            'name' => 'عبدالعزيز التاجر',
            'email' => 'abdulaziz@perfumes.sa',
            'phone' => '+966551122334',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'business_name' => 'متجر عبق الشرق للعطور',
            'custom_activity_name' => 'متجر عطور وبخور فاخر',
            'theme' => 'other',
        ]);

        $response->assertRedirect(route('tenant.dashboard'));
        $user = User::where('email', 'abdulaziz@perfumes.sa')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->site);
        $this->assertEquals('corporate', $user->site->theme);
        $this->assertEquals('متجر عبق الشرق للعطور', $user->site->business_name);
        $this->assertGreaterThanOrEqual(3, $user->site->products()->count());
        $this->assertTrue($user->site->products()->where('name', 'like', '%باقة الخدمات والمنتجات الرئيسية%')->exists());
    }

    public function test_decoupling_allows_restaurant_activity_with_modern_corporate_theme(): void
    {
        $response = $this->post('/register', [
            'name' => 'سالم المطيري',
            'email' => 'salem@chefmodern.sa',
            'phone' => '+966559988112',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'business_name' => 'مطعم ومطبخ الشيف المعاصر',
            'business_type' => 'restaurant',
            'theme' => 'corporate', // Design theme is Modern Executive, decoupled from restaurant activity!
        ]);

        $response->assertRedirect(route('tenant.dashboard'));
        $user = User::where('email', 'salem@chefmodern.sa')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->site);
        $this->assertEquals('restaurant', $user->site->business_type);
        $this->assertEquals('corporate', $user->site->theme);
        $this->assertEquals('المطاعم والكافيهات', $user->site->business_type_name);
        $this->assertStringContainsString('مودرن إكسكتيف', $user->site->theme_name);
        $this->assertTrue($user->site->products()->where('name', 'like', '%مشويات%')->exists());
    }

    public function test_all_10_vertical_demo_sites_render_bespoke_content(): void
    {
        $demos = [
            'restaurant-demo' => ['filterMenu', 'الأطباق'],
            'realestate-demo' => ['filterProperty', 'رخصة فال'],
            'law-demo' => ['الاستشارات', 'القانونية'],
            'beauty-demo' => ['filterBeauty', 'الصالون'],
            'medical-demo' => ['filterMedical', 'موعد كشف'],
            'fitness-demo' => ['filterFitness', 'الاشتراكات'],
            'corporate-demo' => ['filterCorporate', 'الهندسية'],
            'tech-demo' => ['filterTech', 'السحابية'],
            'portfolio-demo' => ['filterPortfolio', 'جلسة'],
            'services-demo' => ['filterServices', 'الصيانة'],
        ];

        foreach ($demos as $slug => $needles) {
            $response = $this->get("/site/{$slug}");
            $response->assertStatus(200);
            foreach ($needles as $needle) {
                $response->assertSee($needle);
            }
        }
    }

    public function test_admin_routes_protect_against_unauthorized_access(): void
    {
        // 1. Unauthenticated guest must be redirected to login
        $guestResponse = $this->get(route('sites.index'));
        $guestResponse->assertRedirect(route('login'));

        // 2. Regular tenant must be forbidden with 403
        $tenantUser = User::where('email', 'rowad@corp.com')->first();
        $this->assertNotNull($tenantUser);

        $tenantResponse = $this->actingAs($tenantUser)->get(route('sites.index'));
        $tenantResponse->assertStatus(403);
    }

    public function test_lead_submission_captures_service_properly(): void
    {
        $site = Site::first();
        $this->assertNotNull($site);

        $response = $this->post(route('sites.contact', $site->slug), [
            'name' => 'سارة العتيبي',
            'phone' => '0551122334',
            'service' => 'استشارة قانونية وتدقيق عقود',
            'message' => 'أود الاستفسار عن باقات الشركات',
        ]);

        $response->assertSessionHas('lead_success');
        $this->assertDatabaseHas('leads', [
            'site_id' => $site->id,
            'name' => 'سارة العتيبي',
            'service' => 'استشارة قانونية وتدقيق عقود',
        ]);
    }

    public function test_leads_csv_export_streams_proper_arabic_csv(): void
    {
        $user = User::where('email', 'rowad@corp.com')->first();
        $this->assertNotNull($user);
        $site = $user->site;

        $site->leads()->create([
            'name' => 'محمد السالم',
            'phone' => '0501112233',
            'service' => 'حجز طاولة عائلية',
            'status' => 'new',
        ]);

        $response = $this->actingAs($user)->get(route('tenant.leads.export'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $content = $response->streamedContent();
        $this->assertStringContainsString('محمد السالم', $content);
        $this->assertStringContainsString('حجز طاولة عائلية', $content);
    }

    public function test_sitemap_renders_valid_xml(): void
    {
        $response = $this->get(route('seo.sitemap'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('urlset', false);
    }

    public function test_appointment_booking_and_instant_email_notification(): void
    {
        Mail::fake();

        $site = Site::where('theme', 'medical')->first() ?? Site::first();
        $this->assertNotNull($site);

        $response = $this->post(route('sites.contact', $site->slug), [
            'name' => 'د. خالد المنصور',
            'phone' => '0509988776',
            'service' => 'زراعة الأسنان الفورية',
            'appointment_date' => '2026-12-15',
            'appointment_time' => 'الفترة المسائية (4:00 م - 9:30 م)',
            'message' => 'أود حجز كشف استشاري',
        ]);

        $response->assertSessionHas('lead_success');

        $lead = \App\Models\Lead::where('site_id', $site->id)->where('name', 'د. خالد المنصور')->first();
        $this->assertNotNull($lead);
        $this->assertEquals('2026-12-15', $lead->appointment_date ? $lead->appointment_date->format('Y-m-d') : null);
        $this->assertEquals('الفترة المسائية (4:00 م - 9:30 م)', $lead->appointment_time);

        Mail::assertQueued(NewLeadNotification::class, function ($mail) use ($site) {
            return $mail->site->id === $site->id && $mail->lead->name === 'د. خالد المنصور';
        });
    }

    public function test_restaurant_whatsapp_cart_renders_successfully(): void
    {
        $response = $this->get('/site/restaurant-demo');
        $response->assertStatus(200);
        $response->assertSee('restaurantCartBar');
        $response->assertSee('addToCart');
        $response->assertSee('سلة الطلبات المجمعة');
        $response->assertSee('تأكيد وإرسال الفاتورة عبر واتساب');
    }

    public function test_site_accessors_clean_whatsapp_map_iframe_plan_name_and_section_aliases(): void
    {
        $site = Site::first();
        $site->whatsapp = '+966 50-111-2222';
        $site->plan = 'pro';
        $site->map_iframe = '<iframe src="https://www.google.com/maps/embed?pb=!1m18" width="600"></iframe>';
        $site->section_toggles = ['contact_form' => false];

        $this->assertEquals('966501112222', $site->clean_whatsapp);
        $this->assertEquals('الاحترافية (Pro)', $site->plan_name);
        $site->plan = 'lifetime';
        $this->assertEquals('اشتراك دائم (مرة واحدة)', $site->plan_name);
        $this->assertEquals('https://www.google.com/maps/embed?pb=!1m18', $site->clean_map_iframe);
        $this->assertFalse($site->isSectionVisible('contact'));
        $this->assertFalse($site->isSectionVisible('contact_form'));

        // Reject unsafe javascript: URL in map_iframe
        $site->map_iframe = '<iframe src="javascript:alert(1)"></iframe>';
        $this->assertNull($site->clean_map_iframe);
    }

    public function test_editor_saves_about_fields_without_wiping_social_links(): void
    {
        $user = User::where('email', 'rowad@corp.com')->first();
        $site = $user->site;
        $site->update([
            'social_links' => ['instagram' => 'https://instagram.com/rowad'],
        ]);

        // Save from editor without social fields
        $response = $this->actingAs($user)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'theme' => $site->theme,
            'about_title' => 'قصتنا وخبرتنا',
            'about_text' => 'نعمل في السوق السعودي منذ أكثر من 15 عاماً.',
            'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18',
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);
        $site->refresh();

        $this->assertEquals('قصتنا وخبرتنا', $site->about_title);
        $this->assertEquals('نعمل في السوق السعودي منذ أكثر من 15 عاماً.', $site->about_text);
        $this->assertEquals('https://www.google.com/maps/embed?pb=!1m18', $site->clean_map_iframe);
        $this->assertEquals(['instagram' => 'https://instagram.com/rowad'], $site->social_links);
    }

    public function test_tenant_can_update_product_page_services_testimonials_and_profile(): void
    {
        $user = User::where('email', 'rowad@corp.com')->first();
        $site = $user->site;
        $product = $site->products()->first();
        $this->assertNotNull($product);

        // 1. Update Product
        $this->actingAs($user)->put(route('tenant.products.update', $product->id), [
            'name' => 'باقة محدثة',
            'price' => 500,
            'sale_price' => 399,
            'badge' => 'عرض جديد',
            'is_available' => 1,
        ])->assertRedirect(route('tenant.dashboard'));

        $product->refresh();
        $this->assertEquals('باقة محدثة', $product->name);
        $this->assertEquals(399.0, $product->sale_price);

        // 2. Create & Update Page
        $this->actingAs($user)->post(route('tenant.pages.store'), [
            'title' => 'من نحن',
            'content' => 'محتوى تجريبي',
            'is_published' => 1,
        ])->assertRedirect(route('tenant.dashboard'));

        $page = $site->pages()->where('title', 'من نحن')->first();
        $this->assertNotNull($page);

        $this->actingAs($user)->put(route('tenant.pages.update', $page->id), [
            'title' => 'عن الشركة',
            'content' => 'محتوى محدث',
            'is_published' => 1,
        ])->assertRedirect(route('tenant.dashboard'));
        $this->assertEquals('عن الشركة', $page->fresh()->title);

        // 3. Update Services & Testimonials
        $this->actingAs($user)->post(route('tenant.site.update'), [
            'has_services_settings' => 1,
            'services_titles' => ['خدمة استشارية'],
            'services_descs' => ['وصف الخدمة'],
            'services_prices' => ['250 ر.س'],
            'has_testimonials_settings' => 1,
            'testimonials_names' => ['أحمد الشهري'],
            'testimonials_roles' => ['عميل دائم'],
            'testimonials_quotes' => ['تجربة ممتازة وسريعة'],
        ])->assertRedirect(route('tenant.dashboard'));

        $site->refresh();
        $this->assertCount(1, $site->services);
        $this->assertEquals('خدمة استشارية', $site->services[0]['title']);
        $this->assertCount(1, $site->testimonials);
        $this->assertEquals('أحمد الشهري', $site->testimonials[0]['name']);

        // 4. Update Tenant Profile
        $this->actingAs($user)->post(route('tenant.profile.update'), [
            'name' => 'م. عبدالرحمن المحدث',
            'email' => $user->email,
            'phone' => '+966509998887',
        ])->assertRedirect(route('tenant.dashboard'));
        $this->assertEquals('م. عبدالرحمن المحدث', $user->fresh()->name);
    }

    public function test_unpublished_site_shows_suspended_view_to_guests_and_gallery_renders_once(): void
    {
        $site = Site::where('slug', 'corporate-demo')->first();
        $site->update([
            'gallery' => [
                ['path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600', 'caption' => 'مكتب العمل'],
            ],
        ]);

        // Gallery should appear only once (not duplicated by layout fallback)
        $publicHtml = $this->get('/site/' . $site->slug)->assertStatus(200)->getContent();
        $this->assertEquals(1, substr_count($publicHtml, 'id="gallery-lightbox"'));

        // Unpublish site
        $site->update(['is_published' => false]);
        $guestRes = $this->get('/site/' . $site->slug);
        $guestRes->assertStatus(200);
        $guestRes->assertSee('الموقع متوقف مؤقتاً');
    }

    public function test_password_reset_page_renders_and_ai_og_fallback_works(): void
    {
        $this->get(route('password.request'))->assertStatus(200)->assertSee('استعادة كلمة المرور');

        $ogTitle = \App\Services\AICopywriterService::generate('og_title', 'متجر النخبة', 'tech');
        $ogDesc = \App\Services\AICopywriterService::generate('og_description', 'متجر النخبة', 'tech');
        $this->assertStringContainsString('متجر النخبة', $ogTitle);
        $this->assertStringContainsString('متجر النخبة', $ogDesc);
    }

    public function test_sajed_theme_is_registered_and_renders_with_custom_header_footer_links_and_socials(): void
    {
        $themes = ThemeManager::all();
        $this->assertArrayHasKey('sajed', $themes);

        $user = User::where('email', 'rowad@corp.com')->first();
        $this->assertNotNull($user);

        // Save Sajed theme + custom header, footer, footer links, logo URL, and social links
        $response = $this->actingAs($user)->postJson(route('tenant.site.update'), [
            'business_name' => $user->site->business_name,
            'theme' => 'sajed',
            'logo' => 'https://example.org/main-logo.png',
            'has_header_settings' => 1,
            'header_style' => 'dark',
            'header_sticky' => 1,
            'header_show_top_bar' => 1,
            'header_show_social' => 1,
            'header_show_logo' => 1,
            'header_logo_size' => 'lg',
            'header_show_brand_name' => 1,
            'header_show_tagline' => 1,
            'header_show_phone' => 1,
            'header_show_cta' => 1,
            'header_cta_text' => 'احجز استشارتك',
            'header_cta_url' => '#contact',
            'header_link_labels' => ['الرئيسية', 'خدماتنا المخصصة'],
            'header_link_urls' => ['#top', '#services'],
            'has_footer_settings' => 1,
            'footer_style' => 'dark',
            'footer_logo' => 'https://example.org/footer-logo.png',
            'footer_logo_size' => 'lg',
            'footer_show_logo' => 1,
            'footer_description' => 'نبذة مخصصة في فوتر ثيم ساجد الاحترافي.',
            'footer_show_cta_strip' => 1,
            'footer_cta_title' => 'تواصل مع فريق ساجد الآن',
            'footer_show_social' => 1,
            'footer_show_contact' => 1,
            'footer_show_pages' => 1,
            'footer_show_newsletter' => 1,
            'footer_show_payment_badges' => 1,
            'footer_show_back_to_top' => 1,
            'footer_col1_title' => 'روابط الشركة',
            'footer_col1_labels' => ['من نحن', 'الباقات'],
            'footer_col1_urls' => ['#about', '#products'],
            'footer_col2_title' => 'الدعم والسياسات',
            'footer_col2_labels' => ['مركز المساعدة'],
            'footer_col2_urls' => ['https://example.org/help'],
            'footer_copyright' => 'جميع الحقوق محفوظة لثيم ساجد 2026',
            'has_social_links' => 1,
            'social_instagram' => 'instagram.com/sajedbrand',
            'social_twitter' => 'https://x.com/sajedbrand',
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        $site = $user->site->fresh();
        $this->assertEquals('sajed', $site->theme);
        $this->assertEquals('https://instagram.com/sajedbrand', $site->social_links['instagram']);
        $this->assertEquals('dark', $site->effective_header['style']);
        $this->assertCount(2, $site->effective_header['links']);
        $this->assertEquals('https://example.org/footer-logo.png', $site->effective_footer['logo_url']);
        $this->assertCount(2, $site->effective_footer['col1_links']);
        $this->assertCount(1, $site->effective_footer['col2_links']);

        // Render live site page
        $publicRes = $this->get('/site/' . $site->slug);
        $publicRes->assertStatus(200);
        $publicRes->assertSee('id="sajed-footer"', false);
        $publicRes->assertSee('احجز استشارتك');
        $publicRes->assertSee('خدماتنا المخصصة');
        $publicRes->assertSee('نبذة مخصصة في فوتر ثيم ساجد الاحترافي.');
        $publicRes->assertSee('روابط الشركة');
        $publicRes->assertSee('الدعم والسياسات');
        $publicRes->assertSee('مركز المساعدة');
        $publicRes->assertSee('جميع الحقوق محفوظة لثيم ساجد 2026');
        $publicRes->assertSee('https://example.org/footer-logo.png');
        $publicRes->assertSee('https://instagram.com/sajedbrand');
        // Ensure generic layout social bar is NOT duplicated below Sajed footer
        $publicRes->assertDontSee('تابعنا عبر منصات التواصل:');
    }

    public function test_tenant_can_create_custom_policy_pages_with_seo_and_render_across_themes(): void
    {
        $user = User::where('email', 'rowad@corp.com')->firstOrFail();
        $site = $user->site;
        $site->update(['theme' => 'restaurant']);

        $storeRes = $this->actingAs($user)->post(route('tenant.pages.store'), [
            'title' => 'سياسة الاستبدال والاسترجاع',
            'slug' => 'refund-policy',
            'content' => 'يحق للعميل استرجاع أو استبدال الطلبات خلال 7 أيام وفق الشروط المعتمدة.',
            'meta_title' => 'سياسة الاستبدال والاسترجاع - رواد الأعمال',
            'meta_description' => 'تفاصيل وضوابط الاستبدال والاسترجاع لعملاء موقعنا.',
            'seo_keywords' => 'سياسة الاسترجاع، الاستبدال، ضمان العملاء',
            'is_published' => 1,
            'has_page_placement' => 1,
            'show_in_footer' => 1,
            'show_in_nav' => 1,
        ]);

        $storeRes->assertRedirect(route('tenant.dashboard'));

        $page = $site->pages()->where('slug', 'refund-policy')->first();
        $this->assertNotNull($page);
        $this->assertEquals('سياسة الاستبدال والاسترجاع - رواد الأعمال', $page->meta_title);
        $this->assertTrue($page->show_in_footer);

        // Non-corporate/non-sajed theme (restaurant) must now display custom policy page link
        $siteRes = $this->get('/site/' . $site->slug);
        $siteRes->assertStatus(200);
        $siteRes->assertSee('سياسة الاستبدال والاسترجاع');
        $siteRes->assertSee($page->url, false);

        // Dedicated custom page renders with page-specific SEO meta tags & Schema
        $pageRes = $this->get('/site/' . $site->slug . '/p/refund-policy');
        $pageRes->assertStatus(200);
        $pageRes->assertSee('<title>سياسة الاستبدال والاسترجاع - رواد الأعمال</title>', false);
        $pageRes->assertSee('تفاصيل وضوابط الاستبدال والاسترجاع لعملاء موقعنا.');
        $pageRes->assertSee('BreadcrumbList', false);
        $pageRes->assertSee('<link rel="canonical" href="' . $page->url . '">', false);
    }

    public function test_site_and_platform_seo_settings_sitemaps_and_robots_work(): void
    {
        $user = User::where('email', 'rowad@corp.com')->firstOrFail();
        $site = $user->site;

        // Save SEO settings via tenant portal (including full meta tag input for GSC)
        $res = $this->actingAs($user)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'subdomain' => $site->subdomain,
            'theme' => $site->theme,
            'has_seo_settings' => 1,
            'og_title' => 'رواد الأعمال | حلول وخدمات احترافية',
            'og_description' => 'وصف مخصص لمحركات البحث جوجل يوضح جميع الخدمات والمزايا بشكل احترافي.',
            'seo_keywords' => 'خدمات شركات، رواد الأعمال، حلول رقمية',
            'google_site_verification' => '<meta name="google-site-verification" content="abc_GSC_12345" />',
            'seo_indexable' => 1,
        ]);
        $res->assertStatus(200)->assertJson(['success' => true]);

        $site->refresh();
        $this->assertEquals('abc_GSC_12345', $site->google_site_verification);

        $publicSite = $this->get('/site/' . $site->slug);
        $publicSite->assertStatus(200);
        $publicSite->assertSee('name="google-site-verification" content="abc_GSC_12345"', false);
        $publicSite->assertSee('name="keywords" content="خدمات شركات، رواد الأعمال، حلول رقمية"', false);
        $publicSite->assertSee('index, follow', false);
        $publicSite->assertSee('/site/' . $site->slug . '/sitemap.xml', false);

        // Site dedicated sitemap & robots
        $siteSitemap = $this->get('/site/' . $site->slug . '/sitemap.xml');
        $siteSitemap->assertStatus(200);
        $siteSitemap->assertSee($site->public_url, false);

        $siteRobots = $this->get('/site/' . $site->slug . '/robots.txt');
        $siteRobots->assertStatus(200);
        $siteRobots->assertSee('Allow: /');

        // Turn off indexing -> noindex & Disallow
        $this->actingAs($user)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'subdomain' => $site->subdomain,
            'theme' => $site->theme,
            'has_seo_settings' => 1,
        ])->assertStatus(200);

        $this->get('/site/' . $site->slug)->assertSee('noindex, nofollow', false);
        $this->get('/site/' . $site->slug . '/robots.txt')->assertSee('Disallow: /');

        // Main platform welcome & register SEO, while /home-old is noindex (tested as public guest)
        \Illuminate\Support\Facades\Auth::logout();
        $this->get('/')->assertStatus(200)->assertSee('<link rel="canonical"', false)->assertSee('FAQPage', false);
        $this->get('/register')->assertStatus(200)->assertSee('<link rel="canonical"', false);
        $this->get('/home-old')->assertStatus(200)->assertSee('noindex, nofollow', false);

        // AI Crawler llms.txt endpoints (platform + per-site)
        $this->get('/llms.txt')->assertStatus(200)->assertSee('# Refak | منصة رفاق');
        $this->get('/site/' . $site->slug . '/llms.txt')->assertStatus(200)->assertSee($site->business_name);

        // Storefront automatically includes FAQPage JSON-LD when FAQs exist
        $publicSite = $this->get('/site/' . $site->slug);
        $publicSite->assertStatus(200)->assertSee('FAQPage', false);
    }

    public function test_universal_cart_coupons_and_delivery_settings_save_and_render(): void
    {
        $user = User::where('email', 'rowad@corp.com')->firstOrFail();
        $site = $user->site;
        $site->update(['theme' => 'sajed']);

        $res = $this->actingAs($user)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'subdomain' => $site->subdomain,
            'theme' => 'sajed',
            'has_commerce_settings' => 1,
            'commerce_cart_enabled' => 1,
            'commerce_delivery_fee' => 20,
            'commerce_free_delivery_over' => 250,
            'commerce_currency' => 'ر.س',
            'coupon_codes' => ['welcome15', 'vip50'],
            'coupon_types' => ['percent', 'fixed'],
            'coupon_values' => [15, 50],
            'coupon_actives' => [1, 1],
        ]);
        $res->assertStatus(200)->assertJson(['success' => true]);

        $site->refresh();
        $commerce = $site->effective_commerce;
        $this->assertTrue($commerce['cart_enabled']);
        $this->assertEquals(20.0, $commerce['delivery_fee']);
        $this->assertEquals(250.0, $commerce['free_delivery_over']);
        $this->assertCount(2, $commerce['coupons']);
        $this->assertEquals('WELCOME15', $commerce['coupons'][0]['code']);

        // Storefront for sajed renders Universal Cart Drawer + Coupons
        $storeRes = $this->get('/site/' . $site->slug);
        $storeRes->assertStatus(200);
        $storeRes->assertSee('refakUniversalCartBar', false);
        $storeRes->assertSee('refakUniversalCartModal', false);
        $storeRes->assertSee('WELCOME15', false);
        $storeRes->assertSee('checkoutUniversalCartWhatsapp', false);
    }

    public function test_check_subdomain_api_and_admin_launch_validation_and_sanitization(): void
    {
        $existing = Site::first();
        $this->assertNotNull($existing);

        // 1. Live subdomain availability API
        $this->getJson(route('api.check-subdomain', ['subdomain' => 'brand-new-99']))
            ->assertStatus(200)
            ->assertJson(['available' => true, 'normalized' => 'brand-new-99']);

        $this->getJson(route('api.check-subdomain', ['subdomain' => $existing->subdomain]))
            ->assertStatus(200)
            ->assertJson(['available' => false]);

        $this->getJson(route('api.check-subdomain', ['subdomain' => 'admin']))
            ->assertStatus(200)
            ->assertJson(['available' => false]);

        // 2. Admin /admin/sites/create 3-step wizard renders cleanly with validation & preview
        $admin = User::firstOrCreate(
            ['email' => 'admin_launch_test@fekrty.com'],
            ['name' => 'Admin Launch', 'password' => bcrypt('password'), 'role' => 'super_admin']
        );

        $createRes = $this->actingAs($admin)->get(route('sites.create'));
        $createRes->assertStatus(200)
            ->assertSee('adminLaunchForm', false)
            ->assertSee('check-subdomain', false);

        // 3. SiteController::store rejects reserved subdomain & sanitizes unsafe URLs
        $reservedRes = $this->actingAs($admin)->post(route('sites.store'), [
            'business_name' => 'موقع محجوز',
            'subdomain' => 'admin',
            'theme' => 'corporate',
        ]);
        $reservedRes->assertSessionHasErrors('subdomain');

        $okRes = $this->actingAs($admin)->post(route('sites.store'), [
            'business_name' => 'متجر الأفق الجديد',
            'subdomain' => 'horizon-new-store',
            'theme' => 'corporate',
            'cta_url' => 'javascript:alert(1)',
            'hero_image' => 'javascript:alert(2)',
        ]);
        $okRes->assertRedirect(route('sites.index'));

        $created = Site::where('subdomain', 'horizon-new-store')->first();
        $this->assertNotNull($created);
        $this->assertNull($created->cta_url);
        $this->assertNull($created->hero_image);
        $this->assertTrue($created->is_published);
        $this->assertEquals('active', $created->subscription_status);
    }

    public function test_phase1_admin_show_stat_date_fix_update_sanitization_and_disabled_user_session_guard(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin_phase1@fekrty.com'],
            ['name' => 'Admin Phase 1', 'password' => bcrypt('password'), 'role' => 'super_admin', 'is_active' => true]
        );
        $tenantUser = User::where('email', 'rowad@corp.com')->firstOrFail();
        $site = $tenantUser->site;

        // Seed a daily stat row and hit /admin/sites/{site} (regression test for 'date' vs 'stat_date')
        \App\Models\SiteDailyStat::record($site->id, 'views');
        $showRes = $this->actingAs($admin)->get(route('admin.sites.show', $site->id));
        $showRes->assertStatus(200)->assertSee($site->business_name);

        // Admin users directory and site edit page render cleanly
        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200)->assertSee('التجار والمستخدمون');
        $this->actingAs($admin)->get(route('sites.edit', $site->id))->assertStatus(200);

        // SiteController::update rejects reserved slug & sanitizes javascript: URLs
        $this->actingAs($admin)->put(route('sites.update', $site->id), [
            'business_name' => $site->business_name,
            'slug' => 'admin',
            'theme' => $site->theme,
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->put(route('sites.update', $site->id), [
            'business_name' => $site->business_name,
            'slug' => $site->slug,
            'subdomain' => $site->subdomain,
            'theme' => $site->theme,
            'cta_url' => 'javascript:alert(1)',
            'social_instagram' => 'instagram.com/updated_safe',
        ])->assertRedirect(route('sites.index'));

        $site->refresh();
        $this->assertNull($site->cta_url);
        $this->assertEquals('https://instagram.com/updated_safe', $site->social_links['instagram'] ?? null);

        // Active session is immediately revoked if account is disabled
        $this->actingAs($tenantUser)->get(route('tenant.dashboard'))->assertStatus(200);
        $tenantUser->update(['is_active' => false]);
        $this->actingAs($tenantUser)->get(route('tenant.dashboard'))->assertRedirect(route('login'));

        // Refak-unified auth views render cleanly
        \Illuminate\Support\Facades\Auth::logout();
        $this->get(route('login'))->assertStatus(200)->assertSee('REFAK');
        $this->get(route('password.request'))->assertStatus(200)->assertSee('REFAK');
        $this->get(route('password.reset', 'sample-token'))->assertStatus(200)->assertSee('REFAK');
    }

    public function test_phase2_smart_cart_orders_and_utm_traffic_sources_analytics(): void
    {
        $tenantUser = User::where('email', 'rowad@corp.com')->firstOrFail();
        $otherUser = User::firstOrCreate(
            ['email' => 'other_phase2@fekrty.com'],
            ['name' => 'Other Merchant', 'password' => bcrypt('password'), 'role' => 'tenant_owner', 'is_active' => true]
        );
        $site = $tenantUser->site;
        $site->update([
            'theme' => 'corporate',
            'is_published' => true,
            'subscription_status' => 'active',
            'custom_fields' => array_merge($site->custom_fields ?? [], [
                'commerce' => [
                    'cart_enabled' => true,
                    'delivery_fee' => 15,
                    'free_delivery_over' => 300,
                    'currency' => 'ر.س',
                    'coupons' => [
                        ['code' => 'REFAK20', 'type' => 'percent', 'value' => 20, 'active' => true],
                    ],
                ],
            ]),
        ]);

        $product = $site->availableProducts()->firstOrFail();
        $product->update(['price' => 140, 'sale_price' => 100]);

        // 1. Landing via UTM campaign normalizes 'ig' -> 'instagram' and stores session attribution
        $visitRes = $this->get('/site/' . $site->slug . '?utm_source=ig&utm_campaign=ramadan_2026');
        $visitRes->assertStatus(200);

        $trafficRow = \App\Models\SiteTrafficSource::where('site_id', $site->id)
            ->where('source', 'instagram')
            ->where('campaign', 'ramadan_2026')
            ->first();
        $this->assertNotNull($trafficRow);
        $this->assertEquals(1, $trafficRow->visits);

        // 2. Submitting a Smart Cart order calculates authoritative total on server and attributes UTM source
        $orderRes = $this->postJson(route('sites.orders.store', $site->slug), [
            'items' => [['id' => $product->id, 'qty' => 2]],
            'coupon_code' => 'refak20',
            'customer_name' => 'أحمد التميمي',
            'customer_phone' => '0551234567',
            'customer_address' => 'الرياض - حي الملقا',
        ]);

        // Expected: subtotal = 200, 20% discount = 40, after = 160 (< 300 free threshold) + delivery 15 = 175
        $orderRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('subtotal', 200)
            ->assertJsonPath('discount_amount', 40)
            ->assertJsonPath('delivery_fee', 15)
            ->assertJsonPath('total', 175);

        $order = \App\Models\Order::findOrFail($orderRes->json('order_id'));
        $this->assertEquals('instagram', $order->utm_source);
        $this->assertEquals('ramadan_2026', $order->utm_campaign);
        $this->assertEquals('REFAK20', $order->coupon_code);

        // 3. Lead submission also captures UTM attribution
        $this->post(route('sites.contact', $site->slug), [
            'name' => 'نورة القحطاني',
            'phone' => '0509988776',
            'service' => 'استشارة مبيعات',
        ])->assertRedirect();

        $trafficRow->refresh();
        $this->assertEquals(1, $trafficRow->orders_count);
        $this->assertEquals(1, $trafficRow->leads_count);
        $this->assertEquals(175.0, (float) $trafficRow->revenue);

        // 4. Dashboard Overview & Orders Tab + Tenant Isolation + CSV Export
        $this->actingAs($tenantUser)->get(route('tenant.dashboard', ['order_status' => 'new']))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('مصادر الزيارات والحملات (UTM)')
            ->assertSee('ramadan_2026');

        // Other tenant cannot mutate or delete this order
        $this->actingAs($otherUser)
            ->postJson(route('tenant.orders.status', $order->id), ['status' => 'confirmed'])
            ->assertStatus(403);
        $this->actingAs($otherUser)
            ->delete(route('tenant.orders.destroy', $order->id))
            ->assertStatus(403);

        // Owner updates order status via AJAX and gets accurate non-cancelled revenue
        $this->actingAs($tenantUser)
            ->postJson(route('tenant.orders.status', $order->id), ['status' => 'confirmed'])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'confirmed')
            ->assertJsonPath('new_orders_count', 0)
            ->assertJsonPath('orders_revenue', 175);

        // Dashboard renders computed revenue (not 0)
        $this->actingAs($tenantUser)->get(route('tenant.dashboard', ['order_status' => 'confirmed']))
            ->assertStatus(200)
            ->assertSee('175');

        // Owner exports CSV orders cleanly
        $exportRes = $this->actingAs($tenantUser)->get(route('tenant.orders.export'));
        $exportRes->assertStatus(200);
        $this->assertStringContainsString($order->order_number, $exportRes->streamedContent());

        // Owner deletes order
        $this->actingAs($tenantUser)->delete(route('tenant.orders.destroy', $order->id))->assertRedirect();
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);

        // Suspended site rejects guest order submission
        \Illuminate\Support\Facades\Auth::logout();
        $site->update(['subscription_status' => 'suspended']);
        $this->postJson(route('sites.orders.store', $site->slug), [
            'items' => [['id' => $product->id, 'qty' => 1]],
        ])->assertStatus(403);
    }

    public function test_visual_editor_can_add_reorder_and_remove_custom_and_standard_sections(): void
    {
        $tenantUser = User::where('email', 'rowad@corp.com')->firstOrFail();
        $site = $tenantUser->site;
        $site->update(['is_published' => true, 'subscription_status' => 'active']);

        // 1. Visual Editor renders new Studio tabs & Section Library modal
        $this->actingAs($tenantUser)->get(route('tenant.editor'))
            ->assertStatus(200)
            ->assertSee('إضافة قسم جديد للموقع')
            ->assertSee('مكتبة الأقسام الجاهزة والمخصصة');

        // 2. Add custom banner & video sections alongside reordered section_order + hidden partners toggle
        $saveRes = $this->actingAs($tenantUser)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'theme' => 'sajed',
            'has_section_toggles' => 1,
            'toggle_about' => 1,
            'toggle_services' => 1,
            'has_custom_sections' => 1,
            'section_order' => ['hero', 'custom:sec_promo_1', 'custom:sec_video_2', 'about', 'products'],
            'custom_sections' => [
                'sec_promo_1' => [
                    'id' => 'sec_promo_1',
                    'type' => 'banner',
                    'visible' => 1,
                    'badge' => 'باقة جديدة',
                    'title' => 'عرض افتتاحي حصري لنشاطك',
                    'content' => 'احصل على متجرك متكاملاً خلال دقائق.',
                    'button_text' => 'تواصل الآن',
                    'button_url' => 'javascript:alert(99)',
                    'theme_style' => 'brand',
                ],
                'sec_video_2' => [
                    'id' => 'sec_video_2',
                    'type' => 'video',
                    'visible' => 1,
                    'title' => 'فيديو تعريفي للعلامة',
                    'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'theme_style' => 'light',
                ],
            ],
        ]);

        $saveRes->assertStatus(200)->assertJsonPath('success', true);

        $site->refresh();
        $ordered = $site->getOrderedSections();
        $this->assertEquals(['hero', 'custom:sec_promo_1', 'custom:sec_video_2', 'about', 'products'], array_slice($ordered, 0, 5));
        $this->assertFalse($site->isSectionVisible('partners'));

        // XSS guard on custom section button_url
        $promo = $site->getCustomSectionByKey('custom:sec_promo_1');
        $this->assertNotNull($promo);
        $this->assertSame('', $promo['button_url']);
        $video = $site->getCustomSectionByKey('custom:sec_video_2');
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $video['video_embed_url']);

        // 3. Public theme ('sajed') and another theme ('corporate') both render custom sections cleanly
        $this->get('/site/' . $site->slug)
            ->assertStatus(200)
            ->assertSee('عرض افتتاحي حصري لنشاطك')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ')
            ->assertDontSee('javascript:alert(99)');

        $site->update(['theme' => 'corporate']);
        $this->get('/site/' . $site->slug)
            ->assertStatus(200)
            ->assertSee('عرض افتتاحي حصري لنشاطك')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ');

        // 4. Removing all custom sections via editor empties custom_sections cleanly
        $this->actingAs($tenantUser)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'theme' => 'sajed',
            'has_custom_sections' => 1,
            'section_order' => ['hero', 'about', 'products'],
        ])->assertStatus(200)->assertJsonPath('success', true);

        $site->refresh();
        $this->assertCount(0, $site->custom_sections);

        // 5. Studio enhancements: Auto-save, Fullscreen, Dropzones, Inline lists & Preview Click-to-Edit overlay
        $this->actingAs($tenantUser)->get(route('tenant.editor'))
            ->assertStatus(200)
            ->assertSee('حفظ تلقائي')
            ->assertSee('ملء الشاشة')
            ->assertSee('refak-dropzone')
            ->assertSee('faq_questions')
            ->assertSee('stats_values')
            ->assertSee('services_titles')
            ->assertSee('process_titles')
            ->assertSee('testimonials_names');

        // Preview overlay only renders for authorized owner/admin when ?preview=1
        $this->actingAs($tenantUser)->get('/site/' . $site->slug . '?preview=1')
            ->assertStatus(200)
            ->assertSee('refakPreviewEditPill');

        \Illuminate\Support\Facades\Auth::logout();
        $this->get('/site/' . $site->slug . '?preview=1')
            ->assertStatus(200)
            ->assertDontSee('refakPreviewEditPill');

        // Inline empty stats/faq clear cleanly via stats_present/faq_present
        $this->actingAs($tenantUser)->postJson(route('tenant.site.update'), [
            'business_name' => $site->business_name,
            'has_extra_sections_content' => 1,
            'stats_present' => 1,
            'faq_present' => 1,
        ])->assertStatus(200)->assertJsonPath('success', true);

        $site->refresh();
        $this->assertSame([], $site->custom_fields['stats'] ?? null);
        $this->assertSame([], $site->custom_fields['faqs'] ?? null);
    }
}
