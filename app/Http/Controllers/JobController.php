<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Tag;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;

use function Ramsey\Uuid\v1;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::latest()->with(['employer', 'tags'])->get()->groupBy('featured');

        return view('jobs.index', [
            'jobs' => $jobs[0],
            'featuredJobs' => $jobs[1],
            'tags' => Tag::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = [
            'Web Development', 
            'Graphic Development', 
            'Embedded', 
            'Management', 
            'AI/ML', 
            'DevOps', 
            'Other'
        ];

        return view('jobs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'salary' => ['required', 'numeric', 'max:200000'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'schedule' => ['required', 'string', Rule::in(['Full-time', 'Part-time'])],
            'url' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in([
                'Web Development', 
                'Graphic Development', 
                'Embedded', 
                'Management', 
                'AI/ML', 
                'DevOps', 
                'Other'
            ])],
            'tags' => ['nullable'],
          
        ]);

        $attributes['featured'] = $request->has('featured');

        $job = Auth::user()->employer->jobs()->create(Arr::except($attributes, 'tags'));

        if ($attributes['tags'] ?? false) {
        foreach (explode(',', $attributes['tags']) as $tag) {
        $job->tag(trim($tag));
    }
}


        return redirect('/');
    }

    public function show(Job $job)
{
    // Show the job details
    return view('jobs.show', [
        'job' => $job
    ]);
}

    public function edit(Job $job)
    {
        $categories = [
            'Web Development', 
            'Graphic Development', 
            'Embedded', 
            'Management', 
            'AI/ML', 
            'DevOps', 
            'Other'
        ];
        return view('jobs.edit', compact('job', 'categories'));
    }

    public function update(Job $job)
    {
        Gate::authorize('update', $job);

        request()->validate([
            'title' => ['required', 'string', 'max:255'],
            'salary' => ['required', 'numeric', 'max:200000'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'schedule' => ['required', 'string', Rule::in(['Full-time', 'Part-time'])],
            'url' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in([
                'Web Development', 
                'Graphic Development', 
                'Embedded', 
                'Management', 
                'AI/ML', 
                'DevOps', 
                'Other'
            ])],
            'tags' => ['nullable'],
        ]);

        $job->update([
            'title' => request('title'),
            'salary' => request('salary'),
            'description' => request('description'),
            'location' => request('location'),
            'schedule' => request('schedule'),
            'url' => request('url'),
            'featured' => request()->has('featured'),
            'category' => request('category'),
        ]);

        $job->tags()->sync([]);
            if ($tags = request('tags')) {
                foreach (explode(',', $tags) as $tag) {
        $job->tag(trim($tag));
    }
}


        return redirect('/jobs/' . $job->id);
    }

    public function destroy(Job $job)
    {
        Gate::authorize('delete', $job);

        $job->delete();

        return redirect('/');

    }
}