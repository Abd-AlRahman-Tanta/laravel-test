<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        return response()->json(Teacher::all());
    }
    public function show($id)
    {
        $teacher = Teacher::find($id);
        if (!$teacher)
            return response()->json("teacher is not exist!", 404);
        return response()->json($teacher);
    }
    public function store(Request $req)
    {
        $validated = $req->validate([
            "name" => "required|string",
            "email" => "required|unique:teachers,email"
        ]);
        Teacher::create($validated);
        return response()->json(Teacher::all(), 200);
    }
    public function update(Request $req, $id)
    {
        $teacher = Teacher::find($id);
        $validated = $req->validate([
            "name" => "sometimes|string",
            "email" => "sometimes|unique:teachers,email"
        ]);
        if (!$teacher)
            return response()->json("teacher is not exist!", 404);
        $teacher->update($validated);
        return response()->json(Teacher::all(), 200);
    }
    public function destroy($id)
    {
        $teacher = Teacher::find($id);
        if (!$teacher)
            return response()->json("teacher is not exist!", 404);
        $teacher->delete();
        return response()->json(Teacher::all(), 200);
    }
    public function addSubjectsToTeacher(Request $req, $id)
    {

        $teacher = Teacher::find($id);
        if (!$teacher)
            return response()->json("teacher is not exist!", 404);
        $validated = $req->validate([
            "subjectsId" => "required|array"
        ]);
        $subjects = $teacher->subjects;
        foreach ($subjects as $subject) {
            foreach ($validated["subjectsId"] as $subjectId) {
                if ($subject["id"] == $subjectId)
                    return response()->json("Subject:"  . $subject["title"] . " with id:" . $subject["id"] . " is already taken by this teacher!!", 400);
            }
        }
        $teacher->subjects()->attach($validated["subjectsId"]);
        return response()->json(Teacher::find($id)->subjects);
    }

    public function getTeachersSubjects($id)
    {
        $teacher = Teacher::find($id);
        if (!$teacher)
            return response()->json("teacher is not exist!", 404);
        return response()->json($teacher->subjects);
    }
    public function updateTeachersSubjects(Request $req, $id)
    {
        $teacher = Teacher::find($id);
        if (!$teacher) {
            return response()->json("teacher does not exist!", 404);
        }
        $validated = $req->validate([
            "subjectsId" => "required|array"
        ]);
        $teacher->subjects()->sync($validated["subjectsId"]);
        return response()->json($teacher->subjects);
    }
    public function deleteTeachersSubjects(Request $req, $id)
    {
        $teacher = Teacher::find($id);
        if (!$teacher)
            return response()->json("teacher doesnot exist!", 404);
        $validated = $req->validate([
            "subjectsId" => "required|array"
        ]);
        $teacher->subjects()->detach($validated["subjectsId"]);
    }
}
