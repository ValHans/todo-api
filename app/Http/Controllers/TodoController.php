<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TodosExport;
use Illuminate\Database\Eloquent\Builder;

class TodoController extends Controller
{
    // Create Todo
    public function store(StoreTodoRequest $request)
    {
        $data = $request->validated();
        $todo = Todo::create($data);

        return response()->json([
            'message' => 'Todo created successfully',
            'data' => $todo
        ], 201);
    }

    // Get Todos + Filtering
    public function index(Request $request)
    {
        $query = $this->buildFilteredQuery($request);
        $todos = $query->get();

        return response()->json([
            'data' => $todos,
            'total' => $todos->count()
        ]);
    }

    // Export Todos to Excel
    public function export(Request $request)
    {
        $query = $this->buildFilteredQuery($request);
        return Excel::download(new TodosExport($query), 'todos.xlsx');
    }

    /**
     * Builds a query with filters based on the request.
     *
     * @param Request $request
     * @return Builder
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        $query = Todo::query();

        // Filter title (partial match)
        if ($request->has('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // Filter assignee (multiple, separated by comma)
        if ($request->has('assignee')) {
            $assignees = explode(',', $request->assignee);
            $query->whereIn('assignee', $assignees);
        }

        // Filter due_date (range)
        if ($request->has(['start', 'end'])) {
            $query->whereBetween('due_date', [$request->start, $request->end]);
        }

        // Filter time_tracked (range)
        if ($request->has(['min', 'max'])) {
            $query->whereBetween('time_tracked', [$request->min, $request->max]);
        }

        // Filter status (multiple, separated by comma)
        if ($request->has('status')) {
            $statuses = explode(',', $request->status);
            $query->whereIn('status', $statuses);
        }

        // Filter priority (multiple, separated by comma)
        if ($request->has('priority')) {
            $priorities = explode(',', $request->priority);
            $query->whereIn('priority', $priorities);
        }

        return $query;
    }
}