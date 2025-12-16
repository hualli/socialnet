<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\StudentService;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StudentController extends Controller
{
    public function __construct(
        protected StudentService $studentService
    ) {}

    /**
     * @OA\Get(
     * path="/api/students",
     * summary="Obtener lista de estudiantes",
     * tags={"Estudiantes"},
     * security={{"bearerAuth":{}}},
     * @OA\Response(
     * response=200,
     * description="Listado exitoso",
     * @OA\JsonContent(
     * type="object",
     * @OA\Property(property="data", type="array", @OA\Items(
     * @OA\Property(property="id", type="integer", example=1),
     * @OA\Property(property="full_name", type="string", example="Juan Perez"),
     * @OA\Property(property="email", type="string", example="juan@test.com"),
     * @OA\Property(property="university", type="string", example="Instituto de Enseñanza Superior del Ejército")
     * ))
     * )
     * ),
     * @OA\Response(response=401, description="No autenticado")
     * )
     */
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Student::class);

        $students = $this->studentService->list(10);

        return StudentResource::collection($students);
    }

    /**
     * @OA\Post(
     * path="/api/students",
     * summary="Crear un nuevo estudiante",
     * tags={"Estudiantes"},
     * security={{"bearerAuth":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"first_name","last_name","dni","email","university"},
     * @OA\Property(property="first_name", type="string", example="Maria"),
     * @OA\Property(property="last_name", type="string", example="Gomez"),
     * @OA\Property(property="dni", type="string", example="12345678"),
     * @OA\Property(property="email", type="string", format="email", example="maria@test.com"),
     * @OA\Property(property="university", type="string", example="Instituto de Enseñanza Superior del Ejército"),
     * @OA\Property(property="is_active", type="boolean", example=true)
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Estudiante creado exitosamente",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Student created successfully"),
     * @OA\Property(property="data", type="object")
     * )
     * ),
     * @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function store(StoreStudentRequest $request): JsonResponse
    {
        $this->authorize('create', Student::class);

        try {
            $student = $this->studentService->create($request->validated());

            return response()->json([
                'message' => 'Student created successfully',
                'data' => new StudentResource($student)
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Get(
     * path="/api/students/{id}",
     * summary="Obtener detalles de un estudiante",
     * tags={"Estudiantes"},
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * description="ID del estudiante",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Datos del estudiante",
     * @OA\JsonContent(
     * @OA\Property(property="id", type="integer", example=1),
     * @OA\Property(property="full_name", type="string", example="Maria Gomez"),
     * @OA\Property(property="dni", type="string", example="12345678")
     * )
     * ),
     * @OA\Response(response=404, description="Estudiante no encontrado")
     * )
     */
    public function show(Student $student): StudentResource
    {
        $this->authorize('view', $student);

        return new StudentResource($student);
    }

    /**
     * @OA\Put(
     * path="/api/students/{id}",
     * summary="Actualizar información de un estudiante",
     * tags={"Estudiantes"},
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * description="ID del estudiante",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="first_name", type="string", example="Maria Elena"),
     * @OA\Property(property="last_name", type="string", example="Gomez"),
     * @OA\Property(property="email", type="string", example="maria@test.com")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Estudiante actualizado",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Student updated successfully"),
     * @OA\Property(property="data", type="object")
     * )
     * ),
     * @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function update(UpdateStudentRequest $request, Student $student): JsonResponse
    {
        $this->authorize('update', $student);

        try {
            $this->studentService->update($student, $request->validated());

            return response()->json([
                'message' => 'Student updated successfully',
                'data' => new StudentResource($student->refresh())
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Delete(
     * path="/api/students/{id}",
     * summary="Eliminar un estudiante",
     * tags={"Estudiantes"},
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * description="ID del estudiante",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Estudiante eliminado",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Student deleted successfully")
     * )
     * ),
     * @OA\Response(response=404, description="Estudiante no encontrado")
     * )
     */
    public function destroy(Student $student): JsonResponse
    {
        $this->authorize('delete', $student);

        $this->studentService->delete($student);

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}
