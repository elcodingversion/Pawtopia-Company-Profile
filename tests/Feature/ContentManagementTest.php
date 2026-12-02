<?php

use App\Filament\Resources\ArticleCategories\ArticleCategoryResource;
use App\Filament\Resources\ArticleCategories\Pages\CreateArticleCategory;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Infos\Pages\CreateInfo;
use App\Filament\Resources\Infos\Pages\ManageInfos;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\SocialMedia\Pages\EditSocialMedia;
use App\Filament\Resources\SocialMedia\Pages\ViewSocialMedia;
use App\Filament\Resources\Staff\Pages\EditStaff;
use App\Filament\Resources\Staff\Pages\ViewStaff;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Info;
use App\Models\Review;
use App\Models\Service;
use App\Models\SocialMedia;
use App\Models\Staff;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('article categories appear beneath article in the admin navigation', function () {
    expect(ArticleCategoryResource::getNavigationParentItem())->toBe('Article');
});

test('content seeder fills the content tables and public pages use the seeded content', function () {
    $this->seed(ContentSeeder::class);
    $this->seed(ContentSeeder::class);

    expect(ArticleCategory::query()->count())->toBe(4)
        ->and(Article::query()->count())->toBe(8)
        ->and(Service::query()->count())->toBe(6);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Setup AI')
        ->assertSee('Pemilik Toko Online');

    $this->get(route('article'))
        ->assertOk()
        ->assertSee('Menjaga Data Saat Memakai AI')
        ->assertSee('Keamanan Data');

    $this->get(route('article.show', 'memilih-website-untuk-bisnis-kecil'))
        ->assertOk()
        ->assertSee('Memilih Website untuk Bisnis Kecil');

    $this->get(route('aboutus'))
        ->assertOk()
        ->assertSee('Maulana Yusup')
        ->assertSee('Staf Dummy 1')
        ->assertSee('Instagram');
});

test('administrators can access all Filament content resources', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    foreach ([
        '/admin/article-categories',
        '/admin/articles',
        '/admin/reviews',
        '/admin/services',
        '/admin/infos',
        '/admin/staff',
        '/admin/social-media',
    ] as $path) {
        $this->actingAs($admin)->get($path)->assertOk();
    }

    $member = User::factory()->create();

    $this->actingAs($member)
        ->get('/admin/articles')
        ->assertForbidden();
});

test('administrators can create articles through the Filament resource', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $category = ArticleCategory::factory()->create();
    $this->actingAs($admin);

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'category_id' => $category->id,
            'title' => 'Artikel Filament',
            'slug' => 'artikel-filament',
            'excerpt' => 'Ringkasan artikel dari panel Filament.',
            'content' => 'Isi artikel dari panel Filament.',
            'published_at' => now()->format('Y-m-d H:i:s'),
            'is_published' => true,
            'sort_order' => 0,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('articles', [
        'title' => 'Artikel Filament',
        'slug' => 'artikel-filament',
        'category_id' => $category->id,
        'is_published' => true,
    ]);

    $article = Article::query()->where('slug', 'artikel-filament')->firstOrFail();

    Livewire::test(EditArticle::class, ['record' => $article->getKey()])
        ->fillForm(['title' => 'Artikel Diperbarui'])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('articles', [
        'id' => $article->id,
        'title' => 'Artikel Diperbarui',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Artikel Diperbarui');
});

test('administrators can create article categories through the Filament resource', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $this->actingAs($admin);

    Livewire::test(CreateArticleCategory::class)
        ->fillForm([
            'name' => 'Kategori Baru',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('article_categories', [
        'name' => 'Kategori Baru',
        'slug' => 'kategori-baru',
    ]);
});

test('administrators can view article categories and articles with their details', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $category = ArticleCategory::factory()->create(['name' => 'Kategori Detail']);
    $article = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Nama Artikel Detail',
        'slug' => 'nama-artikel-detail',
        'excerpt' => 'Deskripsi artikel detail.',
    ]);

    $this->actingAs($admin)
        ->get('/admin/article-categories/create')
        ->assertOk()
        ->assertSeeText('Nama kategori')
        ->assertDontSeeText('Slug URL')
        ->assertDontSeeText('Urutan tampil')
        ->assertDontSeeText('Deskripsi');

    $this->get('/admin/articles/create')
        ->assertOk()
        ->assertSeeText('Slug artikel')
        ->assertSeeText('Nama artikel')
        ->assertSeeText('Kategori artikel')
        ->assertSeeText('Deskripsi artikel');

    $this->get('/admin/articles')
        ->assertOk()
        ->assertSeeText('Slug artikel')
        ->assertSeeText('Nama artikel')
        ->assertSeeText('ID kategori')
        ->assertDontSeeText('Tayang')
        ->assertDontSeeText('Tanggal terbit')
        ->assertDontSeeText('Urutan');

    $this->get("/admin/article-categories/{$category->id}")
        ->assertOk()
        ->assertSeeText('Kategori Detail')
        ->assertSeeText('Jumlah artikel')
        ->assertSeeText('1')
        ->assertSeeText('Dibuat pada')
        ->assertSeeText('Diperbarui pada');

    $this->get("/admin/articles/{$article->id}")
        ->assertOk()
        ->assertSeeText('nama-artikel-detail')
        ->assertSeeText('Nama Artikel Detail')
        ->assertSeeText('Deskripsi artikel detail.')
        ->assertSeeText((string) $category->id)
        ->assertSeeText('Dibuat pada')
        ->assertSeeText('Diperbarui pada');
});

