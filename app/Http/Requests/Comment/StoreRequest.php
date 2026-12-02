<?php

namespace App\Http\Requests\Comment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'discussion_slug' => ['uuid', Rule::exists('discussions', 'slug')],
            'content' => ['string', 'required'],
            'media' => ['array', 'max:'.config('globals.form.files.media.max_files')],
            'media.*' => ['file', 'mimetypes:'.config('globals.form.files.media.accept_type'), 'max:'.(config('globals.form.files.media.max_size') / 1024)]
        ];
    }
}
