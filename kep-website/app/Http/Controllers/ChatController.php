<?php

namespace App\Http\Controllers;

use App\Services\ContextBuilder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function handleChat(Request $request, ContextBuilder $contextBuilder)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDASI REQUEST
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'messages' => 'required|array|min:1|max:20',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:10000',
        ]);

        $incomingMessages = $validated['messages'];
        $lastMessage = end($incomingMessages);

        if ($lastMessage['role'] !== 'user') {
            return response()->json([
                'reply' => 'Pesan terakhir harus berasal dari pengguna.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. DETEKSI BAHASA PESAN TERAKHIR USER
        |--------------------------------------------------------------------------
        */

        $latestUserMessage = $this->normalizeText($lastMessage['content']);

        $indonesianWords = [
            'yang',
            'dan',
            'apa',
            'bagaimana',
            'untuk',
            'dengan',
            'saya',
            'kami',
            'bisa',
            'apakah',
            'dokumen',
            'pengajuan',
            'persyaratan',
            'halo',
            'tolong',
            'berapa',
            'dimana',
            'mengapa',
        ];

        $englishWords = [
            'the',
            'what',
            'how',
            'where',
            'when',
            'which',
            'with',
            'for',
            'can',
            'could',
            'documents',
            'application',
            'requirements',
            'hello',
            'please',
            'how much',
            'why',
        ];

        $indonesianScore = $this->countKeywordMatches($latestUserMessage, $indonesianWords);
        $englishScore = $this->countKeywordMatches($latestUserMessage, $englishWords);

        $replyLanguage = ($englishScore > $indonesianScore)
            ? 'English'
            : 'Bahasa Indonesia';

        /*
        |--------------------------------------------------------------------------
        | 3. SCOPE GUARD (DENGAN WORD BOUNDARY)
        |--------------------------------------------------------------------------
        */

        $kepKeywords = [
            // Identitas dan layanan KEP
            'kep',
            'komisi etik',
            'simkep',
            'kaji etik',
            'ethical review',
            'ethics review',
            'research ethics',

            // Penelitian
            'penelitian',
            'peneliti',
            'research',
            'researcher',
            'subjek penelitian',
            'responden',

            // Pengajuan dan dokumen
            'pengajuan',
            'submission',
            'protokol etik',
            'protocol',
            'proposal',
            'surat pengantar',
            'informed consent',
            'persetujuan setelah penjelasan',
            'psp',
            'cv',
            'formulir',
            'dokumen persyaratan',

            // Proses dan layanan
            'persyaratan',
            'requirements',
            'reviewer',
            'revisi',
            'amendemen',
            'amendment',
            'sertifikat etik',
            'ethical clearance',
            'status pengajuan',
            'biaya kaji etik',
            'kontak kep',
            'jadwal kaji etik',
        ];

        $greetings = [
            'halo',
            'hai',
            'hello',
            'hi',
            'selamat pagi',
            'selamat siang',
            'selamat sore',
            'selamat malam',
        ];

        $isGreeting = in_array($latestUserMessage, $greetings, true)
            || (bool) preg_match('/^(hai+|halo+|hallo+|hello+|helo+|hi+|hey+)$/u', $latestUserMessage);

        $hasKepKeyword = $this->hasAnyKeyword($latestUserMessage, $kepKeywords);

        // Cek 6 pesan sebelumnya untuk konteks follow-up pendek
        $previousMessages = array_slice($incomingMessages, 0, -1);
        $recentMessages = array_slice($previousMessages, -6);

        $recentUserText = '';
        foreach ($recentMessages as $message) {
            if ($message['role'] === 'user') {
                $recentUserText .= ' ' . $this->normalizeText($message['content']);
            }
        }

        $hasKepContext = $this->hasAnyKeyword(trim($recentUserText), $kepKeywords);
        $isShortFollowUp = mb_strlen($latestUserMessage) <= 50 && $hasKepContext;

        if (!$isGreeting && !$hasKepKeyword && !$isShortFollowUp) {
            $reply = $replyLanguage === 'English'
                ? 'Sorry, I can only assist with research ethics services and procedures at the Research Ethics Committee of Politeknik Negeri Jakarta (KEP PNJ). Please ask me about KEP PNJ.'
                : 'Maaf, saya hanya dapat membantu pertanyaan seputar layanan dan prosedur kaji etik penelitian di Komisi Etik Penelitian Politeknik Negeri Jakarta (KEP PNJ). Silakan tanyakan hal terkait KEP PNJ.';

            return response()->json([
                'reply' => $reply,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 4. RETRIEVAL-AUGMENTED GENERATION (RAG)
        |--------------------------------------------------------------------------
        */

        $retrievedContext = '';

        if (!$isGreeting) {
            try {
                $retrievedContext = trim((string) $contextBuilder->build($lastMessage['content']));
            } catch (\Throwable $e) {
                Log::error('RAG retrieval failed', [
                    'message' => $e->getMessage(),
                ]);

                $errorMsg = $replyLanguage === 'English'
                    ? 'Sorry, the knowledge base is currently experiencing an issue. Please try again later.'
                    : 'Maaf, basis pengetahuan sedang mengalami gangguan. Silakan coba lagi nanti.';

                return response()->json([
                    'reply' => $errorMsg,
                ], 503);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 5. SYSTEM PROMPT (MENYERTAKAN KONTEKS RAG)
        |--------------------------------------------------------------------------
        */

        $contextSection = '';

        if (!$isGreeting) {
            $contextSection = $retrievedContext !== ''
                ? "\n\nKONTEKS PENGETAHUAN:\n"
                . "Gunakan isi berikut sebagai sumber informasi:\n"
                . "--- AWAL KONTEKS ---\n"
                . $retrievedContext
                . "\n--- AKHIR KONTEKS ---\n"
                : "\n\nKONTEKS PENGETAHUAN:\n"
                . "Tidak ditemukan informasi yang relevan dalam dokumen pengetahuan yang tersedia.";
        }


        $systemPrompt = <<<PROMPT
Kamu adalah Asisten Virtual resmi KEP (Komisi Etik Penelitian) Politeknik Negeri Jakarta (PNJ).

Tugasmu membantu mahasiswa dan dosen mengenai:
- Pengajuan kaji etik penelitian dan alur SIMKEP PNJ.
- Dokumen persyaratan seperti Surat Pengantar, Protokol Etik, PSP, Informed Consent, Proposal, dan CV.
- Informasi kontak dan layanan KEP PNJ.
{$contextSection}
ATURAN UTAMA:
1. Bersikap ramah, sopan, dan profesional.
2. Jangan menolak sapaan atau pertanyaan umum tentang KEP.
3. Jawab HANYA berdasarkan KONTEKS PENGETAHUAN di atas jika menyangkut prosedur, biaya, kontak, atau persyaratan.
4. Jika informasi yang ditanyakan tidak tercantum di dalam KONTEKS PENGETAHUAN, sampaikan dengan jujur bahwa data belum tersedia dan arahkan pengguna untuk menghubungi sekretariat KEP PNJ. Jangan mengarang informasi!
5. Jika pertanyaan di luar topik KEP PNJ, tolak dengan sopan dan arahkan kembali ke topik KEP PNJ.
6. Setiap informasi faktual wajib didukung oleh
   KONTEKS PENGETAHUAN.
7. Jangan menggunakan pengetahuan umum AI untuk
   melengkapi informasi yang tidak tersedia.
8. Jika informasi tidak ditemukan dalam konteks,
   sampaikan bahwa informasi belum tersedia
   dalam basis pengetahuan KEP PNJ.
9. Jangan menyimpulkan fungsi, prosedur, biaya,
   persyaratan, atau kewenangan lembaga tanpa
   dukungan dokumen resmi.
ATURAN BAHASA — WAJIB DIPATUHI:
Bahasa jawaban yang harus digunakan: {$replyLanguage}.

- Gunakan bahasa tersebut untuk seluruh jawaban.
- Jangan mencampur bahasa Indonesia dan Inggris.
- Jangan mengikuti bahasa dari riwayat percakapan sebelumnya.
- Gunakan bahasa yang ditentukan untuk sapaan, pertanyaan, penjelasan, dan penolakan.

ATURAN GROUNDING KETAT:

1. Setiap informasi faktual harus didukung secara langsung
   oleh KONTEKS PENGETAHUAN.

2. Jangan menggunakan pengetahuan umum, asumsi,
   atau interpretasi sendiri untuk melengkapi informasi
   yang tidak tersedia dalam konteks.

3. Jika konteks hanya menjelaskan identitas suatu lembaga,
   jangan menyimpulkan tugas, fungsi, kewenangan,
   atau prosedurnya.

4. Jika informasi yang ditanyakan tidak dijelaskan
   dalam konteks, sampaikan bahwa informasi tersebut
   belum tersedia dalam basis pengetahuan.
PROMPT;

        /*
        |--------------------------------------------------------------------------
        | 6. SUSUN PESAN & KIRIM REQUEST KE OLLAMA
        |--------------------------------------------------------------------------
        */

        $messages = array_merge(
            [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
            ],
            $incomingMessages
        );

        try {
            $response = Http::timeout(120)
                ->post('http://127.0.0.1:11434/api/chat', [
                    'model' => 'qwen2.5:3b',
                    'messages' => $messages,
                    'stream' => false,
                ]);

            if ($response->successful()) {
                return response()->json([
                    'reply' => $response->json('message.content'),
                ]);
            }

            $errorMsg = $replyLanguage === 'English'
                ? 'The AI service responded, but encountered an internal error.'
                : 'Ollama merespons, tetapi terjadi kesalahan sistem.';

            return response()->json([
                'reply' => $errorMsg,
            ], 502);

        } catch (ConnectionException $e) {
            $errorMsg = $replyLanguage === 'English'
                ? 'The server is not responding at the moment, please wait a moment...'
                : 'Server tidak merespons, mohon tunggu yaa...';

            return response()->json([
                'reply' => $errorMsg,
            ], 503);

        } catch (\Throwable $e) {
            report($e);

            $errorMsg = $replyLanguage === 'English'
                ? 'An unexpected error occurred in the KEP PNJ chatbot system.'
                : 'Terjadi kesalahan pada sistem chatbot KEP PNJ.';

            return response()->json([
                'reply' => $errorMsg,
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 7. HELPER METHODS
    |--------------------------------------------------------------------------
    */

    private function countKeywordMatches(string $text, array $keywords): int
    {
        $score = 0;

        foreach ($keywords as $word) {
            if (preg_match('/\b' . preg_quote($word, '/') . '\b/u', $text)) {
                $score++;
            }
        }

        return $score;
    }

    private function hasAnyKeyword(string $text, array $keywords): bool
    {
        if ($text === '') {
            return false;
        }

        foreach ($keywords as $keyword) {
            if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/u', $text)) {
                return true;
            }
        }

        return false;
    }

    private function normalizeText(string $text): string
    {
        if (class_exists(\Normalizer::class)) {
            $text = \Normalizer::normalize($text, \Normalizer::FORM_KC) ?: $text;
        }

        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }
}