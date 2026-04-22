<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task as TaskModel;

class Task extends Component
{
    public $title = '';
    public $search = '';

    public function addTask()
    {
        $this->validate([
            'title' => 'required|min:3'
        ], [
            'title.required' => 'Judul wajib diisi!',
            'title.min' => 'Minimal 3 karakter!'
        ]);

        TaskModel::create([
            'title' => $this->title
        ]);

        $this->title = '';
    }

    public function toggle($id)
    {
        $task = TaskModel::find($id);
        $task->is_completed = !$task->is_completed;
        $task->save();
    }

    public function delete($id)
    {
        TaskModel::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.task', [
            'tasks' => TaskModel::where('title', 'like', '%' . $this->search . '%')
                ->latest()
                ->get()
        ]);
    }
}