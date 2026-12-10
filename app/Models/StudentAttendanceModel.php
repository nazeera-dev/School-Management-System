<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Http\Request;

class StudentAttendanceModel extends Model
{
    use HasFactory;


    protected $table = 'student_attendance';

    static public function CheckAlreadyAttendance($student_id, $class_id, $attendance_date)
    {
        return StudentAttendanceModel::where('student_id', '=', $student_id)
            ->where('class_id', '=', $class_id)
            ->where('attendance_date', '=', $attendance_date)
            ->first();
    }

    static public function getRecord()
    {
        $return =  StudentAttendanceModel::select(
            'student_attendance.*',
            'class.name as class_name',
            'student.last_name as student_last_name',
            'student.name as student_name',
            'createdby.name as created_name'
        )
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->join('users as student', 'student.id', '=', 'student_attendance.student_id')
            ->join('users as createdby', 'createdby.id', '=', 'student_attendance.created_by');

        if (!empty(request()->get('class_id'))) {
            $return = $return->where('student_attendance.class_id', '=', request()->get('class_id'));
        }



        if (!empty(request()->get('attendance_type'))) {
            $return = $return->where('student_attendance.attendance_type', '=', request()->get('attendance_type'));
        }
        // 🔹 Date Range Filter (Start & End)
        if (!empty(request()->get('start_attendance_date')) && !empty(request()->get('end_attendance_date'))) {
            $return = $return->whereBetween('student_attendance.attendance_date', [
                request()->get('start_attendance_date'),
                request()->get('end_attendance_date')
            ]);
        } elseif (!empty(request()->get('start_attendance_date'))) {
            $return = $return->whereDate('student_attendance.attendance_date', '>=', request()->get('start_attendance_date'));
        } elseif (!empty(request()->get('end_attendance_date'))) {
            $return = $return->whereDate('student_attendance.attendance_date', '<=', request()->get('end_attendance_date'));
        }


        if (!empty(request()->get('student_id'))) {
            $return = $return->where('student_attendance.student_id', '=', request()->get('student_id'));
        }

        if (!empty(request()->get('student_name'))) {
            $student_name = request()->get('student_name');

            // Split the name into first and last name if possible
            $name_parts = explode(' ', $student_name);

            if (count($name_parts) == 1) {
                // If there's only one part (e.g., only first name or last name)
                $return = $return->where('student.name', 'like', '%' . $student_name . '%')
                    ->orWhere('student.last_name', 'like', '%' . $student_name . '%');
            } elseif (count($name_parts) > 1) {
                // If there are both first and last names
                $first_name = $name_parts[0];
                $last_name = $name_parts[1];
                $return = $return->where('student.name', 'like', '%' . $first_name . '%')
                    ->where('student.last_name', 'like', '%' . $last_name . '%');
            }
        }



        $return = $return->orderBy('student_attendance.id', 'desc')
            ->paginate(50);

        return $return;
    }

    static public function getRecordTeacher($class_ids)
    {
        if (!empty($class_ids)) {
            $return =  StudentAttendanceModel::select(
                'student_attendance.*',
                'class.name as class_name',
                'student.last_name as student_last_name',
                'student.name as student_name',
                'createdby.name as created_name'
            )
                ->join('class', 'class.id', '=', 'student_attendance.class_id')
                ->join('users as student', 'student.id', '=', 'student_attendance.student_id')
                ->join('users as createdby', 'createdby.id', '=', 'student_attendance.created_by')
                ->whereIn('student_attendance.class_id', $class_ids);

            if (!empty(request()->get('class_id'))) {
                $return = $return->where('student_attendance.class_id', '=', request()->get('class_id'));
            }



            if (!empty(request()->get('attendance_type'))) {
                $return = $return->where('student_attendance.attendance_type', '=', request()->get('attendance_type'));
            }
            if (!empty(request()->get('start_attendance_date'))) {
                $return = $return->where('student_attendance.attendance_date', '>=',  request()->get('start_attendance_date'));
            }

            if (!empty(request()->get('end_attendance_date'))) {
                $return = $return->where('student_attendance.attendance_date', '<=',  request()->get('end_attendance_date'));
            }

            if (!empty(request()->get('student_id'))) {
                $return = $return->where('student_attendance.student_id', '=', request()->get('student_id'));
            }

            if (!empty(request()->get('student_name'))) {
                $student_name = request()->get('student_name');

                // Split the name into first and last name if possible
                $name_parts = explode(' ', $student_name);

                if (count($name_parts) == 1) {
                    // If there's only one part (e.g., only first name or last name)
                    $return = $return->where('student.name', 'like', '%' . $student_name . '%')
                        ->orWhere('student.last_name', 'like', '%' . $student_name . '%');
                } elseif (count($name_parts) > 1) {
                    // If there are both first and last names
                    $first_name = $name_parts[0];
                    $last_name = $name_parts[1];
                    $return = $return->where('student.name', 'like', '%' . $first_name . '%')
                        ->where('student.last_name', 'like', '%' . $last_name . '%');
                }
            }



            $return = $return->orderBy('student_attendance.id', 'desc')
                ->paginate(50);

            return $return;
        } else {
            return "";
        }
    }

