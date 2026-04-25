<?php

namespace App\Http\Controllers;

use App\Http\Requests\Todo\StoreTodoRequest;
use App\Http\Requests\Todo\UpdateTodoRequest;
use App\Models\Todo;
use App\Services\TodoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TodoController extends Controller
{
    public function __construct(private readonly TodoService $todoService)
    {
    }

    public function index(Request $request): View|JsonResponse
    {
        $todos = $this->todoService->paginateForUser(
            $request->user(),
            (int) $request->query('per_page', 15),
        );

        if ($request->expectsJson()) {
            return response()->json($todos);
        }

        return view('todos.index', compact('todos'));
    }

    public function store(StoreTodoRequest $request): JsonResponse|RedirectResponse
    {
        $todo = $this->todoService->createForUser(
            $request->user(),
            $request->validated(),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Todo created.',
                'todo'    => $todo,
            ], Response::HTTP_CREATED);
        }

        return redirect()->route('todos.index')->with('status', 'Todo added.');
    }

    public function update(UpdateTodoRequest $request, Todo $todo): JsonResponse|RedirectResponse
    {
        $todo = $this->todoService->update($todo, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Todo updated.',
                'todo'    => $todo,
            ]);
        }

        return redirect()->route('todos.index')->with('status', 'Todo updated.');
    }

    public function destroy(Request $request, Todo $todo): JsonResponse|RedirectResponse
    {
        $this->authorizeOwnership($request, $todo);

        $this->todoService->delete($todo);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Todo deleted.']);
        }

        return redirect()->route('todos.index')->with('status', 'Todo deleted.');
    }

    private function authorizeOwnership(Request $request, Todo $todo): void
    {
        abort_if($todo->user_id !== $request->user()->id, Response::HTTP_FORBIDDEN);
    }
}
