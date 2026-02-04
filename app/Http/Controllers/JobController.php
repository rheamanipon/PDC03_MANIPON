<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Job::all(), 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $job = new Job();
        $job->job_title = 'Job Title 1';
        $job->salary = 50000;
        $job->save();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
        ]);

        $job = Job::create($validated);
        return response()->json($job, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        return response()->json($job, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'job_title' => 'sometimes|required|string|max:255',
            'salary' => 'sometimes|required|numeric|min:0',
        ]);

        $job->update($validated);
        return response()->json($job, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        $job->delete();
        return response()->json(['message' => 'Job deleted successfully'], 200);
    }
}
