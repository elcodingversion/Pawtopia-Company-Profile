<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Info;
use App\Models\Review;
use App\Models\Service;
use App\Models\SocialMedia;
use App\Models\Staff;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class ContentController extends Controller
{
    public function index(string $type): View
    {
        $catalog = $this->catalog($type);
        $modelClass = $catalog['model'];
        $query = $modelClass::query();

        if ($type === 'articles') {
            $query->with('category');
        }

        if ($type === 'article-categories') {
            $query->withCount('articles');
        }

        return view('admin.content.index', [
            'title' => $catalog['label'].' - Admin PawTopia',
            'type' => $type,
            'catalog' => $catalog,
            'records' => $query->orderBy('sort_order')->orderByDesc('id')->paginate(10),
        ]);
    }

    public function create(string $type): View
    {
        $catalog = $this->catalog($type);

        return view('admin.content.form', [
            'title' => 'Tambah '.$catalog['label'].' - Admin PawTopia',
            'type' => $type,
            'catalog' => $catalog,
            'record' => null,
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $catalog = $this->catalog($type);
        $modelClass = $catalog['model'];
        $payload = $this->validatedPayload($request, $type, $catalog);

        $modelClass::query()->create($payload);

        return redirect()
            ->route('admin.content.index', $type)
            ->with('status', $catalog['label'].' berhasil ditambahkan.');
    }

    public function edit(string $type, int $record): View
    {
        $catalog = $this->catalog($type);
        $modelClass = $catalog['model'];

        return view('admin.content.form', [
            'title' => 'Ubah '.$catalog['label'].' - Admin PawTopia',
            'type' => $type,
            'catalog' => $catalog,
            'record' => $modelClass::query()->findOrFail($record),
        ]);
    }

    public function update(Request $request, string $type, int $record): RedirectResponse
    {
        $catalog = $this->catalog($type);
        $modelClass = $catalog['model'];
        $model = $modelClass::query()->findOrFail($record);
        $model->update($this->validatedPayload($request, $type, $catalog, $model));

        return redirect()
            ->route('admin.content.index', $type)
            ->with('status', $catalog['label'].' berhasil diperbarui.');
    }

    public function destroy(string $type, int $record): RedirectResponse
    {
        $catalog = $this->catalog($type);
        $modelClass = $catalog['model'];
        $modelClass::query()->findOrFail($record)->delete();

        return redirect()
            ->route('admin.content.index', $type)
            ->with('status', $catalog['label'].' berhasil dihapus.');
    }

    private function catalog(string $type): array
    {
        $catalog = [
            'article-categories' => [
                'label' => 'Kategori Artikel',
                'model' => ArticleCategory::class,
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama'],
                    ['key' => 'slug', 'label' => 'Slug'],
                    ['key' => 'articles_count', 'label' => 'Jumlah Artikel'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama kategori', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
            'articles' => [
                'label' => 'Artikel',
                'model' => Article::class,
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul'],
                    ['key' => 'category.name', 'label' => 'Kategori'],
                    ['key' => 'is_published', 'label' => 'Status'],
                    ['key' => 'published_at', 'label' => 'Tanggal terbit'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true],
                    ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'required' => true],
                    ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'required' => true],
                    ['name' => 'content', 'label' => 'Isi artikel', 'type' => 'textarea', 'required' => true],
                    ['name' => 'published_at', 'label' => 'Tanggal dan waktu terbit', 'type' => 'datetime-local'],
                    ['name' => 'is_published', 'label' => 'Tampilkan di website', 'type' => 'checkbox'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
            'reviews' => [
                'label' => 'Ulasan',
                'model' => Review::class,
                'columns' => [
                    ['key' => 'quote', 'label' => 'Ulasan'],
                    ['key' => 'author', 'label' => 'Nama'],
                    ['key' => 'role', 'label' => 'Keterangan'],
                    ['key' => 'is_active', 'label' => 'Status'],
                ],
                'fields' => [
                    ['name' => 'quote', 'label' => 'Isi ulasan', 'type' => 'textarea', 'required' => true],
                    ['name' => 'author', 'label' => 'Nama pemberi ulasan', 'type' => 'text', 'required' => true],
                    ['name' => 'role', 'label' => 'Jabatan / jenis usaha', 'type' => 'text', 'required' => true],
                    ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
            'services' => [
                'label' => 'Layanan',
                'model' => Service::class,
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama layanan'],
                    ['key' => 'description', 'label' => 'Deskripsi'],
                    ['key' => 'is_active', 'label' => 'Status'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama layanan', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
                    ['name' => 'features', 'label' => 'Fitur layanan (satu per baris)', 'type' => 'textarea'],
                    ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
            'infos' => [
                'label' => 'Informasi Situs',
                'model' => Info::class,
                'columns' => [
                    ['key' => 'label', 'label' => 'Nama informasi'],
                    ['key' => 'setting_key', 'label' => 'Kunci'],
                    ['key' => 'section', 'label' => 'Bagian'],
                    ['key' => 'is_active', 'label' => 'Status'],
                ],
                'fields' => [
                    ['name' => 'section', 'label' => 'Bagian', 'type' => 'select', 'required' => true],
                    ['name' => 'setting_key', 'label' => 'Kunci unik', 'type' => 'text', 'required' => true],
                    ['name' => 'label', 'label' => 'Nama informasi', 'type' => 'text', 'required' => true],
                    ['name' => 'value', 'label' => 'Isi informasi', 'type' => 'textarea', 'required' => true],
                    ['name' => 'is_active', 'label' => 'Gunakan di website', 'type' => 'checkbox'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
            'staff' => [
                'label' => 'Tim',
                'model' => Staff::class,
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama'],
                    ['key' => 'role', 'label' => 'Posisi'],
                    ['key' => 'is_founder', 'label' => 'Pendiri'],
                    ['key' => 'is_active', 'label' => 'Status'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                    ['name' => 'role', 'label' => 'Posisi', 'type' => 'text', 'required' => true],
                    ['name' => 'bio', 'label' => 'Biografi', 'type' => 'textarea', 'required' => true],
                    ['name' => 'initials', 'label' => 'Inisial avatar', 'type' => 'text'],
                    ['name' => 'is_founder', 'label' => 'Tandai sebagai pendiri', 'type' => 'checkbox'],
                    ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
            'social-media' => [
                'label' => 'Sosial Media',
                'model' => SocialMedia::class,
                'columns' => [
                    ['key' => 'platform', 'label' => 'Platform'],
                    ['key' => 'url', 'label' => 'URL'],
                    ['key' => 'is_active', 'label' => 'Status'],
                ],
                'fields' => [
                    ['name' => 'platform', 'label' => 'Platform', 'type' => 'text', 'required' => true],
                    ['name' => 'url', 'label' => 'URL profil', 'type' => 'url', 'required' => true],
                    ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox'],
                    ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true],
                ],
            ],
        ];

        abort_unless(isset($catalog[$type]), 404);

        if ($type === 'articles') {
            foreach ($catalog[$type]['fields'] as &$field) {
                if ($field['name'] === 'category_id') {
                    $field['options'] = ArticleCategory::query()->orderBy('name')->pluck('name', 'id');
                }
            }

            unset($field);
        }

        if ($type === 'infos') {
            foreach ($catalog[$type]['fields'] as &$field) {
                if ($field['name'] === 'section') {
                    $field['options'] = [
                        'company' => 'Perusahaan',
                        'contact' => 'Kontak',
                    ];
                }
            }

            unset($field);
        }

        return $catalog[$type];
    }

    private function validatedPayload(Request $request, string $type, array $catalog, ?Model $record = null): array
    {
        $slugRule = match ($type) {
            'article-categories' => $this->uniqueRule('article_categories', $record),
            'articles' => $this->uniqueRule('articles', $record),
            'services' => $this->uniqueRule('services', $record),
            default => null,
        };

        $rules = match ($type) {
            'article-categories' => [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', 'alpha_dash', $slugRule],
                'description' => ['nullable', 'string'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            'articles' => [
                'category_id' => ['required', 'exists:article_categories,id'],
                'title' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', 'alpha_dash', $slugRule],
                'excerpt' => ['required', 'string', 'max:500'],
                'content' => ['required', 'string'],
                'published_at' => ['nullable', 'date'],
                'is_published' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            'reviews' => [
                'quote' => ['required', 'string'],
                'author' => ['required', 'string', 'max:255'],
                'role' => ['required', 'string', 'max:255'],
                'is_active' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            'services' => [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', 'alpha_dash', $slugRule],
                'description' => ['required', 'string'],
                'features' => ['nullable', 'string'],
                'is_active' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            'infos' => [
                'section' => ['required', Rule::in(['company', 'contact'])],
                'setting_key' => ['required', 'string', 'max:255', 'alpha_dash', $this->uniqueRule('infos', $record, 'setting_key')],
                'label' => ['required', 'string', 'max:255'],
                'value' => ['required', 'string'],
                'is_active' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            'staff' => [
                'name' => ['required', 'string', 'max:255'],
                'role' => ['required', 'string', 'max:255'],
                'bio' => ['required', 'string'],
                'initials' => ['nullable', 'string', 'max:8'],
                'is_founder' => ['sometimes', 'boolean'],
                'is_active' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            'social-media' => [
                'platform' => ['required', 'string', 'max:255'],
                'url' => ['required', 'url', 'max:255'],
                'is_active' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
        };

        $payload = $request->validate($rules);

        foreach ($catalog['fields'] as $field) {
            if ($field['type'] === 'checkbox') {
                $payload[$field['name']] = $request->boolean($field['name']);
            }
        }

        if ($type === 'services') {
            $features = trim($payload['features'] ?? '');
            $payload['features'] = $features === ''
                ? []
                : array_values(array_filter(array_map('trim', preg_split('/\R/u', $features) ?: [])));
        }

        return $payload;
    }

    private function uniqueRule(string $table, ?Model $record, string $column = 'slug'): Unique
    {
        $rule = Rule::unique($table, $column);

        if ($record !== null) {
            $rule->ignore($record->getKey());
        }

        return $rule;
    }
}
