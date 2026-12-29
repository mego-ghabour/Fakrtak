<?php

namespace Tests\Feature;

use App\Mail\NewOrderNotification;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Product;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function createTenant(string $email, string $slug, array $siteOverrides = []): array
    {
        $user = User::create([
            'name' => 'مالك ' . $slug,
            'email' => $email,
            'password' => Hash::make('secret123'),
            'role' => 'tenant_owner',
        ]);

        $site = Site::create(array_merge([
            'user_id' => $user->id,
            'business_name' => 'متجر ' . $slug,
            'business_type' => 'corporate',
            'slug' => $slug,
            'subdomain' => $slug,
            'theme' => 'sajed',
            'phone' => '+966500000001',
            'whatsapp' => '+966500000001',
            'is_published' => true,
            'subscription_status' => 'active',
            'plan' => 'lifetime',
        ], $siteOverrides));

        return [$user, $site];
    }

    public function test_guest_cannot_bypass_suspension_or_unpublished_with_preview_admin_param(): void
    {
        [, $site] = $this->createTenant('suspended@test.sa', 'suspended-shop', [
            'subscription_status' => 'suspended',
            'suspension_reason' => 'موقوف للصيانة',
        ]);

        $this->get('/site/' . $site->slug . '?preview_admin=1')
            ->assertStatus(200)
            ->assertSee('موقوف للصيانة');

        $this->get('/?tenant=' . $site->slug . '&preview_admin=1')
            ->assertStatus(200)
            ->assertSee('موقوف للصيانة');

        $page = $site->pages()->create([
            'title' => 'سياسة الخصوصية',
            'slug' => 'privacy',
            'content' => 'نص خاص',
            'is_published' => true,
        ]);

        $this->get('/site/' . $site->slug . '/p/' . $page->slug . '?preview_admin=1')
            ->assertStatus(200)
            ->assertSee('موقوف للصيانة')
            ->assertDontSee('نص خاص');
    }

    public function test_tenant_query_param_does_not_hijack_platform_auth_or_dashboard_routes(): void
    {
        [$owner, $site] = $this->createTenant('owner@test.sa', 'locked-shop', [
            'subscription_status' => 'suspended',
            'suspension_reason' => 'موقوف',
        ]);

        $this->get('/login?tenant=' . $site->slug)
            ->assertStatus(200)
            ->assertSee('تسجيل الدخول');

        $this->actingAs($owner)
            ->get('/dashboard?tenant=' . $site->slug)
            ->assertStatus(200)
            ->assertSee('لوحة التحكم');
    }

    public function test_suspended_site_rejects_lead_submission(): void
    {
        [, $site] = $this->createTenant('leadblock@test.sa', 'blocked-leads', [
            'subscription_status' => 'suspended',
        ]);

        $this->post(route('sites.contact', $site->slug), [
            'name' => 'زائر',
            'phone' => '0501234567',
        ])->assertStatus(403);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_tenant_isolation_prevents_modifying_other_tenant_resources(): void
    {
        [$ownerA, $siteA] = $this->createTenant('a@test.sa', 'site-a');
        [$ownerB] = $this->createTenant('b@test.sa', 'site-b');

        $product = Product::create([
            'site_id' => $siteA->id,
            'name' => 'منتج أ',
            'price' => 100,
            'is_available' => true,
        ]);
        $page = Page::create([
            'site_id' => $siteA->id,
            'title' => 'صفحة أ',
            'slug' => 'page-a',
            'content' => 'محتوى',
            'is_published' => true,
        ]);
        $lead = Lead::create([
            'site_id' => $siteA->id,
            'name' => 'عميل أ',
            'phone' => '0500000000',
            'status' => 'new',
        ]);

        $this->actingAs($ownerB)->put(route('tenant.products.update', $product), [
            'name' => 'اختراق',
            'price' => 1,
        ])->assertStatus(403);

        $this->actingAs($ownerB)->delete(route('tenant.pages.destroy', $page))->assertStatus(403);
        $this->actingAs($ownerB)->post(route('tenant.leads.status', $lead), ['status' => 'completed'])->assertStatus(403);
        $this->actingAs($ownerB)->delete(route('tenant.leads.destroy', $lead))->assertStatus(403);
    }

    public function test_validation_blocks_invalid_lead_status_theme_javascript_urls_and_empty_slug(): void
    {
        [$owner, $site] = $this->createTenant('val@test.sa', 'val-shop');

        $lead = Lead::create([
            'site_id' => $site->id,
            'name' => 'عميل',
            'phone' => '0501112222',
            'status' => 'new',
        ]);

        $this->actingAs($owner)
            ->post(route('tenant.leads.status', $lead), ['status' => 'hacked_status'])
            ->assertSessionHasErrors('status');

        $this->actingAs($owner)
            ->postJson(route('tenant.site.update'), [
                'theme' => 'nonexistent_theme',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('theme');

        $this->actingAs($owner)
            ->postJson(route('tenant.site.update'), [
                'subdomain' => '***---***',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('subdomain');

        $this->actingAs($owner)
            ->postJson(route('tenant.site.update'), [
                'has_announcement_settings' => 1,
                'announcement_enabled' => 1,
                'announcement_text' => 'عرض خاص',
                'announcement_link' => 'javascript:alert(1)',
                'cta_url' => 'javascript:alert(2)',
            ])
            ->assertStatus(200);

        $site->refresh();
        $this->assertSame('', $site->custom_fields['announcement']['link'] ?? '');
        $this->assertNull($site->getAnnouncementLink());
        $this->assertNull($site->cta_url);
    }

    public function test_editor_preserves_partners_and_countdown_toggles_when_submitted(): void
    {
        [$owner, $site] = $this->createTenant('toggles@test.sa', 'toggles-shop', [
            'section_toggles' => [
                'partners' => true,
                'countdown' => true,
                'about' => true,
            ],
        ]);

        $this->actingAs($owner)->postJson(route('tenant.site.update'), [
            'has_section_toggles' => 1,
            'toggle_partners' => 1,
            'toggle_countdown' => 1,
            'toggle_about' => 1,
            'section_order' => Site::defaultSectionOrder(),
        ])->assertStatus(200);

        $site->refresh();
        $this->assertTrue($site->isSectionVisible('partners'));
        $this->assertTrue($site->isSectionVisible('countdown'));
        $this->assertTrue($site->isSectionVisible('about'));
    }

    public function test_whatsapp_tracking_increments_only_when_configured(): void
    {
        [, $siteWithoutWa] = $this->createTenant('nowa@test.sa', 'no-wa-shop', [
            'whatsapp' => null,
        ]);

        $this->get(route('sites.whatsapp', $siteWithoutWa->slug))
            ->assertRedirect(route('sites.show', $siteWithoutWa->slug));
        $this->assertSame(0, $siteWithoutWa->fresh()->whatsapp_clicks);

        [, $siteWithWa] = $this->createTenant('wa@test.sa', 'wa-shop', [
            'whatsapp' => '+966551234567',
        ]);

        $res = $this->get(route('sites.whatsapp', $siteWithWa->slug));
        $res->assertRedirect();
        $this->assertStringContainsString('https://wa.me/966551234567', $res->headers->get('Location'));
        $this->assertSame(1, $siteWithWa->fresh()->whatsapp_clicks);
    }

    public function test_all_11_themes_render_partners_and_countdown_and_save_from_dashboard(): void
    {
        [$owner, $site] = $this->createTenant('allthemes@test.sa', 'all-themes-shop', [
            'theme' => 'corporate',
        ]);

        $this->actingAs($owner)->post(route('tenant.site.update'), [
            'has_partners_settings' => 1,
            'partners_title' => 'شركاء النجاح المميزون',
            'partners_subtitle' => 'تعاون مستمر',
            'partners_names' => ['شركة النور'],
            'partners_logos' => [''],
            'partners_urls' => ['https://example.org'],
            'has_countdown_settings' => 1,
            'countdown_badge' => 'عرض الفلاش',
            'countdown_title' => 'خصم حصري 40%',
            'countdown_discount_code' => 'FLASH40',
            'countdown_end_at' => '2027-01-15T23:59',
        ])->assertRedirect(route('tenant.dashboard'));

        $site->refresh();
        foreach (array_keys(\App\Services\ThemeManager::all()) as $themeKey) {
            $site->update(['theme' => $themeKey]);
            $html = $this->get('/site/' . $site->slug)->assertStatus(200)->getContent();
            $this->assertStringContainsString('شركاء النجاح المميزون', $html, "Missing partners on theme {$themeKey}");
            $this->assertStringContainsString('خصم حصري 40%', $html, "Missing countdown on theme {$themeKey}");
            $this->assertStringContainsString('FLASH40', $html, "Missing discount code on theme {$themeKey}");
        }
    }

    public function test_editor_includes_all_fonts_and_section_toggles_and_robots_is_dynamic(): void
    {
        [$owner] = $this->createTenant('editorcheck@test.sa', 'editor-check-shop');

        $editorRes = $this->actingAs($owner)->get(route('tenant.editor'))->assertStatus(200);
        $editorRes->assertSee('IBM Plex Sans Arabic');
        $editorRes->assertSee('Changa');
        $editorRes->assertSee('toggle_partners');
        $editorRes->assertSee('toggle_countdown');

        $this->assertFileDoesNotExist(public_path('robots.txt'));
        $robotsRes = $this->get('/robots.txt')->assertStatus(200);
        $robotsRes->assertSee('Disallow: /admin');
        $robotsRes->assertSee('Disallow: /dashboard');
        $robotsRes->assertSee('Sitemap:');
    }

    public function test_whatsapp_beacon_hit_tracks_active_sites_and_blocks_suspended(): void
    {
        [, $activeSite] = $this->createTenant('beacon-active@test.sa', 'beacon-active', [
            'whatsapp' => '+966500112233',
        ]);
        [, $suspendedSite] = $this->createTenant('beacon-susp@test.sa', 'beacon-susp', [
            'whatsapp' => '+966500112244',
            'subscription_status' => 'suspended',
        ]);

        $this->post(route('sites.whatsapp.hit', $activeSite->slug))->assertStatus(204);
        $this->assertSame(1, $activeSite->fresh()->whatsapp_clicks);

        $this->post(route('sites.whatsapp.hit', $suspendedSite->slug))->assertStatus(403);
        $this->assertSame(0, $suspendedSite->fresh()->whatsapp_clicks);
    }

    public function test_orphaned_files_are_deleted_when_replaced_or_site_deleted(): void
    {
        Storage::fake('public');

        [$owner, $site] = $this->createTenant('files@test.sa', 'files-shop');

        $oldLogo = UploadedFile::fake()->image('old-logo.png')->store('uploads/logos', 'public');
        $productImg = UploadedFile::fake()->image('prod.png')->store('uploads/products', 'public');
        $galleryImg = UploadedFile::fake()->image('gal.png')->store('uploads/galleries/' . $site->id, 'public');

        $site->update([
            'logo' => $oldLogo,
            'gallery' => [['path' => $galleryImg, 'caption' => 'صورة']],
        ]);
        $site->products()->create([
            'name' => 'منتج بصورة',
            'price' => 50,
            'image' => $productImg,
            'is_available' => true,
        ]);

        Storage::disk('public')->assertExists($oldLogo);
        Storage::disk('public')->assertExists($productImg);
        Storage::disk('public')->assertExists($galleryImg);

        // Replace logo -> old logo must be deleted
        $newLogoFile = UploadedFile::fake()->image('new-logo.png');
        $this->actingAs($owner)->post(route('tenant.site.update'), [
            'logo_file' => $newLogoFile,
        ])->assertRedirect(route('tenant.dashboard'));

        $site->refresh();
        Storage::disk('public')->assertMissing($oldLogo);
        Storage::disk('public')->assertExists($site->logo);

        $newLogoPath = $site->logo;

        // Delete site -> remaining local assets must be deleted
        $site->delete();
        Storage::disk('public')->assertMissing($newLogoPath);
        Storage::disk('public')->assertMissing($productImg);
        Storage::disk('public')->assertMissing($galleryImg);
    }

    public function test_sitemap_excludes_expired_sites(): void
    {
        [, $activeSite] = $this->createTenant('smap1@test.sa', 'sitemap-active');
        [, $expiredSite] = $this->createTenant('smap2@test.sa', 'sitemap-expired', [
            'expires_at' => now()->subDay(),
        ]);

        $xml = $this->get(route('seo.sitemap'))->assertStatus(200)->getContent();
        $this->assertStringContainsString($activeSite->slug, $xml);
        $this->assertStringNotContainsString($expiredSite->slug, $xml);
    }

    public function test_dashboard_ajax_endpoints_and_lead_status_labels(): void
    {
        [$owner, $site] = $this->createTenant('ajaxdash@test.sa', 'ajax-dash');
        $admin = User::create([
            'name' => 'سوبر أدمن',
            'email' => 'superajax@test.sa',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $lead = Lead::create([
            'site_id' => $site->id,
            'name' => 'فهد',
            'phone' => '0550000111',
            'status' => 'new',
        ]);
        $this->assertSame('جديد', $lead->status_label);

        // AJAX lead status update
        $this->actingAs($owner)
            ->postJson(route('tenant.leads.status', $lead), ['status' => 'contacted'])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'contacted',
                'status_label' => 'تم التواصل',
                'new_leads_count' => 0,
            ]);

        // AJAX product toggle
        $product = Product::create([
            'site_id' => $site->id,
            'name' => 'منتج تجريبي',
            'price' => 45,
            'is_available' => true,
        ]);
        $this->actingAs($owner)
            ->postJson(route('tenant.products.toggle', $product))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'is_available' => false,
            ]);

        // Admin AJAX theme switch stays in JSON and updates site
        $this->actingAs($admin)
            ->postJson(route('sites.switch-theme', [$site->id, 'tech']))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'theme' => 'tech',
            ]);
        $this->assertSame('tech', $site->fresh()->theme);

        // Verify domain validation on empty/invalid domain
        $this->actingAs($owner)
            ->postJson(route('tenant.domain.verify'), ['domain' => ''])
            ->assertStatus(422)
            ->assertJson(['connected' => false]);
    }

    public function test_daily_stats_tracking_and_honeypot_spam_protection(): void
    {
        [$owner, $site] = $this->createTenant('stats@test.sa', 'stats-shop', [
            'whatsapp' => '+966501112233',
        ]);

        // Visit site -> increments daily views
        $this->get(route('sites.show', $site->slug))->assertStatus(200);

        // WhatsApp hit -> increments daily whatsapp_clicks
        $this->post(route('sites.whatsapp.hit', $site->slug))->assertStatus(204);

        // Bot fills honeypot field -> silently ignored, no lead created
        $this->post(route('sites.contact', $site->slug), [
            'name' => 'Bot Spammer',
            'phone' => '0500000000',
            'website_hp' => 'http://spam.example',
        ])->assertRedirect();
        $this->assertDatabaseCount('leads', 0);

        // Real visitor submits without honeypot -> creates lead and increments daily leads_count
        $this->post(route('sites.contact', $site->slug), [
            'name' => 'سلمان',
            'phone' => '0509998887',
            'service' => 'باقة التصميم',
        ])->assertRedirect();
        $this->assertDatabaseCount('leads', 1);

        $todayStat = $site->dailyStats()->where('date', now()->toDateString())->first();
        $this->assertNotNull($todayStat);
        $this->assertSame(1, $todayStat->views);
        $this->assertSame(1, $todayStat->whatsapp_clicks);
        $this->assertSame(1, $todayStat->leads_count);

        // Dashboard renders 14-day chart & top service
        $this->actingAs($owner)
            ->get(route('tenant.dashboard'))
            ->assertStatus(200)
            ->assertSee('الأداء اليومي للمتجر')
            ->assertSee('باقة التصميم');
    }

    public function test_server_side_leads_filter_custom_subdomain_register_and_dynamic_theme_services(): void
    {
        [$owner, $site] = $this->createTenant('leadsfilter@test.sa', 'leads-filter-shop', [
            'services' => [
                ['title' => 'استشارة مخصصة 1', 'description' => 'وصف', 'price' => '200'],
            ],
        ]);

        // Create 12 leads so page 2 exists; put target lead on older page
        Lead::create([
            'site_id' => $site->id,
            'name' => 'عميل مميز قديم',
            'phone' => '0551230001',
            'status' => 'completed',
            'created_at' => now()->subDays(2),
        ]);
        Lead::create([
            'site_id' => $site->id,
            'name' => 'خالد المستبعد',
            'phone' => '0559990001',
            'status' => 'new',
            'created_at' => now()->subDays(3),
        ]);
        for ($i = 1; $i <= 10; $i++) {
            Lead::create([
                'site_id' => $site->id,
                'name' => 'عميل متكرر ' . $i,
                'phone' => '0500000' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'status' => 'new',
            ]);
        }

        // Searching from page 1 still finds the older lead via server-side query and excludes non-matching
        $this->actingAs($owner)
            ->get(route('tenant.dashboard', ['lead_status' => 'completed', 'lead_search' => 'مميز']))
            ->assertStatus(200)
            ->assertSee('عميل مميز قديم')
            ->assertDontSee('خالد المستبعد');

        // Custom subdomain registration works & rejects duplicate
        $this->post('/register', [
            'name' => 'نايف',
            'email' => 'naif@customsub.sa',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'business_name' => 'متجر نايف',
            'business_type' => 'corporate',
            'theme' => 'corporate',
            'subdomain' => 'naif-brand',
        ])->assertRedirect(route('tenant.dashboard'));
        $this->assertDatabaseHas('sites', ['subdomain' => 'naif-brand', 'slug' => 'naif-brand']);

        $this->post('/logout');
        $this->post('/register', [
            'name' => 'مكرر',
            'email' => 'dup@customsub.sa',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'business_name' => 'متجر آخر',
            'subdomain' => 'naif-brand',
        ])->assertSessionHasErrors('subdomain');

        // Theme renders site's custom services in contact select
        $this->get(route('sites.show', $site->slug))
            ->assertStatus(200)
            ->assertSee('استشارة مخصصة 1');
    }

    public function test_admin_store_control_room_controls_and_clone(): void
    {
        $admin = User::create([
            'name' => 'أدمن المنصة',
            'email' => 'superadmin@test.sa',
            'password' => Hash::make('secret123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        [$owner1, $site] = $this->createTenant('owner1@test.sa', 'control-shop', [
            'views_count' => 42,
        ]);
        [$owner2] = $this->createTenant('owner2@test.sa', 'other-shop');

        Product::create([
            'site_id' => $site->id,
            'name' => 'منتج للنسخ',
            'price' => 150,
            'is_available' => true,
        ]);
        Page::create([
            'site_id' => $site->id,
            'title' => 'سياسة الاسترجاع',
            'slug' => 'return-policy',
            'content' => '<p>نص السياسة</p>',
            'is_published' => true,
        ]);

        // Tenant cannot access admin store control room
        $this->actingAs($owner1)
            ->get(route('admin.sites.show', $site->id))
            ->assertStatus(403);

        // Super admin accesses control room
        $this->actingAs($admin)
            ->get(route('admin.sites.show', $site->id))
            ->assertStatus(200)
            ->assertSee('الضوابط الإدارية والصلاحيات الأمنية')
            ->assertSee($site->business_name);

        // Update owner, permissions, admin notes, suspension
        $this->actingAs($admin)
            ->post(route('admin.sites.controls', $site->id), [
                'user_id' => $owner2->id,
                'subscription_status' => 'suspended',
                'suspension_reason' => 'مراجعة إدارية',
                'is_published' => '1',
                'allow_custom_css' => '1',
                'allow_custom_js' => '1',
                'hide_platform_branding' => '1',
                'admin_notes' => 'ملاحظة سرية للإدارة فقط',
            ])
            ->assertRedirect(route('admin.sites.show', $site->id));

        $site->refresh();
        $this->assertSame($owner2->id, $site->user_id);
        $this->assertSame('suspended', $site->subscription_status);
        $this->assertSame('مراجعة إدارية', $site->suspension_reason);
        $this->assertTrue((bool) $site->allow_custom_css);
        $this->assertTrue((bool) $site->allow_custom_js);
        $this->assertTrue((bool) $site->hide_platform_branding);
        $this->assertSame('ملاحظة سرية للإدارة فقط', $site->admin_notes);

        // Clone site copies products & pages and resets views_count
        $this->actingAs($admin)
            ->post(route('admin.sites.clone', $site->id))
            ->assertRedirect();

        $clone = Site::where('slug', 'control-shop-copy')->first();
        $this->assertNotNull($clone);
        $this->assertSame(0, (int) $clone->views_count);
        $this->assertDatabaseHas('products', ['site_id' => $clone->id, 'name' => 'منتج للنسخ']);
        $this->assertDatabaseHas('pages', ['site_id' => $clone->id, 'slug' => 'return-policy']);
    }

    public function test_admin_users_directory_status_toggle_and_impersonation(): void
    {
        $admin = User::create([
            'name' => 'أدمن الدعم',
            'email' => 'supportadmin@test.sa',
            'password' => Hash::make('secret123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // Admin views directory & creates new merchant
        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertSee('إدارة التجار والمستخدمين');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'تاجر جديد',
                'email' => 'newmerchant@test.sa',
                'phone' => '0550001122',
                'password' => 'secret123',
                'role' => 'tenant_owner',
            ])
            ->assertRedirect();

        $merchant = User::where('email', 'newmerchant@test.sa')->firstOrFail();
        $this->assertTrue((bool) $merchant->is_active);

        // Disable merchant -> cannot login
        $this->actingAs($admin)
            ->post(route('admin.users.toggle-status', $merchant->id))
            ->assertRedirect();
        $this->assertFalse((bool) $merchant->fresh()->is_active);

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'newmerchant@test.sa',
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Non-admin or un-impersonated user cannot leave impersonation
        $this->actingAs($admin)
            ->post(route('impersonate.leave'))
            ->assertStatus(403);

        // Re-enable merchant & impersonate
        $this->actingAs($admin)
            ->post(route('admin.users.toggle-status', $merchant->id))
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.users.impersonate', $merchant->id))
            ->assertRedirect(route('tenant.dashboard'));

        $this->assertAuthenticatedAs($merchant);
        $this->assertSame($admin->id, session('impersonator_admin_id'));

        $this->get(route('tenant.dashboard'))
            ->assertStatus(200)
            ->assertSee('العودة إلى لوحة الإدارة');

        // Leave impersonation restores super admin session
        $this->post(route('impersonate.leave'))
            ->assertRedirect(route('sites.index'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNull(session('impersonator_admin_id'));
    }

    public function test_suspended_and_page_view_fixes(): void
    {
        [, $suspendedSite] = $this->createTenant('s1@test.sa', 'suspended-shop', [
            'subscription_status' => 'suspended',
            'suspension_reason' => 'متوقف للصيانة',
        ]);
        [$otherUser] = $this->createTenant('s2@test.sa', 'other-shop-2');

        // Guest sees login prompt
        $this->get(route('sites.show', $suspendedSite->slug))
            ->assertStatus(200)
            ->assertSee('سجل دخولك الآن');

        // Authenticated non-owner user sees dashboard link instead of login prompt
        $this->actingAs($otherUser)
            ->get(route('sites.show', $suspendedSite->slug))
            ->assertStatus(200)
            ->assertDontSee('سجل دخولك الآن')
            ->assertSee('العودة إلى لوحة التحكم');

        // Custom page uses bg-primary fallback & section links
        [, $activeSite] = $this->createTenant('s3@test.sa', 'active-shop');
        $page = Page::create([
            'site_id' => $activeSite->id,
            'title' => 'من نحن التفصيلي',
            'slug' => 'about-us',
            'content' => '<p>تفاصيل الشركة</p>',
            'is_published' => true,
        ]);

        $this->get(route('sites.page', [$activeSite->slug, $page->slug]))
            ->assertStatus(200)
            ->assertSee('bg-primary', false)
            ->assertSee('#about')
            ->assertSee('#products')
            ->assertSee('#contact');
    }

    public function test_admin_custom_code_and_branding_permissions_are_enforced_in_editor_and_storefront(): void
    {
        [$owner, $site] = $this->createTenant('codeperm@test.sa', 'code-perm-shop', [
            'allow_custom_css' => true,
            'allow_custom_js' => false,
            'hide_platform_branding' => false,
        ]);

        // 1. Custom JS is ignored when allow_custom_js is false, while CSS is sanitized & saved
        $this->actingAs($owner)->postJson(route('tenant.site.update'), [
            'has_custom_code_settings' => 1,
            'custom_css' => '.custom-marker { color: #111; }</style><script>alert(1)',
            'custom_js' => 'window.__blockedCustomJs = true;',
        ])->assertStatus(200);

        $site->refresh();
        $this->assertStringContainsString('.custom-marker { color: #111; }', $site->custom_css);
        $this->assertStringNotContainsString('</style', $site->custom_css);
        $this->assertSame('', $site->custom_js);

        $html = $this->get(route('sites.show', $site->slug))->assertStatus(200)->getContent();
        $this->assertStringContainsString('id="merchant-custom-css"', $html);
        $this->assertStringNotContainsString('id="merchant-custom-js"', $html);
        $this->assertStringContainsString('id="refak-platform-badge"', $html);

        // 2. Super Admin enables allow_custom_js & hide_platform_branding, disables allow_custom_css
        $site->update([
            'allow_custom_css' => false,
            'allow_custom_js' => true,
            'hide_platform_branding' => true,
        ]);

        $this->actingAs($owner)->postJson(route('tenant.site.update'), [
            'has_custom_code_settings' => 1,
            'custom_js' => '<script>window.__allowedCustomJs = 42;</script>',
        ])->assertStatus(200);

        $site->refresh();
        $this->assertSame('', $site->custom_css);
        $this->assertSame('window.__allowedCustomJs = 42;', $site->custom_js);

        $html2 = $this->get(route('sites.show', $site->slug))->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('id="merchant-custom-css"', $html2);
        $this->assertStringContainsString('id="merchant-custom-js"', $html2);
        $this->assertStringContainsString('window.__allowedCustomJs = 42;', $html2);
        $this->assertStringNotContainsString('id="refak-platform-badge"', $html2);
    }

    public function test_dynamic_currency_and_restaurant_coupons_and_order_email_notification(): void
    {
        Mail::fake();

        [$owner, $site] = $this->createTenant('restcurr@test.sa', 'rest-curr-shop', [
            'theme' => 'restaurant',
            'custom_fields' => [
                'commerce' => [
                    'cart_enabled' => true,
                    'delivery_fee' => 20,
                    'free_delivery_over' => 300,
                    'currency' => 'ج.م',
                    'coupons' => [
                        ['code' => 'REST20', 'type' => 'percent', 'value' => 20, 'active' => true],
                    ],
                ],
            ],
        ]);

        $product = Product::create([
            'site_id' => $site->id,
            'name' => 'وجبة مشويات',
            'price' => 200,
            'is_available' => true,
        ]);
        $product->setRelation('site', $site);
        $this->assertSame('200 ج.م', $product->formatted_price);
        $this->assertSame('EGP', $site->currency_iso_code);

        // Restaurant storefront uses dynamic currency & JSON-LD EGP
        $html = $this->get(route('sites.show', $site->slug))->assertStatus(200)->getContent();
        $this->assertStringContainsString('200 ج.م', $html);
        $this->assertStringContainsString('"priceCurrency": "EGP"', $html);
        $this->assertStringContainsString('restCouponInput', $html);

        // Store order on restaurant applies coupon + delivery and dispatches NewOrderNotification
        $orderRes = $this->postJson(route('sites.orders.store', $site->slug), [
            'items' => [['id' => $product->id, 'qty' => 1]],
            'coupon_code' => 'REST20',
            'customer_name' => 'محمود',
            'customer_phone' => '01000000001',
        ]);

        // 200 - 20% (40) = 160 + 20 delivery = 180
        $orderRes->assertStatus(201)
            ->assertJsonPath('subtotal', 200)
            ->assertJsonPath('discount_amount', 40)
            ->assertJsonPath('delivery_fee', 20)
            ->assertJsonPath('total', 180)
            ->assertJsonPath('currency', 'ج.م');

        Mail::assertQueued(NewOrderNotification::class, function ($mail) use ($site, $owner) {
            return $mail->site->id === $site->id && $mail->hasTo($owner->email);
        });
    }

    public function test_merchant_with_multiple_stores_can_switch_active_store_with_isolation(): void
    {
        [$owner, $site1] = $this->createTenant('multi@test.sa', 'multi-first', [
            'business_name' => 'المتجر الأول',
        ]);

        $site2 = Site::create([
            'user_id' => $owner->id,
            'business_name' => 'المتجر الثاني',
            'business_type' => 'corporate',
            'slug' => 'multi-second',
            'subdomain' => 'multi-second',
            'theme' => 'corporate',
            'is_published' => true,
            'subscription_status' => 'active',
            'plan' => 'lifetime',
        ]);

        [, $strangerSite] = $this->createTenant('stranger@test.sa', 'stranger-store');

        // Default shows one store and renders switcher
        $this->actingAs($owner)
            ->get(route('tenant.dashboard'))
            ->assertStatus(200)
            ->assertSee('التبديل بين متاجرك (2)');

        // Switch to site1 explicitly
        $this->actingAs($owner)
            ->post(route('tenant.site.switch'), ['site_id' => $site1->id])
            ->assertRedirect();

        $this->actingAs($owner)
            ->get(route('tenant.editor'))
            ->assertStatus(200)
            ->assertSee('المتجر الأول');

        // Switch to site2
        $this->actingAs($owner)
            ->post(route('tenant.site.switch'), ['site_id' => $site2->id])
            ->assertRedirect();

        $this->actingAs($owner)
            ->get(route('tenant.editor'))
            ->assertStatus(200)
            ->assertSee('المتجر الثاني');

        // Cannot switch to another merchant's store
        $this->actingAs($owner)
            ->post(route('tenant.site.switch'), ['site_id' => $strangerSite->id])
            ->assertStatus(404);
    }
}
