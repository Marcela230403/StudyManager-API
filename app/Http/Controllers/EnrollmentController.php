<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{

    public function store(Request $request)
    {

        $request->validate([
            'user_id'=>'required',
            'course_id'=>'required'
        ]);

        $user = User::find($request->user_id);
        $course = Course::find($request->course_id);

        if(!$user || !$course){
            return response()->json([
                "success"=>false,
                "message"=>"User or Course not found"
            ],404);
        }

        $exists = Enrollment::where('user_id',$request->user_id)
        ->where('course_id',$request->course_id)
        ->exists();

        if($exists){
            return response()->json([
                "success"=>false,
                "message"=>"Enrollment already exists"
            ],400);
        }

        $enrollment = Enrollment::create($request->all());

        return response()->json($enrollment,201);

    }

}