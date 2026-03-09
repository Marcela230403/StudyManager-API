<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index()
    {
        return response()->json(User::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users'
        ]);

        $user = User::create($request->all());

        return response()->json($user,201);
    }

    public function show($id)
    {
        $user = User::find($id);

        if(!$user){
            return response()->json([
                "success"=>false,
                "message"=>"User not found",
                "data"=>null
            ],404);
        }

        return response()->json($user);
    }

    public function update(Request $request,$id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all());

        return response()->json($user);
    }

    public function destroy($id)
    {
        User::destroy($id);

        return response()->json([
            "success"=>true,
            "message"=>"User deleted"
        ]);
    }

    public function courses($id)
    {
        $user = User::with('courses')->find($id);

        return response()->json($user);
    }

}