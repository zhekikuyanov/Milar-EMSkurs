<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'nomenclature.manage', 'display_name' => 'Номенклатура', 'group' => 'nsi'],
            ['name' => 'boms.manage', 'display_name' => 'Спецификации', 'group' => 'nsi'],
            ['name' => 'routes.manage', 'display_name' => 'Маршруты', 'group' => 'nsi'],
            ['name' => 'equipment.manage', 'display_name' => 'Оборудование', 'group' => 'nsi'],
            ['name' => 'warehouses.manage', 'display_name' => 'Склады', 'group' => 'nsi'],
            ['name' => 'orders.manage', 'display_name' => 'Производственные заказы', 'group' => 'production'],
            ['name' => 'operations.execute', 'display_name' => 'Выполнение операций', 'group' => 'production'],
            ['name' => 'warehouse.movements', 'display_name' => 'Движения материалов', 'group' => 'warehouse'],
            ['name' => 'quality.manage', 'display_name' => 'Контроль качества', 'group' => 'quality'],
            ['name' => 'reports.view', 'display_name' => 'Отчёты', 'group' => 'reports'],
            ['name' => 'admin.users', 'display_name' => 'Управление пользователями', 'group' => 'admin'],
            ['name' => 'admin.audit', 'display_name' => 'Журнал аудита', 'group' => 'admin'],
            ['name' => 'admin.settings', 'display_name' => 'Настройки', 'group' => 'admin'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p['name']], $p);
        }

        $admin = Role::firstOrCreate(['name' => 'admin'], [
            'display_name' => 'Администратор',
            'description' => 'Полный доступ к системе',
        ]);
        $admin->permissions()->sync(Permission::pluck('id'));

        $planner = Role::firstOrCreate(['name' => 'planner'], [
            'display_name' => 'Планировщик',
            'description' => 'НСИ, заказы, отчёты',
        ]);
        $planner->permissions()->sync(Permission::whereIn('name', [
            'nomenclature.manage', 'boms.manage', 'routes.manage', 'equipment.manage', 'warehouses.manage',
            'orders.manage', 'reports.view',
        ])->pluck('id'));

        $operator = Role::firstOrCreate(['name' => 'operator'], [
            'display_name' => 'Оператор',
            'description' => 'Выполнение операций, простои',
        ]);
        $operator->permissions()->sync(Permission::whereIn('name', [
            'operations.execute', 'warehouse.movements',
        ])->pluck('id'));

        $quality = Role::firstOrCreate(['name' => 'quality'], [
            'display_name' => 'ОТК',
            'description' => 'Контроль качества, акты о браке',
        ]);
        $quality->permissions()->sync(Permission::whereIn('name', [
            'quality.manage', 'reports.view',
        ])->pluck('id'));
    }
}
