@extends('front-end.layout.base')

@section('title', $page_name)

@section('content')
    <section id="terms-page" class="gr--whitesmoke pb-80 inner-page-hero division">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">

                    <article>
                        <header class="mb-4">
                            @if ($article->category)
                                <p class="mb-2 text-muted">{{ $article->category }}</p>
                            @endif

                            <h1 class="h2 mb-3">{{ $article->title }}</h1>

                            @if ($article->updated_at)
                                <p class="text-muted small mb-0">
                                    Diperbarui
                                    <time datetime="{{ $article->updated_at->toDateString() }}">
                                        {{ $article->updated_at->locale('id')->translatedFormat('d F Y') }}
                                    </time>
                                </p>
                            @endif
                        </header>

                        <div class="kb-content">
                            {!! \Illuminate\Support\Str::markdown($article->content ?? '', [
                                'html_input' => 'escape',
                                'allow_unsafe_links' => false,
                                'renderer' => ['soft_break' => "<br>\n"],
                            ]) !!}
                        </div>
                    </article>

                    @if ($related->isNotEmpty())
                        <aside class="mt-5 pt-4 border-top" aria-labelledby="related-title">
                            <h2 id="related-title" class="h5 mb-3">Artikel terkait</h2>
                            <ul class="list-unstyled mb-0">
                                @foreach ($related as $item)
                                    <li class="mb-2">
                                        <a href="{{ url('/artikel/' . $item->slug) }}">{{ $item->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    @endif

                </div>
            </div>
        </div>
    </section>

    <style>
        .kb-content {
            line-height: 1.75;
            overflow-wrap: anywhere;
        }

        .kb-content p,
        .kb-content ul,
        .kb-content ol {
            margin-bottom: 1rem;
        }

        .kb-content ul {
            list-style: disc;
            padding-left: 1.5rem;
        }

        .kb-content ol {
            list-style: decimal;
            padding-left: 1.5rem;
        }

        .kb-content h2,
        .kb-content h3 {
            margin: 2rem 0 .75rem;
            font-size: 1.35rem;
        }

        .kb-content img {
            max-width: 100%;
            height: auto;
        }

        .kb-content a {
            text-decoration: underline;
        }
    </style>
@endsection
