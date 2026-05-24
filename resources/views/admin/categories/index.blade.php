@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-lg p-10 mt-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-indigo-700">Data Kategori</h1>
            <p class="text-sm text-slate-500 mt-2">Cari kategori berdasarkan nama untuk mempercepat manajemen kategori.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kategori..." class="w-full sm:w-72 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-100 outline-none">
                <button type="submit" class="px-5 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">Cari</button>
            </form>
            <a href="{{ route('admin.categories.create') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow hover:bg-indigo-700 transition">Tambah Kategori</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-xl overflow-hidden">
            <thead class="bg-indigo-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">No</th>
                    
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Dibuat</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-b hover:bg-indigo-50">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        
                        <td class="px-6 py-4 font-semibold">{{ $category->name }}</td>
                        <td class="px-6 py-4 text-slate-600 text-sm">{{ $category->slug }}</td>
                        <td class="px-6 py-4 text-slate-500 text-sm">{{ $category->created_at ? $category->created_at->format('Y-m-d') : '-' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="px-3 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

