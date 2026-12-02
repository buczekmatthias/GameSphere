<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameCreatorRequestController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $request
            ->user()
            ->gameCreatorRequest()
            ->firstOrCreate([], ['slug' => (string) Str::orderedUuid()]);

        return back();
    }
}
