<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemMenusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('system_menus')->insert([
            ['id' => 1, 'name' => 'System Setting', 'icon' => 'fa-cogs', 'display_order' => 1]
        ]);
    }
}
