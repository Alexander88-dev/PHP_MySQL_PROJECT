<?php

namespace App\Http\Requests;

use App\Models\Purchase;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'reqired',
                'string',
                'min:2',
                'max:255'
            ],
            'category' => [
                'string',
                'max:100'
            ],
            'quantity' => [
                'int',
                'min:1',
                'max:1000'
            ],
            'status' => [
                'required',
                Rule::in(array_keys(Purchase::statuses())),
            ],

            'notes' => [
                'string',
                'max:1000'
            ],
        ];
    }
    public function message(): array
    {
        return [
            'name.required' => 'Введите название продукта',
            'name.string' => 'Название должно быть строкой',
            'name.min' => 'Название должно содержать минимум 2 символа',
            'name.max' => 'Название не должно превышать 255 символов',

            'category.string' => 'Категория должно быть строкой',
            'category.max' => 'Категория не должно превышать 100 символов',

            'quantity.int' => 'Количество должно быть целым числом',
            'quantity.min' => 'Количество должно содержать минимум 1 символа',
            'quantity.max' => 'Количество не должно превышать 1000 символов',

            'status.in' => 'Выбран недапустимый статус',

            'notes.string' => 'Примечание должно быть строкой',
            'notes.max' => 'Примечание не должно превышать 1000 символов',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'название',
            'category' => 'категория',
            'quantity' => 'количество',
            'status' => 'статус',
            'notes' => 'Примечание'
        ];
    }
}