test('administrators see selected company info and full details in the view page', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $companyName = Info::factory()->create([
        'setting_key' => 'company_name',
        'label' => 'Nama perusahaan',
        'value' => 'SIAP.AI',
    ]);
    $founderPhoto = Info::factory()->create([
        'section' => 'founder',
        'setting_key' => 'founder_photo',
        'label' => 'Foto pendiri',
        'value' => '',
    ]);
    Info::factory()->create([
        'section' => 'contact',
        'setting_key' => 'contact_email',
        'label' => 'Email kontak',
    ]);
    Staff::factory()->create([
        'is_founder' => true,
        'bio' => 'Deskripsi pendiri untuk halaman info.',
    ]);

    $this->actingAs($admin)
        ->get('/admin/infos')
        ->assertOk()
        ->assertSeeText('Company name')
        ->assertSeeText('Company desc')
        ->assertSeeText('Company address')
        ->assertSeeText('Company visi')
        ->assertSeeText('Company misi')
        ->assertSeeText('Company no telp')
        ->assertSeeText('Foto pendiri')
        ->assertSeeText('Company founder desc')
        ->assertSeeText('Search')
        ->assertDontSeeText('Email kontak')
        ->assertDontSeeText('Kunci')
        ->assertDontSeeText('Bagian')
        ->assertDontSeeText('Urutan tampil');

    $this->get("/admin/infos/{$companyName->id}")
        ->assertOk()
        ->assertSeeText('Company name')
        ->assertSeeText('SIAP.AI')
        ->assertSeeText('Dibuat pada')
        ->assertSeeText('Diperbarui pada');

    $this->get("/admin/infos/{$founderPhoto->id}")
        ->assertOk()
        ->assertSeeText('Company founder desc')
        ->assertSeeText('Deskripsi pendiri untuk halaman info.');
});

