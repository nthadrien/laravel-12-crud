<?php

namespace App\Http\Controllers;

use App\Models\todo;
use App\Models\project;
use Illuminate\Http\Request;

class todoController extends Controller
{
    // todos controllers to handle request efficiently
    public function index() 
    {
        $todos = todo::with('project')->orderBy('created_at','desc')->paginate(8);
        return view('todos.index',['todos'=>$todos]);
    }

    public function details (todo $id) 
    {
        // $todo = todo::with('project')->findOrFail($id);
        $id->load('project');
        return view('todos.todo',['todo'=>$id, "date"]);
    }

    public function modify ($id) 
    {
        // $todo = todo::with('project')->findOrFail($id);
        $todo = todo::findOrFail($id);
        $projects = project::all();
        // return view('todos.todo',['todo'=>$id, "date"]);
        return view('todos.update',['todo'=>$todo,'projects'=>$projects]);
    }

    public function create ()
    {
        $projects = project::all();
        return view('todos.create',['projects'=>$projects]);
    }

    public function store (Request $request) 
    {
        $validated = $request->validate([
            "name"=> 'required|string|max:120',
            'description'=>'required|string|max:255',
            'priority_level'=>'required|integer|max:4|min:1',
            'description'=>'required|string|max:255|min:6',
            'dateline'=>'required',
            'project_id'=>'required|exists:projects,id',
            'is_completed'=>'required|boolean'
        ]);

        todo::create($validated);

        return redirect() -> route('todos.index')->with('success','Task created');
    }

    public function update (Request $request) 
    {
        $validated = $request->validate([
            "name"=> 'required|string|max:120',
            'description'=>'required|string|max:255',
            'priority_level'=>'required|integer|max:4|min:1',
            'description'=>'required|string|max:255|min:6',
            'dateline'=>'required',
            'project_id'=>'required|exists:projects,id',
            'is_completed'=>'required|boolean'
        ]);

        todo::update($validated);
        return redirect() -> route('todos.index')->with('success','Task updated');
    }


    public function remove (todo $task) 
    {
        $task -> delete();
        return redirect() -> route('todos.index')->with('success','Task deleted');
    }
}
