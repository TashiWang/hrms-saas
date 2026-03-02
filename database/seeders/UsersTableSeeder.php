<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       \DB::table('users')->insert([
            'name' => 'Super User',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'created_by' => 1, 
            'updated_by' => 1 
        ]);
    }
}