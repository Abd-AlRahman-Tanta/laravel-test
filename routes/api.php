<?php

use App\Http\Controllers\MyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;














Route::post("/user/register", [UserController::class, "register"]);
Route::post("/user/login", [UserController::class, "login"]);
Route::delete("/user/logout", [UserController::class, "logout"])->middleware("auth:sanctum");
Route::get("/user", [UserController::class, "getUser"])->middleware("auth:sanctum");







Route::middleware("auth:sanctum")->group(
    function () {
        Route::apiResource("profile", ProfileController::class)->middleware("auth:sanctum");
        Route::get("profile/phone", [ProfileController::class, "getUserPhone"])->middleware("auth:sanctum");
    }
);



Route::middleware("auth:sanctum")->group(function () {
    Route::prefix("tasks")->group(function () {
        Route::get("/user", [TasksController::class, "index"]);
        Route::get("/id/{id}", [TasksController::class, "show"]);
        Route::post("", [TasksController::class, "store"]);
        Route::put("/update/id/{id}", [TasksController::class, "update"]);
        Route::delete("/delete/id/{id}", [TasksController::class, "delete"]);
        Route::get("/getUser/{id}", [TasksController::class, "getUser"])->middleware("CheckUser");
        Route::get("/getUsersWithTasks", [TasksController::class, "getUsersWithTasks"])->middleware("CheckUser");
    });
});



Route::prefix("teacher")->group(function () {
    Route::post("/addTeacher", [TeacherController::class, "store"]);
    Route::get("", [TeacherController::class, "index"]);
    Route::get("", [TeacherController::class, "show"]);
    Route::put("/editTeacher/{id}", [TeacherController::class, "update"]);
    Route::delete("/deleteTeacher/{id}", [TeacherController::class, "destroy"]);

    Route::post("/addSubjects/{id}", [TeacherController::class, "addSubjectsToTeacher"]);
    Route::get("/getTeachersSubjects/{id}", [TeacherController::class, "getTeachersSubjects"]);
    Route::put("/updateTeachersSubjects/{id}", [TeacherController::class, "updateTeachersSubjects"]);
    Route::delete("/deleteTeachersSubjects/{id}", [TeacherController::class, "deleteTeachersSubjects"]);
});

Route::prefix("subject")->group(function () {
    Route::post("/addSubject", [SubjectController::class, "store"]);
    Route::get("", [SubjectController::class, "index"]);
    Route::get("/{id}", [SubjectController::class, "show"]);
    Route::put("/editSubject/{id}", [SubjectController::class, "update"]);
    Route::delete("/deleteSubject/{id}", [SubjectController::class, "destroy"]);

    Route::post("/addTeachers/{id}", [SubjectController::class, "addSubjectsToTeacher"]);
    Route::get("/getSubjectsTeachers/{id}", [SubjectController::class, "getSubjectsTeachers"]);
    Route::put("/getSubjectsTeachers/{id}", [SubjectController::class, "updateSubjectsTeachers"]);
    Route::delete("/getSubjectsTeachers/{id}", [SubjectController::class, "deleteSubjectsTeachers"]);
});


//اضافة مواد للمدرس
//اضافة مدرسين للمادة
//عرض جميع المواد التي يدرسها المدرس
//عرض جميع المدرسين اللذين يدرسون هذه المادة
//تعديل المواد التي يدرسها المدرس
//تعديل المدرسون الذين يدرسون هذه المادة
//حذف مادة من المواد التي يدرسها المدرس
//حذف مدرس من المدرسون اللذين يدرسون المادة
