@extends('layouts.app')

@section('title', 'Edit Unit')

@section('content')
<div class="max-w-3xl mx-auto">
    <x-card>
        <x-slot name="title">Edit Unit: {{ $unit->nama_unit }}</x-slot>
        <x-slot name="subtitle">Kode unit: {{ $unit->kode_unit }}</x-slot>
        <x-slot name="actions">
            <a href="{{ route('units.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-semibold text-gray-600 border border-gray-300 rounded-md bg-white hover:bg-gray-50">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot>

        <form action="{{ route('units.update', $unit) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input name="kode_unit" label="Kode Unit" :value="old('kode_unit', $unit->kode_unit)" :required="true" />

                <x-input name="nama_unit" label="Nama Unit" :value="old('nama_unit', $unit->nama_unit)" :required="true" />

                <div class="md:col-span-2">
                    <label for="deskripsi_unit" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="deskripsi_unit" id="deskripsi_unit" rows="3"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">{{ old('deskripsi_unit', $unit->deskripsi_unit) }}</textarea>
                    @error('deskripsi_unit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="status_unit" class="block text-sm font-medium text-gray-700">Status Unit</label>
                    <select name="status_unit" id="status_unit" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                        <option value="aktif" {{ old('status_unit', $unit->status_unit) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="non-aktif" {{ old('status_unit', $unit->status_unit) === 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status_unit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                    <a href="{{ route('units.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-600 border border-gray-300 rounded-md bg-white hover:bg-gray-50">Batal</a>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white rounded-md bg-sp-primary hover:bg-sp-primary-dark">
                        <i class="bi bi-check-lg"></i> Perbarui Unit
                    </button>
                </div>
            </div>
        </form>
    </x-card>
</div>
@endsection
