<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
     public function index(){
        $projects = Project::all();
        return view('projects', compact('projects'));
    }

    public function create(){
        return view('admin.add');
    }

    public function store(Request $request){
        Project::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'github'=>$request->github
        ]);

        return redirect('/projects');
    }
}
