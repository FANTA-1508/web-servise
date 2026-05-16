<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task; 
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{

    public function store(Request $request): JsonResponse
    {
        
        $task = Task::create($request->all());

        return response()->json($task, 201);
    }
}