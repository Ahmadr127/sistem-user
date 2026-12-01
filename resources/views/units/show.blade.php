@extends('layouts.app')

@section('title', 'Detail Unit')

@section('content')
<div class="space-y-5">
    <div class="flex items-center gap-2">
        <a href="{{ route('units.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <span class="text-sm text-gray-500">Detail Unit</span>
    </div>

    <x-card>
        <x-slot name="title">{{ $unit->nama_unit }}</x-slot>
        <x-slot name="subtitle">{{ $unit->kode_unit }}</x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div><span class="font-semibold text-gray-500">Status:</span>
                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $unit->status_unit === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($unit->status_unit) }}
                </span>
            </div>
            <div><span class="font-semibold text-gray-500">Jumlah Anggota:</span> {{ $unit->members->count() }}</div>
            <div class="md:col-span-2"><span class="font-semibold text-gray-500">Deskripsi:</span> {{ $unit->deskripsi_unit ?: '-' }}</div>
        </div>
    </x-card>

    <x-card padding="false">
        <x-slot name="title">Tambah Anggota</x-slot>
        <form method="POST" action="{{ route('units.add-member', $unit) }}" class="p-4 flex flex-wrap gap-2 items-end">
            @csrf
            <div class="flex-1 min-w-[220px]">
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih User</label>
                <select name="user_id" id="user_id" required class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md">
                    <option value="">-- Pilih User --</option>
                    @foreach($availableUsers as $user)
                        <option value="{{ $user->id }}">{{ $user->nama_lengkap }} ({{ $user->username }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 text-sm font-semibold text-white rounded-md bg-sp-primary hover:bg-sp-primary-dark">
                Tambahkan
            </button>
        </form>
    </x-card>

    <x-card padding="false">
        <x-slot name="title">Anggota Unit</x-slot>
        <x-table :columns="['Nama Lengkap', 'NIP', 'Username', 'Email', 'Aksi']" class="border-0 rounded-none shadow-none">
            @forelse($unit->members as $member)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $member->nama_lengkap }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $member->nip ?? '-' }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $member->username }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $member->email }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <x-actions-form
                        action="{{ route('units.remove-member', [$unit, $member]) }}"
                        method="DELETE"
                        icon="bi-person-x"
                        label="Keluarkan"
                        color="text-gray-700 hover:bg-red-50 hover:text-red-600"
                        confirm="Yakin ingin mengeluarkan {{ $member->nama_lengkap }} dari unit ini?"
                    />
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada anggota pada unit ini.</td>
            </tr>
            @endforelse
        </x-table>
    </x-card>
</div>
@endsection
