<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserProfile extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'theme_id'         => 'nullable|integer|exists:themes,id',
            'location'         => 'nullable|string|max:255',
            'bio'              => 'nullable|string|max:500',
            'twitter_username' => 'nullable|string|max:50',
            'github_username'  => 'nullable|string|max:50',
            'avatar'           => 'nullable|string|max:255',
            'avatar_status'    => 'nullable|in:0,1',
        ];
    }
}
