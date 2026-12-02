<?php

namespace App\Http\Controllers\Site;

use App\Http\Concerns\VisitorIdentity;
use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    use VisitorIdentity;

    public function store(Request $request, Photo $photo): JsonResponse
    {
        $identity = $this->visitorIdentity($request);

        Like::create([
            'photo_id' => $photo->id,
            'user_id' => $request->user()?->id,
            'visitor_hash' => $request->user() ? null : $identity['hash'],
        ]);

        $response = response()->json([
            'liked' => true,
            'count' => $photo->likes()->count(),
        ]);

        return $this->withVisitorCookie($response, $identity, $request);
    }
}
