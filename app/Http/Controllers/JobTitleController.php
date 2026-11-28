<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\JobTitle;
use Illuminate\Http\Request;

class JobTitleController extends Controller
{
    // عرض جميع المسميات الوظيفية
    public function index()
    {
        $jobTitles = JobTitle::with('branch')->latest()->paginate(10);

        return view('job-titles.index', compact('jobTitles'));
    }

    // عرض صفحة إضافة مسمى وظيفي
    public function create()
    {
        $branches = Branch::all();

        return view('job-titles.create', compact('branches'));
    }

    // حفظ مسمى وظيفي جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jobName' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        JobTitle::create($validated);

        return redirect()->route('job-titles.index')
            ->with('success', 'Job title created successfully.');
    }

    // عرض بيانات مسمى وظيفي
    public function show(JobTitle $job_title)
    {
        $job_title->load('branch');

        return view('job-titles.show', [
            'jobTitle' => $job_title
        ]);
    }

    // عرض صفحة تعديل مسمى وظيفي
    public function edit(JobTitle $job_title)
    {
        $branches = Branch::all();

        return view('job-titles.edit', [
            'jobTitle' => $job_title,
            'branches' => $branches
        ]);
    }

    // تحديث مسمى وظيفي
    public function update(Request $request, JobTitle $job_title)
    {
        $validated = $request->validate([
            'jobName' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        $job_title->update($validated);

        return redirect()->route('job-titles.index')
            ->with('success', 'Job title updated successfully.');
    }

    // حذف مسمى وظيفي
    public function destroy(JobTitle $job_title)
    {
        $job_title->delete();

        return redirect()->route('job-titles.index')
            ->with('success', 'Job title deleted successfully.');
    }
}