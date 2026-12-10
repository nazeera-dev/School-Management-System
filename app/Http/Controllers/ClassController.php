<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;


class ClassController extends Controller
{
    public function list()
    {
        $data['getRecord'] = ClassModel::getRecord();
        $data['header_title'] = "Class List";
        return view('admin.class.list', $data);
    }

    public function add()
    {
        $data['header_title'] = "Add New Class";
        return view('admin.class.add', $data);
    }

    public function insert(Request $request)
    {

        $user = new ClassModel;
        $user->name = trim($request->name);
        $user->status = trim($request->status);
        $user->created_by = Auth::user()->id;
        $user->save();

        return redirect('admin/class/list')->with('success', "Class successfully created");
    }
    public function edit($id)
    {
        $data['getRecord'] = ClassModel::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = "Edit Class";
            return view('admin.class.edit', $data);
        } else {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        $save = ClassModel::getSingle($id);

        // Assign the request data to the model
        $save->name = $request->name;
        $save->status = $request->status;

        // Save the changes to the database
        $save->save();

        // Redirect to the class list page with a success message
        return redirect('admin/class/list')->with('success', 'Class Successfully Updated');
    }

    public function delete($id)
    {
        $save = ClassModel::getSingle($id);
        $save->is_delete = 1;
        // Save the changes to the database
        $save->save();

        // Redirect to the class list page with a success message
        return redirect()->back()->with('success', 'Class Successfully Deleted');
    }
}
