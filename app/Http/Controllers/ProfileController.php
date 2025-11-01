<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileStoreRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return response()->json($user->profile);
    }

    public function store(ProfileStoreRequest $req)
    {
        $user = Auth::user();
        $request = $req->validated();
        $request["user_id"] = $user["id"];
        $profile = Profile::create($request);
        return response()->json(["message" => "prfile created Successfully!", "profile" => $profile], 201);
    }

    public function update(ProfileUpdateRequest $req)
    {
        $user = Auth::user();
        $request = $req->validated();
        $request["user_id"] = $user["id"];
        $user->profile->update($request);
        return response()->json($user->profile);
    }
    public function destroy()
    {
        $user = Auth::user();
        $user->profile->delete();
        return response()->json("deleted!!", 204);
    }
    public function getUSerPhone()
    {
        $profile = Auth::user()->profile;
        return response()->json($profile["phone"]);
    }
}
