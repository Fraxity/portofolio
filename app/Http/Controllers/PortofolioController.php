<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function skills()
    {
        $skills = Skill::all();
        
        // Sesuaikan path view ke subfolder portofolio
        return view('portofolio.skills', compact('skills'));
    }

    public function projects()
    {
        $projects = Project::all();
        
        // Sesuaikan path view ke subfolder portofolio
        return view('portofolio.projects', compact('projects'));
    }
}