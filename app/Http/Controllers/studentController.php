<?php
// studentController.php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class studentController extends Controller
{
    //
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|integer'
        ]);
        Student::create($request->only('name', 'email', 'age'));
        return redirect()->route('students.index');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|integer'
        ]);
        $student = Student::find($id);
        $student->update($request->only('name','email','age'));
        return redirect()->route('students.index');
    }

    public function destroy($id)
    {
        Student::destroy($id);
        return redirect()->route('students.index');
    }
}
