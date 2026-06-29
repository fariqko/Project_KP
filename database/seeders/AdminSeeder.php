<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles & permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── Buat Permissions (guard: admin) ──────────────────────────────────
        $permissions = [
            'view dashboard',
            'manage pendaftaran',   // create, edit, delete, update status
            'export pendaftaran',   // download CSV
            'manage cms',           // edit konten halaman
            'manage galeri',        // upload & hapus foto
            'manage event',         // CRUD event
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['name' => $perm, 'guard_name' => 'admin']
            );
        }

        // ─── Buat Roles ───────────────────────────────────────────────────────

        // Role: admin → akses penuh semua permissions
        $roleAdmin = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'admin']
        );
        $roleAdmin->syncPermissions($permissions);

        // Role: kepsek → hanya bisa lihat dashboard & export
        $roleKepsek = Role::firstOrCreate(
            ['name' => 'kepsek', 'guard_name' => 'admin']
        );
        $roleKepsek->syncPermissions([
            'view dashboard',
            'export pendaftaran',
            'manage pendaftaran'
        ]);

        // ─── Buat Akun Admin ─────────────────────────────────────────────────
        $admin = Admin::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123')]
        );
        $admin->syncRoles(['admin']); // assign role admin

        // ─── Buat Akun Kepala Sekolah ─────────────────────────────────────────
        $kepsek = Admin::firstOrCreate(
            ['username' => 'kepsek'],
            ['password' => Hash::make('kepsek123')]
        );
        $kepsek->syncRoles(['kepsek']); // assign role kepsek
    }
}
