<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\StoreReportRequest;
use App\Models\Comment;
use App\Models\Discussion;
use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class StoreReportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreReportRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $entryClass = match ($data['type']) {
            'comment' => new Comment,
            'discussion' => new Discussion,
            'game' => new Game,
            'user' => new User,
            'review' => new Review
        };

        $entryClass::where($data['type'] === 'user' ? 'username' : 'slug', $data['id'])
            ->firstOrFail()
            ->reports()
            ->make([
                'slug' => Str::orderedUuid(),
                'reason' => $data['reason']
            ])
            ->user()
            ->associate($request->user())
            ->save();

        return back();
    }
}
