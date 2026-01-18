<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LectureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $name = 'Ali';
        $email = 'ali@gmail.com';
        // return 'hello lectures';
        // return redirect()->route('lecture.create');
        // return view('lecture', ['name'=>'Humair', 'email'=>'humairsarwar.web@gmail.com']);
        // return view('lecture')->with('name', $name)->with('email', $email);
        return view('lecture', compact('name', 'email'));
        // three methods to pass the data to the view (array, with, compact)
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return 'I am in create function';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // return "hello pakistan show" . $id;
        return redirect()->route('lecture.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return 'my edit';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
