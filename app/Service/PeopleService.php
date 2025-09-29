<?php

namespace App\Service;

use App\Models\User;
use Illuminate\Http\Request;

class PeopleService
{
    public function getPeoples(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = 20;

        return User::where('id', '!=', auth()->id())
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();
    }
}
