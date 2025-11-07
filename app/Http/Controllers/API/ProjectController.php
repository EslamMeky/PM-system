<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\Project;
use App\Traits\GeneralTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    use GeneralTrait;

    public function index()
    {
         try
        {
            $projects = Cache::remember('projects_list', 60, function () {
            return Project::with('user')->get();
            });

            return $this->ReturnData('projects',$projects,'get all projects with user');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }

     public function show($id)
    {
         try
        {
            $project = Project::with('tasks')->find($id);

            if (!$project) {
                return $this->ReturnError('error','Project not found');
            }

            return $this->ReturnData('project',$project,'get this project.. ');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }


    public function store(Request $request)
    {
        try
        {
            $this->authorizeRole('admin');

            $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                $code = $this->returnCodeAccordingToInput($validator);
                return $this->returnValidationError($code, $validator);
            }

        $project = Project::create([
            'title' => $request->title,
            'description' =>  $request->description,
            'start_date' =>  $request->start_date,
            'end_date' =>  $request->end_date,
            'created_by'=> Auth::id(),
        ]);

        Cache::forget('projects_list');

        return $this->ReturnData('project',$project,'Project created successfully..');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }
    }

     public function update(Request $request, $id)
    {
        try
        {

        $this->authorizeRole('admin');

        $project = Project::find($id);
        if (!$project) {
            return $this->ReturnError('error','project not found..');
        }

        $rules = [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                $code = $this->returnCodeAccordingToInput($validator);
                return $this->returnValidationError($code, $validator);
            }


        $project->update([
            'title' =>  $request->title,
            'description' =>  $request->description,
            'start_date' =>  $request->start_date,
            'end_date' =>  $request->end_date,
        ]);
        Cache::forget('projects_list');
        return $this->ReturnData('project',$project,'Project updated successfully..');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }
    }

     public function destroy($id)
    {
        try
        {
            $this->authorizeRole('admin');

            $project = Project::find($id);
            if (!$project) {
                return response()->json(['status' => false, 'message' => 'Project not found'], 404);
            }

            $project->delete();
            Cache::forget('projects_list');

            return $this->ReturnSuccess('200','Project deleted successfully..');

        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }
    }

    private function authorizeRole($role)
    {
        $user = Auth::user();
        if (!$user || $user->role !== $role) {
            abort(response()->json([
                'status' => false,
                'message' => 'Access denied: only '.$role.'s are allowed.'
            ], 403));
        }
    }

}
