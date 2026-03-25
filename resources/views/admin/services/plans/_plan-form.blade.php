<div class="space-y-6">
    {{-- Name --}}
    <div>
        <label for="name" class="label">Nama Paket</label>
        <input type="text" id="name" name="name" value="{{ old('name', $plan->name ?? '') }}"
            class="input input-bordered w-full @error('name') input-error @enderror" placeholder="cth: Paket Dasar">
        @error('name')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Price --}}
    <div>
        <label for="price" class="label">Harga</label>
        <input type="number" id="price" name="price" value="{{ old('price', $plan->price ?? '') }}"
            class="input input-bordered w-full @error('price') input-error @enderror" placeholder="cth: 500000">
        @error('price')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Features --}}
    <div>
        <label class="label">Fitur-fitur</label>
        <div id="features-container" class="space-y-2">
            @if(old('features', $plan->features ?? []))
                @foreach(old('features', $plan->features ?? []) as $feature)
                    <div class="flex items-center gap-2 feature-item">
                        <input type="text" name="features[]" class="input input-bordered w-full" placeholder="cth: Akta Pendirian" value="{{ $feature }}" required />
                        <button type="button" class="btn btn-sm btn-square btn-error remove-feature-btn">
                            <x-heroicon-o-trash class="w-5 h-5" />
                        </button>
                    </div>
                @endforeach
            @endif
        </div>
        <button type="button" id="add-feature-btn" class="btn btn-sm btn-outline btn-primary mt-2">
           <x-heroicon-o-plus class="w-4 h-4" />
           Tambah Fitur
       </button>
       @error('features')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
       @enderror
    </div>

    {{-- Is Popular --}}
    <div class="form-control">
        <label class="label cursor-pointer">
            <span class="label-text">Jadikan paket populer?</span>
            <input type="hidden" name="is_popular" value="0">
            <input type="checkbox" name="is_popular" value="1" class="toggle toggle-primary"
                @checked(old('is_popular', $plan->is_popular ?? false))>
        </label>
         @error('is_popular')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 flex justify-end gap-4">
    <a href="{{ route('admin.services.edit', $plan->servicePage ?? $servicePage) }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan Paket</button>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('features-container');
        const addBtn = document.getElementById('add-feature-btn');
        
        addBtn.addEventListener('click', function() {
            const featureInput = `
                <div class="flex items-center gap-2 feature-item">
                    <input type="text" name="features[]" class="input input-bordered w-full" placeholder="cth: Akta Pendirian" required />
                    <button type="button" class="btn btn-sm btn-square btn-error remove-feature-btn">
                        <x-heroicon-o-trash class="w-5 h-5" />
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', featureInput);
        });

        container.addEventListener('click', function(e) {
            if (e.target.closest('.remove-feature-btn')) {
                e.target.closest('.feature-item').remove();
            }
        });
    });
</script>
@endpush 