    static public function getRecordStudent($student_id)
    {
        $return = StudentAttendanceModel::select('student_attendance.*', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->where('student_attendance.student_id', '=', $student_id);


        if (!empty(request()->get('attendance_type'))) {
            $return = $return->where('student_attendance.attendance_type', '=', request()->get('attendance_type'));
        }
        if (!empty(request()->get('attendance_date'))) {
            $return = $return->where('student_attendance.attendance_date', '=', request()->get('attendance_date'));
        }
        if (!empty(request()->get('start_attendance_date'))) {
            $return = $return->where('student_attendance.attendance_date', '>=',  request()->get('start_attendance_date'));
        }

        if (!empty(request()->get('end_attendance_date'))) {
            $return = $return->where('student_attendance.attendance_date', '<=',  request()->get('end_attendance_date'));
        }


        $return = $return->orderBy('student_attendance.id', 'desc')
            ->paginate(30);

        return $return;
    }


    static public function getRecordStudentCount($student_id)
    {
        $return = StudentAttendanceModel::select('student_attendance.id', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->where('student_attendance.student_id', '=', $student_id)
            ->orderBy('student_attendance.id', 'desc')
            ->count();

        return $return;
    }
    static public function getRecordStudentCountPresent($student_id)
    {
        $currentYear = date('Y'); // 📅 Get current year dynamically
        $return = StudentAttendanceModel::select('student_attendance.id', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->where('student_attendance.student_id', '=', $student_id)
            ->where('student_attendance.attendance_type', '=', 1)
            ->whereYear('student_attendance.attendance_date', '=', $currentYear)
            ->orderBy('student_attendance.id', 'desc')
            ->count();

        return $return;
    }
    static public function getRecordStudentCountLate($student_id)
    {
        $currentYear = date('Y'); // 📅 Get current year dynamically
        $return = StudentAttendanceModel::select('student_attendance.id', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->where('student_attendance.student_id', '=', $student_id)
            ->where('student_attendance.attendance_type', '=', 2)
            ->whereYear('student_attendance.attendance_date', '=', $currentYear)
            ->orderBy('student_attendance.id', 'desc')
            ->count();

        return $return;
    }
    static public function getRecordStudentCountAbsent($student_id)
    {
        $currentYear = date('Y'); // 📅 Get current year dynamically

        $return = StudentAttendanceModel::select('student_attendance.id', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->where('student_attendance.student_id', '=', $student_id)
            ->where('student_attendance.attendance_type', '=', 3)
            ->whereYear('student_attendance.attendance_date', '=', $currentYear)
            ->orderBy('student_attendance.id', 'desc')
            ->count();

        return $return;
    }

    static public function getRecordStudentParentCount($student_ids)
    {
        $return = StudentAttendanceModel::select('student_attendance.id')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->whereIn('student_attendance.student_id', $student_ids)
            ->orderBy('student_attendance.id', 'desc')
            ->count();

        return $return;
    }


    static public function getClassStudent($student_id)
    {
        return StudentAttendanceModel::select('student_attendance.*', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'student_attendance.class_id')
            ->where('student_attendance.student_id', '=', $student_id)
            ->groupBy('student_attendance.class_id')
            ->get();
    }
}
