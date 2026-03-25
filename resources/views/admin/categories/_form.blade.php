<div class="space-y-6">
    <!-- Nama -->
    <div>
        <label for="name" class="label">Nama Kategori</label>
        <input type="text" id="name" name="name"
            value="{{ old('name', $category->name ?? '') }}"
            class="input input-bordered w-full @error('name') input-error @enderror" />
        @error('name')
            <div class="label">
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror
    </div>

    <!-- Slug -->
    <div>
        <label for="slug" class="label">Slug</label>
        <input type="text" id="slug" name="slug"
            value="{{ old('slug', $category->slug ?? '') }}"
            class="input input-bordered w-full @error('slug') input-error @enderror" />
        @error('slug')
            <div class="label">
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror
    </div>
</div>

<div class="divider"></div>

<div class="flex justify-end gap-2">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div> 