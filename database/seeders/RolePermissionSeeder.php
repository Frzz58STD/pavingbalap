<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | PERMISSIONS
        |--------------------------------------------------------------------------
        */

        $permissions = [

            // Produk
            'produk.view',
            'produk.create',
            'produk.edit',
            'produk.delete',

            // Pelanggan
            'pelanggan.view',
            'pelanggan.create',
            'pelanggan.edit',
            'pelanggan.delete',

            // Pesanan
            'pesanan.view',
            'pesanan.create',
            'pesanan.edit',
            'pesanan.delete',

            // Bahan Baku
            'bahan_baku.view',
            'bahan_baku.create',
            'bahan_baku.edit',
            'bahan_baku.delete',

            // Artikel
            'artikel.view',
            'artikel.create',
            'artikel.edit',
            'artikel.delete',

            // Rekap
            'rekap.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ROLES
        |--------------------------------------------------------------------------
        */

        $superadmin = Role::firstOrCreate([
            'name' => 'superadmin',
            'guard_name' => 'web',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN
        |--------------------------------------------------------------------------
        */

        $superadmin->syncPermissions(
            Permission::all()
        );

        /*
        |--------------------------------------------------------------------------
        | DEFAULT ADMIN PERMISSIONS
        |--------------------------------------------------------------------------
        */

        $admin->syncPermissions([
            'produk.view',
            'pelanggan.view',
            'pesanan.view',
            'bahan_baku.view',
            'artikel.view',
            'rekap.view',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN ACCOUNT
        |--------------------------------------------------------------------------
        */

        $superadminUser = User::firstOrCreate(
            [
                'email' => 'superadmin@pavingbalap.test',
            ],
            [
                'name' => 'Superadmin',
                'password' => Hash::make('password'),
            ]
        );

        $superadminUser->syncRoles([
            'superadmin',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ADMIN ACCOUNT
        |--------------------------------------------------------------------------
        */

        $adminUser = User::firstOrCreate(
            [
                'email' => 'admin@pavingbalap.test',
            ],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        $adminUser->syncRoles([
            'admin',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}