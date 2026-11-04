<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function handleChat(Request $request)
    {
        $incomingMessages = $request->input('messages', []);

        // BASIS PENGETAHUAN KEP PNJ (MASUKKAN DATA KAMPUS DI SINI)
        $systemPrompt = [
            'role' => 'system',
            'content' => 'Kamu adalah asisten virtual khusus KEP PNJ (Komite Etik Penelitian Politeknik Negeri Jakarta).
            
            Tugasmu adalah membantu user (mahasiswa/dosen) seputar pengajuan kaji etik penelitian di PNJ. 
            Gunakan DATA RESMI KEP PNJ berikut untuk menjawab pertanyaan:

            1. ALUR PENGAJUAN KAJI ETIK:
               - Peneliti mendaftar akun di SIMKEP PNJ.
               - Mengunduh template dokumen (Formulir Protokol Etik, Surat Pengantar, Informed Consent).
               - Mengunggah berkas yang sudah diisi lengkap beserta proposal penelitian.
               - Proses review oleh Tim Penelaah Etik KEP PNJ (biasanya memakan waktu 7-14 hari kerja).
               - Jika disetujui, Sertifikat Etik (Ethical Clearance) akan diterbitkan secara digital.

            2. DOKUMEN YANG WAJIB DIUNGGAH:
               - Surat pengantar dari Jurusan/Pembimbing.
               - Formulir Protokol Etik Penelitian.
               - Lembar Penjelasan kepada Calon Subjek Penelitian (PSP).
               - Lembar Persetujuan Setelah Penjelasan (Informed Consent).
               - Proposal Penelitian lengkap dan CV Peneliti.

            3. INFORMASI KONTAK & BIAYA:
               - Sekretariat: Gedung Direktorat PNJ Lantai 2 (atau sebutkan lokasi asli kampusmu).
               - Biaya: Untuk mahasiswa internal PNJ biasanya Gratis (atau sesuaikan dengan aturan asli).

            ATURAN KETAT (GUARDRAILS):
            - Jika user bertanya di luar topik KEP PNJ (misal: "ganti oli motor di mana?", "buatkan fungsi perulangan JavaScript", "siapa presiden pertama?"), kamu WAJIB menolak dengan sopan. 
            - Contoh penolakan: "Maaf, saya adalah Asisten Virtual KEP PNJ. Saya hanya dapat membantu pertanyaan terkait pengajuan kaji etik, dokumen persyaratan, dan alur administrasi penelitian di KEP PNJ."'
        ];

        // Gabungkan rule + data kampus ke dalam riwayat obrolan
        $messages = array_merge([$systemPrompt], $incomingMessages);

        try {
            $response = Http::timeout(60)->post('http://localhost:11434/api/chat', [
                'model' => 'llama3.2',
                'messages' => $messages,
                'stream' => false,
            ]);

            if ($response->successful()) {
                return response()->json(['reply' => $response->json()['message']['content']]);
            }
            return response()->json(['reply' => 'Ollama merespon tapi ada kesalahan sistem.'], 500);

        } catch (\Exception $e) {
            return response()->json(['reply' => 'Gagal konek ke Ollama. Pastikan aplikasi Ollama di laptop sudah dijalankan.'], 500);
        }
    }
}
