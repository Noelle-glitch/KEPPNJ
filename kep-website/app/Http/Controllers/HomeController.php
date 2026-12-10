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
    'Komite Etik Penelitian (KEP) Politeknik Negeri Jakarta merupakan unit independen yang bertugas menilai kelayakan etik penelitian di lingkungan PNJ. Keberadaan KEP adalah wujud komitmen PNJ untuk menjaga dan memperkuat integritas penelitian, karena integritas merupakan bentuk tanggung jawab ilmiah yang harus ditegakkan oleh setiap perguruan tinggi.',
    'Dengan adanya KEP, PNJ memiliki lembaga yang secara mandiri memproses kaji etik, sehingga dosen, mahasiswa, dan tenaga kependidikan memiliki rujukan yang jelas sebelum memulai penelitian. KEP juga terus berkoordinasi dengan unit-unit terkait di PNJ untuk membangun budaya riset yang berintegritas, serta meningkatkan kualitas layanannya secara berkelanjutan.',
    'Tuntutan akan riset yang berintegritas semakin tinggi, mulai dari perencanaan, pelaksanaan, hingga publikasi hasil penelitian. Karena itu KEP senantiasa memperhatikan tata kelola, akuntabilitas, dan perbaikan mutu layanan. Dalam menilai usulan penelitian, KEP menjamin perlindungan terhadap hak, martabat, dan kesejahteraan subjek manusia maupun hewan, serta mendorong pelaksanaan riset yang bertanggung jawab secara etis dan ilmiah.',
],
            'signer_role' => 'Kepala,',
            'signer_name' => 'Prof. Dr. Dra. Ina Sukaesih, M.M., M.Hum.',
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
            'phone'   => '(021) 7270036',
            'email'   => 'kep@pnj.ac.id',
        ];

        return view('home.index', compact('slides', 'profile', 'services', 'contact'));
    }
}
