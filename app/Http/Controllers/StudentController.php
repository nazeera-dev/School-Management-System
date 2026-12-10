<?php


namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function list()
    {
        $data['getRecord'] = User::getStudent(); // Paginate the student records, not the paginator itself.
        // $data['getReligions'] = User::getReligion();
        $data['getReligions'] = User::getReligion();
        $data['getClass'] = ClassModel::getClass(); // Fetches class data for selection options.

        $data['header_title'] = "Student List"; // Title for the page.

        return view('admin.student.list', $data);
    }

    public function add()
    {
        $data['getClass'] = ClassModel::getClass();
        $data['header_title'] = "Add New Student";
        return view('admin.student.add', $data);
    }

    public function insert(Request $request)
    {
        request()->validate([
            'email' => 'required|email|unique:users',
            'weight' => 'max:10',
            'blood_group' => 'max:10',
            'mobile_number' => 'max:15|min:8',
            'admission_number' => 'max:50',
            'roll_number' => 'max:50',
            'religion' => 'max:50',
            'height' => 'max:10',
        ]);

        $student = new User();
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);
        $student->admission_number = trim($request->admission_number);
        $student->roll_number = trim($request->roll_number);
        $student->class_id = $request->class_id;
        $student->gender = trim($request->gender);
        $student->date_of_birth = trim($request->date_of_birth);


        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/profile/', $filename);

            $student->profile_pic = $filename;
        }


        $student->religion = trim($request->religion);
        $student->mobile_number = trim($request->mobile_number);
        $student->admission_date = trim($request->admission_date);

        $student->blood_group = trim($request->blood_group);
        $student->height = trim($request->height);
        $student->weight = trim($request->weight);
        $student->status = trim($request->status);
        $student->email = trim($request->email);
        $student->password = Hash::make($request->password);
        $student->user_type = 3;
        $student->save();

        return redirect('admin/student/list')->with('success', 'Student Successfully Created');
    }

    public function edit($id)
    {
        $data['getRecord'] = User::getSingle($id); // Fetches the user record by ID.

        // Checks if the user record is not empty
        if (!empty($data['getRecord'])) {
            $data['getClass'] = ClassModel::getClass(); // Fetches class data for selection options.
            $data['header_title'] = "Edit Student"; // Sets the page title.

            // Returns the 'edit' view with the fetched data
            return view('admin.student.edit', $data);
        } else {
            // If no record found, throws a 404 error.
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        request()->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'weight' => 'max:10',
            'blood_group' => 'max:10',
            'mobile_number' => 'max:15|min:8',
            'admission_number' => 'max:50',
            'roll_number' => 'max:50',
            'religion' => 'max:50',
            'height' => 'max:10',
        ]);

        $student =  User::getSingle($id);
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);
        $student->admission_number = trim($request->admission_number);
        $student->roll_number = trim($request->roll_number);
        $student->class_id = $request->class_id;
        $student->gender = trim($request->gender);
        $student->date_of_birth = trim($request->date_of_birth);


        if (!empty($request->file('profile_pic'))) {
            // Check if there is an existing profile picture and delete it
            if (!empty($student->profile_pic) && file_exists('upload/profile/' . $student->profile_pic)) {
                unlink('upload/profile/' . $student->profile_pic);
            }

            // Get file extension and generate a unique filename
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;

            // Move the file to the profile directory
            $file->move('upload/profile/', $filename);

            // Save the new profile picture filename in the database
            $student->profile_pic = $filename;
        }


        $student->religion = trim($request->religion);
        $student->mobile_number = trim($request->mobile_number);
        $student->admission_date = trim($request->admission_date);
        $student->blood_group = trim($request->blood_group);
        $student->height = trim($request->height);
        $student->weight = trim($request->weight);
        $student->status = trim($request->status);
        $student->email = trim($request->email);
        if (!empty($request->password)) {
            $student->password = Hash::make($request->password);
        }


        $student->save();

        return redirect('admin/student/list')->with('success', 'Student Successfully Updated');
    }

    public function delete($id)
    {
        $getRecord = User::getSingle($id);
        if (!empty($getRecord)) {
            $getRecord->is_delete = 1;
            $getRecord->save();

            return redirect()->back()->with('success', "Student Successfully Deleted");
        } else {
            abort(404);
        }
    }

    // teacher side work
    public function MyStudent()
    {
        $data['getRecord'] = User::getTeacherStudent(Auth::user()->id);
        $data['header_title'] = "My Student List";
        return view('teacher.my_student', $data);
    }


    //    public function insert(Request $request )
    // {
    //     request()->validate([
    //         'email' => 'required|email|unique:users',
    //         'weight' => 'max:10',
    //         'blood_group' => 'max:10',
    //         'mobile_number' => 'max:15|min:8',
    //         'admission_number' => 'max:50',
    //         'roll_number' => 'max:50',
    //         'religion' => 'max:50',
    //         'height' => 'max:10',
    //     ]);

    //     $user = new User();
    //     $user ->email = trim($request->email);
    //     $user->password = Hash::make($request->password);
    //     $user->user_type = 3;
    //     $user ->save();

    //     $student = new StudentModel();
    //     $student->user_id = $user->id;
    //     $student->name = trim($request->name);
    //     $student->last_name = trim($request->last_name);
    //     $student->admission_number = trim($request->admission_number);
    //     $student->roll_number = trim($request->roll_number);
    //     $student->class_id = $request->class_id;
    //     $student->gender = trim($request->gender);
    //      $student->date_of_birth = trim($request->date_of_birth);


    //     if (!empty($request->file('profile_pic'))) {
    //         $ext = $request->file('profile_pic')->getClientOriginalExtension();
    //         $file = $request->file('profile_pic');
    //         $randomStr = date('Ymdhis'). Str::random(20);
    //         $filename = strtolower($randomStr) . '.' . $ext;
    //         $file->move('upload/profile/', $filename);

    //         $student->profile_pic =$filename;
    //     }


    //     $student->religion = trim($request->religion);
    //     $student->mobile_number = trim($request->mobile_number);
    //     $student->admission_date = trim($request->admission_date);
    //     $student->blood_group = trim($request->blood_group);
    //     $student->height = trim($request->height);
    //     $student->weight = trim($request->weight);
    //     $student->status = trim($request->status);
    //     $student->save();


    //     return redirect('admin/student/list')->with('success', 'Student Successfully Created');
    // }

    //     public function edit($id)
    // {
    //     // Fetch the student record by ID
    //     $data['getRecord'] = StudentModel::getStudentSingle($id);

    //     // Check if the record exists
    //     if ($data['getRecord']) {
    //         $data['getClass'] = ClassModel::getClass();
    //         $data['header_title'] = "Edit Parent";

    //         // Return the 'edit' view with the data
    //         return view('admin.student.edit', $data);
    //     } else {
    //         // If no record found, redirect to the parent list page with an error message
    //         return redirect()->route('admin.student.list')->with('error', 'Parent not found');
    //     }
    // }

    // public function update($id, Request $request )
    // {
    //     $student = StudentModel::getStudentSingle($id);
    //     $user = $student->user; // Get the associated user record


    //     request()->validate([
    //         'email' => 'required|email|unique:users,email,' . $user->id,
    //         'weight' => 'max:10',
    //         'blood_group' => 'max:10',
    //         'mobile_number' => 'max:15|min:8',
    //         'admission_number' => 'max:50',
    //         'roll_number' => 'max:50',
    //         'religion' => 'max:50',
    //         'height' => 'max:10',
    //     ]);

    //     $user ->email = trim($request->email);
    //     $user->password = Hash::make($request->password);
    //     $user ->save();

    //     $student =  StudentModel::getStudentSingle($id);
    //     $student->name = trim($request->name);
    //     $student->last_name = trim($request->last_name);
    //     $student->admission_number = trim($request->admission_number);
    //     $student->roll_number = trim($request->roll_number);
    //     $student->class_id = $request->class_id;
    //     $student->gender = trim($request->gender);
    //     $student->date_of_birth = trim($request->date_of_birth);


    //     if (!empty($request->file('profile_pic')))
    //     {
    //              // Check if there is an existing profile picture and delete it
    //         if (!empty($student->profile_pic) && file_exists('upload/profile/' . $student->profile_pic)) {
    //             unlink('upload/profile/' . $student->profile_pic);
    //         }

    //         // Get file extension and generate a unique filename
    //         $ext = $request->file('profile_pic')->getClientOriginalExtension();
    //         $file = $request->file('profile_pic');
    //         $randomStr = date('Ymdhis') . Str::random(20);
    //         $filename = strtolower($randomStr) . '.' . $ext;

    //         // Move the file to the profile directory
    //         $file->move('upload/profile/', $filename);

    //         // Save the new profile picture filename in the database
    //         $student->profile_pic = $filename;
    //     }


    //     $student->religion = trim($request->religion);
    //     $student->mobile_number = trim($request->mobile_number);
    //     $student->admission_date = trim($request->admission_date);
    //     $student->blood_group = trim($request->blood_group);
    //     $student->height = trim($request->height);
    //     $student->weight = trim($request->weight);
    //     $student->status = trim($request->status);
    //     $student->save();



    //     return redirect('admin/student/list')->with('success', 'Student Successfully Updated');
    // }

    //     public function delete($id)
    // {
    //     $getRecord = StudentModel::getStudentSingle($id);
    //     if (!empty($getRecord)) {
    //         $getRecord->user->is_delete = 1;
    //          $getRecord->user->save();

    //         return redirect()->back()->with('success', "Student Successfully Deleted");
    //     } else {
    //         abort(404);
    //     }
    // }



    public function EditStudent($id)
    {
        $data['getRecord'] = User::findOrFail($id);
        $data['getClass'] = ClassModel::where('is_delete', 0)->get(); // if needed for dropdown
        return view('teacher.edit', $data);
    }

    public function UpdateStudent(Request $request, $id)
    {
        $student = User::findOrFail($id);

        $student->name = $request->name;
        $student->email = $request->email;
        // ➕ Update other fields as needed
        $student->save();

        return redirect('teacher/my_student')->with('success', 'Student updated successfully!');
    }
}
