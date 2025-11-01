<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function getUser(Request $req)
    {
        return response()->json(["user" => $req->user()]);
    }



    public function register(Request $req)
    {
        $validated = $req->validate([
            "name" => "required|string",
            "email" => "required|string|unique:users,email",
            "password" => "required|string|confirmed|min:8",
            "image" => "required|image|mimes:jpg,png,jpeg,gif|max:2048"
        ]);
        if ($req->hasFile("image")) {
            $path = $req->file("image")->store("users-photos", "public");
            $validated["image"] = $path;
            $user = User::create([
                "name" => $validated["name"],
                "email" => $validated["email"],
                "password" => Hash::make($validated["password"]),
                "image" => $validated["image"]
            ]);
            $token = $user->createToken("token")->plainTextToken;
            return response()->json(["message" => "user created successfully!", "user" => $user, "token" => $token], 200);
        }
    }


    public function login(Request $req)
    {
        $req->validate([
            "email" => "required|string",
            "password" => "required|string"
        ]);
        if (!Auth::attempt($req->only("email", "password")))
            return response()->json(["message" => "invalid email or password!"], 400);
        $user = User::where("email", $req["email"])->first();
        $token = $user->createToken("token")->plainTextToken;
        return response()->json(["message" => "login successfully!", "user" => $user, "token" => $token], 200);
    }
    public function logout(Request $req)
    {
        $req->user()->tokens()->delete();
        return response()->json(["message" => "logout successfully!"], 200);
    }
}
