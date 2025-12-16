<?php

use App\Models\Student;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

// ==========================================
// 1. SEGURIDAD
// ==========================================

test('guest cannot list students', function () {
    $this->getJson('/api/students')
        ->assertStatus(401); // Unauthorized
});

test('guest cannot create students', function () {
    $this->postJson('/api/students', [])
        ->assertStatus(401);
});

// ==========================================
// 2. Flujo Correcto
// ==========================================

test('authenticated user can list students', function () {
    Sanctum::actingAs($this->user);
    
    Student::factory()->count(3)->create();

    $this->getJson('/api/students')
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'full_name', 'email', 'university']
            ],
            'links',
            'meta'
        ]);
});

test('authenticated user can create a student', function () {
    Sanctum::actingAs($this->user);

    $studentData = [
        'first_name' => 'Lionel',
        'last_name' => 'Messi',
        'dni' => '10101010',
        'email' => 'lio@miami.com',
        'university' => 'Instituto Universitario CEMA',
        'is_active' => true
    ];

    $this->postJson('/api/students', $studentData)
        ->assertStatus(201)
        ->assertJsonPath('data.full_name', 'Lionel Messi');

    $this->assertDatabaseHas('students', [
        'email' => 'lio@miami.com'
    ]);
});

test('authenticated user can show a specific student', function () {
    Sanctum::actingAs($this->user);
    $student = Student::factory()->create();

    $this->getJson("/api/students/{$student->id}")
        ->assertStatus(200)
        ->assertJsonPath('data.id', $student->id);
});

test('authenticated user can update a student', function () {
    Sanctum::actingAs($this->user);
    $student = Student::factory()->create();

    $updateData = [
        'first_name' => 'Updated Name',
        'last_name' => 'Updated Last',
        'dni' => $student->dni,
        'email' => $student->email,
        'university' => 'Instituto Universitario CEMA',
        'is_active' => false
    ];

    $this->putJson("/api/students/{$student->id}", $updateData)
        ->assertStatus(200)
        ->assertJsonPath('data.first_name', 'Updated Name');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'first_name' => 'Updated Name',
        'is_active' => false
    ]);
});

test('authenticated user can delete a student', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    
    $student = Student::factory()->create();

    $this->deleteJson("/api/students/{$student->id}")
        ->assertStatus(200);

    $this->assertSoftDeleted('students', [
        'id' => $student->id
    ]);
});

// ==========================================
// 3. Validaciones y Errores
// ==========================================

test('validates required fields when creating', function () {
    Sanctum::actingAs($this->user);

    $this->postJson('/api/students', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['first_name', 'email', 'dni', 'university']);
});

test('validates unique email and dni when creating', function () {
    Sanctum::actingAs($this->user);
    
    $existingStudent = Student::factory()->create([
        'email' => 'duplicate@test.com',
        'dni' => '12345678'
    ]);

    $this->postJson('/api/students', [
        'first_name' => 'Impostor',
        'last_name' => 'User',
        'email' => 'duplicate@test.com',
        'dni' => '12345678',
        'university' => 'Test'
    ])
    ->assertStatus(422)
    ->assertJsonValidationErrors(['email', 'dni']);
});

test('validates unique constraint correctly on update (ignore self vs other)', function () {
    Sanctum::actingAs($this->user);

    $studentA = Student::factory()->create(['email' => 'a@test.com']);
    $studentB = Student::factory()->create(['email' => 'b@test.com']);

    $this->putJson("/api/students/{$studentA->id}", [
        'first_name' => 'New Name',
        'last_name' => 'New Last',
        'dni' => $studentA->dni,
        'email' => $studentA->email,
        'university' => 'Instituto de Enseñanza Superior del Ejército'
    ])->assertStatus(200);

    $this->putJson("/api/students/{$studentA->id}", [
        'first_name' => 'Thief',
        'last_name' => 'User',
        'dni' => $studentA->dni,
        'email' => $studentB->email,
        'university' => 'Instituto de Enseñanza Superior del Ejército'
    ])
    ->assertStatus(422)
    ->assertJsonValidationErrors(['email']);
});

test('returns 404 if student does not exist', function () {
    Sanctum::actingAs($this->user);

    $this->getJson('/api/students/99999')
        ->assertStatus(404);

    $this->putJson('/api/students/99999', [])
        ->assertStatus(404);
});