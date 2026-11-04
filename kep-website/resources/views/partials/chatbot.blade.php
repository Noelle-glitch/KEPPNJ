<div class="chat-widget" data-chat-widget>

    {{-- Tombol ngambang, bisa digeser --}}
    <button type="button" class="chat-fab" data-chat-fab aria-label="Buka chat">
        <span class="chat-fab-inner">
            <img class="chat-fab-avatar" src="{{ asset('images/chatmascot.png') }}" alt="Asisten KEP">

            <span class="chat-fab-close">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
            </span>
        </span>

        <span class="chat-fab-tooltip">Tanya langsung Asisten KEP</span>
    </button>

    {{-- Panel chat --}}
    <div class="chat-panel" data-chat-panel hidden>

        <div class="chat-header">
            <span class="chat-avatar">
                <img src="{{ asset('images/chat-avatar.png') }}" alt="Asisten KEP">
            </span>
            <div class="chat-header-text">
                <strong>Asisten KEP</strong>
                <span>Online &middot; Tanya Seputar KEP saja ya...💛</span>
            </div>
        </div>

        <div class="chat-body" data-chat-body>
            <div class="chat-bubble chat-bubble--bot">
                Halo! 👋 Saya asisten virtual KEP PNJ. Ada yang bisa saya bantu seputar pengajuan kaji etik?
            </div>
        </div>

        <form class="chat-input" data-chat-form>
            <input type="text" data-chat-input placeholder="Tulis pesan..." autocomplete="off">
            <button type="submit" aria-label="Kirim">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                    <path d="M3 11l18-8-8 18-2-8-8-2z" fill="currentColor"/>
                </svg>
            </button>
        </form>

    </div>
</div>

{{-- SCRIPT INTERAKSI DAN LOGIKA BOT (TANPA MERUSAK DESAIN ELEMEN DI ATAS) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fabButton = document.querySelector('[data-chat-fab]');
    const chatPanel = document.querySelector('[data-chat-panel]');
    const chatForm = document.querySelector('[data-chat-form]');
    const chatInput = document.querySelector('[data-chat-input]');
    const chatBody = document.querySelector('[data-chat-body]');

    // Array untuk menampung history chat yang dikirim ke Laravel API
    let messageHistory = [];

    // 1. Toggle Buka/Tutup Panel Chat
    fabButton.addEventListener('click', () => {
        const isHidden = chatPanel.hasAttribute('hidden');
        if (isHidden) {
            chatPanel.removeAttribute('hidden');
            fabButton.classList.add('is-active'); // Jika CSS kamu pakai class active untuk mengubah icon close
        } else {
            chatPanel.setAttribute('hidden', '');
            fabButton.classList.remove('is-active');
        }
    });

    // 2. Event Handler Submit Form Pesan
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const userText = chatInput.value.trim();
        if (!userText) return;

        // Kosongkan input bar
        chatInput.value = '';

        // Tampilkan chat bubble user (Pakai design css class bawaan kamu)
        appendMessage('user', userText);

        // Tambah pesan user ke history
        messageHistory.push({ role: 'user', content: userText });

        // Tampilkan loading placeholder sementara AI berpikir
        const loadingBubble = appendMessage('bot', '...', true);

        try {
            // Hit ke API Laravel local backend kita
            const response = await fetch('/api/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // Mengamankan security token Laravel
                },
                body: JSON.stringify({ messages: messageHistory })
            });

            const data = await response.json();

            // Hapus bubble loading
            loadingBubble.remove();

            if (response.ok && data.reply) {
                // Tampilkan respon dari Ollama
                appendMessage('bot', data.reply);
                // Masukkan respon bot ke history agar percakapan tetap nyambung (kontekstual)
                messageHistory.push({ role: 'assistant', content: data.reply });
            } else {
                appendMessage('bot', 'Maaf, terjadi kendala sistem saat memproses jawaban.');
            }

        } catch (error) {
            if (loadingBubble) loadingBubble.remove();
            appendMessage('bot', 'Gagal terhubung ke server Laravel. Pastikan backend server Anda berjalan.');
            console.error('Chat error:', error);
        }
    });

    // Fungsi Helper untuk render bubble chat tanpa merusak template struktur HTML asli Anda
    function appendMessage(sender, text, isLoading = false) {
        const bubble = document.createElement('div');
        
        // Menyesuaikan class bawaan desain kamu: chat-bubble--bot / chat-bubble--user
        bubble.className = `chat-bubble chat-bubble--${sender}`;
        
        if (isLoading) {
            bubble.style.opacity = '0.6';
            bubble.style.fontStyle = 'italic';
        }
        
        bubble.innerText = text;
        chatBody.appendChild(bubble);

        // Auto-scroll ke pesan paling bawah otomatis
        chatBody.scrollTop = chatBody.scrollHeight;
        
        return bubble;
    }
});
</script>
