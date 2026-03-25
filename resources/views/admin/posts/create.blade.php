<x-layouts.admin-layout>
    <div class="w-full">
        <h1 class="text-2xl font-bold">Tambah Artikel Baru</h1>
        <p class="text-base-content/70">Isi formulir di bawah ini untuk membuat artikel baru.</p>
    </div>

    <div class="divider"></div>

    <form id="post-form" action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Judul --}}
                <div class="form-control">
                    <label for="title" class="label font-semibold">Judul Artikel</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                           class="input input-bordered w-full @error('title') input-error @enderror" />
                    @error('title')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>

                {{-- Slug --}}
                <div class="form-control">
                    <label for="slug" class="label font-semibold">Slug</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                           class="input input-bordered w-full @error('slug') input-error @enderror" />
                    @error('slug')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>
                
                {{-- Excerpt --}}
                <div class="form-control">
                    <label for="excerpt" class="label font-semibold">Excerpt (Rangkuman Singkat)</label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                              class="textarea textarea-bordered w-full @error('excerpt') textarea-error @enderror">{{ old('excerpt') }}</textarea>
                    @error('excerpt')<span class="text-error text-sm mt-2">{{ $message }}</span>@enderror
                </div>

                {{-- Body --}}
                <div class="form-control">
                    <label for="body" class="label font-semibold">Konten Artikel</label>
                    <input type="hidden" name="body" id="body" value="{{ old('body') }}">
                    <div id="editor" class="bg-base-100 rounded-lg min-h-64">{!! old('body') !!}</div>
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
                             <button type="submit" name="status" value="publish" class="btn btn-primary">Publish</button>
                             <button type="submit" name="status" value="draft" class="btn btn-outline">Save Draft</button>
                        </div>
                        <div class="text-xs text-center mt-2 text-base-content/60">
                            Publish timezone: {{ $timezone }}
                        </div>
                    </div>
                </div>

                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <h2 class="card-title">Kategori</h2>
                        <div class="form-control">
                            <select name="category_id" id="category_id" class="select select-bordered w-full @error('category_id') select-error @enderror">
                                <option disabled selected>Pilih Kategori</option>
                                @foreach ($categories as $id => $name)
                                    <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}</option>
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
                    </div>
                </div>
            </div>
        </div>
    </form>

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
                let isSlugManuallyEdited = false;

                const slugify = (text) => {
                    return text.toString().toLowerCase()
                        .replace(/\s+/g, '-')       // Replace spaces with -
                        .replace(/[^\w\-]+/g, '')   // Remove all non-word chars
                        .replace(/\-\-+/g, '-')     // Replace multiple - with single -
                        .replace(/^-+/, '')        // Trim - from start of text
                        .replace(/-+$/, '');       // Trim - from end of text
                };

                titleInput.addEventListener('keyup', () => {
                    if (!isSlugManuallyEdited) {
                        slugInput.value = slugify(titleInput.value);
                    }
                });

                slugInput.addEventListener('change', () => {
                    isSlugManuallyEdited = slugInput.value.length > 0;
                });
            });
        </script>
    @endpush
</x-layouts.admin-layout>