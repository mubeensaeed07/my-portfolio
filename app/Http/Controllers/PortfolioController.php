<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('home', ['me' => config('portfolio')]);
    }

    public function project(string $slug)
    {
        $projects = collect(config('portfolio.projects'))->values();
        $index = $projects->search(fn ($project) => $project['slug'] === $slug);
        abort_if($index === false, 404);

        return view('project', [
            'me' => config('portfolio'),
            'project' => $projects[$index],
            'next' => $projects->count() > 1 ? $projects[($index + 1) % $projects->count()] : null,
        ]);
    }
}
