<?php

namespace App\Http\Controllers;

use App\Models\Developer;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    public function show()
    {
        $developer = Developer::firstOrFail();
        $projects = $developer->projects()->latest()->get();

        return view('profile', compact('developer', 'projects'));
    }

    public function editProfile()
    {
        return view('edit-profile', ['developer' => Developer::firstOrFail()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'job_title' => ['required', 'string', 'max:120'],
            'skills' => ['nullable', 'string', 'max:500'],
        ]);
        $data['skills'] = array_values(array_filter(
            array_map('trim', explode(',', $data['skills'] ?? '')),
            fn ($skill) => $skill !== ''
        ));
        Developer::firstOrFail()->update($data);
        return redirect()->route('profile')->with('message', 'Profile updated.');
    }

    public function createProject()
    {
        return view('project-form', ['project' => new Project]);
    }

    public function storeProject(Request $request)
    {
        Developer::firstOrFail()->projects()->create($this->projectData($request));
        return redirect()->route('profile')->with('message', 'Project added.');
    }

    public function editProject(int $id)
    {
        return view('project-form', ['project' => $this->findProject($id)]);
    }

    public function updateProject(Request $request, int $id)
    {
        $this->findProject($id)->update($this->projectData($request));
        return redirect()->route('profile')->with('message', 'Project updated.');
    }

    public function deleteProject(int $id)
    {
        $this->findProject($id)->delete();
        return redirect()->route('profile')->with('message', 'Project deleted.');
    }

    private function findProject(int $id): Project
    {
        return Developer::firstOrFail()->projects()->findOrFail($id);
    }

    private function projectData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1500'],
            'status' => ['required', Rule::in(Project::STATUSES)],
        ]);
    }
}
