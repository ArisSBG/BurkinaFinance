<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Pour vider les cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::findOrCreate('view members');
        Permission::findOrCreate('create members');
        Permission::findOrCreate('edit members');
        Permission::findOrCreate('view loans');
        Permission::findOrCreate('create loans');
        Permission::findOrCreate('approve loans');
        Permission::findOrCreate('reject loans');
        Permission::findOrCreate('disburse loans');
        Permission::findOrCreate('record payments');
        Permission::findOrCreate('record deposits');
        Permission::findOrCreate('view reports');
        Permission::findOrCreate('export data');
        Permission::findOrCreate('view own account');

        $directeur = Role::findOrCreate('directeur');
        $directeur->givePermissionTo(['view members','edit members','view loans','approve loans','reject loans','view reports','export data']);

        $agentCredit = Role::findOrCreate('agentCredit');
        $agentCredit->givePermissionTo(['view members','create members','edit members','view loans','create loans']);

        $caissier = Role::findOrCreate('caissier');
        $caissier->givePermissionTo(['view members','disburse loans','record payments', 'record deposits', 'view loans']);

        $membre = Role::findOrCreate('membre');
        $membre->givePermissionTo(['view own account']);

        //$superAdmin = Role::findOrCreate('superAdmin');


    }
}
