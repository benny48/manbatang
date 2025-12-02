<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen User
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 flex justify-between items-center border-b border-slate-100">
                    <div>
                        <h1 class="text-lg font-semibold">Manajemen User</h1>
                        <p class="text-xs text-slate-500">
                            User hanya bisa dibuat dari panel admin. Registrasi publik dinonaktifkan.
                        </p>
                    </div>

                    {{-- TOMBOL TAMBAH USER --}}
                    <a href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-md
                            bg-emerald-600 text-white shadow-sm
                            hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1">
                        <span class="text-sm">+</span>
                        <span>Tambah User</span>
                    </a>
                </div>


                @if (session('success'))
                    <div class="px-6 pt-4">
                        <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="px-6 pt-4">
                        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <div class="px-6 py-4">
                    @if ($items->isEmpty())
                        <p class="text-sm text-slate-500">
                            Belum ada user. Klik “Tambah User” untuk membuat akun baru.
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 bg-slate-50">
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Nama</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Email</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Role</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Dibuat</th>
                                        <th class="py-2 px-2 text-right font-medium text-slate-600">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $user)
                                        <tr class="border-b border-slate-100">
                                            <td class="py-2 px-2">
                                                {{ $user->name }}
                                                @if (auth()->id() === $user->id)
                                                    <span class="ml-1 text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                        Anda
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2 px-2 text-slate-700">
                                                {{ $user->email }}
                                            </td>
                                            <td class="py-2 px-2">
                                                @if ($user->is_admin)
                                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] rounded-full bg-amber-50 text-amber-700 border border-amber-100">
                                                        Admin
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] rounded-full bg-slate-50 text-slate-600 border border-slate-100">
                                                        User
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2 px-2 text-xs text-slate-500">
                                                {{ $user->created_at->format('d M Y') }}
                                            </td>
                                            <td class="py-2 px-2">
                                                <div class="flex justify-end gap-2">
                                                    <a href="{{ route('admin.users.edit', $user) }}"
                                                       class="text-xs px-2 py-1 rounded border border-slate-300 hover:bg-slate-50">
                                                        Edit
                                                    </a>

                                                    @if (auth()->id() !== $user->id)
                                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="text-xs px-2 py-1 rounded border border-red-200 text-red-600 hover:bg-red-50">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
