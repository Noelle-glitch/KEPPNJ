<?php

namespace App\Http\Controllers;

class FaqController extends Controller
{
    public function index()
    {
        /*
         | Tambah/ubah pertanyaan & jawaban di sini.
         */
        $faqs = [
            [
                'q' => 'Apa itu Komite Etik Penelitian (KEP)?',
                'a' => 'KEP adalah unit independen di Politeknik Negeri Jakarta yang bertugas menilai kelayakan etik suatu penelitian sebelum dilaksanakan, guna melindungi hak, martabat, dan kesejahteraan subjek penelitian, baik manusia maupun hewan.',
            ],
            [
                'q' => 'Siapa saja yang wajib mengajukan kaji etik?',
                'a' => 'Seluruh peneliti (dosen, mahasiswa, maupun tenaga kependidikan) yang penelitiannya melibatkan manusia atau hewan sebagai subjek, termasuk penelitian skripsi, tesis, dan disertasi.',
            ],
            [
                'q' => 'Berapa lama proses kaji etik biasanya berlangsung?',
                'a' => 'Rata-rata proses memakan waktu sekitar 14 hari kerja sejak dokumen dinyatakan lengkap, tergantung kompleksitas penelitian dan kelengkapan berkas yang diajukan.',
            ],
            [
                'q' => 'Bagaimana cara mengajukan permohonan kaji etik?',
                'a' => 'Pengajuan dilakukan melalui Layanan Kaji Etik Online dengan melengkapi dokumen sesuai kategori penelitian (Kesehatan/KEPK, Hewan/KEH, atau Sosial Humaniora/KEPSH). Detail persyaratan bisa dilihat di halaman masing-masing kategori.',
            ],
            [
                'q' => 'Apakah ada biaya untuk pengajuan kaji etik?',
                'a' => 'Ya, biaya layanan kaji etik mengacu pada SK Rektor yang berlaku. Rincian tarif dan cara pembayaran dijelaskan di halaman masing-masing kategori kaji etik.',
            ],
            [
                'q' => 'Apa yang terjadi jika pengajuan ditolak atau perlu revisi?',
                'a' => 'Peneliti akan menerima catatan perbaikan dari Komite Etik dan dapat mengajukan kembali setelah melakukan revisi sesuai catatan tersebut.',
            ],
        ];

        return view('faq.index', compact('faqs'));
    }
}