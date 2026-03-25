<x-layouts.admin-layout>
    <div class="w-full">
        <h1 class="text-2xl font-bold">Tambah Kategori Baru</h1>
        <p class="text-base-content/70">Isi formulir di bawah ini untuk membuat kategori baru.</p>
    </div>

    <div class="divider"></div>

    <div class="w-full max-w-lg mx-auto card bg-base-100 shadow-xl">
        <div class="card-body">
            <form id="category-form" action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                @include('admin.categories._form')
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const titleInput = document.getElementById('name');
                const slugInput = document.getElementById('slug');
                let isSlugManuallyEdited = false;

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
                });

                slugInput.addEventListener('input', () => {
                    isSlugManuallyEdited = slugInput.value.length > 0;
                });
            });
        </script>
    @endpush
</x-layouts.admin-layout> 