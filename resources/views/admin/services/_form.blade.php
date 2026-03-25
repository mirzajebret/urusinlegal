<div class="space-y-6">
    {{-- Title --}}
    <div>
        <label for="title" class="label">Judul</label>
        <input type="text" id="title" name="title" value="{{ old('title', $servicePage->title ?? '') }}"
            class="input input-bordered w-full @error('title') input-error @enderror">
        @error('title')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Slug --}}
    <div>
        <label for="slug" class="label">Slug</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $servicePage->slug ?? '') }}"
            class="input input-bordered w-full @error('slug') input-error @enderror">
        @error('slug')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    {{-- Parent Page --}}
    <div>
        <label for="parent_id" class="label">Halaman Induk</label>
        <select name="parent_id" id="parent_id" class="select select-bordered w-full">
            <option value="">-- Tidak ada --</option>
            @foreach ($parentPages as $parent)
                <option value="{{ $parent->id }}" @selected(old('parent_id', $servicePage->parent_id ?? '') == $parent->id)>
                    {{ $parent->title }}
                </option>
            @endforeach
        </select>
        @error('parent_id')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Hero Title --}}
    <div>
        <label for="hero_title" class="label">Judul Hero</label>
        <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $servicePage->hero_title ?? '') }}"
            class="input input-bordered w-full @error('hero_title') input-error @enderror">
        @error('hero_title')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    {{-- Hero Description --}}
    <div>
        <label for="hero_description" class="label">Deskripsi Hero</label>
        <textarea id="hero_description" name="hero_description" rows="3"
            class="textarea textarea-bordered w-full @error('hero_description') textarea-error @enderror">{{ old('hero_description', $servicePage->hero_description ?? '') }}</textarea>
        @error('hero_description')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    {{-- Description --}}
    <div>
        <label for="description" class="label">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="10"
            class="textarea textarea-bordered w-full @error('description') textarea-error @enderror">{{ old('description', $servicePage->description ?? '') }}</textarea>
        @error('description')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    {{-- Image URL --}}
    <div>
        <label for="image_url" class="label">URL Gambar</label>
        <input type="text" id="image_url" name="image_url" value="{{ old('image_url', $servicePage->image_url ?? '') }}"
            class="input input-bordered w-full @error('image_url') input-error @enderror">
        @error('image_url')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Published Status --}}
    <div class="form-control">
        <label class="label cursor-pointer">
            <span class="label-text">Publikasikan?</span>
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" class="toggle toggle-primary"
                @checked(old('is_published', $servicePage->is_published ?? false))>
        </label>
         @error('is_published')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 flex justify-end gap-4">
    <a href="{{ route('admin.services.index') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div> 