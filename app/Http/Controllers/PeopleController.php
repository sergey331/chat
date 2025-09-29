<?php

namespace App\Http\Controllers;

use App\Service\PeopleService;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function __construct(private readonly PeopleService $peopleService)
    {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'ok' => true,
            "peoples" => $this->peopleService->getPeoples($request)
        ]);
    }
}
