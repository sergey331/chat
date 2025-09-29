<?php

namespace App\Http\Controllers;

use App\Service\FollowService;
use Illuminate\Http\Request;

class FollowerController extends Controller
{

    public function __construct(private readonly FollowService $followService)
    {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        if ($this->followService->follow($request)) {
            return response()->json(['ok' => true, 'message' => 'Followed successfully']);
        }
        return response()->json(['ok' => false, 'message' => 'User not found or Already is follow'], 404);
    }
}
