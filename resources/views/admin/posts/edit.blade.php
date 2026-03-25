<x-layouts.admin-layout>
    <div class="w-full">
        <h1 class="text-2xl font-bold">Edit Artikel</h1>
        <p class="text-base-content/70">Perbarui detail artikel di bawah ini.</p>
    </div>

    <div class="divider"></div>

    @if (isset($post))
    <form id="post-form" action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Judul --}}
                <div class="form-control">
                    <label for="title" class="label font-semibold">Judul Artikel</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}"
                           class="input input-bordered w-full @error('title') input-error @enderror" />
                    @error('title')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>

                {{-- Slug --}}
                <div class="form-control">
                    <label for="slug" class="label font-semibold">Slug</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}"
                           class="input input-bordered w-full @error('slug') input-error @enderror" />
                    @error('slug')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>

                {{-- Excerpt --}}
                <div class="form-control">
                    <label for="excerpt" class="label font-semibold">Excerpt (Rangkuman Singkat)</label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                              class="textarea textarea-bordered w-full @error('excerpt') textarea-error @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>

                {{-- Body --}}
                <div class="form-control">
                    <label for="body" class="label font-semibold">Konten Artikel</label>
                    <input type="hidden" name="body" id="body" value="{{ old('body', $post->body) }}">
                    <div id="editor" class="bg-base-100 rounded-lg min-h-64">{!! old('body', $post->body) !!}</div>
                    @error('body')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <h2 class="card-title">Aksi</h2>
                        <p>Pilih untuk mempublikasikan artikel secara langsung atau simpan sebagai draft.</p>
                        <div class="flex flex-col gap-2 mt-2">
                             <button type="submit" name="status" value="publish" class="btn btn-primary">Update & Publish</button>
                             <button type="submit" name="status" value="draft" class="btn btn-outline">Save as Draft</button>
                        </div>
                         @if ($post->published_at)
                            @php
                                $publishedAt = $post->published_at->setTimezone($timezone);
                            @endphp
                            <div class="text-xs text-center mt-2">
                                <div>Published: {{ $publishedAt->format('d M Y, H:i') }}</div>
                                <div class="text-base-content/60">({{ $timezone }})</div>
                            </div>
                        @else
                            <div class="text-xs text-center mt-2">
                                <div>Status: Draft</div>
                                <div class="text-base-content/60">Timezone: {{ $timezone }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <h2 class="card-title">Kategori</h2>
                        <div class="form-control">
                            <select name="category_id" id="category_id" class="select select-bordered w-full @error('category_id') select-error @enderror">
                                <option disabled>Pilih Kategori</option>
                                @foreach ($categories as $id => $name)
                                    <option value="{{ $id }}" @selected(old('category_id', $post->category_id) == $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <h2 class="card-title">Gambar Unggulan</h2>
                        <input type="file" name="thumbnail" class="file-input file-input-bordered w-full @error('thumbnail') file-input-error @enderror" />
                        @error('thumbnail')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                        
                        @if ($post->thumbnail)
                            <div class="mt-4">
                                <label class="label">Gambar Saat Ini:</label>
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow-md">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <h2 class="card-title">Pengaturan SEO</h2>
                        <p class="text-xs text-base-content/60">Biarkan kosong untuk menggunakan judul dan excerpt default.</p>
                        
                        {{-- SEO Title --}}
                        <div class="form-control">
                            <label for="seo_title" class="label font-semibold">Judul SEO</label>
                            <input type="text" id="seo_title" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}"
                                   class="input input-bordered w-full @error('seo_title') input-error @enderror" />
                            @error('seo_title')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                        </div>

                        {{-- SEO Description --}}
                        <div class="form-control">
                            <label for="seo_description" class="label font-semibold">Deskripsi SEO</label>
                            <textarea id="seo_description" name="seo_description" rows="3"
                                      class="textarea textarea-bordered w-full @error('seo_description') textarea-error @enderror">{{ old('seo_description', $post->seo_description) }}</textarea>
                            @error('seo_description')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @else
        <div class="alert alert-error">
            <span>Error: Data artikel tidak ditemukan. Silakan kembali ke <a href="{{ route('admin.posts.index') }}" class="link">daftar artikel</a>.</span>
        </div>
    @endif

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Quill Editor
                const quill = new Quill('#editor', {
                    theme: 'snow',
                    modules: { toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'], ['blockquote', 'code-block'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'indent': '-1'}, { 'indent': '+1' }],
                        ['link', 'image', 'video'], ['clean']
                    ]}
                });

                const form = document.getElementById('post-form');
                const bodyInput = document.getElementById('body');
                form.addEventListener('submit', function () {
                    bodyInput.value = quill.root.innerHTML;
                });

                // Auto-generate Slug
                const titleInput = document.getElementById('title');
                const slugInput = document.getElementById('slug');
                const excerptInput = document.getElementById('excerpt');
                const seoTitleInput = document.getElementById('seo_title');
                const seoDescriptionInput = document.getElementById('seo_description');

                let isSlugManuallyEdited = slugInput.value.length > 0;
                let isSeoTitleManuallyEdited = seoTitleInput.value.length > 0;
                let isSeoDescriptionManuallyEdited = seoDescriptionInput.value.length > 0;

                const slugify = (text) => {
                    return text.toString().toLowerCase()
                        .replace(/\s+/g, '-')
                        .replace(/[^\w\-]+/g, '')
                        .replace(/\-\-+/g, '-')
                        .replace(/^-+/, '')
                        .replace(/-+$/, '');
                };

                titleInput.addEventListener('keyup', () => {
                    if (!isSlugManuallyEdited) {
                        slugInput.value = slugify(titleInput.value);
                    }
                    if (!isSeoTitleManuallyEdited) {
                        seoTitleInput.value = titleInput.value;
                    }
                });

                excerptInput.addEventListener('keyup', () => {
                    if (!isSeoDescriptionManuallyEdited) {
                        seoDescriptionInput.value = excerptInput.value;
                    }
                });

                slugInput.addEventListener('input', () => {
                    isSlugManuallyEdited = slugInput.value.length > 0;
                });

                seoTitleInput.addEventListener('input', () => {
                    isSeoTitleManuallyEdited = seoTitleInput.value.length > 0;
                });

                seoDescriptionInput.addEventListener('input', () => {
                    isSeoDescriptionManuallyEdited = seoDescriptionInput.value.length > 0;
                });
            });
        </script>
    @endpush
</x-layouts.admin-layout>