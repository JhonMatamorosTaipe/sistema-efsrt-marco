<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
{
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    $permissions = [
        'ver dashboard', 'ver programas', 'crear programas', 'editar programas', 'eliminar programas',
        'ver modulos', 'crear modulos', 'editar modulos', 'eliminar modulos',
        'ver estudiantes', 'crear estudiantes', 'editar estudiantes', 'eliminar estudiantes',
        'ver empresas', 'crear empresas', 'editar empresas', 'eliminar empresas',
        'ver practicas', 'crear practicas', 'editar practicas', 'eliminar practicas',
        'generar constancias',
    ];

    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission]);
    }

    // Roles
    $admin = Role::firstOrCreate(['name' => 'Administrador']);
    $admin->syncPermissions(Permission::all());

    $docente = Role::firstOrCreate(['name' => 'Docente']);
    $docente->syncPermissions(['ver dashboard', 'ver programas', 'ver modulos', 'ver estudiantes', 'ver empresas', 'ver practicas', 'crear practicas', 'editar practicas']);

    // Usuarios
    $adminUser = \App\Models\User::firstOrCreate(
        ['email' => 'admin@marcodejauja.edu.pe'],
        [
            'name' => 'Administrador',
            'password' => bcrypt('password'),
        ]
    );
    $adminUser->assignRole('Administrador');

    $docenteUser = \App\Models\User::firstOrCreate(
        ['email' => 'docente@marcodejauja.edu.pe'],
        [
            'name' => 'Docente',
            'password' => bcrypt('password'),
        ]
    );
    $docenteUser->assignRole('Docente');
}
}