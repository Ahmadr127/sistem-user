<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyesuaikan database yang sudah berisi data SIMUTU:
     * - tbl_unit diubah menjadi units (data tetap utuh)
     * - kolom users disesuaikan: nama_lengkap, nip, username, email, password, unit_id
     * - seluruh tabel sistem SIMUTU lainnya dihapus
     * - tabel lama sistem-user (roles, permissions, organization_*) dihapus bila ada
     */
    public function up(): void
    {
        // 1. Unit: pakai nama tabel "units", id dan data lama dipertahankan.
        if (Schema::hasTable('tbl_unit') && ! Schema::hasTable('units')) {
            Schema::rename('tbl_unit', 'units');
        }

        // 2. Users: buang kolom yang tidak dipakai lagi.
        if (Schema::hasTable('users')) {
            foreach (['role_id', 'profesi', 'atasan_langsung', 'status_user'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    Schema::table('users', fn ($table) => $table->dropColumn($column));
                }
            }

            // unit_id di SIMUTU bertipe integer, units.id bertipe bigint.
            if (Schema::hasColumn('users', 'unit_id')) {
                DB::statement('ALTER TABLE users ALTER COLUMN unit_id TYPE bigint USING unit_id::bigint');
            }

            if (! $this->hasIndex('users', 'users_nip_unique')) {
                DB::statement('CREATE UNIQUE INDEX users_nip_unique ON users (nip) WHERE nip IS NOT NULL');
            }

            if (Schema::hasTable('units') && ! $this->hasConstraint('users_unit_id_foreign')) {
                Schema::table('users', fn ($table) => $table
                    ->foreign('unit_id')
                    ->references('id')
                    ->on('units')
                    ->onDelete('set null'));
            }
        }

        // 3. Hapus tabel-tabel sistem SIMUTU selain users & units.
        $simutuTables = DB::select(
            "select tablename from pg_tables where schemaname = 'public' and tablename like 'tbl_%'"
        );
        foreach ($simutuTables as $table) {
            DB::statement('DROP TABLE IF EXISTS "'.$table->tablename.'" CASCADE');
        }

        // 4. Hapus tabel lama sistem-user bila pernah dibuat (role / permission / organization).
        foreach (['role_permission', 'permissions', 'roles', 'organization_units', 'organization_types'] as $table) {
            if (Schema::hasTable($table)) {
                DB::statement('DROP TABLE IF EXISTS "'.$table.'" CASCADE');
            }
        }
    }

    /**
     * Data yang dihapus pada up() tidak dapat dikembalikan otomatis.
     */
    public function down(): void
    {
        // Pulihkan dari backup: db_user_backup_before_simplify.sql
    }

    private function hasIndex(string $table, string $index): bool
    {
        return DB::selectOne(
            'select 1 from pg_indexes where tablename = ? and indexname = ?',
            [$table, $index]
        ) !== null;
    }

    private function hasConstraint(string $name): bool
    {
        return DB::selectOne(
            'select 1 from pg_constraint where conname = ?',
            [$name]
        ) !== null;
    }
};
