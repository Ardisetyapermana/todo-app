<?php

namespace App\Livewire;

use App\Models\Todo;
use Livewire\Component;

class TodoList extends Component
{
    public $title = '';
    public $description = '';
    public $priority = 'medium';
    public $due_date = '';
    public $filter = 'all';
    public $editingId = null;
    public $editTitle = '';
    public $editDescription = '';
    public $editPriority = 'medium';
    public $editDueDate = '';

    public function addTodo()
    {
        $this->validate(['title' => 'required|min:1|max:255']);
        Todo::create([
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'due_date' => $this->due_date ?: null,
        ]);
        $this->reset(['title', 'description', 'priority', 'due_date']);
    }

    public function toggleComplete($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update(['is_completed' => !$todo->is_completed]);
    }

    public function startEdit($id)
    {
        $todo = Todo::findOrFail($id);
        $this->editingId = $id;
        $this->editTitle = $todo->title;
        $this->editDescription = $todo->description ?? '';
        $this->editPriority = $todo->priority;
        $this->editDueDate = $todo->due_date?->format('Y-m-d') ?? '';
    }

    public function saveEdit()
    {
        $this->validate(['editTitle' => 'required|min:1|max:255']);
        Todo::findOrFail($this->editingId)->update([
            'title' => $this->editTitle,
            'description' => $this->editDescription,
            'priority' => $this->editPriority,
            'due_date' => $this->editDueDate ?: null,
        ]);
        $this->reset(['editingId', 'editTitle', 'editDescription', 'editPriority', 'editDueDate']);
    }

    public function cancelEdit()
    {
        $this->reset(['editingId', 'editTitle', 'editDescription', 'editPriority', 'editDueDate']);
    }

    public function deleteTodo($id)
    {
        Todo::findOrFail($id)->delete();
    }

    public function render()
    {
        $todos = Todo::query()
            ->when($this->filter === 'active', fn($q) => $q->where('is_completed', false))
            ->when($this->filter === 'completed', fn($q) => $q->where('is_completed', true))
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.todo-list', ['todos' => $todos]);
    }
}