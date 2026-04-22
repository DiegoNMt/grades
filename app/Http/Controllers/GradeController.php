<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $subject_id = $request->subject_id;
        return view('grades.create', compact('subject_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required',
            'activity_name' => 'required',
            'type' => 'required',
            'date' => 'required|date',
        ]);

        Grade::create($request->all());

        return redirect()->route('subjects.show', $request->subject_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Grade $grade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'activity_name' => 'required',
            'type' => 'required',
            'date' => 'required|date',
        ]);

        $grade->update($request->all());

        return redirect()->route('subjects.show', $grade->subject_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Grade $grade)
    {
        $subject_id = $grade->subject_id;
        $grade->delete();

        return redirect()->route('subjects.show', $subject_id);
    }
}