test('administrators can add company info and edit or delete the company profile', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    Staff::factory()->create([
        'is_founder' => true,
        'bio' => 'Bio pendiri lama.',
    ]);

    $this->actingAs($admin);

    Livewire::test(CreateInfo::class)
        ->fillForm([
            'company_name' => 'Perusahaan Baru',
            'company_description' => 'Deskripsi perusahaan baru.',
            'company_address' => 'Alamat perusahaan baru.',
            'company_vision' => 'Visi perusahaan baru.',
            'company_mission' => "Misi satu.\nMisi dua.",
            'company_phone' => '081234567890',
            'founder_photo' => '',
            'founder_description' => 'Bio pendiri baru.',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('infos', [
        'setting_key' => 'company_name',
        'value' => 'Perusahaan Baru',
    ]);

    $profileData = [
        'company_name' => 'Perusahaan Diperbarui',
        'company_description' => 'Deskripsi perusahaan diperbarui.',
        'company_address' => 'Alamat perusahaan baru.',
        'company_vision' => 'Visi perusahaan baru.',
        'company_mission' => "Misi satu.\nMisi dua.",
        'company_phone' => '081234567890',
        'founder_photo' => '',
        'founder_description' => 'Bio pendiri baru.',
    ];

    Livewire::test(ManageInfos::class)
        ->assertTableActionExists('edit')
        ->assertTableActionExists('delete');

    $companyName = Info::query()->where('setting_key', 'company_name')->firstOrFail();

    Livewire::test(ManageInfos::class)
        ->callTableAction('edit', $companyName->id, $profileData)
        ->assertHasNoTableActionErrors();

    $this->assertDatabaseHas('infos', [
        'setting_key' => 'company_name',
        'value' => 'Perusahaan Diperbarui',
    ]);
    $this->assertDatabaseHas('infos', [
        'setting_key' => 'company_mission_2',
        'value' => 'Misi dua.',
    ]);
    expect(Staff::query()->where('is_founder', true)->value('bio'))->toBe('Bio pendiri baru.');

    Livewire::test(ManageInfos::class)
        ->callTableAction('delete', $companyName->id);

    $this->assertDatabaseMissing('infos', ['setting_key' => 'company_name']);
    $this->assertDatabaseMissing('infos', ['setting_key' => 'contact_phone']);
});

test('Info list provides a create button when a company profile already exists', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $companyName = Info::factory()->create([
        'setting_key' => 'company_name',
        'label' => 'Nama perusahaan',
        'value' => 'Nama Lama',
    ]);

    $this->actingAs($admin)
        ->get('/admin/infos')
        ->assertOk()
        ->assertSee('/admin/infos/create')
        ->assertSee("/admin/infos/{$companyName->id}");

    $this->get('/admin/infos/create')
        ->assertOk()
        ->assertSeeText('Company name')
        ->assertSeeText('Company desc')
        ->assertSeeText('Company address')
        ->assertSeeText('Company visi')
        ->assertSeeText('Company misi')
        ->assertSeeText('Company no telp')
        ->assertSeeText('Foto pendiri')
        ->assertSeeText('Company founder desc')
        ->assertDontSeeText('Kunci unik');

    $this->get('/admin/infos/create')
        ->assertOk()
        ->assertDontSee('Nama Lama');
});

test('creating a second company info profile does not overwrite existing data', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    Info::factory()->create([
        'setting_key' => 'company_name',
        'value' => 'Nama Lama',
    ]);

    Livewire::actingAs($admin)
        ->test(CreateInfo::class)
        ->fillForm([
            'company_name' => 'Nama Baru',
            'company_description' => 'Deskripsi baru.',
            'company_address' => 'Alamat baru.',
            'company_vision' => 'Visi baru.',
            'company_mission' => '',
            'company_phone' => '081234567890',
            'founder_photo' => '',
            'founder_description' => '',
        ])
        ->call('create')
        ->assertHasErrors(['company_name']);

    $this->assertDatabaseHas('infos', [
        'setting_key' => 'company_name',
        'value' => 'Nama Lama',
    ]);
});

