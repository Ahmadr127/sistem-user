<?php

namespace App\Http\Services;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(protected ActivityLogService $activityLogger) {}

    /**
     * Create a new class instance.
     */
    public function getUsers(array $filters = [])
    {
        $query = User::with('unit');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'ilike', "%{$search}%")
                  ->orWhere('nip', 'ilike', "%{$search}%")
                  ->orWhere('username', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%");
            });
        }
        if (! empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        // pagination
        $perPage = in_array((int) ($filters['per_page'] ?? 10), [5, 10, 25, 50, 100]) ? (int) ($filters['per_page'] ?? 10) : 10;

        return $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createUser(array $data)
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        return User::create($data);
    }

    public function updateUser(User $user, array $data)
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Simpan snapshot sebelum update untuk log
        $oldData = $user->toArray();
        $oldData['unit'] = $user->unit?->toArray();

        $user->update($data);
        $user->refresh();
        $user->load('unit');

        $newData = $user->toArray();
        $newData['unit'] = $user->unit?->toArray();

        $this->activityLogger->logUpdated($user, $oldData, $newData);

        return $user;
    }

    public function deleteUser(User $user)
    {
        // Simpan snapshot lengkap sebelum hapus
        $user->loadMissing('unit');
        $this->activityLogger->logDeleted($user);

        return $user->delete();
    }
}
