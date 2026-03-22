<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
{
    $companies = Employer::withCount('jobs')
        ->orderByDesc('jobs_count')
        ->paginate(25);

    return view('companies.index', [
        'companies' => $companies,
    ]);
}

    public function show(Employer $employer)
    {

        $employer->loadCount('jobs');

        $jobs = $employer->jobs()->with(['tags', 'employer'])->latest()->paginate(10);

        return view('companies.show', [
            'company' => $employer,
            'jobs' => $jobs,
        ]);
    }
}
