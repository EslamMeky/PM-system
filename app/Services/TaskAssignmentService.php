<?php
namespace App\Services;

use Exception;
use App\Models\Task;
use App\Models\User;
use App\Notifications\NewTaskAssigned;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Notifications\TaskAssignedNotification;

class TaskAssignmentService
{
    /**
     * Assign/unassign a user to/from a task and notify.
     *
     * @param Task $task
     * @param int|null $userId
     * @return Task
     * @throws Exception
     */
   public function assign(Task $task, User $user)
    {
        $validator = Validator::make(
            ['user_id' => $user->id],
            ['user_id' => 'required|exists:users,id']
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $task->assigned_to = $user->id;
        $task->save();
        $user->notify(new TaskAssignmentService($task));
        return $task;
    }
}
