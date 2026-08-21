<?php
// week42 管理画面：クイズ作成バリデーション AdminQuizStoreRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminQuizStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ルート側でAdminMiddlewareが守るのでここはtrueでOK
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'タイトルは必須です',
            'name.string' => 'タイトルは文字列で入力してください',
            'name.max' => 'タイトルは100文字以内で入力してください',
        ];
    }
}
