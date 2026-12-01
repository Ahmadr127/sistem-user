<?php

namespace App\Http\Services;

use App\Models\Unit;
use App\Models\User;
use App\Services\ActivityLogService;

class UnitService
{
    public function __construct(protected ActivityLogService $activityLogger) {}

    public function getUnits(array $filters = [])
    {
        $query = Unit::withCount('members');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_unit', 'ilike', "%{$search}%")
                  ->orWhere('nama_unit', 'ilike', "%{$search}%");
            });
        }

        if (! empty($filters['status_unit'])) {
            $query->where('status_unit', $filters['status_unit']);
        }

        $perPage = in_array((int) ($filters['per_page'] ?? 10), [5, 10, 25, 50, 100]) ? (int) ($filters['per_page'] ?? 10) : 10;

        return $query->orderBy('kode_unit')->paginate($perPage)->withQueryString();
    }

    public function createUnit(array $data)
    {
        $data['kode_unit'] = strtoupper($data['kode_unit']);

        $unit = Unit::create($data);
        $this->activityLogger->log($unit, 'created', ['attributes' => $unit->toArray()]);

        return $unit;
    }

    public function updateUnit(Unit $unit, array $data)
    {
        $data['kode_unit'] = strtoupper($data['kode_unit'] ?? $unit->kode_unit);

        $oldData = $unit->toArray();
        $unit->update($data);
        $unit->refresh();

        $this->activityLogger->logUpdated($unit, $oldData, $unit->toArray());

        return $unit;
    }

    public function deleteUnit(Unit $unit)
    {
        if ($unit->members()->count() > 0) {
            return [
                'success' => false,
                'message' => 'Unit tidak dapat dihapus karena masih memiliki anggota!',
            ];
        }

        $this->activityLogger->logDeleted($unit);
        $unit->delete();

        return ['success' => true];
    }

    public function addMember(Unit $unit, int $userId)
    {
        $user = User::findOrFail($userId);
        $oldData = $user->toArray();

        $user->update(['unit_id' => $unit->id]);
        $user->refresh();

        $this->activityLogger->logUpdated(
            $user,
            $oldData,
            $user->toArray(),
            "Added user {$user->nama_lengkap} to unit {$unit->nama_unit}"
        );
        $this->activityLogger->log(
            $unit,
            'member_added',
            ['user' => $user->toArray(), 'unit_id' => $unit->id],
            "Member added: {$user->nama_lengkap} to {$unit->nama_unit}"
        );

        return $user;
    }

    public function removeMember(Unit $unit, User $user)
    {
        $oldData = $user->toArray();

        $user->update(['unit_id' => null]);
        $user->refresh();

        $this->activityLogger->logUpdated(
            $user,
            $oldData,
            $user->toArray(),
            "Removed user {$user->nama_lengkap} from unit {$unit->nama_unit}"
        );
        $this->activityLogger->log(
            $unit,
            'member_removed',
            ['user' => $user->toArray(), 'unit_id' => $unit->id],
            "Member removed: {$user->nama_lengkap} from {$unit->nama_unit}"
        );

        return ['success' => true, 'user' => $user];
    }
}
