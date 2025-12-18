<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',
            'ban users',
            'view customers',
            'edit customers',
            'view professionals',
            'edit professionals',
            'approve kyc',
            'reject kyc',
            'view bookings',
            'edit bookings',
            'cancel bookings',
            'view payments',
            'process refunds',
            'approve refunds',
            'view payouts',
            'process payouts',
            'view tickets',
            'manage tickets',
            'view audit logs',
            'manage roles',
            'manage permissions',
            'view system settings',
            'edit system settings',
            'view analytics',
            'export data',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $superAdmin = Role::create(['name' => 'super-admin']);
        $admin = Role::create(['name' => 'admin']);
        $teamLead = Role::create(['name' => 'team-lead']);
        $supportExec = Role::create(['name' => 'support-exec']);

        $superAdmin->givePermissionTo(Permission::all());

        $admin->givePermissionTo([
            'view users', 'create users', 'edit users', 'ban users',
            'view customers', 'edit customers',
            'view professionals', 'edit professionals', 'approve kyc', 'reject kyc',
            'view bookings', 'edit bookings', 'cancel bookings',
            'view payments', 'process refunds', 'approve refunds',
            'view payouts', 'process payouts',
            'view tickets', 'manage tickets',
            'view audit logs',
            'view analytics', 'export data',
        ]);

        $teamLead->givePermissionTo([
            'view users',
            'view customers', 'edit customers',
            'view professionals', 'edit professionals', 'approve kyc', 'reject kyc',
            'view bookings', 'edit bookings',
            'view payments', 'process refunds', 'approve refunds',
            'view tickets', 'manage tickets',
            'view analytics',
        ]);

        $supportExec->givePermissionTo([
            'view users',
            'view customers',
            'view professionals',
            'view bookings',
            'view payments', 'process refunds',
            'view tickets', 'manage tickets',
        ]);

        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@careoff.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $superAdminUser->assignRole('super-admin');

        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@careoff.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $adminUser->assignRole('admin');

        $teamLeadUser = User::create([
            'name' => 'Team Lead',
            'email' => 'teamlead@careoff.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $teamLeadUser->assignRole('team-lead');

        $supportUser = User::create([
            'name' => 'Support Executive',
            'email' => 'support@careoff.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $supportUser->assignRole('support-exec');
    }
}
