<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subtask; 
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SubtaskController extends Controller
{

    public function store(Request $request): JsonResponse
    {
      
        $subtask = Subtask::create($request->all());

        return response()->json($subtask, 201);
    }
}
