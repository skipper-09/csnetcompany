<style>
    .csnet-footer {
        background: linear-gradient(120deg, #072f6b, #0B4FA8, #0d63cc, #083d85, #0B4FA8, #072f6b);
        background-size: 400% 400%;
        animation: cfBgShift 18s ease-in-out infinite;
        color: rgba(255, 255, 255, .75);
        padding: 80px 0 0;
        font-size: 15px;
    }

    @keyframes cfBgShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .csnet-footer {
            animation: none;
            background-position: 50% 50%;
        }
    }

    .csnet-footer a {
        color: rgba(255, 255, 255, .75);
        text-decoration: none;
        transition: color .2s ease;
    }

    .csnet-footer a:hover {
        color: #fff;
    }

    .cf-logo {
        max-height: 48px;
        width: auto;
    }

    .cf-tagline {
        margin: 18px 0 24px;
        max-width: 320px;
        line-height: 1.7;
    }

    .cf-title {
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }

    .cf-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 28px;
        height: 3px;
        border-radius: 3px;
        background: #2f7bff;
    }

    .cf-links,
    .cf-contact,
    .cf-socials {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .cf-links li {
        margin-bottom: 12px;
    }

    .cf-links a {
        display: inline-block;
        transition: color .2s ease, transform .2s ease;
    }

    .cf-links a:hover {
        transform: translateX(4px);
    }

    .cf-contact li {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin-bottom: 14px;
        line-height: 1.6;
        word-break: break-word;
    }

    .cf-contact i {
        color: #2f7bff;
        font-size: 16px;
        margin-top: 4px;
        width: 16px;
        flex-shrink: 0;
        text-align: center;
    }

    .cf-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cf-socials a {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        transition: transform .2s ease, filter .2s ease, box-shadow .2s ease;
    }

    .cf-socials a:hover {
        color: #fff;
        transform: translateY(-3px);
        filter: brightness(1.15);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .3);
    }

    .cf-socials .sc-email {
        background: #0a7ea4;
    }

    .cf-socials .sc-whatsapp {
        background: #1e8449;
    }

    .cf-socials .sc-facebook {
        background: #1877f2;
    }

    .cf-socials .sc-instagram {
        background: #c13584;
    }

    /* .cf-socials .sc-x {
        background: #1c2b3a;
    } */

    .cf-socials .sc-tiktok {
        background: #183a4a;
    }

    /*
    .cf-socials .sc-threads {
        background: #788377;
    } */

    .cf-socials .sc-youtube {
        background: #e0352b;
    }

    .cf-bottom {
        margin-top: 60px;
        padding: 24px 0;
        border-top: 1px solid rgba(255, 255, 255, .1);
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
    }

    .cf-bottom p {
        margin: 0;
    }

    .cf-bottom-links {
        display: flex;
        gap: 20px;
    }

    @media (max-width: 767.98px) {
        .csnet-footer {
            padding-top: 60px;
        }

        .cf-bottom {
            flex-direction: column;
            text-align: center;
        }
    }

    .map-link-static,
    .map-link-static:hover,
    .map-link-static:visited,
    .map-link-static:focus {
        color: inherit !important;
        text-decoration: none !important;
    }
</style>

