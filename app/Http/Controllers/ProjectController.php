<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = [
            [
                'id' => 0,
                'name' => 'SEA for the sea',
                'description' => 'South East Asia for the sea (otherwise known as SEASea) is a project set up by its passionate locals to help breathe back life into their marine environment.',
                'image' => 'public/images/projects/1.png'
            ],
            [
                'id' => 1,
                'name' => 'AQUA SAVIORS',
                'description' => 'AQUA SAVIORS is a global movement for ocean protection powered by a community of adventurers.',
                'image' => 'public/images/projects/2.jpg'
            ]
        ];

        return view('projects', compact('projects'));
    }


    public function show(Request $request, $id)
    {
        $projects = [
            [
                'name' => 'SEA for the sea',
                'description' => 'South East Asia for the sea (otherwise known as SEASea) is a project set up by its passionate locals to help breathe back life into their marine environment.',
                'image' => 'public/images/projects/1.png'
            ],
            [
                'name' => 'AQUA SAVIORS',
                'description' => 'AQUA SAVIORS is a global movement for ocean protection powered by a community of adventurers.',
                'image' => 'public/images/projects/2.jpg'
            ]
        ];
        ;
        $selected = $projects[$id] ?? null;
        abort_unless($selected, 404);


        return view('projects.show', compact('selected'));
    }
}
