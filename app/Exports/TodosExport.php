<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder; // Ganti use statement
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TodosExport implements FromView
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function view(): View
    {
        $todos = $this->query->get();

        $summary = [
            'total_todos' => $todos->count(),
            'total_time_tracked' => $todos->sum('time_tracked'),
        ];

        return view('exports.todos', compact('todos', 'summary'));
    }
}