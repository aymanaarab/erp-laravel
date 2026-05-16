<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class ProjectService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Project());
    }

    // Task methods
    public function getAllTasks()
    {
        return Task::with(['project', 'assignedTo'])->latest()->paginate(15);
    }

    public function findTaskById(int $id): Task
    {
        return Task::findOrFail($id);
    }

    public function createTask(array $data): Task
    {
        return Task::create($data);
    }

    public function updateTask(int $id, array $data): Task
    {
        $task = Task::findOrFail($id);
        $task->update($data);
        return $task->fresh();
    }

    public function getProjectDropdown(): array
    {
        return Project::pluck('name', 'id')->toArray();
    }

    public function getUserDropdown(): array
    {
        return User::pluck('name', 'id')->toArray();
    }
}
