<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasFactory, Auditable;

    protected $table = 'units';

    protected $fillable = [
        'kode_unit',
        'nama_unit',
        'deskripsi_unit',
        'status_unit',
    ];

    /**
     * @return HasMany<User, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(User::class, 'unit_id');
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder<Unit> $query
     * @return \Illuminate\Database\Eloquent\Builder<Unit>
     */
    public function scopeActive($query)
    {
        return $query->where('status_unit', 'aktif');
    }

    /**
     * @return Collection<int, User>
     */
    public function activeMembers(): Collection
    {
        return $this->members()->orderBy('nama_lengkap')->get();
    }
}
