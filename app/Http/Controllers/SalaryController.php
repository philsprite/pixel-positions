<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class SalaryController extends Controller
{
    public function index()
{
    $low = Job::with(['employer', 'tags'])
        ->where('salary', '<=', 50000)
        ->orderBy('salary', 'desc')
        ->paginate(10, ['*'], 'low');

    $medium = Job::with(['employer', 'tags'])
        ->whereBetween('salary', [50001, 100000])
        ->orderBy('salary', 'desc')
        ->paginate(10, ['*'], 'medium');

    $high = Job::with(['employer', 'tags'])
        ->where('salary', '>', 100000)
        ->orderBy('salary', 'desc')
        ->paginate(10, ['*'], 'high');

    return view('salaries.index', compact('low', 'medium', 'high'));
}

}