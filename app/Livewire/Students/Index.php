<?php

namespace App\Livewire\Students;

use App\Models\Student;
use App\Services\StudentService;
use App\Services\UniversityService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public bool $showModal = false;
    public bool $isEditing = false;
    public ?Student $editingStudent = null;

    #[Rule('required|string|min:2')]
    public string $first_name = '';

    #[Rule('required|string|min:2')]
    public string $last_name = '';

    #[Rule('required|string|min:7|max:8')]
    public string $dni = '';

    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|string')]
    public string $university = '';

    #[Rule('boolean')]
    public bool $is_active = true;
    
    public function render(StudentService $studentService, UniversityService $universityService)
    {
        $universities = $this->showModal 
            ? $universityService->getNames() 
            : [];

        return view('livewire.students.index', [
            'students' => $studentService->list(10),
            'universities' => $universities,
        ]);
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->isEditing = false;
    }

    public function edit(Student $student)
    {
        $this->editingStudent = $student;
        
        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->dni = $student->dni;
        $this->email = $student->email;
        $this->university = $student->university ?? '';
        $this->is_active = $student->is_active;

        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save(StudentService $studentService)
    {
        $validated = $this->validate();

        if ($this->isEditing) {
            $studentService->update($this->editingStudent, $validated);
        } else {
            $studentService->create($validated);
        }

        $this->showModal = false;
        $this->resetForm();
        
        $this->dispatch('student-saved'); 
    }

    public function delete(Student $student, StudentService $studentService)
    {
        $studentService->delete($student);
    }

    private function resetForm()
    {
        $this->reset(['first_name', 'last_name', 'dni', 'email', 'university', 'is_active', 'editingStudent']);
        $this->resetValidation();
    }
}