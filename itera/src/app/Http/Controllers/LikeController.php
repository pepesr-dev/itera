<?php

namespace App\Http\Controllers;

use App\Models\PictureUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class LikeController extends Controller
{
    public function toggle(Request $request, PictureUrl $pictureUrl)
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $pictureUrl) {
            if ($pictureUrl->isLikedBy($user)) {
                // Quitar like
                $pictureUrl->likes()->detach($user->id);
                $pictureUrl->decrement('total_likes');
            } else {
                // Dar like
                $pictureUrl->likes()->attach($user->id);
                $pictureUrl->increment('total_likes');
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $pictureUrl->isLikedBy($user),
                'total_likes' => $pictureUrl->fresh()->total_likes,
            ]);
        }

        return back();
    }
}
