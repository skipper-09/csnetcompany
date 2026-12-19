@extends('front-end.layout.base')

@section('title', $page_name)

@push('css')
    <link rel="stylesheet"
        href="{{ asset('front-end/css/home.css') }}?v={{ filemtime(public_path('front-end/css/home.css')) }}">
@endpush

@section('content')
    <section id="hero-csnet" class="hero-section">
        <svg class="hero-net" aria-hidden="true" viewBox="0 0 1440 260" preserveAspectRatio="none">
            <g fill="none" stroke="#9FE3FF" stroke-width="1">
                <path d="M0 120 L180 50 L360 100 L540 20 L720 80 L900 0 L1080 60 L1260 -20 L1440 40"></path>
                <path d="M0 180 L200 130 L420 170 L640 110 L860 160 L1080 100 L1300 150 L1440 120"></path>
                <path
                    d="M180 50 L200 130 M360 100 L420 170 M540 20 L640 110 M720 80 L860 160 M900 0 L1080 100 M1080 60 L1300 150 M1260 -20 L1440 120">
                </path>
            </g>
            <g fill="#9FE3FF">
                <circle cx="180" cy="50" r="3"></circle>
                <circle cx="360" cy="100" r="3"></circle>
                <circle cx="540" cy="20" r="3"></circle>
                <circle cx="720" cy="80" r="3"></circle>
                <circle cx="1080" cy="60" r="3"></circle>
            </g>
        </svg>

        <div class="container">
            <div class="hcs-grid">
                <!-- HERO TEXT -->
                <div class="hcs-txt wow fadeInLeft">
                    <div class="hcs-eyebrow"><span class="dot"></span>PT CAHAYA SENTRA INTERNET</div>
                    <h1 class="hcs-type">Internet Cepat &amp; Stabil, <span>Tanpa Batas.</span></h1>
                    <p class="hcs-lead">Koneksi super cepat untuk rumah dan bisnis Anda, dengan paket terjangkau dan tim
                        teknisi lokal yang siap membantu.</p>
                    <div class="hcs-cta">
                        <a href="{{ route('packet.ritel') }}" class="hcs-btn hcs-btn--white">
                            Lihat Paket
                            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                        <a href="{{ $wa_me }}" target="_blank" rel="noopener" class="hcs-btn hcs-btn--outline">
                            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 0 1-13.5 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12z"></path>
                            </svg>
                            Chat WhatsApp
                        </a>
                    </div>
                    <div class="hcs-usp">
                        <div>
                            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="#7FD8FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M13 2L4 14h7l-1 8 9-12h-7z"></path>
                            </svg>
                            Unlimited tanpa FUP
                        </div>
                        <div>
                            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="#7FD8FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                            Support 24/7
                        </div>
                        <div>
                            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="#7FD8FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"></path>
                                <circle cx="12" cy="10" r="2.5"></circle>
                            </svg>
                            Teknisi lokal
                        </div>
                    </div>
                </div>

                <!-- HERO IMAGE -->
                <div class="hcs-img wow fadeInRight">
                    <div class="circle"></div>
                    <div class="ring"></div>
                    <img src="{{ asset('front-end/images/CSnet Team.png') }}" alt="Tim CSnet">
                </div>
            </div>

            <!-- CEK AREA -->
            <form class="hcs-area" action="{{ route('cekarea') }}" method="GET">
                <div class="hcs-area-title">
                    <strong>Cek ketersediaan area</strong>
                    <span>Pastikan CSnet sudah ada di lokasi Anda</span>
                </div>
                <button type="submit">Cek Sekarang</button>
            </form>
        </div>
    </section> <!-- END HERO CSNET -->

    <!-- INTERNET RETAIL -->
    @php
        $retailPoints = ['Unlimited tanpa FUP', 'Jaringan 100% fiber optic', 'Layanan pelanggan 24/7'];
    @endphp

    <section id="internet-retail" class="hc">
        <div class="container">
            <!-- INTRO -->
            <div class="hc-grid">
                <div class="wow fadeInLeft">
                    <img class="hc-photo" src="{{ asset('front-end/images/sample.jpg') }}"
                        alt="Pelanggan menikmati internet rumah CSnet" loading="lazy">
                </div>

                <div class="wow fadeInRight">
                    <p class="hc-label">Internet Retail</p>
                    <h2>Internet rumah yang ramah di kantong</h2>
                    <p class="hc-lead">Untuk streaming, gaming, belajar, dan bekerja dari rumah. Pilih paket yang sesuai
                        dengan kebutuhan keluarga Anda.</p>

                    <ul class="hc-points">
                        @foreach ($retailPoints as $point)
                            <li>
                                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                                </svg>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- DAFTAR HARGA -->
            <div class="hc-price">
                <h3 id="harga-retail">Daftar harga internet retail</h3>

                <p class="hc-kb-empty" id="plan-status" role="status">Memuat paket layanan...</p>

                <div id="plan-wrap" hidden>
                    <table class="hc-table" aria-labelledby="harga-retail">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">No</th>
                                <th scope="col">Paket</th>
                                <th scope="col">Kecepatan</th>
                                <th scope="col">Harga per bulan</th>
                                <th scope="col" class="text-center">Pendaftaran</th>
                            </tr>
                        </thead>
                        <tbody id="plan-body"></tbody>
                    </table>
                    <p class="hc-price-note">Harga sudah termasuk PPN.</p>
                </div>

                <template id="plan-row">
                    <tr>
                        <td class="text-center" data-no></td>
                        <th scope="row" class="hc-t-name">
                            <span data-name></span>
                            <small data-desc></small>
                        </th>
                        <td class="hc-t-speed" data-speed></td>
                        <td class="hc-t-price" data-price></td>
                        <td class="hc-t-action text-center">
                            <a href="{{ url('/preregister') }}" data-link>Daftar</a>
                        </td>
                    </tr>
                </template>
            </div>
        </div>
    </section> <!-- END INTERNET RETAIL -->
    <!-- INTERNET DEDICATED -->
    <section id="internet-dedicated" class="hc hc--biz">
        <div class="container">
            <div class="hc-grid">
                <div class="wow fadeInLeft">
                    <p class="hc-label">Internet Dedicated</p>
                    <h2>Koneksi khusus untuk bisnis yang harus selalu online</h2>
                    <p class="hc-lead">Dirancang untuk operasional perusahaan, dengan koneksi stabil dan performa yang
                        terjaga saat bisnis Anda sedang sibuk.</p>

                    <div class="hcs-cta">
                        <a href="{{ route('packet.dedicated') }}" class="hcs-btn hcs-btn--white">Lihat Layanan
                            Dedicated</a>
                        <a href="{{ $wa_me }}" target="_blank" rel="noopener"
                            class="hcs-btn hcs-btn--outline">Konsultasi via WhatsApp</a>
                    </div>
                </div>

                <div class="hc-visual wow fadeInRight">
                    <img src="{{ asset('front-end/images/img-14.png') }}" alt="Layanan internet dedicated CSnet"
                        loading="lazy">
                </div>
            </div>

            <div class="hc-feats">
                <div>
                    <h3>Koneksi stabil</h3>
                    <p>Mendukung kelancaran operasional bisnis Anda sepanjang waktu.</p>
                </div>
                <div>
                    <h3>Layanan prioritas</h3>
                    <p>Kebutuhan dan kendala jaringan bisnis Anda ditangani dengan prioritas tinggi.</p>
                </div>
                <div>
                    <h3>Tim teknisi berpengalaman</h3>
                    <p>Teknisi terlatih siap membantu mencari solusi untuk setiap masalah teknis.</p>
                </div>
            </div>
        </div>
    </section> <!-- END INTERNET DEDICATED -->

    <!-- KNOWLEDGE BASE -->
    <section id="knowledge-base" class="hc hc--kb">
        <div class="container">
            <div class="hc-kb-head">
                <h2>Knowledge Base</h2>

                @if ($articles->isNotEmpty())
                    <div class="hc-search" role="search">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M16.5 16.5L21 21"></path>
                        </svg>
                        <input type="search" id="kb-search" placeholder="Cari artikel"
                            aria-label="Cari artikel di knowledge base" autocomplete="off">
                    </div>
                @endif
            </div>

            @if ($articles->isNotEmpty())
                <ul class="hc-art-list" id="kb-list">
                    @foreach ($articles as $article)
                        @php
                            $keywords = is_array($article->keywords)
                                ? implode(' ', $article->keywords)
                                : $article->keywords;
                        @endphp
                        <li
                            data-search="{{ $article->title }} {{ $article->category }} {{ $keywords }} {{ $article->excerpt }}">
                            <a href="{{ route('artikel.show', $article->slug) }}" class="hc-art">
                                @if ($article->category)
                                    <span class="hc-art-cat">{{ $article->category }}</span>
                                @endif
                                <span class="hc-art-title">{{ $article->title }}</span>
                                <span class="hc-art-excerpt">{{ $article->excerpt }}</span>
                                <span class="hc-art-more">Baca artikel</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div role="status">
                    <p class="hc-kb-empty" id="kb-empty" hidden>Artikel tidak ditemukan. Coba kata kunci lain atau
                        tanyakan ke Asisten MyCSNet.</p>
                </div>

                <button type="button" class="hc-art-all" id="kb-all" hidden>Tampilkan semua artikel</button>
            @else
                <p class="hc-kb-empty">Artikel bantuan belum tersedia.</p>
            @endif
        </div>
    </section> <!-- END KNOWLEDGE BASE -->
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.querySelector('.hcs-type');
            if (!el) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const SPEED = 65;
            const START_DELAY = 500;
            const LOOP = true;
            const ERASE_SPEED = 35;
            const HOLD = 2500;

            const parts = Array.from(el.childNodes).map(function(node) {
                return {
                    node: node.cloneNode(false),
                    text: node.textContent
                };
            });

            el.setAttribute('aria-label', el.textContent.trim());
            el.style.minHeight = el.offsetHeight + 'px';
            el.textContent = '';
            parts.forEach(function(p) {
                p.node.textContent = '';
                el.appendChild(p.node);
            });
            el.classList.add('is-typing');

            let partIndex = 0;
            let charIndex = 0;

            function type() {
                if (partIndex >= parts.length) {
                    if (LOOP) return setTimeout(erase, HOLD);
                    el.classList.add('is-done');
                    return;
                }

                const part = parts[partIndex];
                charIndex++;
                part.node.textContent = part.text.slice(0, charIndex);
                const ch = part.text.charAt(charIndex - 1);

                if (charIndex >= part.text.length) {
                    partIndex++;
                    charIndex = 0;
                }

                const pause = (ch === ',' || ch === '&') ? 350 : SPEED + Math.random() * 40;
                setTimeout(type, pause);
            }

            function erase() {
                el.classList.add('is-fading');

                setTimeout(function() {
                    parts.forEach(function(p) {
                        p.node.textContent = '';
                    });
                    partIndex = 0;
                    charIndex = 0;
                    el.classList.remove('is-fading');
                    setTimeout(type, START_DELAY);
                }, 600);
            }

            setTimeout(type, START_DELAY);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const LIMIT = 6;
            const input = document.getElementById('kb-search');
            const empty = document.getElementById('kb-empty');
            const allBtn = document.getElementById('kb-all');
            const items = Array.from(document.querySelectorAll('#kb-list > li'));
            if (!input || !empty || !allBtn) return;

            let showAll = false;

            function render() {
                const words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
                const limited = !words.length && !showAll;
                let found = 0;

                items.forEach(function(item) {
                    const text = item.dataset.search.toLowerCase();
                    const match = words.every(function(word) {
                        return text.includes(word);
                    });
                    if (match) found++;
                    item.hidden = !match || (limited && found > LIMIT);
                });

                empty.hidden = found > 0;
                allBtn.hidden = !limited || items.length <= LIMIT;
            }

            input.addEventListener('input', render);
            allBtn.addEventListener('click', function() {
                showAll = true;
                render();
            });
            render();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const askBtn = document.getElementById('ask-mycsnet');
            if (!askBtn) return;

            function showButton() {
                askBtn.hidden = false;
            }

            if (window.$chatwoot && window.$chatwoot.hasLoaded) showButton();
            window.addEventListener('chatwoot:ready', showButton);

            askBtn.addEventListener('click', function() {
                window.$chatwoot.toggle('open');
            });
        });

        document.addEventListener('DOMContentLoaded', async function() {
            const API_BASE = @json(config('app.base_url_api'));
            const wrap = document.getElementById('plan-wrap');
            const body = document.getElementById('plan-body');
            const status = document.getElementById('plan-status');
            const template = document.getElementById('plan-row');
            if (!wrap || !body || !status || !template) return;

            const total = (p) => Math.round(Number(p.harga) + Number(p.ppn || 0) + Number(p.bhp_uso || 0));

            const cleanName = (name) => name.replace(/\s*-\s*Rp.*$/i, '');

            function renderRow(plan, index) {
                const row = template.content.cloneNode(true);
                const name = cleanName(plan.nama);

                row.querySelector('[data-no]').textContent = index + 1;
                row.querySelector('[data-name]').textContent = name;
                row.querySelector('[data-desc]').textContent = plan.deskripsi || '';
                row.querySelector('[data-speed]').textContent = plan.mbps + ' Mbps';
                row.querySelector('[data-price]').textContent = 'Rp' + (Math.round(total(plan) / 1000) * 1000)
                    .toLocaleString('id-ID');
                const link = row.querySelector('a');
                const url = new URL(link.href, location.origin);
                url.searchParams.set('layanan', plan.id);
                link.href = url.toString();
                link.setAttribute('aria-label', 'Daftar ' + name);

                return row;
            }

            try {
                const res = await fetch(API_BASE + '/layanan', {
                    headers: {
                        Accept: 'application/json'
                    }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                const json = await res.json();
                const plans = json.data
                    .filter((p) => p.segmen === 'retail')
                    .sort((a, b) => total(a) - total(b));

                if (!plans.length) {
                    status.textContent = 'Belum ada paket tersedia.';
                    return;
                }

                body.replaceChildren(...plans.map(renderRow));
                wrap.hidden = false;
                status.hidden = true;
            } catch (err) {
                status.textContent = 'Gagal memuat daftar harga. Muat ulang halaman.';
                console.error(err);
            }
        });
    </script>
@endpush