test('administrators can manage service features through the Filament resource', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $this->actingAs($admin);

    Livewire::test(CreateService::class)
        ->fillForm([
            'name' => 'Layanan Baru',
            'slug' => 'layanan-baru',
            'description' => 'Deskripsi layanan baru.',
            'features' => ['Fitur pertama', 'Fitur kedua'],
            'is_active' => true,
            'sort_order' => 0,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $service = Service::query()->where('slug', 'layanan-baru')->firstOrFail();

    expect($service->features)->toBe(['Fitur pertama', 'Fitur kedua']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Layanan Baru')
        ->assertSee('Fitur kedua');
});

test('service list shows each service name with its edit action', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $webDevelopment = Service::factory()->create(['name' => 'Web Development']);
    $aiSetup = Service::factory()->create(['name' => 'AI Setup']);
    $dataAnalyst = Service::factory()->create(['name' => 'Data Analyst']);

    $this->actingAs($admin)
        ->get('/admin/services')
        ->assertOk()
        ->assertSeeText('Service Name')
        ->assertSeeText('Web Development')
        ->assertSeeText('AI Setup')
        ->assertSeeText('Data Analyst')
        ->assertDontSeeText('Deskripsi')
        ->assertDontSeeText('Aktif')
        ->assertDontSeeText('Urutan')
        ->assertSee(EditService::getUrl(['record' => $webDevelopment]))
        ->assertSee(EditService::getUrl(['record' => $aiSetup]))
        ->assertSee(EditService::getUrl(['record' => $dataAnalyst]));
});

test('service edit changes only the name and content', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $service = Service::factory()->create([
        'name' => 'Layanan Lama',
        'slug' => 'layanan-lama',
        'description' => 'Konten lama.',
        'features' => ['Fitur lama'],
        'is_active' => false,
        'sort_order' => 4,
    ]);

    $this->actingAs($admin)
        ->get(EditService::getUrl(['record' => $service]))
        ->assertOk()
        ->assertSeeText('Service Name')
        ->assertSeeText('Service Content')
        ->assertDontSeeText('Slug URL')
        ->assertDontSeeText('Fitur layanan')
        ->assertDontSeeText('Tampilkan di website')
        ->assertDontSeeText('Urutan tampil');

    Livewire::test(EditService::class, ['record' => $service->getKey()])
        ->fillForm([
            'name' => 'Layanan Baru',
            'description' => 'Konten baru.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'name' => 'Layanan Baru',
        'slug' => 'layanan-lama',
        'description' => 'Konten baru.',
        'features' => json_encode(['Fitur lama']),
        'is_active' => false,
        'sort_order' => 4,
    ]);
});

