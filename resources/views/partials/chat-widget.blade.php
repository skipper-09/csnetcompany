<link rel="stylesheet"
    href="{{ asset('front-end/css/chat-widget.css') }}?v={{ filemtime(public_path('front-end/css/chat-widget.css')) }}">

<div id="csnet-chat-root">
    <div id="csnet-chat-panel" class="is-hidden">
        <div class="csnet-header">
            <div>
                <div class="csnet-title">Asisten MyCSNET</div>
                <div class="csnet-subtitle">Panduan layanan &amp; cek area via koordinat</div>
            </div>
            <button id="csnet-chat-close" type="button" aria-label="Tutup chat">&times;</button>
        </div>

        <div id="csnet-chat-messages" aria-live="polite">
            <div class="csnet-bubble-bot">
                Halo! Ada yang bisa saya bantu terkait paket internet, pasang baru, tagihan, atau cek area? Anda juga
                bisa ketik koordinat seperti <strong>-8.2429859, 114.3556829</strong>.
            </div>
        </div>

        <form id="csnet-start-form" class="is-hidden">
            <label>Nama
                <input name="name" type="text" required minlength="2" maxlength="100" autocomplete="name"
                    placeholder="Masukkan Nama Anda">
            </label>
            <label>Nomor WhatsApp
                <input name="phone" type="tel" required maxlength="20" autocomplete="tel"
                    placeholder="Masukkan Nomor WhatsApp">
            </label>
            <p id="csnet-start-error" role="alert"></p>
            <button class="csnet-btn-dark" type="submit">Mulai Chat</button>
        </form>

        <form id="csnet-chat-form" class="is-hidden">
            <input id="csnet-chat-input" type="text" required maxlength="1000" autocomplete="off"
                aria-label="Tulis pesan" placeholder="Tulis pesan atau koordinat...">
            <button id="csnet-chat-send" class="csnet-btn-dark" type="submit">Kirim</button>
        </form>
    </div>

    <button id="csnet-chat-toggle" type="button" aria-label="Buka chat bantuan MyCSNET">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <span>Tanya MyCSNET</span>
    </button>
</div>

<script>
    (() => {
        const byId = (id) => document.getElementById(id);
        const els = {
            toggleBtn: byId('csnet-chat-toggle'),
            closeBtn: byId('csnet-chat-close'),
            panel: byId('csnet-chat-panel'),
            messages: byId('csnet-chat-messages'),
            startForm: byId('csnet-start-form'),
            startError: byId('csnet-start-error'),
            form: byId('csnet-chat-form'),
            input: byId('csnet-chat-input'),
            sendBtn: byId('csnet-chat-send'),
        };
        const urls = {
            start: @json(route('chat.start')),
            messages: @json(route('chat.messages')),
            send: @json(route('chat.send')),
            cs: @json(route('chat.cs')),
        };
        const csrfToken = @json(csrf_token());
        const shown = new Set();
        let started = null;
        let busy = false;
        let timer;

        const isOpen = () => !els.panel.classList.contains('is-hidden');

        function setStarted(value) {
            started = value;
            els.startForm.classList.toggle('is-hidden', value);
            els.form.classList.toggle('is-hidden', !value);
        }

        function setBusy(value) {
            busy = value;
            els.input.disabled = value;
            els.sendBtn.disabled = value;
        }

        function scrollToBottom() {
            els.messages.scrollTop = els.messages.scrollHeight;
        }

        async function api(url, body) {
            const res = await fetch(url, {
                method: body ? 'POST' : 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: body ? JSON.stringify(body) : undefined,
            });
            if (res.ok) return res.json();

            if (res.status === 409) setStarted(false);
            if (res.status === 409 || res.status === 422) throw new Error((await res.json()).message);
            if (res.status === 419) throw new Error('Sesi berakhir. Muat ulang halaman.');
            if (res.status === 429) throw new Error('Terlalu banyak pesan. Tunggu sebentar.');
            throw new Error('Gagal terhubung ke server. Silakan coba lagi.');
        }

        function formatBotMessage(raw) {
            return raw
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/^###\s+(.+)$/gm, '<div class="csnet-heading">$1</div>')
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/^\s*[-*]\s+(.+)$/gm, '<div class="csnet-bullet">$1</div>')
                .replace(/\n{2,}/g, '<br><br>')
                .replace(/\n/g, '<br>');
        }

        function appendBubble(text, isUser = false) {
            const div = document.createElement('div');
            div.className = isUser ? 'csnet-bubble-user' : 'csnet-bubble-bot';
            if (isUser) div.textContent = text;
            else div.innerHTML = formatBotMessage(text);

            els.messages.appendChild(div);
            scrollToBottom();
            return div;
        }

        function addMessage(message) {
            if (shown.has(message.id)) return null;
            shown.add(message.id);
            return appendBubble(message.content, message.mine);
        }

        function appendCsButton(container) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'csnet-btn-dark csnet-cs-btn';
            btn.textContent = 'Pindah ke Chat CS';
            btn.addEventListener('click', async () => {
                if (busy) return;
                btn.disabled = true;
                setBusy(true);

                try {
                    (await api(urls.cs, {})).messages.forEach(addMessage);
                    btn.remove();
                } catch (err) {
                    btn.disabled = false;
                    appendBubble(err.message);
                } finally {
                    setBusy(false);
                    els.input.focus();
                }
            });
            container.appendChild(btn);
            scrollToBottom();
        }

        // Ambil riwayat dan balasan CS selama panel terbuka
        async function refresh() {
            clearTimeout(timer);
            if (!isOpen()) return;

            if (!busy && !document.hidden) {
                try {
                    const data = await api(urls.messages);
                    if (!busy) {
                        setStarted(data.started);
                        data.messages.forEach(addMessage);
                    }
                } catch (err) {
                    console.error(err);
                    if (started === null) setStarted(false);
                }
            }

            clearTimeout(timer);
            if (started !== false) timer = setTimeout(refresh, 4000);
        }

        els.startForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (busy) return;

            const button = els.startForm.querySelector('button');
            const body = Object.fromEntries(new FormData(els.startForm));
            button.disabled = true;
            els.startError.textContent = '';
            setBusy(true);

            try {
                const data = await api(urls.start, body);
                setStarted(true);
                data.messages.forEach(addMessage);
            } catch (err) {
                els.startError.textContent = err.message;
            } finally {
                button.disabled = false;
                setBusy(false);
                if (started) els.input.focus();
                refresh();
            }
        });

        els.form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = els.input.value.trim();
            if (!text || busy) return;

            const userBubble = appendBubble(text, true);
            const loading = appendBubble('Sedang memproses...');
            els.input.value = '';
            setBusy(true);

            try {
                const data = await api(urls.send, {
                    message: text
                });
                loading.remove();

                const [mine, ...replies] = data.messages;
                shown.add(mine.id);
                const last = replies.map(addMessage).pop();
                if (data.handoff && last) appendCsButton(last);
            } catch (err) {
                userBubble.remove();
                loading.textContent = err.message;
                els.input.value = text;
            } finally {
                setBusy(false);
                els.input.focus();
                scrollToBottom();
            }
        });

        els.toggleBtn.addEventListener('click', async () => {
            els.panel.classList.toggle('is-hidden');
            await refresh();
            if (isOpen() && started) els.input.focus();
        });

        els.closeBtn.addEventListener('click', () => els.panel.classList.add('is-hidden'));
    })();
</script>
