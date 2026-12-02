<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeachersController extends Controller
{
    //
    public function index()
    {
        return view('dashboard.pages.teachers.index',[
            'teachers' => Teacher::with('department.faculty')->get(),
        ]);
    }
    public function create()
    {
        return view('dashboard.pages.teachers.create',[
            'teacher' => new Teacher(),
            'departments' =>Department::pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email',
            'employee_number' => 'required|unique:teachers,employee_number',
            'department_id' => 'required|exists:departments,id',
            'password' => 'required|confirmed|min:8'
        ]);
        $data = $request->only([
            'name' , 'email' ,
            'employee_number',
            'department_id',
        ]);
        $data['password'] = Hash::make($request->input('password'));
        Teacher::create($data);
        return redirect()->route('dashboard.teachers.index')->with('success', 'تم الحفظ بنجاح');

    }
    public function edit($id){
        $teacher = Teacher::findOrFail($id);
        return view('dashboard.pages.teachers.edit',[
            'teacher' => $teacher,
            'departments' => Department::pluck('name','id'),
        ]);
    }
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email,'.$teacher->id,
            'employee_number' => 'required|unique:teachers,employee_number,'.$teacher->id,
            'department_id' => 'required|exists:departments,id',
            'password' => 'nullable|confirmed|min:8'
        ]);
        $data = $request->only([
            'name', 'email', 'employee_number', 'department_id',
        ]);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }
        $teacher->update($data);
        return redirect()->route('dashboard.teachers.index')->with('success', 'تم التحديث بنجاح');
    }
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return redirect()->route('dashboard.teachers.index')->with('success', 'تم الحذف بنجاح');
    }

}
