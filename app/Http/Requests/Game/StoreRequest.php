<?php

namespace App\Http\Requests\Game;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->canAddGame();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['string', 'required'],
            'description' => ['string', 'required', 'min:50'],
            'thumbnail' => ['image', 'required', 'mimetypes:'.config('globals.form.files.thumbnail.accept_type')],
            'media' => ['array', 'max:'.config('globals.form.files.media.max_files')],
            'media.*' => ['file', 'required', 'mimetypes:'.config('globals.form.files.media.accept_type'), 'max:'.config('globals.form.files.media.max_size')],
            'released_at' => ['date', 'required'],
            'genre' => ['uuid', Rule::exists('genres', 'slug'), 'required'],
        ];
    }
}
