<?php

namespace App\Http\Controllers;

use PhpParser\Node\Expr\FuncCall;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\ClassModel;
use App\Models\SettingModel;
use App\Models\StudentModel;
use Illuminate\Support\Str;



class UserController extends Controller
{



    public function MyAccount()
    {
        $data['getRecord'] = User::getSingle(Auth::user()->id);
        $data['header_title'] = "My Account";
        if (Auth::user()->user_type == 1) {
            return view('admin.my_account', $data);
        } elseif (Auth::user()->user_type == 2) {
            return view('teacher.my_account', $data);
        } elseif (Auth::user()->user_type == 3) {
            return view('student.my_account', $data);
        } elseif (Auth::user()->user_type == 4) {
            return view('parent.my_account', $data);
        } elseif (Auth::user()->user_type == 5) {
            return view('parent.my_account', $data);
        }else {
            // Handle case for other user types (admin, etc.)
            return view('default.my_account', $data);
        }
    }

    public function UpdateMyAccount(Request $request)
    {
        $id = Auth::user()->id;
        request()->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'mobile_number' => 'max:15|min:8',
            'marital_status' => 'max:50',
        ]);

        $teacher = User::getSingle($id);
        $teacher->name = trim($request->name);
        $teacher->last_name = trim($request->last_name);
        $teacher->gender = trim($request->gender);

        if (!empty($request->date_of_birth)) {
            $teacher->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/profile/', $filename);
            $teacher->profile_pic = $filename;
        }

        $teacher->marital_status = trim($request->marital_status);
        $teacher->address = trim($request->address);
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->permanent_address = trim($request->permanent_address);
        $teacher->qualification = trim($request->qualification);
        $teacher->work_experience = trim($request->work_experience);
        $teacher->email = trim($request->email);

        $teacher->save();

        return redirect()->back()->with('success', 'Account Successfully Updated');
    }


    public function UpdateMyAccountStudent(Request $request)
    {

        $id = Auth::user()->id;

        request()->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'weight' => 'max:10',
            'blood_group' => 'max:10',
            'mobile_number' => 'max:15|min:8',
            'religion' => 'max:50',
            'height' => 'max:10',
        ]);

        $student =  User::getSingle($id);
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);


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

        $student->blood_group = trim($request->blood_group);
        $student->height = trim($request->height);
        $student->weight = trim($request->weight);

        $student->email = trim($request->email);


        $student->save();
        return redirect()->back()->with('success', 'Account Successfully Updated');
    }


    public function UpdateMyAccountParent(Request $request)
    {
        $id = Auth::user()->id;

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'mobile_number' => 'max:15|min:8',
            'admission_number' => 'max:50',
            'address' => 'max:255',
            'occupation' => 'max:255'
        ]);

        $parent = User::getSingle($id);
        $parent->name = trim($request->name);
        $parent->last_name = trim($request->last_name);
        $parent->gender = trim($request->gender);
        $parent->occupation = trim($request->occupation);
        $parent->address = trim($request->address);

        if (!empty($request->file('profile_pic'))) {
            if (!empty($parent->profile_pic) && file_exists('upload/profile/' . $parent->profile_pic)) {
                unlink('upload/profile/' . $parent->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr . '.' . $ext);
            $file->move('upload/profile/', $filename);
            $parent->profile_pic = $filename;
        }

        $parent->mobile_number = trim($request->mobile_number);

        $parent->email = trim($request->email);

        $parent->save();
        return redirect()->back()->with('success', 'Account Successfully Updated');
    }


    public function UpdateMyAccountAdmin(Request $request)
    {
        $id = Auth::user()->id;

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id
        ]);
        $user = User::getSingle($id);
        $user->name = trim($request->name);
        $user->email = trim($request->email);

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }


        if (!empty($request->file('profile_pic'))) {
            // if (!empty($user->getProfile())) {
            //     unlink('upload/profile/' . $user->profile_pic);
            // }

            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/profile/', $filename);

            $user->profile_pic = $filename;
        }


        $user->save();

        return redirect()->back()->with('success', 'Account Successfully Updated');
    }




    public function change_password()
    {

        $data['header_title'] = "Change Password";
        return view('profile.change_password', $data);
    }

    public function update_change_password(Request $request)
    {
        $user = User::getSingle(Auth::user()->id);

        if (Hash::check($request->old_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $user->save();

            return redirect()->back()->with('success', 'Password successfully updated');
        } else {
            return redirect()->back()->with('error', "Old Password is not Correct");
        }

        //         $user = User::getSingle(Auth::user()->id);

        // $user->password = Hash::make($request->new_password);
        // $user->save();

        // return redirect()->back()->with('success', 'Password successfully updated');

    }

    public function setting()
    {
        $data['getRecord'] = SettingModel::getSingle();
        $data['header_title'] = "Setting";
        return view('admin.setting', $data);
    }

    // Handle settings form submission
    public function UpdateSetting(Request $request)
    {
        $setting = SettingModel::getSingle();

        // If no setting record exists, create a new one
        if (empty($setting)) {
            $setting = new SettingModel();
        }
        // $setting->paypal_email = trim($request->paypal_email);
        // $setting->stripe_key = trim($request->stripe_key);
        // $setting->stripe_secret = trim($request->stripe_secret);

        $setting->school_name = trim($request->school_name);
        $setting->exam_description = trim($request->exam_description);

        if (!empty($request->file('logo'))) {
            $ext = $request->file('logo')->getClientOriginalExtension();
            $file = $request->file('logo');
            $randomStr = date('Ymdhis') . Str::random(10);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/setting/', $filename);

            $setting->logo = $filename;
        }

        if (!empty($request->file('favicon_icon'))) {
            $ext = $request->file('favicon_icon')->getClientOriginalExtension();
            $file = $request->file('favicon_icon');
            $randomStr = date('Ymdhis') . Str::random(10);
            $favicon_icon = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/setting/', $favicon_icon);

            $setting->favicon_icon = $favicon_icon;
        }



        $setting->save();

        return redirect()->back()->with('success', "Setting Successfully Updated");
    }
}

 