<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\Task;
use App\Models\Comment;
use App\Traits\GeneralTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    use GeneralTrait;

     public function store($task_id, Request $request)
    {

         try
        {
            $user = Auth::user();
            if (!$user) return $this->ReturnError('error','Unauthorized');

            $task = Task::find($task_id);
            if (!$task) return $this->ReturnError('error','Task not found');

            $validated = $request->validate(['body'=>'required|string']);

            $comment = Comment::create([
                'body' => $validated['body'],
                'task_id' => $task->id,
                'user_id' => $user->id
            ]);

            return $this->ReturnData('comment',$comment,'comment added');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }

     public function index($task_id)
    {
         try
        {
            $task = Task::find($task_id);
            if (!$task) return $this->ReturnError('error','Task not found');

            $comments = $task->comments()->with('user')->get();
            return $this->ReturnData('comments',$comments,'get all comments');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }
}
