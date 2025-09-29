<?php

namespace App\Service;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowService
{
    public function follow(Request $request)
    {
        $authUser = Auth::user();

        $userToFollow = User::find($request->input('user_id'));
        if (!$userToFollow) {
            return false;
        }
        $exists = $authUser->followers()->where('follower_id', $userToFollow->id)->exists();
        if ($exists) {
            return false;
        }
        $authUser->followers()->attach($userToFollow->id);
        return true;
    }
}
