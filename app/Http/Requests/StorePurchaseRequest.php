<?php namespace App\Http\Requests;

use App\Models\Purchase;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
        /*name  category quantity status notes created_at updated_at
        ### Поле category

- обязательное;
- строка;
- максимум 100 символов.

### Поле quantity

- обязательное;
- целое число;
- минимум 1;
- максимум 1000.

### Поле status

- обязательное;
- может содержать только planned или purchased.

### Поле notes

- необязательное;
- строка;
- максимум 1000 символов.
        */
    {
        return [
            'name' => [
                'reqired',
                'string',
                'min:2',
                'max:255'
            ],

            'description' => [
                'nullabe',
                'string',
                'max:5000'
            ],

            'status' => [
                'required',
                Rule::in(array_keys(Purchase::statuses())),
            ],

            'deadline' => [
                'nullable',
                'date'
            ],
        ];
    }
    public function message(): array
    {
        return [
            'title.required' => 'Введите название задачи',
            'title.string' => 'Название должно быть строкой',
            'title.min' => 'Название должно содержать минимум 3 символа',
            'title.max' => 'Название не должно превышать 255 символов',

            'description.max' => 'Описание не должно превышать 5000 символов',

            'status.required' => 'Выберете статус задачи',
            'status.in' => 'Выбран недапустимый статус',

            'deadline.date' => 'Укажите корректную дату'
        ];
    }

    public function attributes() :array
    {
        return [
            'title' => 'название',
            'description' => 'описанеие',
            'status' => 'статус',
            'deadline' => 'срок выполнения'
        ];        
    }
}