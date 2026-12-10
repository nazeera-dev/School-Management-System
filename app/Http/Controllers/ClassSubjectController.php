<?php

namespace App\Http\Controllers;
use App\Models\ClassSubjectModel;
use App\Models\SubjectModel;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;

class ClassSubjectController extends Controller
{
         public function list(Request $request)
    {
        $data['getRecord'] = ClassSubjectModel::getRecord();
        $data['header_title']= "Subject Assign List";
        return view ('admin.assign_subject.list',$data);
    }

    public function add(Request $request)
    {
        // $data['getRecord'] = ClassSubjectModel::getRecord();
          $data['getClass'] = ClassModel::getClass();
        $data['getSubject'] = SubjectModel::getSubject();
        $data['header_title']= " Assign Subject Add";
        return view ('admin.assign_subject.add',$data);
    }

    public function insert(Request $request)
    {
         if (!empty($request->subject_id)) {
            foreach ($request->subject_id as $subject_id)
             {
                $getAlreadyFirst = ClassSubjectModel::getAlreadyFirst($request->class_id, $subject_id);

                if (!empty ($getAlreadyFirst))
                {
                    $getAlreadyFirst->status = $request->status;
                    $getAlreadyFirst->save();
                }
                else
                {
                    $save = new ClassSubjectModel;
                    $save->class_id = $request->class_id;
                    $save->subject_id = $subject_id;
                    $save->status = $request->status;
                    $save->created_by = Auth::user()->id;
                    $save->save();

                }
            }
            return redirect('admin/assign_subject/list')->with('success', 'Subject Successfully Assigned to Class');
        } 
        else 
        {
            return redirect()->back()->with('error', 'Due to some error, please try again');
        }
    }

    public function edit($id)
        {
            $getRecord = ClassSubjectModel::getSingle($id);
            if(!empty($getRecord))
            {
                $data['getRecord'] = $getRecord;
                $data['getAssignSubjectID'] = ClassSubjectModel::getAssignSubjectID($getRecord->class_id);
                $data['getClass'] = ClassModel::getClass();
                $data['getSubject'] = SubjectModel::getSubject();
                $data['header_title'] = "Edit Assign Subject";
                 return view('admin.assign_subject.edit', $data);
            }
            else
            {
                abort(404);
            }
           
        }
    
    public function update (Request $request)
    {
        ClassSubjectModel::deleteSubject($request->class_id);

        if (!empty($request->subject_id))
             {
            foreach ($request->subject_id as $subject_id)
             {
                $getAlreadyFirst = ClassSubjectModel::getAlreadyFirst($request->class_id, $subject_id);

                if (!empty ($getAlreadyFirst))
                {
                    $getAlreadyFirst->status = $request->status;
                    $getAlreadyFirst->save();
                }
                else
                {
                    $save = new ClassSubjectModel;
                    $save->class_id = $request->class_id;
                    $save->subject_id = $subject_id;
                    $save->status = $request->status;
                    $save->created_by = Auth::user()->id;
                    $save->save();

                }
            }
            return redirect('admin/assign_subject/list')->with('success', 'Subject Successfully Assigned to Class');
        } 
        else 
        {
            return redirect()->back()->with('error', 'Due to some error, please try again');
        }
    }


    public function delete($id)
        {
             $save = ClassSubjectModel::getSingle($id);
            $save-> is_delete = 1;
            // Save the changes to the database
            $save->save();

            // Redirect to the class list page with a success message
            return redirect()->back()->with('success', 'Record Successfully Deleted');

        }

    public function edit_single($id) 
    {
        $getRecord = ClassSubjectModel::getSingle($id);
        if (!empty($getRecord)) {
            $data['getRecord'] = $getRecord;
            $data['getClass'] = ClassModel::getClass();
            $data['getSubject'] = SubjectModel::getSubject();
            $data['header_title'] = "Edit Assign Subject";
            return view('admin.assign_subject.edit_single', $data);
        } else {
            abort(404);
        }
    }

    public function  update_single($id, Request $request)
    {
        // Check if the class and subject are already assigned
        $getAlreadyFirst = ClassSubjectModel::getAlreadyFirst($request->class_id, $request->subject_id);

        if (!empty($getAlreadyFirst)) {
            // Update the status if it's already assigned
            $getAlreadyFirst->status = $request->status;
            $getAlreadyFirst->save();

            // Redirect with a success message
            return redirect('admin/assign_subject/list')->with('success', 'Status Successfully Updated');
        } else {
            // If not already assigned, save the new assignment
            $save = ClassSubjectModel::getSingle($id);
            if (!$save) {
    return redirect()->back()->with('error', 'Record not found.');
}
            $save->class_id = $request->class_id;
            $save->subject_id = $request->subject_id;
            $save->status = $request->status;
            $save->save();

            // Redirect with a success message
            return redirect('admin/assign_subject/list')->with('success', 'Subject Successfully Assigned to Class');
        }
    }


    



}
