<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InvitationRequest extends FormRequest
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
    {
        $isCreate = $this->routeIs('invitations.store');

        $pageRule = $isCreate
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];

        return [
            'groom_name' => ['required', 'string', 'max:120'],
            'bride_name' => ['required', 'string', 'max:120'],
            'wedding_date' => ['required', 'date'],
            'venue_name' => ['nullable', 'string', 'max:160'],
            'venue_address' => ['nullable', 'string', 'max:255'],
            'intro_text' => ['nullable', 'string', 'max:2000'],
            'dress_code' => ['nullable', 'string', 'max:1000'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'page_1' => $pageRule,
            'page_2' => $pageRule,
            'page_3' => $pageRule,
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
