<?php

namespace App\Http\Requests\Game;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditRequest extends FormRequest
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
        $game = $this->route('game');
        $sizeOfExistingMedia = sizeof($game->media ?? []);
        $sizeOfMediaToDelete = sizeof($this->post('media_to_delete', []));

        $availableMediaSlots = config('globals.form.files.media.max_files') - $sizeOfExistingMedia + $sizeOfMediaToDelete;

        return [
            'title' => ['string', 'required'],
            'description' => ['string', 'required', 'min:50'],
            'thumbnail' => ['image', 'nullable'],
            'media' => ['array', 'max:'.$availableMediaSlots],
            'media.*' => ['file', 'required', 'mimetypes:'.config("globals.form.files.media.accept_type"), 'max:20000'],
            'released_at' => ['date', 'nullable'],
            'genre' => ['uuid', Rule::exists('genres', 'slug'), 'nullable'],
            'media_to_delete' => ['array', 'max:'.$sizeOfExistingMedia],
            'media_to_delete.*' => ['string', 'required'],
        ];
    }
}
