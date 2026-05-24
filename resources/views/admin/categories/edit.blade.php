@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto bg-white rounded-3xl shadow-lg p-10 mt-12">
    <h1 class="text-3xl font-extrabold mb-8 text-indigo-700">Edit Kategori</h1>
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold mb-2 text-slate-700">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            @error('name')
                <p class="text-rose-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        

        <div class="flex justify-between items-center gap-4">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition">Batal</a>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>

@endsection
