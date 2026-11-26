<?php

namespace App\Http\Controllers;

use App\Models\PictureUrl;
use Illuminate\Http\Request;

class PictureSearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'user_id' => ['nullable', 'integer'],
        ]);

        $queryString = trim($validated['q'] ?? '');

        if ($queryString === '' && empty($validated['user_id'])) {
            $pictures = PictureUrl::query()
                ->with('user:id,name')
                ->latest()
                ->paginate(12);

            return response()->json($pictures);
        }

        $search = PictureUrl::search($queryString, function ($meilisearch, string $query, array $options) use ($validated) {
            if (!empty($validated['user_id'])) {
                $options['filter'] = 'user_id = ' . (int) $validated['user_id'];
            }

            return $meilisearch->search($query, $options);
        });

        $results = $search->query(fn($builder) => $builder->with('user:id,name'))->paginate(12);

        return response()->json($results);
    }
}