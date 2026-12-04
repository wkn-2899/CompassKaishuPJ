<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * 初期データを登録する
     *
     * @return void
     */
    public function run()
    {
        // 科目とユーザーの初期データを登録する
        $this->call([
            SubjectsTableSeeder::class,
            UsersTableSeeder::class,
        ]);
    }
}
