@extends('layouts.dashboard')

@section('title', 'Data Pengguna — Admin Pesan Bangun')
@section('page_title', 'Data Pengguna Platform')

@section('content')
    <div class="mb-6">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau nomor telepon..."
                   class="w-full sm:w-72 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm focus:border-[#17365D] focus:outline-none">
            <select name="role" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="store_owner" @selected($role === 'store_owner')>Pemilik Toko</option>
            </select>
            <button type="submit" class="rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Toko Terkait</th>
                        <th class="px-5 py-3.5">Status Akun</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-5 py-3.5">
                                <span class="font-semibold text-slate-900 block">{{ $user->name }}</span>
                                <span class="text-xs text-slate-500">{{ $user->email }} {{ $user->phone ? '• '.$user->phone : '' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-medium {{ $user->isAdmin() ? 'bg-[#17365D]/10 text-[#17365D]' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'Pemilik Toko' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                {{ $user->store?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-medium {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($user->id !== auth()->id())
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun pengguna ini beserta toko terkaitnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
@endsection
