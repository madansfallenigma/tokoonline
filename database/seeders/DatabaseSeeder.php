<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === USER ===
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@gmail.com',
            'role' => '1',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('P@55word'),
        ]);
        User::create([
            'nama' => 'Sopian Aji',
            'email' => 'sopian4ji@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('P@55word'),
        ]);

        // === KATEGORI ===
        $brownies = Kategori::create(['nama_kategori' => 'Brownies']);
        $combro   = Kategori::create(['nama_kategori' => 'Combro']);
        $dawet    = Kategori::create(['nama_kategori' => 'Dawet']);
        $mochi    = Kategori::create(['nama_kategori' => 'Mochi']);
        $wingko   = Kategori::create(['nama_kategori' => 'Wingko']);

        // === PRODUK ===
        Produk::create([
            'kategori_id' => $brownies->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Brownies Kukus Coklat Lumer',
            'detail'      => '<p>Brownies kukus dengan coklat premium yang lumer di mulut. Tekstur lembut dan basah, cocok untuk semua usia. Dibuat fresh setiap hari tanpa pengawet.</p>',
            'harga'       => 35000,
            'stok'        => 50,
            'berat'       => 0.5,
            'foto'        => 'brownies.jpg',
        ]);
        Produk::create([
            'kategori_id' => $brownies->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Brownies Keju Panggang',
            'detail'      => '<p>Brownies panggang dengan taburan keju mozzarella tebal. Perpaduan manis coklat dan gurih keju yang sempurna. Cocok untuk hadiah atau oleh-oleh.</p>',
            'harga'       => 42000,
            'stok'        => 30,
            'berat'       => 0.5,
            'foto'        => 'brownies.jpg',
        ]);

        Produk::create([
            'kategori_id' => $combro->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Combro Oncom Original',
            'detail'      => '<p>Combro tradisional isi oncom berbumbu pedas. Digoreng crispy di luar, gurih di dalam. Camilan khas Sunda yang bikin nagih!</p>',
            'harga'       => 15000,
            'stok'        => 100,
            'berat'       => 0.3,
            'foto'        => 'combro.jpg',
        ]);
        Produk::create([
            'kategori_id' => $combro->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Combro Pedas Extra',
            'detail'      => '<p>Combro dengan level kepedasan extra menggunakan cabai rawit segar. Buat pecinta pedas yang suka tantangan rasa!</p>',
            'harga'       => 18000,
            'stok'        => 80,
            'berat'       => 0.3,
            'foto'        => 'combro.jpg',
        ]);

        Produk::create([
            'kategori_id' => $dawet->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Es Dawet Ayu',
            'detail'      => '<p>Es dawet segar dengan santan gurih dan gula merah asli. Cendol hijau dibuat dari tepung beras pilihan. Minuman tradisional paling menyegarkan!</p>',
            'harga'       => 12000,
            'stok'        => 200,
            'berat'       => 0.5,
            'foto'        => 'dawet.jpg',
        ]);
        Produk::create([
            'kategori_id' => $dawet->id,
            'user_id'     => 1,
            'status'      => 0,
            'nama_produk' => 'Dawet Durian Spesial',
            'detail'      => '<p>Es dawet premium dengan tambahan daging durian monthong asli. Perpaduan unik antara dawet klasik dan durian pilihan.</p>',
            'harga'       => 25000,
            'stok'        => 50,
            'berat'       => 0.5,
            'foto'        => 'dawet.jpg',
        ]);

        Produk::create([
            'kategori_id' => $mochi->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Mochi Kacang Original',
            'detail'      => '<p>Mochi lembut dengan isian kacang tanah yang manis. Tekstur kenyal khas mochi Sukabumi dibuat dari tepung ketan premium.</p>',
            'harga'       => 20000,
            'stok'        => 75,
            'berat'       => 0.25,
            'foto'        => 'mochi.jpg',
        ]);
        Produk::create([
            'kategori_id' => $mochi->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Mochi Strawberry',
            'detail'      => '<p>Mochi dengan isian selai strawberry segar. Warna merah muda cantik dengan rasa manis asam yang menyegarkan. Favorit anak muda!</p>',
            'harga'       => 22000,
            'stok'        => 60,
            'berat'       => 0.25,
            'foto'        => 'mochi.jpg',
        ]);

        Produk::create([
            'kategori_id' => $wingko->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Wingko Babat Original',
            'detail'      => '<p>Wingko babat khas Semarang dengan kelapa parut pilihan. Tekstur kenyal dengan aroma pandan yang harum. Oleh-oleh wajib dari Semarang!</p>',
            'harga'       => 25000,
            'stok'        => 40,
            'berat'       => 0.4,
            'foto'        => 'wingko.jpg',
        ]);
        Produk::create([
            'kategori_id' => $wingko->id,
            'user_id'     => 1,
            'status'      => 1,
            'nama_produk' => 'Wingko Coklat Keju',
            'detail'      => '<p>Inovasi wingko babat modern dengan topping coklat dan keju. Memadukan cita rasa tradisional dengan sentuhan kekinian yang disukai semua kalangan.</p>',
            'harga'       => 30000,
            'stok'        => 35,
            'berat'       => 0.4,
            'foto'        => 'wingko.jpg',
        ]);
    }
}