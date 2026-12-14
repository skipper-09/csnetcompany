<link rel="stylesheet" href="{{ asset('front-end/css/chat-widget.css') }}">

{{-- <div id="csnet-chat-root">
    <div id="csnet-chat-panel" class="is-hidden">
        <div class="csnet-header">
            <div>
                <div class="csnet-title">Asisten MyCSNET</div>
                <div class="csnet-subtitle">Jawaban otomatis dari panduan layanan</div>
            </div>
            <button id="csnet-chat-close" type="button" aria-label="Tutup chat">&times;</button>
        </div>

        <div id="csnet-chat-messages">
            <div class="csnet-bubble-bot">
                Halo! Ada yang bisa saya bantu terkait paket internet, pasang baru, tagihan, atau gangguan MyCSNET?
            </div>
        </div>

        <form id="csnet-chat-form">
            <input id="csnet-chat-input" type="text" required autocomplete="off"
                placeholder="Tulis pertanyaan, misal: kapan terisolir..." />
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
        document.body.classList.add('csnet-cw-hidden');

        const els = {
            root: document.getElementById('csnet-chat-root'),
            toggleBtn: document.getElementById('csnet-chat-toggle'),
            closeBtn: document.getElementById('csnet-chat-close'),
            panel: document.getElementById('csnet-chat-panel'),
            form: document.getElementById('csnet-chat-form'),
            input: document.getElementById('csnet-chat-input'),
            sendBtn: document.getElementById('csnet-chat-send'),
            messages: document.getElementById('csnet-chat-messages'),
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const askUrl = @json(route('chat.ask'));
        const outOfContextPhrases = [
            'di luar pemahaman kami',
            'hubungi tim cs',
            'hubungi css',
        ];

        function setFormDisabled(disabled) {
            els.input.disabled = disabled;
            els.sendBtn.disabled = disabled;
        }

        function scrollToBottom() {
            els.messages.scrollTop = els.messages.scrollHeight;
        }

        function escapeHtml(text) {
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function formatBotMessage(raw) {
            return escapeHtml(raw)
                .replace(/^###\s+(.+)$/gm, '<div class="csnet-heading">$1</div>')
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/^\s*[-*]\s+(.+)$/gm, '<div class="csnet-bullet">$1</div>')
                .replace(/\n{2,}/g, '<br><br>')
                .replace(/\n/g, '<br>');
        }

        function setChatwootVisible(visible) {
            document.body.classList.toggle('csnet-cw-hidden', !visible);
            if (window.$chatwoot && typeof window.$chatwoot.toggle === 'function') {
                window.$chatwoot.toggle(visible ? 'show' : 'hide');
            }
        }

        function openChatwootWindow() {
            els.panel.classList.add('is-hidden');
            els.root.classList.add('is-hidden');
            setChatwootVisible(true);

            setTimeout(() => {
                if (window.$chatwoot && typeof window.$chatwoot.toggle === 'function') {
                    window.$chatwoot.toggle('open');
                    return;
                }

                const cwBubble = document.querySelector('.woot-widget-bubble');
                if (cwBubble) {
                    cwBubble.click();
                } else {
                    els.root.classList.remove('is-hidden');
                    alert('Jendela chat CS belum termuat di halaman ini.');
                }
            }, 80);
        }

        function appendCsHandoffButton(container) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'csnet-btn-dark csnet-cs-btn';
            btn.textContent = 'Pindah ke Chat CS';
            btn.addEventListener('click', openChatwootWindow);
            container.appendChild(btn);
        }

        function isOutOfContextReply(text) {
            const lower = text.toLowerCase();
            return outOfContextPhrases.some((phrase) => lower.includes(phrase));
        }

        function appendBubble(text, isUser = false) {
            const div = document.createElement('div');
            if (isUser) {
                div.className = 'csnet-bubble-user';
                div.textContent = text;
            } else {
                div.className = 'csnet-bubble-bot';
                div.innerHTML = formatBotMessage(text);
            }
            els.messages.appendChild(div);
            scrollToBottom();
            return div;
        }

        async function sendQuestion(question) {
            const res = await fetch(askUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: question
                }),
            });

            const data = await res.json();
            return data.reply || 'Maaf, terjadi kendala saat memproses pertanyaan.';
        }

        window.addEventListener('chatwoot:close', () => {
            setChatwootVisible(false);
            els.root.classList.remove('is-hidden');
        });

        els.toggleBtn.addEventListener('click', () => {
            els.panel.classList.toggle('is-hidden');
            if (!els.panel.classList.contains('is-hidden')) {
                els.input.focus();
            }
        });

        els.closeBtn.addEventListener('click', () => {
            els.panel.classList.add('is-hidden');
        });

        els.form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = els.input.value.trim();
            if (!text) return;

            appendBubble(text, true);
            els.input.value = '';
            setFormDisabled(true);

            const loadingBubble = appendBubble('Sedang mencari jawaban...', false);

            try {
                const replyText = await sendQuestion(text);
                loadingBubble.innerHTML = formatBotMessage(replyText);

                if (isOutOfContextReply(replyText)) {
                    appendCsHandoffButton(loadingBubble);
                    scrollToBottom();
                }
            } catch (err) {
                loadingBubble.textContent = 'Gagal terhubung ke server. Silakan coba lagi.';
            } finally {
                setFormDisabled(false);
                els.input.focus();
                scrollToBottom();
            }
        });
    })();
