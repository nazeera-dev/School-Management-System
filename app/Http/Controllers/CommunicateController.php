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


    // IDENTIFY ADMIN OR PRINCIPAL  
    private function getRolePrefix()
    {
        if (!Auth::check()) {
            abort(403);
        }

        if (Auth::user()->user_type == 1) {
            return 'admin';
        } elseif (Auth::user()->user_type == 5) {
            return 'principal';
        }

        abort(403);
    }

    // NOTICE BOARD LIST
    public function NoticeBoard()
    {
        $role = $this->getRolePrefix();

        $data['getRecord'] = NoticeBoardModel::getRecord();
        $data['header_title'] = 'Notice Board';

        return view($role . '.communicate.noticeboard.list', $data);
    }


    // ADD NOTICE BOARD
    public function AddNoticeBoard()
    {
        $role = $this->getRolePrefix();

        $data['header_title'] = 'Add New Notice Board';

        return view($role . '.communicate.noticeboard.add', $data);
    }

    // INSERT NOTICE BOARD
    public function InsertNoticeBoard(Request $request)
    {
        $role = $this->getRolePrefix();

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

        return redirect($role . '/communicate/notice_board')
            ->with('success', 'Notice successfully created');
    }

    // EDIT NOTICE BOARD     

    public function EditNoticeBoard($id)
    {
        $role = $this->getRolePrefix();

        $data['getRecord'] = NoticeBoardModel::getSingle($id);

        if (empty($data['getRecord'])) {
            abort(404);
        }

        $data['header_title'] = 'Edit Notice Board';

        return view($role . '.communicate.noticeboard.edit', $data);
    }


    // UPDATE NOTICE BOARD
    // ========================================

    public function UpdateNoticeBoard($id, Request $request)
    {
        $role = $this->getRolePrefix();

        $save = NoticeBoardModel::getSingle($id);

        if (empty($save)) {
            abort(404);
        }

        $save->title = $request->title;
        $save->notice_date = $request->notice_date;
        $save->publish_date = $request->publish_date;
        $save->message = strip_tags($request->message);

        $save->save();

        NoticeBoardMessageModel::DeleteRecord($id);

        if (!empty($request->message_to)) {

            foreach ($request->message_to as $message_to) {

                $message = new NoticeBoardMessageModel;

                $message->notice_board_id = $save->id;
                $message->message_to = $message_to;

                $message->save();
            }
        }

        return redirect($role . '/communicate/notice_board')
            ->with('success', 'Notice Board successfully updated');
    }

    // DELETE NOTICE BOARD
    public function DeleteNoticeBoard($id)
    {
        $role = $this->getRolePrefix();

        $save = NoticeBoardModel::getSingle($id);

        if (empty($save)) {
            abort(404);
        }

        NoticeBoardMessageModel::DeleteRecord($id);

        $save->delete();

        return redirect($role . '/communicate/notice_board')
            ->with('success', 'Notice Board successfully deleted');
    }


    // SEND EMAIL PAGE
    public function SendEmail()
    {
        $role = $this->getRolePrefix();

        $data['header_title'] = 'Send Email';

        return view($role . '.communicate.send_email', $data);
    }



    // SEARCH USER
    // ========================================

    public function SearchUser(Request $request)
    {
        $this->getRolePrefix();

        $json = [];

        if (!empty($request->search)) {

            $getUser = User::SearchUser($request->search);

            foreach ($getUser as $value) {

                $type = '';

                if ($value->user_type == 1) {
                    $type = 'Admin';
                } elseif ($value->user_type == 2) {
                    $type = 'Teacher';
                } elseif ($value->user_type == 3) {
                    $type = 'Student';
                } elseif ($value->user_type == 4) {
                    $type = 'Parent';
                } elseif ($value->user_type == 5) {
                    $type = 'Principal';
                }

                $name = $value->name . ' ' .
                    $value->last_name . ' - ' .
                    $value->email . ' (' . $type . ')';

                $json[] = [
                    'id' => $value->id,
                    'text' => $name
                ];
            }
        }

        return response()->json($json);
    }


    // SEND EMAIL TO USERS

    public function SendEmailUser(Request $request)
    {
        $this->getRolePrefix();

        // Send email to an individual user

        if (!empty($request->user_id)) {

            $user = User::getSingle($request->user_id);

            if (empty($user)) {
                return redirect()->back()
                    ->with('error', 'User not found');
            }

            $message = preg_replace(
                '/<br\s*\/?>/i',
                "\n",
                $request->message
            );

            $user->send_message = strip_tags($message);
            $user->send_subject = $request->subject;

            Mail::to($user->email)
                ->send(new SendEmailUserMail($user));
        }

        // Send email according to user type

        if (!empty($request->message_to)) {

            foreach ($request->message_to as $user_type) {

                $getUser = User::getUser($user_type);

                foreach ($getUser as $user) {

                    $message = preg_replace(
                        '/<br\s*\/?>/i',
                        "\n",
                        $request->message
                    );

                    $user->send_message = strip_tags($message);
                    $user->send_subject = $request->subject;

                    Mail::to($user->email)
                        ->send(new SendEmailUserMail($user));
                }
            }
        }

        if (
            empty($request->user_id) &&
            empty($request->message_to)
        ) {

            return redirect()->back()
                ->with('error', 'Please select a recipient');
        }

        return redirect()->back()
            ->with('success', 'Mail successfully sent');
    }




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
