<?php

namespace App\Http\Requests\BulletinBoard;

use Illuminate\Foundation\Http\FormRequest;

class CommentFormRequest extends FormRequest
{
    // ログインユーザーからのリクエストを許可する
    public function authorize()
    {
        return true;
    }

    // コメントの入力条件を設定する
    public function rules()
    {
        return [
            'comment' => 'required|string|max:250',
        ];
    }

    // バリデーションエラーメッセージを設定する
    public function messages()
    {
        return [
            'comment.required' => 'コメントを入力してください。',
            'comment.string' => 'コメントは文字列で入力してください。',
            'comment.max' => 'コメントは250文字以内で入力してください。',
        ];
    }
}
