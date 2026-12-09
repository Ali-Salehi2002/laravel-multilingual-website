<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use App\Support\PublicContentTranslations;
use App\Support\PublicSite;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function index(PublicContentTranslations $translator){
        
        $this
        ->seo()
        ->setTitle(PublicSite::title(__('site.nav.projects')));

        $projects = Projects::where('recyclebin',0) ->where('active', 1 )->where('preview', 0 )->where('pin', 0 )->latest()->simplepaginate(15);
        $pinprojects = Projects::where('recyclebin',0) ->where('active', 1 )->where('preview', 0 )->where('pin', 1 )->latest()->simplepaginate(15);
        $projectTranslations = $translator->cards(
            $pinprojects->getCollection()->concat($projects->getCollection()),
            fetchMissing: false,
        );

        return view('projects', compact('projects', 'pinprojects', 'projectTranslations'));
    }

    public function details(Projects $project, PublicContentTranslations $translator){
        $translation = $translator->details($project, fetchMissing: false);
        $projectTitle = $translation['title'] ?? $project->title;
        
        $this
        ->seo()
        ->setTitle($projectTitle)
        ->setDescription($translation['metadesc'] ?? $project->metadesc);

        $project->load('images');
        
        return view('projects-details', compact('project', 'projectTitle', 'translation'));
    }
}
