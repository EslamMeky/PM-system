<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\Task;
use App\Models\Project;
use App\Traits\GeneralTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\TaskAssignmentService;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    use GeneralTrait;

     protected TaskAssignmentService $assignmentService;

    public function __construct(TaskAssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

     public function index($project_id, Request $request)
    {

         try
        {
            $project = Project::find($project_id);
            if (!$project) return $this->ReturnError('error','Project not found');

            $query = $project->tasks()->with('assignee');

            if ($request->filled('status')) $query->where('status',$request->status);
            if ($request->filled('q')) $query->where('title','like',"%{$request->q}%");

            $tasks = $query->get();
            return $this->ReturnData('tasks',$tasks,'get all tasks');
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
            $task = Task::with(['project','assignee','comments.user'])->find($id);
            if (!$task)  return $this->ReturnError('error','task not found');
            return $this->ReturnData('task',$task,'get all tasks');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }

    public function store($project_id, Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'manager') return $this->ReturnError('error','Only managers can create tasks');

        $project = Project::find($project_id);
        if (!$project) return $this->ReturnError('error','Project not found');

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['nullable', Rule::in(['pending','in-progress','done'])],
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|integer|exists:users,id'
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                $code = $this->returnCodeAccordingToInput($validator);
                return $this->returnValidationError($code, $validator);
            }


        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description ?? null,
            'status' => $request->status  ?? 'pending',
            'due_date' => $request->due_date  ?? null,
            'project_id' => $project->id,
        ]);

       if ($request->filled('assigned_to'))
        {
            try {
                $this->assignmentService->assign($task, $request->assigned_to);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => true,
                    'message' => 'Task created but assignment failed: ' . $e->getMessage(),
                    'data' => $task
                ], 201);
            }
        }

        return $this->ReturnData('task',$task,'Task created');

    }


     public function update($id, Request $request)
    {
        $task = Task::find($id);
        if (!$task)  return $this->ReturnError('error','task not found');

        $user = Auth::user();
        $isManager = $user && $user->role === 'manager';
        $isAssignee = $user && $task->assigned_to === $user->id;

        if (!($isManager || $isAssignee))  return $this->ReturnError('error','Forbidden');

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => ['sometimes', Rule::in(['pending','in-progress','done'])],
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|integer|exists:users,id'
        ]);

        $task->fill(collect($validated)->except('assigned_to')->toArray());
        $task->save();

        if (array_key_exists('assigned_to', $validated)) {
            try {
                $this->assignmentService->assign($task, $validated['assigned_to']);
            } catch (\Exception $e) {
                return response()->json(['status'=>false,'message'=>'Assignment failed: '.$e->getMessage()],400);
            }
        }

        return $this->ReturnData('task',$task,'task updated');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'manager')  return $this->ReturnError('error','Only managers can delete tasks');

        $task = Task::find($id);
        if (!$task)  return $this->ReturnError('error','task not found');

        $task->delete();
        return $this->ReturnSuccess('200','task deleted');

    }


}
