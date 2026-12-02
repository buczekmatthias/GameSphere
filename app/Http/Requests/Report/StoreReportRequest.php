<?php

namespace App\Http\Requests\Report;

use App\Services\ReportsServices;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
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
        $type = mb_strtolower($this->post('type'));

        $types = match($type) {
            'comment', 'discussion', 'game', 'user', 'review' => $type,
            default => null
        };

        $column = match($type) {
            'user' => 'username',
            default => 'slug'
        };

        return [
            'reason' => ['string', 'required', Rule::in(ReportsServices::getReportReasons())],
            'id' => ['string_or_uuid', 'required', Rule::exists("{$types}s", $column)],
            'type' => ['string', Rule::in($types)]
        ];
    }
}
