<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function index(){
        
        $this
        ->seo()
        ->setTitle('پیشرو راه صنعت صاحل | پروژه ها');

        $projects = Projects::where('recyclebin',0) ->where('active', 1 )->where('preview', 0 )->where('pin', 0 )->latest()->simplepaginate(15);
        $pinprojects = Projects::where('recyclebin',0) ->where('active', 1 )->where('preview', 0 )->where('pin', 1 )->latest()->simplepaginate(15);
        return view('projects' , compact('projects','pinprojects'));
    }

    public function details(Projects $project){
        
        $this
        ->seo()
        ->setTitle($project->title)
        ->setDescription($project->metadesc);

        $project->load('images');
        
        return view('projects-details', compact('project'));
    }
}
