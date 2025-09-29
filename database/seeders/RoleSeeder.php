<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Livewire\Admin\Role\Index as RoleIndex;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // --- PERMISSIONS ---
        // Izin yang kita buat di langkah sebelumnya
        Permission::create(['name' => 'manage pages']);
        Permission::create(['name' => 'manage users']);
        // Izin baru yang relevan untuk Event Manager
        Permission::create(['name' => 'manage events']);
        Permission::create(['name' => 'manage media']);
        Permission::create(['name' => 'manage roles_permissions']);
        Permission::create(['name' => 'checkin attendees']);
        Permission::create(['name' => 'manage forms']);
        Permission::create(['name' => 'manage news']);
        Permission::create(['name' => 'manage categories']);
        Permission::create(['name' => 'manage application settings']);
        Permission::create(['name' => 'manage section templates']);
        Permission::create(['name' => 'manage menus']);
        Permission::firstOrCreate(['name' => 'manage broadcasts']);
        Permission::firstOrCreate(['name' => 'send global broadcasts']);

        // --- Izin khusus untuk Exhibitor ---
        Permission::firstOrCreate(['name' => 'manage own profile/booth']);
        Permission::firstOrCreate(['name' => 'view registrant list']);
        Permission::firstOrCreate(['name' => 'chat with attendees']);
        Permission::firstOrCreate(['name' => 'export registrant data']);
        Permission::firstOrCreate(['name' => 'use qr scanner']);


        // --- ROLE: Super Admin ---
        // Mendapatkan semua permission yang ada
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        // --- ROLE: Administrator ---
        // Mendapatkan semua permission yang ada
        $AdminRole = Role::create(['name' => 'Administrator']);
        $AdminRole->givePermissionTo(Permission::all());


        // --- ROLE: Event Manager ---
        // Hanya mendapatkan permission yang spesifik
        $eventManagerRole = Role::firstOrCreate(['name' => 'Event Manager']);
        $eventManagerRole->syncPermissions([ // Gunakan syncPermissions agar lebih rapi
            'manage pages',
            'manage events',
            'manage media',
            'manage broadcasts'
        ]);

        // --- ROLE: Article Manager ---
        // Hanya mendapatkan permission yang spesifik
        $articleManagerRole = Role::create(['name' => 'Article Manager']);
        $articleManagerRole->givePermissionTo('manage news');
        $articleManagerRole->givePermissionTo('manage categories');

        // --- ROLE: Exhibitor ---
        $exhibitorRole = Role::firstOrCreate(['name' => 'Exhibitor']);
        $exhibitorRole->syncPermissions([
            'manage own profile/booth',
            'view registrant list',
            'chat with attendees',
            'export registrant data',
            'use qr scanner'
        ]);
    }
}
