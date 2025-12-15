<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentService
{
    public function __construct(
        private UniversityService $universityService
    ) {
    }

    /**
     * Returns paginated students ordered by most recent.
     */
    public function list(int $perPage): LengthAwarePaginator
    {
        return Student::latest()->paginate($perPage);
    }

    /**
     * Creates a new student validating the university if it comes in the data.
     *
     * @throws ValidationException
     */
    public function create(array $data): Student
    {
        if (isset($data['university']) && $data['university'] !== null) {
            if (!$this->universityService->isValid($data['university'])) {
                throw ValidationException::withMessages([
                    'university' => ['The selected university is not valid.'],
                ]);
            }
        }

        return Student::create($data);
    }

    /**
     * Updates a student validating the university if it comes in the data.
     *
     * @throws ValidationException
     */
    public function update(Student $student, array $data): bool
    {
        if (isset($data['university']) && $data['university'] !== null) {
            if (!$this->universityService->isValid($data['university'])) {
                throw ValidationException::withMessages([
                    'university' => ['The selected university is not valid.'],
                ]);
            }
        }

        return $student->update($data);
    }

    /**
     * Performs a soft delete of the student.
     */
    public function delete(Student $student): bool
    {
        return $student->delete();
    }
}