test('staff list and view show staff name and position while edit exposes the full form', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $staff = Staff::factory()->create([
        'name' => 'Nama Staff',
        'role' => 'Posisi Staff',
        'bio' => 'Biografi yang tetap tersimpan.',
        'is_founder' => true,
        'is_active' => true,
        'sort_order' => 2,
    ]);

    $this->actingAs($admin)
        ->get('/admin/staff')
        ->assertOk()
        ->assertSeeText('Staff Name')
        ->assertSeeText('Staff Position')
        ->assertDontSeeText('Foto')
        ->assertDontSeeText('Pendiri')
        ->assertDontSeeText('Aktif')
        ->assertDontSeeText('Urutan')
        ->assertSee('fi-body-has-sidebar-fully-collapsible-on-desktop')
        ->assertSee(ViewStaff::getUrl(['record' => $staff]))
        ->assertSee(EditStaff::getUrl(['record' => $staff]));

    $this->get(EditStaff::getUrl(['record' => $staff]))
        ->assertOk()
        ->assertSeeText('Nama')
        ->assertSeeText('Posisi')
        ->assertSeeText('Biografi')
        ->assertSeeText('Inisial avatar')
        ->assertSeeText('Foto')
        ->assertSeeText('Pendiri')
        ->assertSeeText('Tampilkan di website')
        ->assertSeeText('Urutan tampil');

    $this->get(ViewStaff::getUrl(['record' => $staff]))
        ->assertOk()
        ->assertSeeText('Nama Staff')
        ->assertSeeText('Posisi Staff')
        ->assertDontSeeText('Biografi yang tetap tersimpan.');

    Livewire::test(EditStaff::class, ['record' => $staff->getKey()])
        ->fillForm([
            'name' => 'Nama Staff Diperbarui',
            'role' => 'Posisi Baru',
            'bio' => 'Biografi yang diperbarui.',
            'initials' => 'NS',
            'is_founder' => false,
            'is_active' => false,
            'sort_order' => 3,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('staff', [
        'id' => $staff->id,
        'name' => 'Nama Staff Diperbarui',
        'role' => 'Posisi Baru',
        'bio' => 'Biografi yang diperbarui.',
        'initials' => 'NS',
        'is_founder' => false,
        'is_active' => false,
        'sort_order' => 3,
    ]);
});

test('social media list edit and view show only icon name and link', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $socialMedia = SocialMedia::factory()->create([
        'platform' => 'Instagram',
        'url' => 'https://instagram.com/siap.ai',
        'is_active' => false,
        'sort_order' => 4,
    ]);

    $this->actingAs($admin)
        ->get('/admin/social-media')
        ->assertOk()
        ->assertSeeText('Social Media Icon')
        ->assertSeeText('Social Media Name')
        ->assertSeeText('Social Media Link')
        ->assertSeeText('IN')
        ->assertDontSeeText('Aktif')
        ->assertDontSeeText('Urutan')
        ->assertSee(ViewSocialMedia::getUrl(['record' => $socialMedia]))
        ->assertSee(EditSocialMedia::getUrl(['record' => $socialMedia]));

    $this->get(EditSocialMedia::getUrl(['record' => $socialMedia]))
        ->assertOk()
        ->assertSeeText('Social Media Icon')
        ->assertSeeText('Social Media Name')
        ->assertSeeText('Social Media Link')
        ->assertSeeText('IN')
        ->assertDontSeeText('Tampilkan di website')
        ->assertDontSeeText('Urutan tampil');

    $this->get(ViewSocialMedia::getUrl(['record' => $socialMedia]))
        ->assertOk()
        ->assertSeeText('Social Media Icon')
        ->assertSeeText('Social Media Name')
        ->assertSeeText('Social Media Link')
        ->assertSeeText('IN')
        ->assertSeeText('Instagram')
        ->assertSeeText('https://instagram.com/siap.ai')
        ->assertDontSeeText('Tampilkan di website')
        ->assertDontSeeText('Urutan');

    Livewire::test(EditSocialMedia::class, ['record' => $socialMedia->getKey()])
        ->fillForm([
            'platform' => 'Instagram Updated',
            'url' => 'https://instagram.com/siap-updated',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('social_media', [
        'id' => $socialMedia->id,
        'platform' => 'Instagram Updated',
        'url' => 'https://instagram.com/siap-updated',
        'is_active' => false,
        'sort_order' => 4,
    ]);
});

test('review list and form show only the requested review fields', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    Review::factory()->create([
        'author' => 'Nama Reviewer',
        'role' => 'Posisi Reviewer',
        'quote' => 'Isi ulasan reviewer.',
    ]);

    $this->actingAs($admin)
        ->get('/admin/reviews')
        ->assertOk()
        ->assertSeeText('Review Name')
        ->assertSeeText('Review Position')
        ->assertDontSeeText('Aktif')
        ->assertDontSeeText('Urutan');

    $this->get('/admin/reviews/create')
        ->assertOk()
        ->assertSeeText('Review Name')
        ->assertSeeText('Review Position')
        ->assertSeeText('Review Content')
        ->assertDontSeeText('Tampilkan di website')
        ->assertDontSeeText('Urutan tampil');
});

test('all Filament content resources use separate create and edit pages', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $this->actingAs($admin);

    $records = [
        'article-categories' => ArticleCategory::factory()->create(),
        'articles' => Article::factory()->create(),
        'infos' => Info::factory()->create([
            'setting_key' => 'company_name',
            'label' => 'Nama perusahaan',
        ]),
        'reviews' => Review::factory()->create(),
        'services' => Service::factory()->create(),
        'social-media' => SocialMedia::factory()->create(),
        'staff' => Staff::factory()->create(),
    ];

    foreach ($records as $type => $record) {
        $createUrl = "/admin/{$type}/create";
        $editUrl = "/admin/{$type}/{$record->getKey()}/edit";

        $this->get($createUrl)->assertOk();
        $this->get($editUrl)->assertOk();
        $listResponse = $this->get("/admin/{$type}")->assertOk();

        if ($type === 'infos') {
            $listResponse->assertSee("/admin/infos/{$record->getKey()}");
        } else {
            $listResponse
                ->assertSee($createUrl)
                ->assertSee($editUrl);
        }
    }
});
