<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Users\Subjects;

class SubjectsTableSeeder extends Seeder
{
    /**
     * 初期科目データを登録する
     *
     * @return void
     */
    public function run()
    {
        // 国語、数学、英語を登録する
        $subjects = ['国語', '数学', '英語'];

        foreach ($subjects as $subject) {
            // すでに登録されている科目は重複して登録しない
            Subjects::firstOrCreate([
                'subject' => $subject,
            ]);
        }
    }
}
