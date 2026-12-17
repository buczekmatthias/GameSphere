<?php

namespace App\Http\Controllers;

use App\Http\Resources\Genre\GenreListResource;
use App\Http\Requests\Genre\GenreListSearchRequest;
use App\Http\Resources\Discussion\ListDiscussionResource;
use App\Http\Resources\Games\GamesListResource;
use App\Http\Resources\Genre\BaseGenreResource;
use App\Models\Game;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GenreListSearchRequest $request): Response
    {
        $filter = $request->validated();

        $request->user()?->load(['genres:slug']);

        return Inertia::render('app/genre/Index', [
            'genres' => Inertia::defer(
                fn() => GenreListResource::collection(
                    Genre::select(['name', 'slug'])
                        ->withCount(['discussions', 'games'])
                        ->when($filter['name'] ?? null, fn(Builder $query, string $contains) => $query->whereLike('name', "%{$contains}%"))
                        ->orderBy('name', 'ASC')
                        ->paginate(30)
                        ->onEachSide(1)
                        ->appends($filter),
                )
            ),
            'filters' => $filter,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Genre $genre): Response
    {
        return Inertia::render('app/genre/Show', [
            'genre' => BaseGenreResource::make($genre),
            'games' => Inertia::defer(fn() => GamesListResource::collection(
                Game::query()
                    ->gamesListContent()
                    ->where('games.genre_id', $genre->id)
                    ->orderBy('released_at', 'DESC')
                    ->paginate(15, pageName: 'games')
                    ->onEachSide(1)
            ), 'games_page'),
            'discussions' => Inertia::defer(fn() => ListDiscussionResource::collection(
                $genre
                    ->discussions()
                    ->with('author')
                    ->withCount('comments')
                    ->orderBy('created_at', 'DESC')
                    ->paginate(15, pageName: 'discussions')
                    ->onEachSide(1)
            ), 'discussions_page'),
        ]);
    }

    public function toggleFavoriteGenre(Genre $genre): RedirectResponse
    {
        request()->user()->genres()->toggle($genre);

        return back();
    }
}
