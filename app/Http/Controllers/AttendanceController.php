<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\User;
use App\Models\StudentAttendanceModel;
use App\Models\AssignClassTeacherModel;
use App\Mail\StudentAttendanceAlertMail;
use App\Models\ExamScheduleModel;
use App\Exports\ExportAttendance;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Str;

use Illuminate\Http\Request;

use Session;


class AttendanceController extends Controller
{
    public function AttendanceStudent(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();

        if (!empty($request->get('class_id')) && !empty($request->get('attendance_date'))) {
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }

        $data['header_title'] = "Student Attendance";
        return view('admin.attendance.student', $data);
    }

    // public function AttendanceStudentSubmit(Request $request)
    // {

    //     $check_attendance = StudentAttendanceModel::CheckAlreadyAttendance(
    //         $request->student_id,
    //         $request->class_id,
    //         $request->attendance_date
    //     );

    //     if (!empty($check_attendance)) {
    //         $attendance = $check_attendance;
    //     } else {
    //         $attendance = new StudentAttendanceModel;
    //         $attendance->student_id = $request->student_id;
    //         $attendance->class_id = $request->class_id;
    //         $attendance->attendance_date = $request->attendance_date;
    //         $attendance->created_by = Auth::user()->id;
    //     }

    //     $attendance->attendance_type = $request->attendance_type;
    //     $attendance->save();

    //     $json['message'] = "Attendance Successfully Saved";
    //     echo json_encode($json);
    // }

    public function AttendanceStudentSubmit(Request $request)
    {
        // 🔍 Check if attendance already exists for this student, class, and date
        $check_attendance = StudentAttendanceModel::CheckAlreadyAttendance(
            $request->student_id,
            $request->class_id,
            $request->attendance_date
        );

        // 📝 Reuse existing record or create a new one
        $attendance = $check_attendance ?? new StudentAttendanceModel;
        $attendance->student_id = $request->student_id;
        $attendance->class_id = $request->class_id;
        $attendance->attendance_date = $request->attendance_date;
        $attendance->created_by = Auth::user()->id;
        $attendance->attendance_type = (int)$request->attendance_type; // ✅ ensure integer
        $attendance->save();

        // 📨 Send email alert if student is Late (2) or Absent (3)
        $type = (int)$request->attendance_type; // ✅ safe casting
        if (in_array($type, [3, 2], true)) {

            $student = User::find($request->student_id);

            // ✅ Fetch parent info (relationship or fallback)
            $parent = $student->parent ?? User::find($student->parent_id ?? null);

            if ($parent && !empty($parent->email)) {

                // 🏷 Attendance type name (Late / Absent)
                $attendanceTypeName = $type === 3 ? 'Absent' : 'Late';

                // 🏫 Class name
                $class = ClassModel::find($request->class_id);
                $className = $class->name ?? 'N/A';

                // 🧑‍🏫 Fetch actual assigned class teacher
                $assignTeacher = \App\Models\AssignClassTeacherModel::where('class_id', $request->class_id)
                    ->where('is_delete', 0)
                    ->first();

                $teacherName = $assignTeacher
                    ? (\App\Models\User::find($assignTeacher->teacher_id)->name ?? 'N/A')
                    : 'N/A';

                // 👤 Logged-in user (who marked)
                $markedByName = Auth::user()->name;

                try {
                    // Log mail trigger
                    Log::info("📧 Sending {$attendanceTypeName} mail to {$parent->email} for {$student->name} (Teacher: {$teacherName}, Marked by: {$markedByName})");

                    // Send attendance email
                    Mail::to($parent->email)->send(
                        new \App\Mail\StudentAttendanceAlertMail(
                            $student->name . ' ' . ($student->last_name ?? ''),
                            $attendanceTypeName,
                            $request->attendance_date,
                            $className,
                            $teacherName
                        )
                    );
                } catch (\Exception $e) {
                    // Log any email delivery errors
                    Log::error("Mail send failed: " . $e->getMessage());
                }
            }
        }

        // ✅ Return JSON for AJAX success message
        return response()->json(['message' => 'Attendance Successfully Saved']);
    }





