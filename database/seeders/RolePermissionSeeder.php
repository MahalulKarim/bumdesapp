<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bersihkan cache Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat Daftar Hak Akses (Permissions)
        $permissions = [
            'view_dashboard',
            'manage_users',
            'manage_products',
            'manage_categories',
            'manage_inventory',
            'process_sales',
            'process_purchases',
            'process_production',
            'view_accounting_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 2. Buat Role Admin dan Kasir
        $adminRole = Role::create(['name' => 'admin']);
        $kasirRole = Role::create(['name' => 'kasir']);

        // 3. Berikan Hak Akses ke Admin (Semua Hak Akses)
        $adminRole->givePermissionTo(Permission::all());

        // 4. Berikan Hak Akses ke Kasir (Hanya Penjualan & Stok)
        $kasirRole->givePermissionTo([
            'view_dashboard',
            'manage_inventory',
            'process_sales',
        ]);

        // 5. Buat User Admin Default untuk Login
        $adminUser = User::create([
            'name'     => 'Administrator Bumdes',
            'email'    => 'admin@bumdes.com',
            'password' => bcrypt('password123'), // Silakan ganti nanti
        ]);

        // Pasangkan role admin ke user ini
        $adminUser->assignRole($adminRole);

        // 6. Buat User Kasir Default
        $kasirUser = User::create([
            'name'     => 'Kasir Bumdes',
            'email'    => 'kasir@bumdes.com',
            'password' => bcrypt('kasir123'),
        ]);

        $kasirUser->assignRole($kasirRole);
    }
}
