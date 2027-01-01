<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecursoController;


Route::view('/', 'landing.index')-> name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

use App\Models\Note;
Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

use App\Models\Employee;
use App\Models\User;

Route::get('/crear-empleado', function() {
    $employee = new Employee();
    $employee->emp_id = 1;
    $employee->emp_firstname = 'Rubén';
    $employee->emp_lastname = 'Amigó Lara';
    $employee->emp_birth_date = "1994-03-02";
    $employee->emp_hire_date = "2026-09-15";
    $employee->salary = 2500;
    $employee->save();
    return 'Nota creada';
    });

Route::get('/', [UserController::class, 'index'])->name('user.index');

Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [
        RecursoController::class, 'createForUser'
        ])->name('recursos.createForUser');

Route::get('/usersWithResources', [
                UserController::class, 'usersWithResources'
                ])->name('users.withResources');


Route::get('/employee', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.lastNameStartsWith');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.bornIn');


