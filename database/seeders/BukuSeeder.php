<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var array<int, array{judul: string, harga: int, deskripsi: string}> $books */
        $books = [
            ['judul' => 'Laskar Pelangi', 'harga' => 85000, 'deskripsi' => 'Ikal dan teman-temannya berjuang mempertahankan sekolah sederhana di Belitung bersama guru mereka, Bu Muslimah.'],
            ['judul' => 'Bumi Manusia', 'harga' => 95000, 'deskripsi' => 'Minke, pemuda pribumi terpelajar pada masa kolonial, menghadapi ketidakadilan sosial dan hubungan rumit dengan Annelies.'],
            ['judul' => 'Filosofi Teras', 'harga' => 86400, 'deskripsi' => 'Henry Manampiring memperkenalkan Stoisisme dan penerapannya untuk mengelola emosi serta menghadapi hal-hal di luar kendali.'],
            ['judul' => 'Sang Pemimpi', 'harga' => 95000, 'deskripsi' => 'Ikal, Arai, dan Jimbron tumbuh di Belitung sambil bersekolah dan memelihara cita-cita untuk belajar ke luar negeri.'],
            ['judul' => 'Edensor', 'harga' => 85000, 'deskripsi' => 'Ikal dan Arai melanjutkan pendidikan di Eropa dan menjelajahi berbagai tempat sambil mencari makna mimpi mereka.'],
            ['judul' => 'Maryamah Karpov', 'harga' => 110000, 'deskripsi' => 'Ikal kembali ke Belitung dan merancang perjalanan laut untuk mencari A Ling dalam novel keempat tetralogi Laskar Pelangi.'],
            ['judul' => 'Negeri 5 Menara', 'harga' => 95000, 'deskripsi' => 'Alif belajar di Pondok Madani bersama lima sahabat dan memegang prinsip man jadda wajada dalam mengejar cita-cita.'],
            ['judul' => 'Ranah 3 Warna', 'harga' => 95000, 'deskripsi' => 'Alif melanjutkan pendidikan setelah pesantren dan menghadapi tantangan untuk kuliah serta meraih kesempatan ke luar negeri.'],
            ['judul' => 'Rantau 1 Muara', 'harga' => 95000, 'deskripsi' => 'Alif menata karier, cinta, dan keyakinannya setelah menempuh pendidikan serta memulai hidup di rantau.'],
            ['judul' => 'Laut Bercerita', 'harga' => 115000, 'deskripsi' => 'Biru Laut dan kawan-kawannya memperjuangkan perubahan pada masa Orde Baru; keluarganya kemudian mencari jawaban atas kehilangannya.'],
            ['judul' => 'Pulang', 'harga' => 135000, 'deskripsi' => 'Dimas Suryo dan putrinya, Lintang, menghadapi kehidupan di pengasingan serta sejarah keluarga yang terkait dengan 1965 dan 1998.'],
            ['judul' => 'Namaku Alam', 'harga' => 125000, 'deskripsi' => 'Alam menelusuri ingatan dan sejarah keluarganya yang terkait dengan pengasingan politik setelah peristiwa 1965.'],
            ['judul' => 'Aroma Karsa', 'harga' => 145000, 'deskripsi' => 'Jati Wesi memiliki penciuman istimewa dan terlibat dalam pencarian Puspa Karsa, bunga legendaris yang dianggap hanya mitos.'],
            ['judul' => 'Perahu Kertas', 'harga' => 99000, 'deskripsi' => 'Kugy bercita-cita menjadi penulis dongeng, sementara Keenan ingin melukis; persahabatan mereka berkembang bersama mimpi dan cinta.'],
            ['judul' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'harga' => 99000, 'deskripsi' => 'Novel eksperimental karya Reuben dan Dimas menghubungkan kisah cinta, seni, sains, dan tokoh-tokoh dengan kehidupan yang saling bersinggungan.'],
            ['judul' => 'Cantik Itu Luka', 'harga' => 125000, 'deskripsi' => 'Kisah Dewi Ayu dan keturunannya membentang lintas generasi, berlatar kolonialisme, kekerasan, dan perubahan sosial di Indonesia.'],
            ['judul' => 'Lelaki Harimau', 'harga' => 89000, 'deskripsi' => 'Margio mengaku membunuh Anwar Sadat, sementara kisah itu membuka konflik dan rahasia dalam keluarganya di sebuah desa.'],
            ['judul' => 'Seperti Dendam, Rindu Harus Dibayar Tuntas', 'harga' => 109000, 'deskripsi' => 'Ajo Kawir, seorang petarung yang mengalami impotensi, menempuh hidup yang dipenuhi kekerasan, cinta, dan pencarian jati diri.'],
            ['judul' => 'Saman', 'harga' => 85000, 'deskripsi' => 'Kisah Saman dan empat perempuan terhubung dengan konflik sosial, politik, serta perubahan di Indonesia menjelang Reformasi.'],
            ['judul' => 'Amba', 'harga' => 125000, 'deskripsi' => 'Amba pergi ke Pulau Buru untuk mencari Bhisma, kekasihnya yang ditahan setelah peristiwa politik 1965.'],
            ['judul' => 'Ronggeng Dukuh Paruk', 'harga' => 99000, 'deskripsi' => 'Srintil menjadi ronggeng di Dukuh Paruk, sementara hubungannya dengan Rasus berkembang di tengah tradisi dan gejolak politik.'],
            ['judul' => 'Gadis Kretek', 'harga' => 99000, 'deskripsi' => 'Lebas menelusuri masa lalu bisnis kretek keluarganya dan menemukan kisah Dasiyah, perempuan peracik saus rokok.'],
            ['judul' => 'Dilan: Dia adalah Dilanku Tahun 1990', 'harga' => 95000, 'deskripsi' => 'Milea menceritakan perkenalannya dengan Dilan dan hubungan mereka sebagai siswa SMA di Bandung pada 1990.'],
            ['judul' => '5 cm', 'harga' => 99000, 'deskripsi' => 'Lima sahabat berpisah sementara untuk mengejar tujuan masing-masing, lalu berkumpul kembali dalam pendakian Gunung Semeru.'],
            ['judul' => 'Hujan', 'harga' => 75000, 'deskripsi' => 'Setelah bencana besar mengubah dunia, Lail mempertimbangkan prosedur untuk menghapus ingatan tentang masa lalunya.'],
            ['judul' => 'Bumi', 'harga' => 75000, 'deskripsi' => 'Raib mengetahui bahwa ia memiliki kemampuan khusus dan bersama Seli serta Ali menemukan dunia paralel yang tersembunyi.'],
            ['judul' => 'Negeri Para Bedebah', 'harga' => 89000, 'deskripsi' => 'Thomas, konsultan keuangan, berusaha menyelamatkan bank keluarganya saat krisis dan konspirasi bisnis mengancam.'],
            ['judul' => 'Tentang Kamu', 'harga' => 99000, 'deskripsi' => 'Pengacara muda Zaman menyelidiki riwayat hidup Sri Ningsih setelah perempuan itu meninggal di sebuah panti jompo di London.'],
            ['judul' => 'Kambing dan Hujan', 'harga' => 89000, 'deskripsi' => 'Persahabatan dan kisah cinta dua anak muda diuji oleh perbedaan tradisi keagamaan di desa mereka.'],
            ['judul' => 'Keluarga Cemara', 'harga' => 80000, 'deskripsi' => 'Keluarga Abah harus memulai hidup baru setelah kehilangan harta, sambil menjaga kebersamaan di tengah kesulitan ekonomi.'],
            ['judul' => 'Orang-Orang Biasa', 'harga' => 89000, 'deskripsi' => 'Sekelompok sahabat dari Belantik merencanakan perampokan bank demi membiayai pendidikan Aini, putri salah satu dari mereka.'],
            ['judul' => 'Ayah', 'harga' => 99000, 'deskripsi' => 'Sabari tetap merawat Amiru dan menyayangi Lena meski keluarganya terpisah oleh keadaan yang sulit.'],
            ['judul' => 'Sirkus Pohon', 'harga' => 100000, 'deskripsi' => 'Kehidupan warga Belantik saling terhubung melalui sebuah pohon delima, kisah cinta, dan upaya mereka mengubah nasib.'],
            ['judul' => 'Tenggelamnya Kapal Van der Wijck', 'harga' => 75000, 'deskripsi' => 'Zainuddin dan Hayati saling mencintai, tetapi hubungan mereka terhalang adat dan perbedaan kedudukan sosial.'],
            ['judul' => 'Salah Asuhan', 'harga' => 65000, 'deskripsi' => 'Hanafi menghadapi konflik identitas, pilihan hidup, dan prasangka sosial dalam hubungannya dengan Corrie.'],
            ['judul' => 'Anak Semua Bangsa', 'harga' => 99000, 'deskripsi' => 'Minke semakin memahami ketidakadilan kolonial dan mulai menggunakan tulisan untuk menyuarakan perubahan.'],
            ['judul' => 'Jejak Langkah', 'harga' => 99000, 'deskripsi' => 'Minke membangun pers dan terlibat dalam pergerakan awal kebangsaan di Hindia Belanda.'],
            ['judul' => 'Rumah Kaca', 'harga' => 99000, 'deskripsi' => 'Pangemanann mengawasi gerakan Minke untuk pemerintah kolonial dan menghadapi dampak moral dari pekerjaannya.'],
            ['judul' => 'Pangeran Cilik', 'harga' => 59000, 'deskripsi' => 'Seorang pilot yang terdampar di gurun bertemu pangeran kecil yang bercerita tentang perjalanan dan pertemuannya di berbagai planet.'],
            ['judul' => 'Sang Alkemis', 'harga' => 69000, 'deskripsi' => 'Santiago, seorang penggembala dari Andalusia, mengikuti mimpinya mencari harta karun di Mesir.'],
            ['judul' => 'Harry Potter dan Batu Bertuah', 'harga' => 150000, 'deskripsi' => 'Harry mengetahui bahwa dirinya penyihir dan memulai pendidikan di Hogwarts, tempat ia menemukan rahasia tentang Batu Bertuah.'],
            ['judul' => 'The Hobbit', 'harga' => 135000, 'deskripsi' => 'Bilbo Baggins bergabung dengan Thorin dan para kurcaci dalam perjalanan untuk merebut kembali Erebor dari naga Smaug.'],
            ['judul' => 'Pride and Prejudice', 'harga' => 89000, 'deskripsi' => 'Elizabeth Bennet dan Mr. Darcy menghadapi prasangka, harga diri, serta tuntutan sosial dalam kisah karya Jane Austen.'],
            ['judul' => 'To Kill a Mockingbird', 'harga' => 129000, 'deskripsi' => 'Scout Finch menyaksikan ayahnya membela Tom Robinson dalam perkara rasial di kota kecil Alabama pada era Depresi.'],
            ['judul' => '1984', 'harga' => 75000, 'deskripsi' => 'Winston Smith hidup di bawah pengawasan Partai totaliter dan mulai mempertanyakan kebenaran yang ditetapkan negara.'],
            ['judul' => 'Animal Farm', 'harga' => 69000, 'deskripsi' => 'Hewan-hewan menggulingkan pemilik peternakan, tetapi kepemimpinan babi kemudian menciptakan penindasan baru.'],
            ['judul' => 'The Great Gatsby', 'harga' => 69000, 'deskripsi' => 'Nick Carraway menyaksikan Jay Gatsby mengejar kembali Daisy di tengah kekayaan dan kehidupan sosial Amerika tahun 1920-an.'],
            ['judul' => 'The Kite Runner', 'harga' => 119000, 'deskripsi' => 'Persahabatan dan pengkhianatan Amir terhadap Hassan di Afghanistan membentuk pencarian penebusan bertahun-tahun kemudian.'],
            ['judul' => 'A Thousand Splendid Suns', 'harga' => 139000, 'deskripsi' => 'Kehidupan Mariam dan Laila bertaut di tengah pergolakan politik dan perang yang berlangsung selama beberapa dekade di Afghanistan.'],
            ['judul' => 'The Book Thief', 'harga' => 149000, 'deskripsi' => 'Liesel mencuri dan membaca buku di Jerman Nazi, sementara keluarga asuhnya menyembunyikan seorang pria Yahudi.'],
        ];

        $fiksi = Genre::query()->where('name', 'Fiksi')->firstOrFail();
        $pengembanganDiri = Genre::query()->where('name', 'Pengembangan Diri')->firstOrFail();

        foreach ($books as $book) {
            $genre = $book['judul'] === 'Filosofi Teras' ? $pengembanganDiri : $fiksi;

            Buku::query()
                ->where('judul', $book['judul'])
                ->update(['genre_id' => $genre->id]);

            $genre->books()->updateOrCreate(
                ['judul' => $book['judul']],
                [
                    'harga' => $book['harga'],
                    'deskripsi' => $book['deskripsi'],
                ],
            );
        }
    }
}
