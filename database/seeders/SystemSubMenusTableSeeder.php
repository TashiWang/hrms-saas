<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SystemSubMenusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('system_sub_menus')->insert([
            ['system_menu_id' => 1, 'name' => 'Modules', 'route' => 'system-setting/modules', 'display_order' => 1],
            ['system_menu_id' => 1, 'name' => 'Roles', 'route' => 'system-setting/roles', 'display_order' => 2],
            ['system_menu_id' => 1, 'name' => 'Users', 'route' => 'system-setting/users', 'display_order' => 3],
        ]);
    }
}
