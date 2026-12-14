@extends('backend.layout.app')

@section('title', $page_name)

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <div class="d-flex align-items-center justify-content-between px-4 pt-3 pb-1">
                <h4 class="fw-bold">Edit {{ $page_name }}</h4>

                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('backend.knowledgebase') }}">{{ $page_name }}</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('backend.knowledgebase.update', ['id' => $knowledgebase->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- Category --}}
                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="form-label" for="category">Category</label>
                            <input type="text" name="category" id="category" list="category-list"
                                class="form-control @error('category') is-invalid @enderror"
                                placeholder="Contoh: PSB Retail" value="{{ old('category', $knowledgebase->category) }}" />
                            <datalist id="category-list">
                                @foreach ($categories ?? [] as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                            </datalist>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Priority --}}
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label" for="priority">Priority</label>
                            <input type="number" name="priority" id="priority" min="0"
                                class="form-control @error('priority') is-invalid @enderror"
                                value="{{ old('priority', $knowledgebase->priority) }}" />
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Is Active --}}
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label d-block" for="is_active">Status</label>
                            <input type="hidden" name="is_active" value="0">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input @error('is_active') is-invalid @enderror" type="checkbox"
                                    name="is_active" id="is_active" value="1"
                                    {{ old('is_active', $knowledgebase->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                            @error('is_active')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Title --}}
                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="form-label" for="title">Title</label>
                            <input type="text" name="title" id="title"
                                class="form-control @error('title') is-invalid @enderror" placeholder="Judul artikel"
                                value="{{ old('title', $knowledgebase->title) }}" />
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Slug --}}
                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="form-label" for="slug">Slug</label>
                            <input type="text" name="slug" id="slug"
                                class="form-control @error('slug') is-invalid @enderror" placeholder="judul-artikel"
                                value="{{ old('slug', $knowledgebase->slug) }}" />
                            <small class="text-muted">Otomatis dari title, bisa diubah manual.</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Keywords --}}
                        <div class="col-12 mb-3">
                            <label class="form-label" for="keywords">Keywords</label>
                            <input type="text" name="keywords" id="keywords"
                                class="form-control @error('keywords') is-invalid @enderror"
                                placeholder="harga, paket, pasang baru"
                                value="{{ old('keywords', $knowledgebase->keywords) }}" />
                            <small class="text-muted">Pisahkan dengan koma. Dipakai bot untuk mencocokkan
                                pertanyaan.</small>
                            @error('keywords')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Content --}}
                        <div class="col-12 mb-3">
                            <label class="form-label" for="content">Content</label>
                            <textarea name="content" id="content" rows="12"
                                class="form-control font-monospace @error('content') is-invalid @enderror" placeholder="Isi jawaban (Markdown)">{{ old('content', $knowledgebase->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('backend.knowledgebase') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(function() {
            const $title = $('#title');
            const $slug = $('#slug');
            let slugTouched = $slug.val() !== '';

            const slugify = (text) => text.toString().toLowerCase().trim()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');

            $slug.on('input', () => slugTouched = $slug.val() !== '');
            $title.on('input', () => {
                if (!slugTouched) $slug.val(slugify($title.val()));
            });
        });
    </script>
@endpush
