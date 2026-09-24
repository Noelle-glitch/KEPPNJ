<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        /*
         | Taruh gambar slider di: public/images/
         | Array $slides ini otomatis dimuat oleh carousel di Blade kamu.
         */
        $slides = [
            [
                'image' => 'fotocarousel1.png', 
            ],
            [
                'image' => 'fotocarousel2.png', 
            ],
            [
                'image' => 'carousel3.jpeg', 
            ],
        ];

        /*
         | Sambutan. Ganti teks di bawah dengan naskah asli.
         */
        $profile = [
            'title' => 'Komite Etik Penelitian PNJ University',
            'paragraphs' => [
                'Lorem ipsum dolor sit amet (KEP) merupakan unit independen yang dibentuk berdasarkan Peraturan Majelis Wali Amanat ABC Nomor 00/XYZ-123/P/2024 dalam koordinasi Wakil Rektor III. Sebelumnya, pengelolaan etik penelitian dilaksanakan melalui dua komite, yaitu Komite Etik Penelitian yang Melibatkan Subjek A dan Komite Etik B. Kedua komite tersebut berada di bawah koordinasi Direktorat Riset dan Inovasi sampai dengan 2024.',
                'Seiring terbentuknya Komite Etik Penelitian, lembaga memiliki struktur yang otonom dalam memproses kaji etik. Sivitas akademika, tenaga kependidikan, serta pihak terkait semakin memiliki kesadaran terhadap etika penelitian dan urgensi riset berintegritas.',
                'Meningkatnya tuntutan riset yang berintegritas membuat komite selalu memperhatikan tata kelola, akuntabilitas, dan perbaikan mutu layanan. Komite menjamin perlindungan terhadap hak, martabat, dan kesejahteraan subjek manusia maupun hewan.',
            ],
            'signer_role' => 'Kepala,',
            'signer_name' => 'Prof. Dr. Ir. Lorem Ipsum, M.Agr.',
        ];

        /*
         | Tiga kartu layanan. Taruh ikon di public/images/.
         */
        $services = [
            [
                'title' => 'Kaji Etik Sosial Humaniora',
                'desc'  => 'Untuk penelitian yang melibatkan manusia sebagai subjek dalam bidang sosial dan humaniora.',
                'icon'  => 'ikon-sosial.png',
                'url'   => '#',
            ],
            [
                'title' => 'Kaji Etik Kesehatan',
                'desc'  => 'Untuk penelitian klinis dan kesehatan yang melibatkan partisipan manusia.',
                'icon'  => 'ikon-kesehatan.png',
                'url'   => '#',
            ],
            [
                'title' => 'Kaji Etik Penelitian Hewan',
                'desc'  => 'Untuk penelitian yang menggunakan hewan coba sesuai prinsip kesejahteraan hewan.',
                'icon'  => 'ikon-hewan.png',
                'url'   => '#',
            ],
        ];

        /*
         | Kontak di footer.
         */
        $contact = [
            'address' => 'Jl. Prof. Dr. G.A. Siwabessy, Kampus UI, Depok 16425, Jawa Barat',
            'phone'   => '+62 812-3456-7890',
            'email'   => 'kep@pnj.ac.id',
        ];

        return view('home.index', compact('slides', 'profile', 'services', 'contact'));
    }
}
