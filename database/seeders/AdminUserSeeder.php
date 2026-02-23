<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
    User::updateOrCreate(
        ['username'=>'admin4545'],
        [
            'name'=> 'admin',
            'role'=> 'admin',
            'password'=> 'admin4545',
        ]
        );
    }
}
