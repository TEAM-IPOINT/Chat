<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'users.verify',
            'users.suspend',

            'roles.view',
            'roles.manage',

            'vendors.view',
            'vendors.approve',
            'vendors.suspend',

            'products.view',
            'products.create',
            'products.update',
            'products.delete',
            'products.approve',

            'orders.view',
            'orders.create',
            'orders.manage',
            'orders.cancel',

            'deliveries.view',
            'deliveries.assign',
            'deliveries.manage',
            'deliveries.track',

            'payments.view',
            'payments.manage',
            'settlements.view',
            'settlements.approve',
            'refunds.process',
            'ledger.view',

            'support.view',
            'support.manage',
            'disputes.view',
            'disputes.resolve',

            'reports.view',
            'reports.export',
            'settings.manage',
            'audit.view',
                        // Dashboard
            'dashboard.view',

            // Stores
            'stores.view',
            'stores.manage',

            // Inventory
            'inventory.manage',

            // Categories and Brands
            'categories.manage',
            'brands.manage',

            // Disputes
            'disputes.create',
            'disputes.assign',
            'disputes.manage',

            // Refunds
            'refunds.view',
            'refunds.approve',

            // Promotions
            'promotions.view',
            'promotions.create',
            'promotions.update',
            'promotions.delete',
            'promotions.manage',

            // Notifications
            'notifications.view',
            'notifications.send',
            'notifications.manage',

            // Content Management
            'content.view',
            'content.create',
            'content.update',
            'content.delete',
            'content.manage',

            // Settings
            'settings.view',

            // Audit Logs
            'audit.export',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $rolePermissions = [
            'super_admin' => $permissions,

            'admin' => [
                'users.view',
                'users.create',
                'users.update',
                'users.verify',
                'users.suspend',
                'vendors.view',
                'vendors.approve',
                'vendors.suspend',
                'products.view',
                'products.approve',
                'orders.view',
                'orders.manage',
                'orders.cancel',
                'deliveries.view',
                'deliveries.assign',
                'deliveries.manage',
                'deliveries.track',
                'payments.view',
                'settlements.view',
                'refunds.process',
                'support.view',
                'support.manage',
                'disputes.view',
                'disputes.resolve',
                'reports.view',
                'reports.export',
                'audit.view',
            ],

            'customer' => [
                'products.view',
                'orders.view',
                'orders.create',
                'orders.cancel',
                'deliveries.track',
                'support.view',
            ],

            'vendor' => [
                'products.view',
                'products.create',
                'products.update',
                'products.delete',
                'orders.view',
                'orders.manage',
                'deliveries.view',
                'deliveries.track',
                'settlements.view',
                'support.view',
            ],

            'delivery_agent' => [
                'deliveries.view',
                'deliveries.manage',
                'deliveries.track',
                'payments.view',
                'support.view',
            ],

            'support_officer' => [
                'users.view',
                'orders.view',
                'deliveries.view',
                'deliveries.track',
                'support.view',
                'support.manage',
                'disputes.view',
            ],

            'finance_officer' => [
                'orders.view',
                'payments.view',
                'payments.manage',
                'settlements.view',
                'settlements.approve',
                'refunds.process',
                'ledger.view',
                'reports.view',
                'reports.export',
            ],
        ];

        foreach ($rolePermissions as $roleName => $rolePermissionList) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissionList);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
