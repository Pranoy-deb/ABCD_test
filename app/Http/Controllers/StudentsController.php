<?php

namespace App\Http\Controllers;

use App\Models\studests;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;

class StudentsController extends Controller
{
    public function Homepage(){
        return view('home');
    }

    // Store Student
    public function StoreStudent(Request $request){
        // dd($request->all());
        $request->validate([
            'first_name'=>'required|max:255',
            'last_name'=>'required|max:255',
            'age'=>'required|max:3',
            'department'=> 'required',
            'contact'=>'required|max:20',
            'address'=>'required|max:700',
        ]);
        studests::create($request->all());
        return to_route('allstudents')->with(['msg'=>
        [
            'icon'=> 'success',
            'msg'=> 'Student Added Successfully'
        ]]);
    }

    // View All Students
    public function Allstudents(){
        $students = studests::paginate(15);
        // dd($students);
        return view('Allstudents', compact('students'));
    }

    // Edit Student
    public function EditStudent(studests $student){
        return view('Editstudent', compact('student'));
    }

    // Update Student
    public function UpdateStudent(studests $student, Request $request){
        $request->validate([
            'first_name'=>'required|max:255',
            'last_name'=>'required|max:255',
            'age'=>'required|max:3',
            'department'=> 'required',
            'contact'=>'required|max:20',
            'address'=>'required|max:700',
        ]);
        $student->update($request->all());
        return to_route('allstudents')->with(['msg'=>
        [
            'icon'=> 'success',
            'msg'=> 'Student Updated Successfully'
        ]]);
    }

    // Delete Student
    public function DeleteStudent(studests $student){
        $student->delete();
        return to_route('allstudents')->with(['msg'=>
        [
            'icon'=> 'success',
            'msg'=> 'Student Deleted Successfully'
        ]]);
    }

    public function ViewStudent(studests $student , Request $request)
    {
        $query = studests::query();

        // যদি search box-এ কিছু দেওয়া হয়
        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        // pagination সহ result
        $students = $query->paginate();

        return view('Allstudents', compact('students'));
    }

}