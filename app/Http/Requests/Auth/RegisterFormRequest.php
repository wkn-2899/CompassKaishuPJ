<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterFormRequest extends FormRequest
{
    /**
     * リクエストの実行を許可する
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * 入力値の検証ルール
     *
     * @return array
     */
    public function rules()
    {
        return [
            // 姓・名
            'over_name' => 'required|string|max:10',
            'under_name' => 'required|string|max:10',

            // セイ・メイ（カタカナのみ）
            'over_name_kana' => ['required', 'string', 'max:30', 'regex:/\A[ァ-ヶー]+\z/u'],
            'under_name_kana' => ['required', 'string', 'max:30', 'regex:/\A[ァ-ヶー]+\z/u'],

            // メールアドレス
            'mail_address' => 'required|email|max:100|unique:users,mail_address',

            // 性別（1：男性、2：女性、3：その他）
            'sex' => 'required|in:1,2,3',

            // 生年月日
            'old_year' => 'required|integer|min:2000|max:' . date('Y'),
            // 月は01～12の範囲で選択する
            'old_month' => 'required|in:01,02,03,04,05,06,07,08,09,10,11,12',
            // 日は01～31の範囲で選択する
            'old_day' => 'required|in:01,02,03,04,05,06,07,08,09,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31',

            // 役職（1～3：教師、4：生徒）
            'role' => 'required|in:1,2,3,4',

            // パスワード
            'password' => 'required|string|min:8|max:30|confirmed',
        ];
    }

    /**
     * 生年月日の実在確認と範囲確認
     *
     * @param mixed $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $year = $this->input('old_year');
            $month = $this->input('old_month');
            $day = $this->input('old_day');

            // 3項目が数値の場合のみ日付として確認する
            if (
                ctype_digit((string) $year) &&
                ctype_digit((string) $month) &&
                ctype_digit((string) $day)
            ) {
                // 実在する日付か確認する（2月31日などを防止）
                if (!checkdate((int) $month, (int) $day, (int) $year)) {
                    $validator->errors()->add('old_day', '正しい生年月日を入力してください。');
                } else {
                    // 2000年1月1日から今日までの日付か確認する
                    $birthDay = sprintf('%04d-%02d-%02d', $year, $month, $day);

                    if (
                        $birthDay < '2000-01-01' ||
                        $birthDay > date('Y-m-d')
                    ) {
                        $validator->errors()->add('old_day', '生年月日は2000年1月1日から今日までの日付を入力してください。');
                    }
                }
            }
        });
    }

    /**
     * 検証エラーメッセージ
     *
     * @return array
     */
    public function messages()
    {
        return [
            'over_name.required' => '姓は必ず入力してください。',
            'over_name.string' => '姓は文字列で入力してください。',
            'over_name.max' => '姓は10文字以内で入力してください。',

            'under_name.required' => '名は必ず入力してください。',
            'under_name.string' => '名は文字列で入力してください。',
            'under_name.max' => '名は10文字以内で入力してください。',

            'over_name_kana.required' => 'セイは必ず入力してください。',
            'over_name_kana.string' => 'セイは文字列で入力してください。',
            'over_name_kana.max' => 'セイは30文字以内で入力してください。',
            'over_name_kana.regex' => 'セイはカタカナで入力してください。',

            'under_name_kana.required' => 'メイは必ず入力してください。',
            'under_name_kana.string' => 'メイは文字列で入力してください。',
            'under_name_kana.max' => 'メイは30文字以内で入力してください。',
            'under_name_kana.regex' => 'メイはカタカナで入力してください。',

            'mail_address.required' => 'メールアドレスは必ず入力してください。',
            'mail_address.email' => '正しいメールアドレスを入力してください。',
            'mail_address.max' => 'メールアドレスは100文字以内で入力してください。',
            'mail_address.unique' => 'このメールアドレスは既に登録されています。',

            'sex.required' => '性別を選択してください。',
            'sex.in' => '正しい性別を選択してください。',

            'old_year.required' => '生年月日の年を選択してください。',
            'old_year.integer' => '正しい年を選択してください。',
            'old_year.min' => '生年月日は2000年以降を選択してください。',
            'old_year.max' => '未来の年は選択できません。',

            'old_month.required' => '生年月日の月を選択してください。',
            'old_month.in' => '正しい月を選択してください。',

            'old_day.required' => '生年月日の日を選択してください。',
            'old_day.in' => '正しい日を選択してください。',

            'role.required' => '役職を選択してください。',
            'role.in' => '正しい役職を選択してください。',

            'password.required' => 'パスワードは必ず入力してください。',
            'password.string' => 'パスワードは文字列で入力してください。',
            'password.min' => 'パスワードは8文字以上で入力してください。',
            'password.max' => 'パスワードは30文字以内で入力してください。',
            'password.confirmed' => '確認用パスワードが一致しません。',
        ];
    }
}
