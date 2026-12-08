
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * メールアドレスの最大文字数を100文字に変更する
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            ALTER TABLE users
            MODIFY mail_address VARCHAR(100) NOT NULL COMMENT 'メールアドレス'
        ");
    }

    /**
     * メールアドレスの最大文字数を60文字に戻す
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            ALTER TABLE users
            MODIFY mail_address VARCHAR(60) NOT NULL COMMENT 'メールアドレス'
        ");
    }
};
