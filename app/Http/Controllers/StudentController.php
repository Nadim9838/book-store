<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function getStudents() {
        $students = DB::table('students')->get();
        
        // $students = DB::table('students')->find(5);
        
        // return $students;
        // $students = DB::table('students')->where('id', '=', 5)->get();

 
        // foreach($students as $user) {
        //     echo $user->name. " ---- ". $user->email. "<br>";
        // }

        return view('students', ['data' => $students]);
    }

    public function singleUser(string $id = null) {
        $student =  DB::table('students')->find($id);

        return view('single-student', compact('student'));
    }
}
