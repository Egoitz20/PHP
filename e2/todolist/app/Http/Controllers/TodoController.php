<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'success' => true,
            'data' => $todos,
        ], Response::HTTP_OK);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $todoData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'state' => 'required|in:pending,doing,done',
            'priority' => 'required|integer|min:0|max:2',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $todo = Todo::create($todoData);

        return response()->json($todo, Response::HTTP_CREATED);

    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo): JsonResponse
    {
        return response()->json($todo, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo): JsonResponse
    {
        $todoData = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'state' => 'sometimes|required|in:pending,doing,done',
            'priority' => 'sometimes|required|integer|min:0|max:2',
            'user_id' => 'sometimes|required|integer|exists:users,id',
        ]);

        $todo->update($todoData);

        return response()->json($todo, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo): Response
    {
        $todo->delete();

        return response()->noContent();
    }
}