    // public function AttendanceReport(Request $request)
    // {
    //     $data['getClass'] = ClassModel::getClass();
    //     $data['getRecord'] = StudentAttendanceModel::getRecord();

    //     $data['header_title'] = "Attendance Report";
    //     return view('admin.attendance.report', $data);
    // }

    public function AttendanceReport(Request $request)
    {
        // Get class list for the filter dropdown
        $data['getClass'] = ClassModel::getClass();

        // Fetch attendance records (with filters, if your getRecord handles them)
        $data['getRecord'] = StudentAttendanceModel::getRecord($request);

        // Calculate chart totals using same filtered results
        $present = $data['getRecord']->where('attendance_type', 1)->count();
        $late    = $data['getRecord']->where('attendance_type', 2)->count();
        $absent  = $data['getRecord']->where('attendance_type', 3)->count();

        // Add extra variables to the same $data array
        $data['present'] = $present;
        $data['late']    = $late;
        $data['absent']  = $absent;

        // Optional: Page title
        $data['header_title'] = "Attendance Report";

        // ✅ Only one return at the end
        return view('admin.attendance.report', $data);
    }



    public function AttendanceReportExportExcel(Request $request)
    {
        return Excel::download(
            new ExportAttendance(),
            'AttendanceReport_' . date('d-m-Y') . '.xls'
        );
    }
    public function AttendanceReportTeacherExportExcel(Request $request)
    {
        return Excel::download(
            new ExportAttendance(),
            'AttendanceReport_' . date('d-m-Y') . '.xls'
        );
    }



    //teacher side

    public function AttendanceStudentTeacher(Request $request)
    {
        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::user()->id);

        if (!empty($request->get('class_id')) && !empty($request->get('attendance_date'))) {
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }


        $data['header_title'] = "Student Attendance";
        return view('teacher.attendance.student', $data);
    }

    public function  AttendanceReportTeacher(Request $request)
    {
        $getClass = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::user()->id);
        $classarray = array();

        foreach ($getClass as $value) {
            $classarray[] = $value->class_id;
        }

        $data['getClass'] = $getClass;
        $data['getRecord'] = StudentAttendanceModel::getRecordTeacher($classarray);

        // Calculate chart totals using same filtered results
        $present = $data['getRecord']->where('attendance_type', 1)->count();
        $late    = $data['getRecord']->where('attendance_type', 2)->count();
        $absent  = $data['getRecord']->where('attendance_type', 3)->count();

        // Add extra variables to the same $data array
        $data['present'] = $present;
        $data['late']    = $late;
        $data['absent']  = $absent;


        $data['header_title'] = "Attendance Report";
        return view('teacher.attendance.report', $data);
    }

    //Student side

    public function  MyAttendanceStudent(Request $request)
    {

        $data['getRecord'] = StudentAttendanceModel::getClassStudent(Auth::user()->id);
        $data['getRecord'] = StudentAttendanceModel::getRecordStudent(Auth::user()->id);

        $data['TotalAttendancePresent'] = StudentAttendanceModel::getRecordStudentCountPresent(Auth::user()->id);
        $data['TotalAttendanceLate'] = StudentAttendanceModel::getRecordStudentCountLate(Auth::user()->id);
        $data['TotalAttendanceAbsent'] = StudentAttendanceModel::getRecordStudentCountAbsent(Auth::user()->id);

        $data['header_title'] = "My Attendance";
        return view('student.my_attendance', $data);
    }

    //Parent side

    public function  MyAttendanceParent($student_id)
    {

        $data['getStudent'] = User::getSingle($student_id);
        $data['getRecord'] = StudentAttendanceModel::getClassStudent($student_id);
        $data['getRecord'] = StudentAttendanceModel::getRecordStudent($student_id);


        $data['TotalAttendancePresent'] = StudentAttendanceModel::getRecordStudentCountPresent($student_id);
        $data['TotalAttendanceLate']    = StudentAttendanceModel::getRecordStudentCountLate($student_id);
        $data['TotalAttendanceAbsent']  = StudentAttendanceModel::getRecordStudentCountAbsent($student_id);

        $data['header_title'] = "Child's Attendance";
        return view('parent.my_attendance', $data);
    }
}
