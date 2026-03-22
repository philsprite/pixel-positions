<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CareerController extends Controller
{
    public function index()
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

        $jobsByCategory = Job::with(['tags', 'employer'])
            ->orderBy('salary', 'desc')
            ->get()
            ->groupBy('category');

        $tagsByCategory = [];
        foreach ($categories as $category) {
            $tagsByCategory[$category] = Job::where('category', $category)
                ->with('tags')
                ->get()
                ->pluck('tags.*.name')
                ->flatten()
                ->countBy()
                ->sortDesc()
                ->take(5);
        }

        return view('careers.index', compact('categories', 'jobsByCategory', 'tagsByCategory'));
    }
}
