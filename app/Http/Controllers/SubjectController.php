<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return response()->json(Subject::all());
    }
    public function show($id)
    {
        $Subject = Subject::find($id);
        if (!$Subject)
            return response()->json("Subject is not exist!", 404);
        return response()->json($Subject);
    }
    public function store(Request $req)
    {
        $validated = $req->validate([
            "title" => "required|string",
            "code" => "required|unique:subjects,code"
        ]);
        Subject::create($validated);
        return response()->json(Subject::all(), 200);
    }
    public function update(Request $req, $id)
    {
        $Subject = Subject::find($id);
        $validated = $req->validate([
            "title" => "sometimes|string",
            "code" => "sometimes|unique:subjects,code"
        ]);
        if (!$Subject)
            return response()->json("Subject is not exist!", 404);
        $Subject->update($validated);
        return response()->json(Subject::all(), 200);
    }
    public function destroy($id)
    {
        $Subject = Subject::find($id);
        if (!$Subject)
            return response()->json("Subject is not exist!", 404);
        $Subject->delete();
        return response()->json(Subject::all(), 200);
    }
    public function getSubjectsTeachers($id)
    {
        $subject = Subject::find($id);
        if (!$subject)
            return response()->json("subject does not exist!", 404);
        return response()->json($subject->teachers);
    }
    public function addTeachersToSubject(Request $req, $id)
    {
        $subject = Subject::find($id);
        if (!$subject)
            return response()->json("subject does not exist!", 404);
        $validated = $req->validate([
            "teachersId" => "required|array"
        ]);
        $teachers = $subject->teachers;
        foreach ($validated["teachersId"] as $teacherId) {
            foreach ($teachers as $teacher) {
                if ($teacherId == $teacher["id"])
                    return response()->json("teacher" . $teacher["name"] . " with id :" . $teacher["id"] . "is already has this subject! ", 400);
            }
        }
        $subject->teachers()->attach($validated["teachersId"]);
        return response()->json($subject->teachers);
    }
    public function updateSubjectsTeachers(Request $req, $id)
    {
        $subject = Subject::find($id);
        if (!$subject)
            return response()->json("subject does not exist!", 404);
        $validated = $req->validate([
            "teachersId" => "required|array"
        ]);
        $subject->teachers()->sync($validated["teachersId"]);
        return response()->json($subject->teachers);
    }
    public function deleteSubjectsTeachers(Request $req, $id)
    {
        $subject = Subject::find($id);
        if (!$subject)
            return response()->json("subject does not exist!", 404);
        $validated = $req->validate([
            "teachersId" => "required|array"
        ]);
        $subject->teachers()->detach($validated["teachersId"]);
    }
}
