<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PrincipalController extends Controller
{
    public function list()
    {
        $data['getRecord'] = User::getPrincipal();
        $data['header_title'] = "Principal List";
        return view('admin.principal.list', $data);
    }

    public function add()
    {
        $data['header_title'] = "Add New Principal";
        return view('admin.principal.add', $data);
    }

    public function insert(Request $request)
    {
        request()->validate([
            'email' => 'required|email|unique:users',
            'mobile_number' => 'max:15|min:8',
            'marital_status' => 'max:50',
        ]);

        $principal = new User();
        $principal->name = trim($request->name);
        $principal->last_name = trim($request->last_name);
        $principal->gender = trim($request->gender);

        if (!empty($request->date_of_birth)) {
            $principal->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->admission_date)) {
            $principal->admission_date = trim($request->admission_date);
        }

        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/profile/', $filename);
            $principal->profile_pic = $filename;
        }

        $principal->marital_status = trim($request->marital_status);
        $principal->address = trim($request->address);
        $principal->mobile_number = trim($request->mobile_number);
        $principal->permanent_address = trim($request->permanent_address);
        $principal->qualification = trim($request->qualification);
        $principal->work_experience = trim($request->work_experience);
        $principal->note = trim($request->note);
        $principal->status = trim($request->status);
        $principal->email = trim($request->email);
        $principal->password = Hash::make($request->password);
        $principal->user_type = 5;
        $principal->save();

        return redirect('admin/principal/list')->with('success', 'Principal Successfully Created');
    }
    public function edit($id)
    {
        $data['getRecord'] = User::getSingle($id);
        if (empty($data['getRecord'])) {
            abort(404);
        } else {
            $data['header_title'] = "Edit Principal";
            return view('admin.principal.edit', $data);
        }
    }

    public function update($id, Request $request)
    {
        request()->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'mobile_number' => 'max:15|min:8',
            'marital_status' => 'max:50',
        ]);

        $principal = User::getSingle($id);
        $principal->name = trim($request->name);
        $principal->last_name = trim($request->last_name);
        $principal->gender = trim($request->gender);

        if (!empty($request->date_of_birth)) {
            $principal->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->admission_date)) {
            $principal->admission_date = trim($request->admission_date);
        }

        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/profile/', $filename);
            $principal->profile_pic = $filename;
        }

        $principal->marital_status = trim($request->marital_status);
        $principal->address = trim($request->address);
        $principal->mobile_number = trim($request->mobile_number);
        $principal->permanent_address = trim($request->permanent_address);
        $principal->qualification = trim($request->qualification);
        $principal->work_experience = trim($request->work_experience);
        $principal->note = trim($request->note);
        $principal->status = trim($request->status);
        $principal->email = trim($request->email);

        if (!empty($request->password)) {
            $principal->password = Hash::make($request->password);
        }

        $principal->save();

        return redirect('admin/principal/list')->with('success', 'Principal Successfully Updated');
    }

      public function delete($id)
    {
        $getRecord = User::getSingle($id);
        if (!empty($getRecord)) {
            $getRecord->is_delete = 1;
            $getRecord->save();

            return redirect()->back()->with('success', "Teacher Successfully Deleted");
        } else {
            abort(404);
        }
    }
}
