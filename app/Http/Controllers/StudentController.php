<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('id', 'desc')->paginate(5);
        return view('students.index-page', compact('students'));
    }
    public function create(){
        return view('students.create-page');
    }
    public function store(Request $request){
        try{
            $validate = $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|unique:students,email',
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:255',
                'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            if($request->hasFile('profile')){
                $file = $request->file('profile'); //get the file from the request
                $filename = time().'_'.$file->getClientOriginalName(); //create a unique filename
                $file->move(public_path('uploads'),$filename); //move the file to the public/uploads directory
                $validate['profile'] = 'uploads/'.$filename; //store the file path in the database
            }
            Student::create($validate);
            return redirect()->route('students.index')->with('success', 'Student created successfully.');
            }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to create student: ' . $e->getMessage());
        }
    }
    public function edit($id){
        $student = Student::findOrFail($id);
        return view('students.edit-page', compact('student'));
    }
    public function update(Request $request, $id){
        $student = Student::findOrFail($id);
        try{
            $validate = $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|unique:students,email,' . $student->id,
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:255',
                'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
            ];
            if($request->hasFile('profile')){
                $file = $request->file('profile'); //get the file from the request
                $filename = time().'_'.$file->getClientOriginalName(); //create a unique filename
                $file->move(public_path('uploads'),$filename); //move the file to the public/uploads directory
                $data['profile'] = 'uploads/'.$filename; //store the file path in the database
            }
            $student->update($data);
            return redirect()->route('students.index')->with('success', 'Student updated successfully.');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to update student: ' . $e->getMessage());
        }
    }
}
