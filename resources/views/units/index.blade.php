@extends('layouts.app')

@section('title', 'Kelola Unit')

@section('content')
<div class="w-full mx-auto" x-data="{
    ...tableFilter({
        search: '{{ request('search') }}',
        status_unit: '{{ request('status_unit') }}'
    })
}">
    <x-card padding="false">
        <x-slot name="title">Kelola Unit</x-slot>
        <x-slot name="subtitle">Data unit kerja hasil sinkronisasi dengan SIMUTU</x-slot>
        <x-slot name="actions">
            <a href="{{ route('units.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-semibold text-white rounded-md bg-sp-primary hover:bg-sp-primary-dark transition-colors">
                <i class="bi bi-plus-lg"></i> Tambah Unit
            </a>
        </x-slot>

        <form method="GET" class="px-4 py-3 flex flex-wrap gap-2 items-center border-b">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama unit..."
                   class="px-3 py-1.5 text-sm border border-gray-300 rounded-md flex-1 min-w-[200px]">
            <select name="status_unit" onchange="this.form.submit()" class="px-3 py-1.5 text-sm border border-gray-300 rounded-md">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status_unit') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="non-aktif" {{ request('status_unit') === 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
            <button type="submit" class="px-3 py-1.5 text-sm bg-sp-primary text-white rounded-md">Filter</button>
            @if(request()->hasAny(['search', 'status_unit']))
                <a href="{{ route('units.index') }}" class="px-3 py-1.5 text-sm bg-gray-100 rounded-md hover:bg-gray-200">Reset</a>
            @endif
        </form>

        <x-table :columns="['Kode Unit', 'Nama Unit', 'Deskripsi', 'Status', 'Anggota', 'Aksi']" :pagination="$units" class="border-0 rounded-none shadow-none">
            @forelse($units as $unit)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 whitespace-nowrap">
                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ $unit->kode_unit }}</span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $unit->nama_unit }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $unit->deskripsi_unit ?? '-' }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $unit->status_unit === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($unit->status_unit) }}
                    </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $unit->members_count }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <x-actions>
                        <x-actions-item href="{{ route('units.show', $unit) }}" icon="bi-eye" label="Detail" />
                        <x-actions-item href="{{ route('units.edit', $unit) }}" icon="bi-pencil" label="Edit" />
                        <x-actions-form
                            action="{{ route('units.destroy', $unit) }}"
                            method="DELETE"
                            icon="bi-trash"
                            label="Hapus"
                            color="text-gray-700 hover:bg-red-50 hover:text-red-600"
                            confirm="Yakin ingin menghapus unit ini?"
                        />
                    </x-actions>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada data unit.</td>
            </tr>
            @endforelse
        </x-table>
    </x-card>
</div>
@endsection
