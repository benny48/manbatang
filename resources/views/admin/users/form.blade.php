<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $user->exists ? 'Edit User' : 'Tambah User' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-lg font-semibold">
                            {{ $user->exists ? 'Edit User' : 'Tambah User Baru' }}
                        </h1>
                        <p class="text-xs text-slate-500">
                            Akun hanya bisa dibuat dan dikelola oleh admin.
                        </p>
                    </div>
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center px-3 py-1.5 text-xs rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                        ← Kembali
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                        <div class="font-semibold mb-1">Ada kesalahan:</div>
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
                      class="space-y-4">
                    @csrf
                    @if($user->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                        <input type="text" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="block w-full rounded-md border-slate-300 focus:border-primary focus:ring-primary text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $user->email) }}"
                               class="block w-full rounded-md border-slate-300 focus:border-primary focus:ring-primary text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Password
                            @if($user->exists)
                                <span class="text-xs text-slate-400">(kosongkan jika tidak ingin mengubah)</span>
                            @endif
                        </label>
                        <input type="password" name="password"
                               class="block w-full rounded-md border-slate-300 focus:border-primary focus:ring-primary text-sm">
                    </div>

                    <div class="pt-2">
                        <label class="inline-flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_admin" value="1"
                                   @checked(old('is_admin', $user->is_admin))
                                   class="rounded border-slate-300 text-primary focus:ring-primary">
                            <span>Jadikan user ini sebagai admin</span>
                        </label>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2.5 text-sm font-medium rounded-md bg-primary text-white hover:bg-primary-dark">
                            {{ $user->exists ? 'Simpan Perubahan' : 'Simpan User' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
