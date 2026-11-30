<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Position;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductVariantGeneratorService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Jabatan (Organizational Roles)
        $jabatanList = [
            [
                'name' => 'Store Manager / Kepala Butik',
                'description' => 'Memimpin seluruh operasional butik, strategi penjualan, pengelolaan tim, dan pelayanan pelanggan prima.',
            ],
            [
                'name' => 'Admin & Kasir',
                'description' => 'Bertanggung jawab atas administrasi keuangan harian, transaksi POS kasir, dan rekonsiliasi data penjualan.',
            ],
            [
                'name' => 'Staff Gudang & Logistik',
                'description' => 'Mengelola penerimaan produk dari supplier, penataan stok gudang, quality control, dan packing pesanan pengiriman.',
            ],
            [
                'name' => 'Fashion Stylist & Merchandiser',
                'description' => 'Menata visual display butik, mengkurasi padu padan busana, dan memberikan konsultasi gaya kepada pelanggan.',
            ],
            [
                'name' => 'Purchasing & Supplier Relations',
                'description' => 'Menangani pengadaan barang, negosiasi harga dengan pemasok garmen/tekstil, dan pengawasan pesanan pembelian.',
            ],
            [
                'name' => 'Digital Marketing Specialist',
                'description' => 'Merancang kampanye promosi digital, mengelola konten media sosial, dan mengembangkan katalog online YMW Wardrobe.',
            ],
        ];

        $positionMap = [];
        foreach ($jabatanList as $j) {
            $createdPos = Position::firstOrCreate(['name' => $j['name']], $j);
            $positionMap[$j['name']] = $createdPos->id;
        }

        // 2. Seed Users (Admin, Staff, & Users)
        $users = [
            [
                'email' => 'admin@ymwwardrobe.id',
                'name' => 'YMW Admin',
                'password' => Hash::make('password'),
                'phone' => '+6285963952243',
                'address' => 'Malang, Jawa Timur, Indonesia',
                'role' => 'admin',
                'position_id' => $positionMap['Store Manager / Kepala Butik'] ?? null,
            ],
            [
                'email' => 'yurry@ymwwardrobe.id',
                'name' => 'Yurry Mahardhika',
                'password' => Hash::make('password'),
                'phone' => '+6281234567890',
                'address' => 'Jl. Ijen No. 45, Klojen, Kota Malang',
                'role' => 'user',
                'position_id' => $positionMap['Fashion Stylist & Merchandiser'] ?? null,
            ],
            [
                'email' => 'siti.aminah@gmail.com',
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'phone' => '085234567801',
                'address' => 'Jl. Soekarno Hatta No. 12, Lowokwaru, Kota Malang',
                'role' => 'user',
                'position_id' => $positionMap['Admin & Kasir'] ?? null,
            ],
            [
                'email' => 'budi.santoso@yahoo.com',
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'phone' => '081398765432',
                'address' => 'Jl. Raya Darmo No. 88, Wonokromo, Kota Surabaya',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'dewi.lestari@gmail.com',
                'name' => 'Dewi Lestari',
                'password' => Hash::make('password'),
                'phone' => '087811223344',
                'address' => 'Jl. Kemang Raya No. 15, Mampang Prapatan, Jakarta Selatan',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'ahmad.fauzi@gmail.com',
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'phone' => '089677889900',
                'address' => 'Jl. Dago No. 104, Coblong, Kota Bandung',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'rina.kartika@gmail.com',
                'name' => 'Rina Kartika',
                'password' => Hash::make('password'),
                'phone' => '082155667788',
                'address' => 'Jl. Malioboro No. 23, Danurejan, Kota Yogyakarta',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'reza.rahardian@gmail.com',
                'name' => 'Reza Rahardian',
                'password' => Hash::make('password'),
                'phone' => '085712349988',
                'address' => 'Jl. Veteran No. 7, Lowokwaru, Kota Malang',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'nabila.putri@gmail.com',
                'name' => 'Nabila Putri',
                'password' => Hash::make('password'),
                'phone' => '081987654321',
                'address' => 'Jl. Ciliwung No. 5B, Blimbing, Kota Malang',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'citra.anindya@gmail.com',
                'name' => 'Citra Anindya',
                'password' => Hash::make('password'),
                'phone' => '081223344556',
                'address' => 'Jl. Borobudur No. 22, Lowokwaru, Kota Malang',
                'role' => 'user',
                'position_id' => null,
            ],
            [
                'email' => 'dimas.pratama@gmail.com',
                'name' => 'Dimas Pratama',
                'password' => Hash::make('password'),
                'phone' => '085611223344',
                'address' => 'Jl. Surabaya No. 14, Klojen, Kota Malang',
                'role' => 'user',
                'position_id' => null,
            ],
        ];

        $userMap = [];
        foreach ($users as $userData) {
            $createdUser = User::firstOrCreate(['email' => $userData['email']], $userData);
            $userMap[$userData['email']] = $createdUser;
        }

        // 2. Seed Categories
        $categories = [
            [
                'name' => 'Baju',
                'slug' => 'baju',
                'description' => 'Koleksi atasan, kemeja, blouse, dan rajut berkualitas tinggi.',
                'image' => '/storage/categories/baju.jpg',
            ],
            [
                'name' => 'Outerwear',
                'slug' => 'outerwear',
                'description' => 'Koleksi jaket, blazer, cardigan, dan luaran modis untuk melengkapi penampilan.',
                'image' => '/storage/categories/outerwear.jpg',
            ],
            [
                'name' => 'Dress',
                'slug' => 'dress',
                'description' => 'Koleksi gaun, terusan, dan midi dress feminin elegan.',
                'image' => '/storage/categories/dress.jpg',
            ],
            [
                'name' => 'Celana',
                'slug' => 'celana',
                'description' => 'Bawahan kasual, cargo, dan santai dengan siluet elegan dan nyaman.',
                'image' => '/storage/categories/celana.jpg',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $created = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['name']] = $created->id;
        }

        // 3. Seed Products (100% Foto Lokal Riil & Dwibahasa ID/EN Koleksi YMW Wardrobe)
        $products = [
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Blus Peplum Ruffle Aurelia',
                'slug' => Str::slug('Aurelia Ruffle Peplum Blouse'),
                'description' => "Blus peplum berpotongan manis bernuansa pastel mustard dengan aksen kerut ruffle pada bagian dada dan kerah V-neck, serta tali serut depan yang mempertegas siluet ramping tubuh. Dibuat dari material katun premium yang sejuk, jatuh, dan bernapas, menjadikannya pilihan sempurna untuk gaya semi-formal maupun hangout kasual.\n\nDetail Spesifikasi:\n• Material: Katun Halus Premium\n• Lingkar Dada (LD): 110 cm\n• Panjang Baju (PJ): 57 cm\n• Fitur: Kerut ruffle bahu, tali serut pinggang, lengan balon elastis",
                'price' => 165000,
                'original_price' => 195000,
                'stock' => 18,
                'image' => '/storage/products/aurelia-ruffle-peplum-blouse.jpg',
                'tag' => 'Pilihan Editor',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Blus Sabrina Renda Brokat Chloe',
                'slug' => Str::slug('Chloe Off-Shoulder Floral Lace Blouse'),
                'description' => "Blus putih bersih bergaya sabrina off-shoulder dengan balutan renda brokat floral mewah pada garis bahu dan dada. Memancarkan pesona feminin, bersih, dan anggun, sangat serasi dipadukan dengan celana denim atau rok A-line untuk acara kencan maupun pesta santai.\n\nDetail Spesifikasi:\n• Material: Katun Sutra & Brokat Renda Bunga\n• Lingkar Dada (LD): 96 cm\n• Panjang Baju (PJ): 38 cm (Crop fit)\n• Model: Sabuk bahu terbuka elastis, jatuh elegan",
                'price' => 175000,
                'original_price' => 210000,
                'stock' => 14,
                'image' => '/storage/products/chloe-off-shoulder-lace-blouse.jpg',
                'tag' => 'Pilihan Editor',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Outerwear'],
                'name' => 'Blazer Hitam Tailored Eksekutif',
                'slug' => Str::slug('Executive Tailored Black Blazer'),
                'description' => "Blazer hitam formal-kasual berpotongan rapi dengan kerah notch lapel klasik dan kancing depan tunggal. Dibuat dari kombinasi katun semi-wool dengan furing lembut yang nyaman di tubuh, memberikan siluet ramping profesional untuk presentasi kantor, kuliah, maupun pelengkap gaya smart-casual.\n\nDetail Spesifikasi:\n• Material: Katun Semi-Wool Berfuring\n• Lingkar Dada (LD): 100 cm\n• Panjang Baju (PJ): 58 cm\n• Fitur: Saku flap fungsional, lengan 3/4 modern, kancing hitam eksklusif",
                'price' => 245000,
                'original_price' => 289000,
                'stock' => 12,
                'image' => '/storage/products/executive-tailored-black-blazer.jpg',
                'tag' => 'Best Seller',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Tanktop Rajut Rib Leher Kotak - Hitam',
                'slug' => Str::slug('Square-Neck Ribbed Knit - Onyx Black'),
                'description' => "Atasan tanktop rajut bertekstur ribbed dengan kerah kotak (square neck) warna hitam pekat. Tali bahu lebar yang menopang nyaman tanpa menekan bahu, rajutan elastis 4-arah yang mengikuti lekuk tubuh secara rapi dan proporsional.\n\nDetail Spesifikasi:\n• Material: Rajut Katun Ribbed Halus\n• Lingkar Dada (LD): 80 - 105 cm (Elastis Melar)\n• Panjang Baju (PJ): 48 cm\n• Karakter: Sejuk, elastis kuat, tidak mudah melar setelah dicuci",
                'price' => 99000,
                'original_price' => 129000,
                'stock' => 30,
                'image' => '/storage/products/square-neck-ribbed-knit-black.jpg',
                'tag' => 'Best Seller',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Outerwear'],
                'name' => 'Kardigan Rajut Pendek Renda Emerald',
                'slug' => Str::slug('Emerald Lace-Trim Cropped Cardigan'),
                'description' => "Kardigan rajut pendek bernuansa hijau emerald cerah dengan detail aplikasi renda rajut halus sepanjang garis plaket kancing dan ujung lengan. Memberikan sentuhan segar dan modis saat dipakai sebagai outer di atas tanktop hitam atau dress polos.\n\nDetail Spesifikasi:\n• Material: Katun Rajut Lembut & Lace Trim\n• Lingkar Dada (LD): 96 cm\n• Panjang Baju (PJ): 52 cm\n• Fitur: Kancing depan senada, manset lengan renda transparan",
                'price' => 169000,
                'original_price' => 209000,
                'stock' => 16,
                'image' => '/storage/products/emerald-lace-trim-cardigan.jpg',
                'tag' => 'Pilihan Editor',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Celana'],
                'name' => 'Celana Cargo Utilitas Hijau Zaitun',
                'slug' => Str::slug('Olive Utility Cargo Pants'),
                'description' => "Celana panjang cargo bernuansa hijau olive zaitun dengan siluet straight-relaxed yang nyaman bergerak sepanjang hari. Dilengkapi kantong utilitas samping bertutup flap dan kancing depan rapi, sangat mudah dipadukan dengan tanktop rajut atau crop top.\n\nDetail Spesifikasi:\n• Material: Katun Twill Ringan Bernapas\n• Lingkar Pinggang: 68 - 84 cm\n• Panjang Celana: 96 cm\n• Fitur: 2 saku samping kargo bertutup, potongan pinggang mid-high waist",
                'price' => 175000,
                'original_price' => null,
                'stock' => 22,
                'image' => '/storage/products/olive-utility-cargo-pants.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Blus Bahu Terbuka Motif Rantai Merah',
                'slug' => Str::slug('Crimson Chain Cold-Shoulder Blouse'),
                'description' => "Blus statement bernuansa merah cerah dengan motif rantai putih kontras dan potongan bahu terbuka (cold-shoulder) yang trendi. Dibuat dari bahan sifon katun ringan yang tidak mudah kusut, memberikan kesan berani sekaligus anggun.\n\nDetail Spesifikasi:\n• Material: Sifon Katun Lembut\n• Lingkar Dada (LD): 120 cm (Relaxed Fit)\n• Panjang Baju (PJ): 62 cm\n• Fitur: Potongan bahu cold-shoulder, lengan pendek longgar",
                'price' => 149000,
                'original_price' => 189000,
                'stock' => 19,
                'image' => '/storage/products/crimson-chain-cold-shoulder-blouse.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Blus Kerah Bordir Floral Kalea',
                'slug' => Str::slug('Kalea Embroidered Collar Blouse'),
                'description' => "Blus putih katun rayon dengan aplikasi bordir renda floral kontras warna hitam-oranye di lingkar leher bahu. Serat kainnya lembut dan memiliki sirkulasi udara yang baik, menjaga tubuh tetap sejuk sepanjang hari di cuaca tropis.\n\nDetail Spesifikasi:\n• Material: Katun Rayon Sejuk\n• Lingkar Dada (LD): 98 cm\n• Panjang Baju (PJ): 49 cm\n• Fitur: Aksen bordir leher bertumpuk, kancing depan rapi",
                'price' => 155000,
                'original_price' => null,
                'stock' => 20,
                'image' => '/storage/products/kalea-embroidered-collar-blouse.jpg',
                'tag' => 'Best Seller',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Dress'],
                'name' => 'Gaun Midi Linen Minimalis Seraphina',
                'slug' => Str::slug('Seraphina Minimalist Linen Midi Dress'),
                'description' => "Gaun midi putih polos bergaya relaxed modest chic dengan detail lipit vertikal anggun pada dada dan siluet longgar yang adem. Menggunakan material katun linen organik yang jatuh indah dan tidak menerawang, memancarkan pesona clean luxury yang bersahaja.\n\nDetail Spesifikasi:\n• Material: Katun Linen Organik Halus\n• Lingkar Dada (LD): 115 cm\n• Panjang Baju (PJ): 105 cm\n• Fitur: Kerah shanghai mandarin, lengan 3/4 batwing, kancing tersembunyi",
                'price' => 229000,
                'original_price' => 269000,
                'stock' => 11,
                'image' => '/storage/products/seraphina-minimalist-linen-midi-dress.jpg',
                'tag' => 'Pilihan Editor',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Outerwear'],
                'name' => 'Jaket Bomber Ringan Motif Sakura',
                'slug' => Str::slug('Sakura Blossom Lightweight Bomber Jacket'),
                'description' => "Jaket bomber bernuansa floral sakura lembut dengan perpaduan gradasi warna pink pastel, toska, dan krem. Dilengkapi ritsleting depan serta manset rib rajut elastis yang memberi nuansa sporty-chic modis untuk melengkapi kaos polos dan celana jeans Anda.\n\nDetail Spesifikasi:\n• Material: Parasut Silky Halus\n• Lingkar Dada (LD): 100 cm\n• Panjang Baju (PJ): 50 cm\n• Fitur: Kerah rib bomber, ritsleting silver, saku praktis",
                'price' => 179000,
                'original_price' => null,
                'stock' => 15,
                'image' => '/storage/products/sakura-spring-bomber-jacket.jpg',
                'tag' => 'Pilihan Editor',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Celana'],
                'name' => 'Celana Cargo Santai Saku Samping Zaitun',
                'slug' => Str::slug('Olive Pocket Relaxed Cargo Trousers'),
                'description' => "Celana cargo kasual berpotongan loose fit warna khaki zaitun dengan jahitan rapi dan saku samping besar di kedua sisi paha. Cocok untuk aktivitas harian, jalan santai, maupun traveling dengan tampilan effortless street-style.\n\nDetail Spesifikasi:\n• Material: Katun Chino Stretch Lembut\n• Lingkar Pinggang: 70 - 88 cm\n• Panjang Celana: 97 cm\n• Fitur: Saku kargo dua sisi, ban pinggang rapi dengan kancing pengait",
                'price' => 185000,
                'original_price' => 235000,
                'stock' => 19,
                'image' => '/storage/products/olive-pocket-relaxed-cargo-trousers.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Blus Sifon Garis Pantai Ruffle',
                'slug' => Str::slug('Coastal Breeze Stripe Chiffon Blouse'),
                'description' => "Blus sifon bergaris horizontal dengan kombinasi warna toska, mauve, dan putih yang menenangkan. Dilengkapi aksen rempel ruffle bawah yang melambai anggun saat dipakai melangkah santai di akhir pekan.\n\nDetail Spesifikasi:\n• Material: Sifon Halus Berfuring\n• Lingkar Dada (LD): 120 cm\n• Panjang Baju (PJ): 73 cm\n• Fitur: Kerah bulat santai, potongan bawah ruffle bergelombang, lengan longgar",
                'price' => 129000,
                'original_price' => 165000,
                'stock' => 12,
                'image' => '/storage/products/coastal-breeze-stripe-chiffon-blouse.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Outerwear'],
                'name' => 'Jaket Parasut Hoodie Kotak Pastel',
                'slug' => Str::slug('Candy Pastel Hooded Windbreaker'),
                'description' => "Jaket parasut bertudung (hoodie windbreaker) bermotif kotak-kotak pastel colorblock yang ceria, playful, dan energik. Dibuat dari kain parasut anti-angin ringan yang sejuk di kulit, sangat nyaman untuk perlindungan saat berkendara, olahraga pagi, atau sekadar tampil keren saat hangout.\n\nDetail Spesifikasi:\n• Material: Parasut Ringan (Windproof & Water-repellent)\n• Lingkar Dada (LD): 110 cm\n• Panjang Baju (PJ): 55 cm\n• Fitur: Ritsleting depan putih kontras, tudung kepala (hoodie), manset elastis",
                'price' => 185000,
                'original_price' => 225000,
                'stock' => 16,
                'image' => '/storage/products/candy-pastel-hooded-windbreaker.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Dress'],
                'name' => 'Gaun Mini Kerah Pelaut Dua Warna',
                'slug' => Str::slug('Nautical Two-Tone Sailor Dress'),
                'description' => "Dress terusan siluet A-line bernuansa mustard hangat dengan kerah pelaut (sailor collar) putih-navy kontras dan aksen kancing depan hitam vertikal. Potongan A-line klasik yang manis dan feminin memberikan kesan preppy vintage yang segar dan awet muda.\n\nDetail Spesifikasi:\n• Material: Katun Twill Stretch Nyaman\n• Lingkar Dada (LD): 98 cm\n• Panjang Baju (PJ): 85 cm\n• Fitur: Kerah sailor lebar, lengan puff kontras, kancing depan aktif",
                'price' => 195000,
                'original_price' => null,
                'stock' => 15,
                'image' => '/storage/products/nautical-two-tone-sailor-dress.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Kemeja Oversized Saku Bordir Kuning Mentega',
                'slug' => Str::slug('Sunny Illustrated Pocket Shirt'),
                'description' => "Kemeja oversized bernuansa kuning pastel butter yellow yang cerah dan bersahabat. Dilengkapi aksen bordir ilustrasi minimalis pada bagian saku dada dan hem bawah. Sangat fleksibel dikenakan rapi atau sebagai kemeja luaran santai.\n\nDetail Spesifikasi:\n• Material: Katun Poplin Sejuk\n• Lingkar Dada (LD): 120 cm\n• Panjang Baju (PJ): 70 cm (Oversized Cut)\n• Fitur: Kerah kemeja runcing, saku bordir, bukaan kancing depan penuh",
                'price' => 145000,
                'original_price' => null,
                'stock' => 22,
                'image' => '/storage/products/sunny-illustrated-pocket-shirt.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Kancing Simpul Oriental Biru Slate',
                'slug' => Str::slug('Slate Blue Oriental Button Top'),
                'description' => "Atasan katun linen bernuansa biru slate tenang dengan sentuhan kancing simpul asimetris ala oriental modern. Siluet hem miring unik yang memberikan aksen kontemporer berkelas pada penampilan Anda.\n\nDetail Spesifikasi:\n• Material: Katun Linen Bernapas\n• Lingkar Dada (LD): 110 cm\n• Panjang Baju (PJ): 67 cm\n• Fitur: Deretan kancing simpul samping, kerah bulat, hem asimetris",
                'price' => 139000,
                'original_price' => 169000,
                'stock' => 15,
                'image' => '/storage/products/slate-blue-oriental-button-top.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Outerwear'],
                'name' => 'Jaket Resleting Ringan Motif Bunga Magnolia',
                'slug' => Str::slug('Magnolia Floral Lightweight Zip Jacket'),
                'description' => "Jaket kasual lengan pendek dengan resleting depan dan motif cetak bunga magnolia merah muda yang segar di atas latar putih bersih. Sangat nyaman dijadikan outer pelindung harian yang praktis dan stylish.\n\nDetail Spesifikasi:\n• Material: Parasut Silky Lembut\n• Lingkar Dada (LD): 104 cm\n• Panjang Baju (PJ): 60 cm\n• Fitur: Ritsleting depan penuh, saku samping fungsional, kerah bulat rib",
                'price' => 165000,
                'original_price' => 210000,
                'stock' => 9,
                'image' => '/storage/products/magnolia-floral-lightweight-zip-jacket.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Kemeja Sifon Putih Oversized Layering',
                'slug' => Str::slug('Sheer Layering Utility Shirt'),
                'description' => "Kemeja sifon putih semi-transparan dengan potongan oversized dan dua saku kantong di dada. Pilihan terbaik untuk layering trendi di atas tanktop atau bralette untuk gaya kasual yang santai namun tetap berkelas.\n\nDetail Spesifikasi:\n• Material: Sifon Katun Halus\n• Lingkar Dada (LD): 130 cm\n• Panjang Baju (PJ): 70 cm (Oversized)\n• Fitur: Kerah kemeja, dua saku dada, kancing depan putih",
                'price' => 135000,
                'original_price' => null,
                'stock' => 25,
                'image' => '/storage/products/sheer-layering-utility-shirt.jpg',
                'tag' => 'Best Seller',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Tanktop Rajut Rib Leher Kotak - Hijau Sage',
                'slug' => Str::slug('Square-Neck Ribbed Knit - Sage Green'),
                'description' => "Tanktop rajut bergaris rib halus warna hijau sage yang earthy dan menenangkan. Pilihan sempurna sebagai inner blazer kerja atau dipakai mandiri bersama celana kulot berpinggang tinggi untuk tampilan kasual modern.\n\nDetail Spesifikasi:\n• Material: Rajut Katun Ribbed Halus\n• Lingkar Dada (LD): 80 - 105 cm (Elastis Melar)\n• Panjang Baju (PJ): 48 cm\n• Karakter: Sejuk, rajutan rapat tidak menerawang",
                'price' => 99000,
                'original_price' => null,
                'stock' => 25,
                'image' => '/storage/products/square-neck-ribbed-knit-sage.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Rajut Lengan Ruffle Terakota',
                'slug' => Str::slug('Terracotta Flutter Sleeve Knit Top'),
                'description' => "Atasan rajut bergaris rib warna terracotta hangat dengan aksen lengan ruffle mini (flutter sleeve) dan kerah leher square yang anggun menonjolkan garis leher. Bahannya elastis dan lembut di kulit tanpa menimbulkan rasa gerah.\n\nDetail Spesifikasi:\n• Material: Rajut Rib Katun Stretch\n• Lingkar Dada (LD): 85 - 102 cm (Melar)\n• Panjang Baju (PJ): 50 cm\n• Fitur: Kerah square neck, lengan sayap ruffle mini, garis aksen tengah",
                'price' => 109000,
                'original_price' => 139000,
                'stock' => 18,
                'image' => '/storage/products/terracotta-flutter-sleeve-knit-top.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Kaos Santai Renda Bahu Hijau Mint',
                'slug' => Str::slug('Mint Breeze Lace Shoulder Top'),
                'description' => "Kaos santai berlengan pendek warna pastel mint dengan variasi renda brokat putih di bagian pundak. Kombinasi kenyamanan kaos harian dengan sentuhan detail renda feminin yang mempermanis penampilan Anda.\n\nDetail Spesifikasi:\n• Material: Katun Combed Lembut & Renda Floral\n• Lingkar Dada (LD): 108 cm\n• Panjang Baju (PJ): 58 cm\n• Fitur: Kerah bulat santai, renda jaring brokat pada pundak",
                'price' => 119000,
                'original_price' => 149000,
                'stock' => 17,
                'image' => '/storage/products/mint-breeze-lace-shoulder-top.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Blus Sifon Lapis Bunga Zaitun',
                'slug' => Str::slug('Olive Floral Layered Chiffon Blouse'),
                'description' => "Blus lapis ganda berpadu sifon hijau zaitun transparan di bagian atas dan panel bermotif bunga segar di bagian bawah. Memberikan efek tumpuk (layered look) yang praktis dan stylish dalam satu potongan.\n\nDetail Spesifikasi:\n• Material: Sifon Halus & Katun Floral\n• Lingkar Dada (LD): 104 cm\n• Panjang Baju (PJ): 60 cm\n• Fitur: Lengan ruffle pendek, kancing mutiara mini di dada",
                'price' => 139000,
                'original_price' => null,
                'stock' => 14,
                'image' => '/storage/products/olive-floral-chiffon-blouse.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Tanpa Lengan Ruffle Motif Macan',
                'slug' => Str::slug('Safari Leopard Ruffle Blouse'),
                'description' => "Atasan tanpa lengan motif macan tutul (leopard print) dengan detail kerut bahu ruffle dan kerah V-neck berkancing. Tampilan edgy penuh percaya diri yang mudah dipadukan dengan celana denim pendek atau panjang.\n\nDetail Spesifikasi:\n• Material: Sifon Crepe Ringan\n• Lingkar Dada (LD): 90 cm\n• Panjang Baju (PJ): 56 cm\n• Fitur: Ruffle bahu, kancing aktif, bahan jatuh lembut",
                'price' => 125000,
                'original_price' => 159000,
                'stock' => 13,
                'image' => '/storage/products/safari-leopard-ruffle-blouse.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Rajut Tali Silang Merah Muda',
                'slug' => Str::slug('Dusty Pink Criss-Cross Knit Top'),
                'description' => "Atasan rajut lengan pendek berwarna dusty pink pastel lembut dengan aksen jaring menyilang (criss-cross cutout) di bagian dada atas dan kerah mock-neck yang elegan. Sangat manis untuk tampilan feminin sehari-hari.\n\nDetail Spesifikasi:\n• Material: Rajut Katun Premium Stretch\n• Lingkar Dada (LD): 84 - 102 cm (Melar)\n• Panjang Baju (PJ): 54 cm\n• Fitur: Kerah tinggi mock-neck, detail tali silang dada",
                'price' => 115000,
                'original_price' => 145000,
                'stock' => 20,
                'image' => '/storage/products/dusty-pink-criss-cross-knit-top.jpg',
                'tag' => 'Pilihan Editor',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Rajut Tali Silang Biru Dongker',
                'slug' => Str::slug('Midnight Navy Criss-Cross Knit Top'),
                'description' => "Atasan rajut lengan pendek bernuansa biru dongker pekat dengan detail silang jaring modern pada dada atas dan kerah tinggi. Bahan rajut padat yang elastis dan menawan dipadukan dengan celana cargo atau rok midi.\n\nDetail Spesifikasi:\n• Material: Rajut Katun Premium Stretch\n• Lingkar Dada (LD): 84 - 102 cm (Melar)\n• Panjang Baju (PJ): 54 cm\n• Fitur: Kerah tinggi mock-neck, detail tali silang dada",
                'price' => 115000,
                'original_price' => null,
                'stock' => 18,
                'image' => '/storage/products/navy-criss-cross-knit-top.jpg',
                'tag' => 'New Arrival',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Rompi Rajut Jaring Terakota',
                'slug' => Str::slug('Terracotta Open-Knit Sweater Vest'),
                'description' => "Rompi rajut tanpa lengan bernuansa cokelat bata terracotta dengan anyaman rajutan bertekstur garis vertikal dan aksen keliman renda scallop di bagian bawah. Cocok dipakai langsung maupun sebagai outer vest kemeja putih.\n\nDetail Spesifikasi:\n• Material: Benang Rajut Katun Lembut\n• Lingkar Dada (LD): 90 - 110 cm\n• Panjang Baju (PJ): 54 cm\n• Fitur: Kerah V-neck, keliman bergelombang rajut",
                'price' => 129000,
                'original_price' => null,
                'stock' => 15,
                'image' => '/storage/products/terracotta-open-knit-vest.jpg',
                'tag' => 'Best Seller',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Rajut Wajik Putih Gading',
                'slug' => Str::slug('Ivory Cable-Knit Sleeveless Top'),
                'description' => "Atasan rajut tanpa lengan berwarna putih gading bersih dengan motif rajutan wajik timbul yang estetik. Tekstur rajutannya sejuk, bernapas, dan memberi tampilan resort chic yang santai namun mewah.\n\nDetail Spesifikasi:\n• Material: Katun Rajut Halus\n• Lingkar Dada (LD): 88 - 106 cm\n• Panjang Baju (PJ): 53 cm\n• Fitur: Motif anyaman wajik timbul, pinggiran rib rapi",
                'price' => 129000,
                'original_price' => 159000,
                'stock' => 14,
                'image' => '/storage/products/ivory-cable-knit-sleeveless-top.jpg',
                'tag' => 'Best Seller',
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['Baju'],
                'name' => 'Atasan Rajut Crochet Biru Indigo',
                'slug' => Str::slug('Indigo Crochet Knit Top'),
                'description' => "Atasan rajut crochet tanpa lengan warna biru indigo keunguan dengan pola anyaman berlubang halus bergaya bohemian modern. Ringan, sejuk, dan memberikan karakter unik pada gaya harian Anda.\n\nDetail Spesifikasi:\n• Material: Benang Rajut Katun Lembut\n• Lingkar Dada (LD): 90 - 108 cm\n• Panjang Baju (PJ): 55 cm\n• Fitur: Pola rajutan crochet artistik, keliman bawah bergaris rib",
                'price' => 125000,
                'original_price' => 155000,
                'stock' => 16,
                'image' => '/storage/products/indigo-crochet-knit-top.jpg',
                'tag' => 'Sale',
                'is_active' => true,
            ],
        ];

        $variantGenerator = app(ProductVariantGeneratorService::class);
        $productMap = [];
        foreach ($products as $prod) {
            $savedProduct = Product::updateOrCreate(['slug' => $prod['slug']], $prod);
            $productMap[$prod['name']] = $savedProduct;

            $variantGenerator->generateForProduct($savedProduct, generateFiles: false);
        }

        // 4. Seed Orders & Order Items (Transaksi Penjualan Butik)
        $ordersData = [
            [
                'order_number' => 'YMW-202609-001',
                'user_id' => $userMap['yurry@ymwwardrobe.id']->id,
                'shipping_address' => 'Jl. Ijen No. 45, Klojen, Kota Malang, Jawa Timur 65115 [Kurir: J&T Express]',
                'total_amount' => 340000,
                'status' => 'completed',
                'payment_method' => 'transfer_bca',
                'payment_status' => 'paid',
                'notes' => 'Pesanan tiba tepat waktu, packaging rapi dan wangi.',
                'created_at' => Carbon::now()->subDays(6),
                'items' => [
                    ['product' => 'Blus Peplum Ruffle Aurelia', 'quantity' => 1, 'price' => 165000],
                    ['product' => 'Blus Sabrina Renda Brokat Chloe', 'quantity' => 1, 'price' => 175000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-002',
                'user_id' => $userMap['siti.aminah@gmail.com']->id,
                'shipping_address' => 'Jl. Soekarno Hatta No. 12, Lowokwaru, Kota Malang, Jawa Timur 65141 [Kurir: Kurir Instan Malang]',
                'total_amount' => 245000,
                'status' => 'processing',
                'payment_method' => 'transfer_mandiri',
                'payment_status' => 'paid',
                'notes' => 'Mohon sertakan kartu ucapan selamat ulang tahun.',
                'created_at' => Carbon::now()->subDays(2),
                'items' => [
                    ['product' => 'Blazer Hitam Tailored Eksekutif', 'quantity' => 1, 'price' => 245000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-003',
                'user_id' => $userMap['budi.santoso@yahoo.com']->id,
                'shipping_address' => 'Jl. Raya Darmo No. 88, Wonokromo, Kota Surabaya, Jawa Timur 60241 [Kurir: JNE Regular]',
                'total_amount' => 344000,
                'status' => 'shipped',
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'notes' => 'Resi JNE: JNE-SUB-9988123',
                'created_at' => Carbon::now()->subDays(3),
                'items' => [
                    ['product' => 'Kardigan Rajut Pendek Renda Emerald', 'quantity' => 1, 'price' => 169000],
                    ['product' => 'Celana Cargo Utilitas Hijau Zaitun', 'quantity' => 1, 'price' => 175000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-004',
                'user_id' => $userMap['dewi.lestari@gmail.com']->id,
                'shipping_address' => 'Jl. Kemang Raya No. 15, Mampang Prapatan, Jakarta Selatan 12730 [Kurir: SiCepat Ekspres]',
                'total_amount' => 409000,
                'status' => 'pending',
                'payment_method' => 'transfer_bca',
                'payment_status' => 'unpaid',
                'notes' => 'Menunggu bukti transfer dari pelanggan.',
                'created_at' => Carbon::now()->subHours(12),
                'items' => [
                    ['product' => 'Blus Kerah Bordir Floral Kalea', 'quantity' => 2, 'price' => 155000],
                    ['product' => 'Tanktop Rajut Rib Leher Kotak - Hitam', 'quantity' => 1, 'price' => 99000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-005',
                'user_id' => $userMap['citra.anindya@gmail.com']->id,
                'shipping_address' => 'Jl. Borobudur No. 22, Lowokwaru, Kota Malang, Jawa Timur 65142 [Kurir: Kurir Instan Malang]',
                'total_amount' => 229000,
                'status' => 'completed',
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'notes' => 'Pembayaran via QRIS Gopay langsung lunas.',
                'created_at' => Carbon::now()->subDays(8),
                'items' => [
                    ['product' => 'Gaun Midi Linen Minimalis Seraphina', 'quantity' => 1, 'price' => 229000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-006',
                'user_id' => $userMap['ahmad.fauzi@gmail.com']->id,
                'shipping_address' => 'Jl. Dago No. 104, Coblong, Kota Bandung, Jawa Barat 40135 [Kurir: J&T Express]',
                'total_amount' => 179000,
                'status' => 'shipped',
                'payment_method' => 'transfer_bank',
                'payment_status' => 'paid',
                'notes' => 'Resi J&T: JT889920192',
                'created_at' => Carbon::now()->subDays(4),
                'items' => [
                    ['product' => 'Jaket Bomber Ringan Motif Sakura', 'quantity' => 1, 'price' => 179000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-007',
                'user_id' => $userMap['rina.kartika@gmail.com']->id,
                'shipping_address' => 'Jl. Malioboro No. 23, Danurejan, Kota Yogyakarta 55213 [Kurir: JNE Regular]',
                'total_amount' => 278000,
                'status' => 'completed',
                'payment_method' => 'transfer_bca',
                'payment_status' => 'paid',
                'notes' => 'Pesanan diterima pelanggan dengan sangat puas.',
                'created_at' => Carbon::now()->subDays(10),
                'items' => [
                    ['product' => 'Blus Bahu Terbuka Motif Rantai Merah', 'quantity' => 1, 'price' => 149000],
                    ['product' => 'Blus Sifon Garis Pantai Ruffle', 'quantity' => 1, 'price' => 129000],
                ],
            ],
            [
                'order_number' => 'YMW-202609-008',
                'user_id' => $userMap['dimas.pratama@gmail.com']->id,
                'shipping_address' => 'Jl. Surabaya No. 14, Klojen, Kota Malang, Jawa Timur 65115 [Kurir: SiCepat Ekspres]',
                'total_amount' => 185000,
                'status' => 'cancelled',
                'payment_method' => 'transfer_bank',
                'payment_status' => 'unpaid',
                'notes' => 'Dibatalkan otomatis karena melewati batas waktu pembayaran 24 jam.',
                'created_at' => Carbon::now()->subDays(5),
                'items' => [
                    ['product' => 'Celana Cargo Santai Saku Samping Zaitun', 'quantity' => 1, 'price' => 185000],
                ],
            ],
        ];

        foreach ($ordersData as $oData) {
            $items = $oData['items'];
            unset($oData['items']);

            $order = Order::firstOrCreate(
                ['order_number' => $oData['order_number']],
                $oData
            );

            if ($order->items()->count() === 0) {
                foreach ($items as $itemData) {
                    $prod = $productMap[$itemData['product']] ?? Product::where('name', $itemData['product'])->first();
                    if ($prod) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $prod->id,
                            'quantity' => $itemData['quantity'],
                            'price' => $itemData['price'],
                            'subtotal' => $itemData['quantity'] * $itemData['price'],
                            'created_at' => $order->created_at,
                            'updated_at' => $order->updated_at,
                        ]);
                    }
                }
            }
        }

        // 5. Seed Ulasan Pelanggan untuk Setiap Produk
        $this->call(ReviewSeeder::class);
    }
}
