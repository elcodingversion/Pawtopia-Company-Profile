<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Info;
use App\Models\Review;
use App\Models\Service;
use App\Models\SocialMedia;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Perawatan Hewan', 'slug' => 'perawatan-hewan', 'description' => 'Panduan kebutuhan dan perawatan hewan peliharaan.', 'sort_order' => 1],
            ['name' => 'Adopsi', 'slug' => 'adopsi-hewan', 'description' => 'Informasi mengadopsi hewan dengan bertanggung jawab.', 'sort_order' => 2],
            ['name' => 'Kesehatan Hewan', 'slug' => 'kesehatan-hewan', 'description' => 'Panduan dasar menjaga kesehatan hewan peliharaan.', 'sort_order' => 3],
            ['name' => 'Tips & Panduan', 'slug' => 'tips-perawatan', 'description' => 'Tips memilih perlengkapan dan merawat sahabat berbulu.', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            ArticleCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }

        $categoryIds = ArticleCategory::query()->pluck('id', 'slug');
        $articles = [
            [
                'category_id' => $categoryIds['tips-perawatan'],
                'title' => 'Panduan Memilih Makanan Hewan Peliharaan',
                'slug' => 'panduan-memilih-makanan-hewan',
                'excerpt' => 'Kenali kebutuhan nutrisi dan cara memilih makanan sesuai usia serta kondisi hewan.',
                'content' => 'Pilih makanan sesuai spesies, usia, ukuran, dan kondisi kesehatan hewan. Periksa petunjuk pemberian pada kemasan, sediakan air bersih, dan konsultasikan perubahan pola makan kepada dokter hewan.',
                'published_at' => '2026-11-12 09:00:00',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $categoryIds['kesehatan-hewan'],
                'title' => 'Menjaga Kesehatan Hewan Peliharaan',
                'slug' => 'menjaga-kesehatan-hewan-peliharaan',
                'excerpt' => 'Kebiasaan sederhana untuk mendukung kesehatan dan kenyamanan hewan setiap hari.',
                'content' => 'Jadwalkan pemeriksaan rutin dengan dokter hewan, ikuti panduan vaksinasi dan pencegahan parasit, jaga kebersihan tempat tinggal, dan perhatikan perubahan perilaku atau nafsu makan.',
                'published_at' => '2026-11-10 09:00:00',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => $categoryIds['adopsi-hewan'],
                'title' => 'Panduan Mengadopsi Hewan Peliharaan',
                'slug' => 'panduan-adopsi-hewan',
                'excerpt' => 'Hal yang perlu dipertimbangkan sebelum menyambut sahabat baru ke rumah.',
                'content' => 'Adopsi adalah komitmen jangka panjang. Pertimbangkan waktu, biaya, ruang, dan persetujuan seluruh anggota keluarga. Kenali kebutuhan hewan, siapkan perlengkapannya, dan minta informasi kesehatan sebelum membawanya pulang.',
                'published_at' => '2026-11-06 09:00:00',
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $categoryIds['adopsi-hewan'],
                'title' => 'Menyiapkan Rumah untuk Hewan Adopsi',
                'slug' => 'menyiapkan-rumah-untuk-hewan-adopsi',
                'excerpt' => 'Buat ruang aman dan tenang agar sahabat baru lebih nyaman saat beradaptasi.',
                'content' => 'Siapkan tempat istirahat yang tenang, makanan dan air, serta perlengkapan sesuai jenis hewan. Amankan kabel dan bahan berbahaya, lalu beri waktu bagi hewan untuk mengenali lingkungan barunya secara bertahap.',
                'published_at' => '2026-11-03 09:00:00',
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'category_id' => $categoryIds['tips-perawatan'],
                'title' => 'Perlengkapan Dasar Hewan Peliharaan',
                'slug' => 'perlengkapan-dasar-hewan-peliharaan',
                'excerpt' => 'Daftar kebutuhan awal untuk membantu hewan merasa aman dan nyaman di rumah.',
                'content' => 'Kebutuhan dasar dapat mencakup wadah makan dan minum, makanan yang sesuai, tempat istirahat, alat kebersihan, dan perlengkapan keamanan. Sesuaikan pilihan dengan spesies serta kebiasaan hewan.',
                'published_at' => '2026-10-31 09:00:00',
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'category_id' => $categoryIds['kesehatan-hewan'],
                'title' => 'Mengenal Tanda Hewan yang Sehat',
                'slug' => 'mengenal-tanda-hewan-sehat',
                'excerpt' => 'Amati kebiasaan, nafsu makan, dan kondisi tubuh hewan dari hari ke hari.',
                'content' => 'Setiap hewan memiliki kebiasaan yang berbeda. Perubahan pada aktivitas, nafsu makan, minum, atau perilaku dapat menjadi alasan untuk berkonsultasi dengan dokter hewan. Pemeriksaan profesional tetap diperlukan untuk menilai kondisi kesehatan.',
                'published_at' => '2026-10-28 09:00:00',
                'is_published' => true,
                'sort_order' => 6,
            ],
            [
                'category_id' => $categoryIds['perawatan-hewan'],
                'title' => 'Cara Merawat Anak Kucing di Rumah',
                'slug' => 'cara-merawat-anak-kucing',
                'excerpt' => 'Rutinitas dasar untuk membantu anak kucing merasa aman dan tumbuh dengan baik.',
                'content' => 'Sediakan makanan sesuai usia, air bersih, tempat istirahat yang hangat, dan area bermain yang aman. Buat rutinitas harian yang tenang serta bawa anak kucing ke dokter hewan untuk pemeriksaan dan saran perawatan.',
                'published_at' => '2026-10-24 09:00:00',
                'is_published' => true,
                'sort_order' => 7,
            ],
            [
                'category_id' => $categoryIds['adopsi-hewan'],
                'title' => 'Membantu Hewan Beradaptasi dengan Rumah Baru',
                'slug' => 'membantu-hewan-beradaptasi',
                'excerpt' => 'Berikan waktu, rutinitas, dan ruang aman selama sahabat baru mengenal rumahnya.',
                'content' => 'Biarkan hewan menjelajahi satu area yang tenang terlebih dahulu. Pertahankan rutinitas, sediakan tempat berlindung, dan kenalkan anggota keluarga secara perlahan. Jika muncul kekhawatiran kesehatan atau perilaku, mintalah saran profesional.',
                'published_at' => '2026-10-20 09:00:00',
                'is_published' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article,
            );
        }

        $services = [
            [
                'name' => 'Perlengkapan Hewan',
                'slug' => 'perlengkapan-hewan',
                'description' => 'Pilihan perlengkapan harian untuk membantu hewan peliharaan merasa nyaman dan aman.',
                'features' => ['Makanan dan camilan', 'Tempat tidur dan kandang', 'Mainan dan perlengkapan kebersihan'],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Adopsi Hewan',
                'slug' => 'adopsi-hewan',
                'description' => 'Pendampingan untuk membantu hewan menemukan keluarga yang siap merawatnya.',
                'features' => ['Mengenal karakter dan kebutuhan hewan', 'Persiapan keluarga dan rumah', 'Panduan masa adaptasi'],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Perawatan Harian',
                'slug' => 'perawatan-harian',
                'description' => 'Kebutuhan dasar untuk mendukung rutinitas perawatan hewan peliharaan.',
                'features' => ['Panduan kebersihan', 'Pilihan kebutuhan sesuai usia', 'Saran rutinitas perawatan'],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Kesehatan & Kebersihan',
                'slug' => 'kesehatan-kebersihan',
                'description' => 'Perlengkapan kebersihan dan informasi dasar untuk menjaga kenyamanan hewan.',
                'features' => ['Alat kebersihan', 'Perlengkapan grooming', 'Informasi pemeriksaan rutin'],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Konsultasi Perawatan',
                'slug' => 'konsultasi-perawatan',
                'description' => 'Bantuan memilih kebutuhan yang sesuai dengan kebiasaan dan jenis hewan Anda.',
                'features' => ['Diskusi kebutuhan hewan', 'Rekomendasi perlengkapan', 'Arahan perawatan dasar'],
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Dukungan Adopsi',
                'slug' => 'dukungan-adopsi',
                'description' => 'Informasi dan panduan awal agar keluarga siap menyambut sahabat baru.',
                'features' => ['Daftar persiapan rumah', 'Panduan masa adaptasi', 'Informasi kebutuhan awal'],
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                $service,
            );
        }

        $reviews = [
            ['quote' => 'Saya terbantu memilih perlengkapan yang sesuai untuk kucing di rumah.', 'author' => 'Pelanggan Contoh', 'role' => 'Pemilik Hewan', 'is_active' => true, 'sort_order' => 1],
            ['quote' => 'Informasi kebutuhan hewan dijelaskan dengan ramah dan mudah dipahami.', 'author' => 'Pelanggan Contoh', 'role' => 'Pelanggan Pet Shop', 'is_active' => true, 'sort_order' => 2],
            ['quote' => 'Proses mengenal calon sahabat baru terasa lebih tenang dan terarah.', 'author' => 'Pelanggan Contoh', 'role' => 'Calon Adopter', 'is_active' => true, 'sort_order' => 3],
            ['quote' => 'Pilihan perlengkapannya membantu kami menyiapkan rumah untuk anjing baru.', 'author' => 'Pelanggan Contoh', 'role' => 'Keluarga Adopter', 'is_active' => true, 'sort_order' => 4],
            ['quote' => 'Saya mendapat panduan awal yang berguna saat merawat anak kucing.', 'author' => 'Pelanggan Contoh', 'role' => 'Adopter', 'is_active' => true, 'sort_order' => 5],
        ];

        foreach ($reviews as $review) {
            Review::query()->updateOrCreate(
                ['role' => $review['role']],
                $review,
            );
        }

        $infos = [
            ['section' => 'company', 'setting_key' => 'company_name', 'label' => 'Nama perusahaan', 'value' => 'PawTopia', 'is_active' => true, 'sort_order' => 1],
            ['section' => 'company', 'setting_key' => 'company_description', 'label' => 'Deskripsi singkat', 'value' => 'Pet shop dan tempat adopsi hewan peliharaan yang mengutamakan kasih sayang serta tanggung jawab.', 'is_active' => true, 'sort_order' => 2],
            ['section' => 'company', 'setting_key' => 'company_story_1', 'label' => 'Cerita perusahaan 1', 'value' => 'PawTopia hadir dari kecintaan pada hewan dan keinginan agar setiap sahabat berbulu mendapat rumah yang penuh kasih. Kami percaya hubungan baik dimulai dari memahami kebutuhan dan karakter setiap hewan.', 'is_active' => true, 'sort_order' => 3],
            ['section' => 'company', 'setting_key' => 'company_story_2', 'label' => 'Cerita perusahaan 2', 'value' => 'Berbasis di Purwakarta, Jawa Barat, PawTopia menyediakan kebutuhan hewan peliharaan dan mendampingi proses adopsi. Kami mengutamakan kesehatan, kenyamanan, dan kesiapan keluarga dalam setiap langkah.', 'is_active' => true, 'sort_order' => 4],
            ['section' => 'company', 'setting_key' => 'company_location', 'label' => 'Lokasi perusahaan', 'value' => 'Purwakarta, Jawa Barat, Indonesia', 'is_active' => true, 'sort_order' => 5],
            ['section' => 'company', 'setting_key' => 'company_vision', 'label' => 'Visi', 'value' => 'Menjadi rumah yang ramah bagi hewan dan keluarga yang menyayanginya.', 'is_active' => true, 'sort_order' => 6],
            ['section' => 'founder', 'setting_key' => 'founder_photo', 'label' => 'Foto pendiri', 'value' => '', 'is_active' => true, 'sort_order' => 1],
            ['section' => 'company', 'setting_key' => 'company_mission_1', 'label' => 'Misi 1', 'value' => 'Membantu hewan peliharaan mendapatkan perawatan dan perlengkapan yang sesuai.', 'is_active' => true, 'sort_order' => 7],
            ['section' => 'company', 'setting_key' => 'company_mission_2', 'label' => 'Misi 2', 'value' => 'Mendampingi proses adopsi yang bertanggung jawab dan berpusat pada kesejahteraan hewan.', 'is_active' => true, 'sort_order' => 8],
            ['section' => 'company', 'setting_key' => 'company_mission_3', 'label' => 'Misi 3', 'value' => 'Berbagi informasi perawatan agar keluarga siap menyambut sahabat baru.', 'is_active' => true, 'sort_order' => 9],
            ['section' => 'contact', 'setting_key' => 'contact_email', 'label' => 'Email kontak', 'value' => 'halo@pawtopia.id', 'is_active' => true, 'sort_order' => 1],
            ['section' => 'contact', 'setting_key' => 'contact_phone', 'label' => 'Nomor WhatsApp', 'value' => '0812-3456-7890', 'is_active' => true, 'sort_order' => 2],
            ['section' => 'contact', 'setting_key' => 'contact_whatsapp_url', 'label' => 'URL WhatsApp', 'value' => 'https://wa.me/6281234567890', 'is_active' => true, 'sort_order' => 3],
        ];

        foreach ($infos as $info) {
            Info::query()->updateOrCreate(
                ['setting_key' => $info['setting_key']],
                $info,
            );
        }

        $staffMembers = [
            [
                'name' => 'Maulana Yusup',
                'role' => 'Pendiri PawTopia',
                'bio' => 'Mendirikan PawTopia dari kecintaan pada hewan dan komitmen untuk mendukung adopsi yang bertanggung jawab. Ia memastikan setiap keluarga mendapat informasi yang dibutuhkan sebelum menyambut sahabat baru.',
                'initials' => 'MY',
                'is_founder' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Tim Perawatan PawTopia',
                'role' => 'Pendamping Perawatan',
                'bio' => 'Membantu keluarga memahami kebutuhan dasar, kebersihan, dan kenyamanan hewan peliharaan.',
                'initials' => 'TP',
                'is_founder' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Tim Adopsi PawTopia',
                'role' => 'Pendamping Adopsi',
                'bio' => 'Mendampingi calon adopter mengenal karakter hewan dan mempersiapkan lingkungan rumah.',
                'initials' => 'TA',
                'is_founder' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Tim Layanan PawTopia',
                'role' => 'Layanan Pelanggan',
                'bio' => 'Membantu menjawab pertanyaan tentang produk, kebutuhan hewan, dan informasi adopsi.',
                'initials' => 'TL',
                'is_founder' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($staffMembers as $staffMember) {
            Staff::query()->updateOrCreate(
                ['name' => $staffMember['name']],
                $staffMember,
            );
        }

        $socialMediaAccounts = [
            ['platform' => 'Instagram', 'url' => 'https://instagram.com/pawtopia.id', 'is_active' => true, 'sort_order' => 1],
            ['platform' => 'Facebook', 'url' => 'https://facebook.com/pawtopia.id', 'is_active' => true, 'sort_order' => 2],
            ['platform' => 'TikTok', 'url' => 'https://tiktok.com/@pawtopia.id', 'is_active' => true, 'sort_order' => 3],
        ];

        foreach ($socialMediaAccounts as $socialMediaAccount) {
            SocialMedia::query()->updateOrCreate(
                ['platform' => $socialMediaAccount['platform']],
                $socialMediaAccount,
            );
        }
    }
}
