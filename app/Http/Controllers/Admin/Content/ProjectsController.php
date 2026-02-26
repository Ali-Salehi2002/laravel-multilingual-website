<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this
        ->seo()
        ->setTitle('  پروژه ها  ');
        $projects = Projects::query();
        $projects = $projects->where('recyclebin',0)->where('preview',0)->latest()->simplePaginate(20);
        return view('admin.content.projects.all' , compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this
        ->seo()
        ->setTitle('  ایجاد پروژه  ');
        return view('admin.content.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validData = $request->validate([
            'title' => 'required',
            'active' => 'required',
            'waiting' => 'required_unless:active,1|max:365',
            'description' =>'required',
            'mainimg' => 'required',
            'pin' => 'required|boolean',
            'client' => 'required|max:255',
            'month' => 'required',
            'year' => 'required',
            'category' => 'required',
            'status' => 'required|boolean',
            'preview' => 'required',
            'metadesc' => 'max:160',
            'gallery_images' => 'array',
            'gallery_images.*' => 'nullable|string|max:255',
        ]);

        $project = Projects::create($validData);
        $id=$project->id;
        $waitingday = $project->waiting;
        if($project->waiting != null){
            DB::unprepared("CREATE EVENT waiting_$id ON SCHEDULE EVERY 1 DAY STARTS CURRENT_TIMESTAMP + INTERVAL 1 DAY  ENDS CURRENT_TIMESTAMP + INTERVAL $waitingday DAY + INTERVAL 1 HOUR DO UPDATE projects SET waiting = waiting-1 WHERE id = $id ");
        }

        if($request->filled('gallery_images')) {
            $paths = array_values(array_filter($request->input('gallery_images', [])));
            foreach ($paths as $index => $path) {
                $project->images()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        if($validData['preview']){
            return redirect(url('admin/preview'));        
        }else{
            return redirect(url('admin/projects'));     
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Projects $project)
    {
        $this
        ->seo()
        ->setTitle(' ویرایش پروژه ');
        return view('admin.content.projects.edit' , compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Projects $project)
    {
        $validData = $request->validate([
            'title' => 'required',
            'active' => 'required',
            'waiting' => 'required_unless:active,1|max:365',
            'description' =>'required',
            'mainimg' => 'required',
            'pin' => 'required|boolean',
            'client' => 'required|max:255',
            'month' => 'required',
            'year' => 'required',
            'category' => 'required',
            'status' => 'required|boolean',
            'preview' => 'required',
            'metadesc' => 'max:160',
            'gallery_images' => 'array',
            'gallery_images.*' => 'nullable|string|max:255',
        ]);
        

        $project->update($validData);
        $id=$project->id;
        $waitingday = $project->waiting;

        if($project->waiting != null){
            DB::unprepared("DROP EVENT IF EXISTS waiting_$id");
            DB::unprepared("CREATE EVENT waiting_$id ON SCHEDULE EVERY 1 DAY STARTS CURRENT_TIMESTAMP + INTERVAL 1 DAY  ENDS CURRENT_TIMESTAMP + INTERVAL $waitingday DAY + INTERVAL 1 HOUR DO UPDATE projects SET waiting = waiting-1 WHERE id = $id ");
        }else{
            DB::unprepared("DROP EVENT IF EXISTS waiting_$id");
        }

        $project->images()->delete();
        if($request->filled('gallery_images')) {
            $paths = array_values(array_filter($request->input('gallery_images', [])));
            foreach ($paths as $index => $path) {
                $project->images()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }
        
        if($validData['preview']){
            return redirect(url('admin/preview'));        
        }else{
            return redirect(url('admin/projects'));     
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Projects $project)
    {
        $project->update(['recyclebin' => '1']);
        return back();
    }
}
