<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\ClassModel;
use App\Models\StudentModel;
use App\Models\NoticeBoardModel;
use App\Models\NoticeBoardMessageModel;
use Illuminate\Support\Str;
use App\Mail\SendEmailUserMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;



use Illuminate\Http\Request;

class CommunicateController extends Controller
{

    public function NoticeBoard()
    {
        $data['getRecord'] = NoticeBoardModel::getRecord();
        $data['header_title'] = 'Notice Board';
        return view('admin.communicate.noticeboard.list', $data);
    }

    public function AddNoticeBoard()
    {
        $data['header_title'] = 'Add New Notice Board';
        return view('admin.communicate.noticeboard.add', $data);
    }

    public function InsertNoticeBoard(Request $request)
    {
        $save = new NoticeBoardModel;
        $save->title = $request->title;
        $save->notice_date = $request->notice_date;
        $save->publish_date = $request->publish_date;
        $save->message = strip_tags($request->message);

        $save->created_by = Auth::user()->id;
        $save->save();

        if (!empty($request->message_to)) {
            foreach ($request->message_to as $message_to) {
                $message = new NoticeBoardMessageModel;
                $message->notice_board_id = $save->id;
                $message->message_to = $message_to;
                $message->save();
            }
        }

        return redirect('admin/communicate/notice_board')->with('success', "Notice successfully created");
    }


    public function EditNoticeBoard($id)
    {
        $data['getRecord'] = NoticeBoardModel::getSingle($id);
        $data['header_title'] = 'Edit Notice Board';

        return view('admin.communicate.noticeboard.edit', $data);
    }

    public function UpdateNoticeBoard($id, Request $request)
    {
        $save = NoticeBoardModel::getSingle($id);
        $save->title         = $request->title;
        $save->notice_date   = $request->notice_date;
        $save->publish_date  = $request->publish_date;
        $save->message       = $request->message;
        $save->save();

        NoticeBoardMessageModel::DeleteRecord($id);

        if (!empty($request->message_to)) {
            foreach ($request->message_to as $message_to) {
                $message = new NoticeBoardMessageModel;
                $message->notice_board_id = $save->id;
                $message->message_to      = $message_to;
                $message->save();
            }
        }
        return redirect('admin/communicate/notice_board')->with('success', 'Notice Board successfully updated');
    }

    public function DeleteNoticeBoard($id)
    {
        $save = NoticeBoardModel::getSingle($id);
        $save->delete();

        NoticeBoardMessageModel::DeleteRecord($id);

        return redirect()->back()->with('success', 'Notice Board successfully deleted');
    }






    public function SendEmail()
    {
        $data['header_title'] = 'Send Email';
        return view('admin.communicate.send_email', $data);
    }

    public function SearchUser(Request $request)
    {
        $json = array();

        if (!empty($request->search)) {
            $getUser = User::SearchUser($request->search);

            foreach ($getUser as $value) {
                $type = '';
                if ($value->user_type == 1) {
                    $type = 'Admin';
                } else if ($value->user_type == 2) {
                    $type = 'Teacher';
                } else if ($value->user_type == 3) {
                    $type = 'Student';
                } else if ($value->user_type == 4) {
                    $type = 'Parent';
                }

                $name = $value->name . ' ' . $value->last_name . '-' . $type;
                $json[] = ['id' => $value->id, 'text' => $name];
            }
        }

        echo json_encode($json);
    }

    public function SendEmailUser(Request $request)
    {
        // dd($request->all());
        if (!empty($request->user_id)) {
            $user = User::getSingle($request->user_id);  // Retrieve user by ID
            // $user->send_message = $request->message;
            $message = preg_replace('/<br\s*\/?>/i', "\n", $request->message);

            // Step 2: Remove any remaining HTML tags
            $user->send_message = strip_tags($message);
            $user->send_subject = $request->subject;

            // Send email to the single user
            Mail::to($user->email)->send(new SendEmailUserMail($user));
        }

        if (!empty($request->message_to)) {
            foreach ($request->message_to as $user_type) {
                $getUser = User::getUser($user_type);  // Retrieve users by type
                foreach ($getUser as $user) {

                    $message = preg_replace('/<br\s*\/?>/i', "\n", $request->message);

                    // Step 2: Remove any remaining HTML tags
                    $user->send_message = strip_tags($message);
                    $user->send_subject = $request->subject;

                    // Send email to each user
                    Mail::to($user->email)->send(new SendEmailUserMail($user));
                }
            }
        }

        // Redirect back with success message
        return redirect()->back()->with('success', 'Mail successfully sent');
    }

    // If no user_id is provided, return an error message
    // return redirect()->back()->with('error', 'User not found');


    //student side
    public function MyNoticeBoardStudent()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(Auth::user()->user_type);
        $data['header_title'] = 'My Notice Board';

        return view('student.my_notice_board', $data);
    }



    //teacher side

    public function MyNoticeBoardTeacher()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(Auth::user()->user_type);
        $data['header_title'] = 'My Notice Board';

        return view('teacher.my_notice_board', $data);
    }
    
    public function MyNoticeBoardParent()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(Auth::user()->user_type);
        $data['header_title'] = 'My Notice Board';

        return view('parent.my_notice_board', $data);
    }
}