@php
    $settings = \App\Models\Setting::query()
        ->whereIn('key', [
            'company_name',
            'member_link',
            'alamat_pt',
            'link_map',
            'phone_pt',
            'email_pt',
            'instagram',
            'tiktok',
            'youtube',
            'wa_me',
            'link_daftar_idvision',
            'link_daftar_cloudpedia',
        ])
        ->pluck('value', 'key');

    $company_name = $settings['company_name'] ?? null;
    $memberLink = $settings['member_link'] ?? null;
    $alamat_pt = $settings['alamat_pt'] ?? null;
    $link_map = $settings['link_map'] ?? null;
    $email_pt = $settings['email_pt'] ?? null;
    $phone_pt = $settings['phone_pt'] ?? null;
    $wa_me = $settings['wa_me'] ?? null;
    $instagram = $settings['instagram'] ?? null;
    $tiktok = $settings['tiktok'] ?? null;
    $youtube = $settings['youtube'] ?? null;
    $idvision = $settings['link_daftar_idvision'] ?? null;
    $cloudpedia = $settings['link_daftar_cloudpedia'] ?? null;

    $socials = [
        ['name' => 'Email', 'icon' => 'far fa-envelope', 'class' => 'sc-email', 'url' => 'mailto:admin@mycsnet.com'],
        [
            'name' => 'WhatsApp',
            'icon' => 'fab fa-whatsapp',
            'class' => 'sc-whatsapp',
            'url' => $wa_me,
        ],
        // [
        //     'name' => 'Facebook',
        //     'icon' => 'fab fa-facebook-f',
        //     'class' => 'sc-facebook',
        //     'url' => 'https://www.facebook.com/CSNetbwi',
        // ],
        [
            'name' => 'Instagram',
            'icon' => 'fab fa-instagram',
            'class' => 'sc-instagram',
            'url' => $instagram,
        ],
        // ['name' => 'X', 'icon' => 'fab fa-x-twitter', 'class' => 'sc-x', 'url' => 'https://x.com/USERNAME'],
        [
            'name' => 'TikTok',
            'icon' => 'fab fa-tiktok',
            'class' => 'sc-tiktok',
            'url' => $tiktok,
        ],
        // [
        //     'name' => 'Threads',
        //     'icon' => 'fab fa-threads',
        //     'class' => 'sc-threads',
        //     'url' => 'https://www.threads.net/@USERNAME',
        // ],
        [
            'name' => 'YouTube',
            'icon' => 'fab fa-youtube',
            'class' => 'sc-youtube',
            'url' => $youtube,
        ],
    ];

    $menus = [
        'Paket & Harga' => [
            ['label' => 'Broadband', 'url' => route('packet.ritel')],
            ['label' => 'Dedicated', 'url' => route('packet.dedicated')],
            // ['label' => 'Internet + TV', 'url' => route('packet.internettv')],
            ['label' => 'Internet + TV', 'url' => ''],
        ],
        'Daftar Pelanggan' => [
            ['label' => 'Ritel', 'url' => route('preregister')],
            ['label' => 'Bisnis', 'url' => route('preregister_bisnis')],
            ['label' => 'Idvision TV ', 'url' => ''],
            ['label' => 'Cloudpedia Hosting ', 'url' => ''],
            // ['label' => 'Idvision TV ', 'url' => $idvision],
            // ['label' => 'Cloudpedia Hosting ', 'url' => $cloudpedia],
            // ['label' => 'Billing', 'url' => 'https://client.idnet.id/login', 'external' => true],
            // ['label' => 'Hubungi Kami', 'url' => route('contact')],
        ],
        'Informasi' => [
            ['label' => 'Terms of Use', 'url' => route('tremofservice')],
            ['label' => 'Privacy Policy', 'url' => route('privacy')],
        ],
    ];
@endphp

<footer class="csnet-footer">
    <div class="container">
        <div class="row gy-5">

            <div class="col-lg-4">
                <a href="{{ url('/') }}" class="d-inline-block">
                    <img class="cf-logo" src="{{ asset('front-end/images/logoo-csnet.webp') }}" alt="CSNET">
                </a>
                <p class="cf-tagline">
                    Layanan internet cepat dan stabil untuk rumah dan bisnis Anda.
                </p>

                <ul class="cf-socials">
                    @foreach ($socials as $social)
                        <li>
                            <a href="{{ $social['url'] }}" class="{{ $social['class'] }}"
                                aria-label="{{ $social['name'] }}" title="{{ $social['name'] }}"
                                @unless (str_starts_with($social['url'], 'mailto:'))
                                   target="_blank" rel="noopener noreferrer"
                               @endunless>
                                <i class="{{ $social['icon'] }}"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @foreach ($menus as $title => $links)
                <div class="col-6 col-md-4 col-lg-2">
                    <h6 class="cf-title">{{ $title }}</h6>
                    <ul class="cf-links">
                        @foreach ($links as $link)
                            <li>
                                <a href="{{ $link['url'] }}"
                                    @if (!empty($link['external'])) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="col-md-12 col-lg-2">
                <h6 class="cf-title">Hubungi Kami</h6>
                <ul class="cf-contact">
                    <li>
                        <i class="far fa-envelope"></i>
                        {{ $email_pt }}
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        {{ $phone_pt }}
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>
                            {{ $alamat_pt }}
                        </span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="cf-bottom">
            <p>&copy; {{ date('Y') }} {{ $company_name }}. All Rights Reserved.</p>
            <div class="cf-bottom-links">
                <a href="{{ route('tremofservice') }}">Terms</a>
                <a href="{{ route('privacy') }}">Privacy</a>
            </div>
        </div>
    </div>
    <!-- End container -->

    {{-- <script>
        window.chatwootSettings = {
            "position": "right",
            "type": "standard",
            "launcherTitle": ""
        };
        (function(d, t) {
            var BASE_URL = "https://app.chatwoot.com";
            var g = d.createElement(t),
                s = d.getElementsByTagName(t)[0];
            g.src = BASE_URL + "/packs/js/sdk.js";
            g.async = true;
            s.parentNode.insertBefore(g, s);
            g.onload = function() {
                window.chatwootSDK.run({
                    websiteToken: '9RjXjQr6s1mTrqdCbRxcFjRR',
                    baseUrl: BASE_URL
                })
            }
        })(document, "script");
    </script> --}}

</footer>
