<?php

namespace App\Http\Controllers;

use App\Models\AssignClassTeacherModel;
use App\Models\ClassModel;
use App\Models\ClassSubjectModel;
use App\Models\ExamModel;
use App\Models\NoticeBoardModel;
use App\Models\StudentAttendanceModel;
use App\Models\ExamScheduleModel;
use App\Models\MarksRegisterModel;
use App\Models\SubjectModel;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $data['header_title'] = 'Dashboard';

        // =========================
        // ADMIN DASHBOARD
        // =========================
        if (Auth::user()->user_type == 1) {

            $data['TotalAdmin'] = User::getTotalUser(1);
            $data['TotalTeacher'] = User::getTotalUser(2);
            $data['TotalStudent'] = User::getTotalUser(3);
            $data['TotalParent'] = User::getTotalUser(4);
            $data['TotalPrincipal'] = User::getTotalUser(5);
            $data['TotalExam'] = ExamModel::getTotalExam();
            $data['TotalClass'] = ClassModel::getTotalClass();
            $data['TotalSubject'] = SubjectModel::getTotalSubject();



            //  Today's attendance summary
            $today = Carbon::today()->toDateString();

            $data['TodayTotalAttendance'] = StudentAttendanceModel::whereDate('attendance_date', $today)->count();
            $data['TodayPresent'] = StudentAttendanceModel::whereDate('attendance_date', $today)
                ->where('attendance_type', 1)
                ->count();
            $data['TodayLate'] = StudentAttendanceModel::whereDate('attendance_date', $today)
                ->where('attendance_type', 2)
                ->count();
            $data['TodayAbsent'] = StudentAttendanceModel::whereDate('attendance_date', $today)
                ->where('attendance_type', 3)
                ->count();

            return view('admin.dashboard', $data);
        }

        // =========================
        // TEACHER DASHBOARD
        // =========================


        else if (Auth::user()->user_type == 2) {
            $data['TotalStudent'] = User::getTeacherStudentCount(Auth::user()->id);
            $data['TotalClass'] = AssignClassTeacherModel::getMyClassSubjectGroupCount(Auth::user()->id);
            $data['TotalSubject'] =  AssignClassTeacherModel::getMyClassSubjectCount(Auth::user()->id);
            $data['TotalNotice'] =  NoticeBoardModel::getRecordUserCount(Auth::user()->user_type);
            // ✅ Get teacher marks completion
            $data['marksCompletion'] = MarksRegisterModel::getMarksCompletionByTeacher(Auth::user()->id);

            return view('teacher.dashboard', $data);
        }
        // =========================
        // Student DASHBOARD
        // =========================

        else if (Auth::user()->user_type == 3) {

            $student_id = Auth::user()->id;


            $data['TotalSubject'] =  ClassSubjectModel::MySubjectTotal(Auth::user()->class_id);
            $data['TotalNotice'] =  NoticeBoardModel::getRecordUserCount(Auth::user()->user_type);
            $data['TotalAttendancePresent'] = StudentAttendanceModel::getRecordStudentCountPresent(Auth::user()->id);
            $data['TotalAttendanceLate'] = StudentAttendanceModel::getRecordStudentCountLate(Auth::user()->id);
            $data['TotalAttendanceAbsent'] = StudentAttendanceModel::getRecordStudentCountAbsent(Auth::user()->id);


            // ✅ Get next exam (single query)
            $nextExam = ExamScheduleModel::getNextExamForClass(Auth::user()->class_id);
            $data['NextExamName'] = $nextExam['exam_name'];
            $data['NextExamDate'] = $nextExam['exam_date'];

            return view('student.dashboard', $data);
        }


        // =========================
        // TEACHER DASHBOARD
        // =========================


        else if (Auth::user()->user_type == 4) {



            $student_ids = User::getMyStudentIds(Auth::user()->id);
            $class_ids = User::getMyStudentClassIds(Auth::user()->id);
            if (!empty($student_ids)) {

                $data['TotalAttendance'] = StudentAttendanceModel::getRecordStudentParentCount($student_ids);
            } else {

                $data['TotalAttendance'] = 0;
            }


            $data['TotalStudent'] = User::getMyStudentCount(Auth::user()->id);
            $data['TotalNotice'] =  NoticeBoardModel::getRecordUserCount(Auth::user()->user_type);





            return view('parent.dashboard', $data);
        } else  if (Auth::user()->user_type == 5) {

            $data['TotalAdmin'] = User::getTotalUser(1);
            $data['TotalTeacher'] = User::getTotalUser(2);
            $data['TotalStudent'] = User::getTotalUser(3);
            $data['TotalParent'] = User::getTotalUser(4);
            $data['TotalPrincipal'] = User::getTotalUser(5);
            $data['TotalExam'] = ExamModel::getTotalExam();
            $data['TotalClass'] = ClassModel::getTotalClass();
            $data['TotalSubject'] = SubjectModel::getTotalSubject();



            //  Today's attendance summary
            $today = Carbon::today()->toDateString();

            $data['TodayTotalAttendance'] = StudentAttendanceModel::whereDate('attendance_date', $today)->count();
            $data['TodayPresent'] = StudentAttendanceModel::whereDate('attendance_date', $today)
                ->where('attendance_type', 1)
                ->count();
            $data['TodayLate'] = StudentAttendanceModel::whereDate('attendance_date', $today)
                ->where('attendance_type', 2)
                ->count();
            $data['TodayAbsent'] = StudentAttendanceModel::whereDate('attendance_date', $today)
                ->where('attendance_type', 3)
                ->count();

            return view('principal.dashboard', $data);
        }
    }
}