</script> --}}


<div id="csnet-chat-root">
    <div id="csnet-chat-panel" class="is-hidden">
        <div class="csnet-header">
            <div>
                <div class="csnet-title">Asisten MyCSNET</div>
                <div class="csnet-subtitle">Panduan layanan &amp; cek area via koordinat</div>
            </div>
            <button id="csnet-chat-close" type="button" aria-label="Tutup chat">&times;</button>
        </div>

        <div id="csnet-chat-messages">
            <div class="csnet-bubble-bot">
                Halo! Ada yang bisa saya bantu terkait paket internet, pasang baru, tagihan, atau cek area? Anda juga
                bisa ketik koordinat seperti <strong>-8.2429859, 114.3556829</strong>.
            </div>
        </div>

        <form id="csnet-chat-form">
            <input id="csnet-chat-input" type="text" required autocomplete="off"
                placeholder="Ketik pertanyaan atau tikor (-8.2429859, 114.3556829)..." />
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
        document.body.classList.add('csnet-cw-hidden');

        const els = {
            root: document.getElementById('csnet-chat-root'),
            toggleBtn: document.getElementById('csnet-chat-toggle'),
            closeBtn: document.getElementById('csnet-chat-close'),
            panel: document.getElementById('csnet-chat-panel'),
            form: document.getElementById('csnet-chat-form'),
            input: document.getElementById('csnet-chat-input'),
            sendBtn: document.getElementById('csnet-chat-send'),
            messages: document.getElementById('csnet-chat-messages'),
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const askUrl = @json(route('chat.ask'));
        const coverageApiUrl = @json(rtrim(config('app.base_url_api'), '/'));
        const outOfContextPhrases = [
            'di luar pemahaman kami',
            'hubungi tim cs',
            'hubungi css',
        ];

        function setFormDisabled(disabled) {
            els.input.disabled = disabled;
            els.sendBtn.disabled = disabled;
        }

        function scrollToBottom() {
            els.messages.scrollTop = els.messages.scrollHeight;
        }

        function escapeHtml(text) {
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function formatBotMessage(raw) {
            return escapeHtml(raw)
                .replace(/^###\s+(.+)$/gm, '<div class="csnet-heading">$1</div>')
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/^\s*[-*]\s+(.+)$/gm, '<div class="csnet-bullet">$1</div>')
                .replace(/\n{2,}/g, '<br><br>')
                .replace(/\n/g, '<br>');
        }

        function parseCoordinatePair(raw) {
            const match = String(raw || '').match(/(-?\d{1,2}(?:\.\d+)?)\s*[,;\s]\s*(-?\d{1,3}(?:\.\d+)?)/);
            if (!match) return null;

            const lat = parseFloat(match[1]);
            const lng = parseFloat(match[2]);
            if (Number.isNaN(lat) || Number.isNaN(lng)) return null;
            if (lat < -90 || lat > 90 || lng < -180 || lng > 180) return null;

            return {
                latitude: lat.toFixed(7),
                longitude: lng.toFixed(7),
            };
        }

        function setChatwootVisible(visible) {
            document.body.classList.toggle('csnet-cw-hidden', !visible);
            if (window.$chatwoot && typeof window.$chatwoot.toggle === 'function') {
                window.$chatwoot.toggle(visible ? 'show' : 'hide');
            }
        }

        function openChatwootWindow() {
            els.panel.classList.add('is-hidden');
            els.root.classList.add('is-hidden');
            setChatwootVisible(true);

            setTimeout(() => {
                if (window.$chatwoot && typeof window.$chatwoot.toggle === 'function') {
                    window.$chatwoot.toggle('open');
                    return;
                }

                const cwBubble = document.querySelector('.woot-widget-bubble');
                if (cwBubble) {
                    cwBubble.click();
                } else {
                    els.root.classList.remove('is-hidden');
                    alert('Jendela chat CS belum termuat di halaman ini.');
                }
            }, 80);
        }

        function appendCsHandoffButton(container) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'csnet-btn-dark csnet-cs-btn';
            btn.textContent = 'Pindah ke Chat CS';
            btn.addEventListener('click', openChatwootWindow);
            container.appendChild(btn);
        }

        function isOutOfContextReply(text) {
            const lower = text.toLowerCase();
            return outOfContextPhrases.some((phrase) => lower.includes(phrase));
        }

        function appendBubble(text, isUser = false) {
            const div = document.createElement('div');
            if (isUser) {
                div.className = 'csnet-bubble-user';
                div.textContent = text;
            } else {
                div.className = 'csnet-bubble-bot';
                div.innerHTML = formatBotMessage(text);
            }
            els.messages.appendChild(div);
            scrollToBottom();
            return div;
        }

        async function checkAreaByCoords(coords) {
            const res = await fetch(`${coverageApiUrl}/check`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(coords),
            });

            const data = await res.json().catch(() => null);
            if (!res.ok) {
                throw new Error(data?.message || 'Gagal memeriksa area koordinat.');
            }

            if (data?.ready) {
                const jarak = data.distance !== undefined ?
                    `\n- Estimasi jarak ODP terdekat: **${data.distance} m**` : '';
                return `### AREA TERCOVER\nKoordinat **${coords.latitude}, ${coords.longitude}** sudah tercover jaringan MyCSNET.${jarak}`;
            }

            const detail = data?.message || 'Lokasi berada di luar jangkauan layanan saat ini.';
            return `### AREA BELUM TERCOVER\nKoordinat **${coords.latitude}, ${coords.longitude}** belum tercover.\n${detail}\n\nSilakan hubungi tim CS kami untuk informasi perluasan jaringan.`;
        }

        async function sendQuestion(question) {
            const res = await fetch(askUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: question
                }),
            });

            const data = await res.json();
            return data.reply || 'Maaf, terjadi kendala saat memproses pertanyaan.';
        }

        window.addEventListener('chatwoot:close', () => {
            setChatwootVisible(false);
            els.root.classList.remove('is-hidden');
        });

        els.toggleBtn.addEventListener('click', () => {
            els.panel.classList.toggle('is-hidden');
            if (!els.panel.classList.contains('is-hidden')) {
                els.input.focus();
            }
        });

        els.closeBtn.addEventListener('click', () => {
            els.panel.classList.add('is-hidden');
        });

        els.form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = els.input.value.trim();
            if (!text) return;

            appendBubble(text, true);
            els.input.value = '';
            setFormDisabled(true);

            const coords = parseCoordinatePair(text);
            const loadingBubble = appendBubble(
                coords ? 'Sedang mengecek jangkauan area koordinat...' :
                'Sedang mencari jawaban...',
                false
            );

            try {
                const replyText = coords ?
                    await checkAreaByCoords(coords) :
                    await sendQuestion(text);

                loadingBubble.innerHTML = formatBotMessage(replyText);

                if (isOutOfContextReply(replyText)) {
                    appendCsHandoffButton(loadingBubble);
                    scrollToBottom();
                }
            } catch (err) {
                loadingBubble.textContent = err?.message ||
                    'Gagal terhubung ke server. Silakan coba lagi.';
            } finally {
                setFormDisabled(false);
                els.input.focus();
                scrollToBottom();
            }
        });
    })();
</script>
