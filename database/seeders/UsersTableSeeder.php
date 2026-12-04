<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Users\User;

class UsersTableSeeder extends Seeder
{
    /**
     * 初期ユーザーデータを登録する
     *
     * @return void
     */
    public function run()
    {
        // 教師3名・生徒1名のサンプルユーザーを登録
        $users = [
            [
                'over_name' => '山田',
                'under_name' => '太郎',
                'over_name_kana' => 'ヤマダ',
                'under_name_kana' => 'タロウ',
                'mail_address' => 'teacher1@example.com',
                'sex' => 1,
                'birth_day' => '1990-01-01',
                'role' => 1,
                'password' => Hash::make('password123'),
            ],
            [
                'over_name' => '佐藤',
                'under_name' => '花子',
                'over_name_kana' => 'サトウ',
                'under_name_kana' => 'ハナコ',
                'mail_address' => 'teacher2@example.com',
                'sex' => 2,
                'birth_day' => '1992-02-02',
                'role' => 2,
                'password' => Hash::make('password123'),
            ],
            [
                'over_name' => '鈴木',
                'under_name' => '一郎',
                'over_name_kana' => 'スズキ',
                'under_name_kana' => 'イチロウ',
                'mail_address' => 'teacher3@example.com',
                'sex' => 1,
                'birth_day' => '1988-03-03',
                'role' => 3,
                'password' => Hash::make('password123'),
            ],
            [
                'over_name' => '田中',
                'under_name' => '美咲',
                'over_name_kana' => 'タナカ',
                'under_name_kana' => 'ミサキ',
                'mail_address' => 'student1@example.com',
                'sex' => 2,
                'birth_day' => '2005-04-04',
                'role' => 4,
                'password' => Hash::make('password123'),
            ],
        ];

        // メールアドレスを基準に、未登録のユーザーだけを登録する
        foreach ($users as $user) {
            User::firstOrCreate(
                ['mail_address' => $user['mail_address']],
                $user
            );
        }
    }
}
