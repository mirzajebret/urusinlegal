<x-layouts.admin-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-lg mx-auto">

        <!-- Page header -->
        <div class="mb-8">
            <!-- Title -->
            <h1 class="text-2xl md:text-3xl text-slate-800 font-bold">Edit Pengguna</h1>
        </div>

        <div class="card bg-white shadow">
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Name -->
                    <div class="form-control w-full">
                        <label class="label" for="name">
                            <span class="label-text">Nama Lengkap</span>
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                            autofocus
                            class="input input-bordered w-full @error('name') input-error @enderror" />
                        @error('name')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-control w-full mt-4">
                        <label class="label" for="email">
                            <span class="label-text">Alamat Email</span>
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="input input-bordered w-full @error('email') input-error @enderror" />
                        @error('email')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-control w-full mt-4">
                        <label class="label" for="password">
                            <span class="label-text">Password Baru</span>
                        </label>
                        <input id="password" type="password" name="password" autocomplete="new-password"
                            class="input input-bordered w-full @error('password') input-error @enderror" />
                        <label class="label">
                            <span class="label-text-alt">Kosongkan jika tidak ingin mengubah password.</span>
                        </label>
                        @error('password')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-control w-full mt-4">
                        <label class="label" for="password_confirmation">
                            <span class="label-text">Konfirmasi Password Baru</span>
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="input input-bordered w-full" />
                    </div>

                    <!-- Role -->
                    <div class="form-control w-full mt-4">
                        <label class="label">
                            <span class="label-text">Peran</span>
                        </label>
                        <div class="flex gap-4">
                            <label class="label cursor-pointer">
                                <input type="radio" name="is_admin" value="1" class="radio checked:bg-blue-500" @checked(old('is_admin', $user->is_admin))>
                                <span class="label-text ml-2">Admin</span>
                            </label>
                            <label class="label cursor-pointer">
                                <input type="radio" name="is_admin" value="0" class="radio checked:bg-gray-500" @checked(!old('is_admin', $user->is_admin))>
                                <span class="label-text ml-2">User</span>
                            </label>
                        </div>
                        @error('is_admin')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary ml-3">
                            Perbarui Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.admin-layout> 