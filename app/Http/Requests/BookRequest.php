<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'title_transcription' => ['nullable', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'pages' => ['nullable', 'integer', 'min:1'],
            'acceptance_type' => ['nullable', 'string', 'max:50'],
            'acceptance_date' => ['nullable', 'date'],
            'acceptance_source' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'integer', 'min:0'],
            'isbn' => [
                'required',
                'string',
                'regex:/^(?:ISBN(?:-1[03])?:? )?(?=[0-9X]{10}$|(?=(?:[0-9]+[- ]){3})[- 0-9X]{13}$|97[89][0-9]{10}$|(?=(?:[0-9]+[- ]){4})[- 0-9]{17}$)(?:97[89][- ]?)?[0-9]{1,5}[- ]?[0-9]+[- ]?[0-9]+[- ]?[0-9X]$/'
            ],
            'ndc' => ['required', 'string', 'max:10'],
        ];
    }

    /**
     * カスタムバリデーションメッセージを取得
     */
    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です',
            'title.max' => 'タイトルは255文字以内で入力してください',
            'author.required' => '著者は必須です',
            'author.max' => '著者は255文字以内で入力してください',
            'publisher.required' => '出版社は必須です',
            'publisher.max' => '出版社は255文字以内で入力してください',
            'pages.integer' => 'ページ数は整数で入力してください',
            'pages.min' => 'ページ数は1以上で入力してください',
            'price.integer' => '価格は整数で入力してください',
            'price.min' => '価格は0以上で入力してください',
            'isbn.required' => 'ISBNは必須です',
            'isbn.regex' => 'ISBNの形式が正しくありません',
            'ndc.required' => 'NDC分類は必須です',
            'ndc.max' => 'NDC分類は10文字以内で入力してください',
        ];
    }
}
