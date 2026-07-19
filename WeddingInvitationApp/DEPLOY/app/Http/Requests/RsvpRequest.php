<?php

namespace App\Http\Requests;

use App\Models\Drink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RsvpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'attendance' => ['required', Rule::in(['yes', 'no'])],
            'people_count' => ['nullable', 'integer', 'min:0', 'max:20'],
            'drink_id' => ['nullable', 'integer', 'exists:drinks,id'],
            'drink_custom' => ['nullable', 'string', 'max:160'],
            'gift_type' => ['required_if:attendance,yes', 'nullable', 'in:money,physical,none'],
            'gift_description' => ['nullable', 'string', 'max:1500'],
            'gift_song' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('attendance') === 'no') {
            $this->merge([
                'people_count' => 0,
                'drink_id' => null,
                'drink_custom' => null,
                'gift_type' => 'none',
                'gift_description' => null,
                'gift_song' => null,
            ]);
        } else {
            $di = $this->input('drink_id');
            if ($di === '' || $di === null) {
                $this->merge(['drink_id' => null]);
            } else {
                $this->merge(['drink_id' => (int) $di]);
            }
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($this->input('attendance') === 'no') {
                return;
            }

            if (! $this->filled('people_count') || (int) $this->input('people_count') < 1) {
                $v->errors()->add('people_count', 'Indiquez au moins une personne (vous y compris) si vous venez.');

                return;
            }

            if (! $this->filled('drink_id')) {
                $v->errors()->add('drink_id', 'Choisissez une boisson (liste ou « Autre »).');

                return;
            }

            $drink = Drink::query()->find((int) $this->input('drink_id'));
            if (! $drink) {
                $v->errors()->add('drink_id', 'Boisson non valide.');

                return;
            }

            if ($drink->is_other) {
                if (trim((string) $this->input('drink_custom', '')) === '') {
                    $v->errors()->add('drink_custom', 'Précisez votre boisson (obligatoire si vous choisissez « Autre »).');
                }
            } else {
                $this->merge(['drink_custom' => null]);
            }
        });
    }
}
