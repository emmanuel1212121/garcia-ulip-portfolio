<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use CodeIgniter\HTTP\RedirectResponse;

class Home extends BaseController
{
    protected ProjectModel $projects;

    public function __construct()
    {
        $this->projects = new ProjectModel();
    }

    public function index(): string
    {
        return view('pages/home', [
            'title' => 'Build with purpose',
            'featuredProjects' => $this->projects->featured(),
        ]);
    }

    public function about(): string
    {
        return view('pages/about', ['title' => 'The people behind the work']);
    }

    public function projects(): string
    {
        return view('pages/projects', [
            'title' => 'Selected work',
            'projects' => $this->projects->findAll(),
        ]);
    }

    public function contact(): string
    {
        return view('pages/contact', ['title' => 'Let\'s make something useful']);
    }

    public function sendMessage(): RedirectResponse
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[80]',
            'email' => 'required|valid_email|max_length[120]',
            'message' => 'required|min_length[20]|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Intentionally not persisted: this classroom task only validates the form.
        return redirect()->to('/contact')->with('success', 'Thanks! Your message passed validation. We\'ll be in touch soon.');
    }

    public function school(): string
    {
        return view('pages/school', ['title' => 'City College of Calapan']);
    }

    public function developer(): string
    {
        return view('pages/developer', ['title' => 'Developer info']);
    }
}
