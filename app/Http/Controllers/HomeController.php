<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;

class HomeController extends Controller
{
    public function profile()
    {
        $profile = Profile::first();

        $skills = Skill::all();

        $experiences = Experience::all();

        $projects = Project::all();

        $contact = Contact::first();

        $title = "WELCOME!";

        return view('profile', compact(
            'profile',
            'title',
            'skills',
            'experiences',
            'projects',
            'contact'
        ));
    }
}