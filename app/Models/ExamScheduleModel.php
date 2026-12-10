<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class ExamScheduleModel extends Model
{
    use HasFactory;
    protected $table = 'exam_schedule';
    static public function getSingle($id)
    {
        return self::find($id);
    }


    static public function getRecordSingle($exam_id, $class_id, $subject_id)
    {
        return self::where('exam_id', '=', $exam_id)
            ->where('class_id', '=', $class_id)
            ->where('subject_id', '=', $subject_id)
            ->first();
    }

    static public function deleteRecord($exam_id, $class_id)
    {
        ExamScheduleModel::where('exam_id', '=', $exam_id)
            ->where('class_id', '=', $class_id)
            ->delete();
    }

    static public function getExam($class_id)
    {
        return ExamScheduleModel::select('exam_schedule.*', 'exam.name as exam_name')
            ->join('exam', 'exam.id', '=', 'exam_schedule.exam_id')
            ->where('exam_schedule.class_id', '=', $class_id)
            ->groupby('exam_id')
            ->orderby('exam_schedule.id', 'desc')
            ->get();
    }
    // static public function getExamTeacher($teacher_id)
    // {
    //     return ExamScheduleModel::select('exam_schedule.*', 'exam.name as exam_name')
    //         ->join('exam', 'exam.id', '=', 'exam_schedule.exam_id') // Join exam table
    //         ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'exam_schedule.class_id') // Join assign_class_teacher table
    //         ->where('assign_class_teacher.teacher_id', '=', $teacher_id) // Filter by teacher_id
    //         ->whereDate('exam_schedule.exam_date', '<=', date('Y-m-d'))
    //         ->groupBy('exam_schedule.exam_id') // Group by exam_id
    //         ->orderBy('exam_schedule.id', 'desc') // Order by exam_schedule id in descending order
    //         ->get(); // Retrieve the results
    // }

    static public function getExamTeacher($teacher_id)
    {
        return ExamScheduleModel::select(
            'exam_schedule.*',
            'exam.name as exam_name',
            'exam.is_published as marks_published' // ✅ added
        )
            ->join('exam', 'exam.id', '=', 'exam_schedule.exam_id')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'exam_schedule.class_id')
            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->whereDate('exam_schedule.exam_date', '<=', date('Y-m-d'))
            ->groupBy('exam_schedule.exam_id')
            ->orderBy('exam_schedule.id', 'desc')
            ->get();
    }

    // ✅ Get the next upcoming exam for a specific class
    public static function getNextExamForClass($class_id)
    {
        $today = Carbon::today();

        $nextExam = self::join('exam', 'exam.id', '=', 'exam_schedule.exam_id')
            ->where('exam_schedule.class_id', $class_id)
            ->whereDate('exam_schedule.exam_date', '>=', $today)
            ->orderBy('exam_schedule.exam_date', 'asc')
            ->select('exam.name as exam_name', 'exam_schedule.exam_date')
            ->first();

        if ($nextExam) {
            // ✅ Return as an array or object
            return [
                'exam_name' => $nextExam->exam_name,
                'exam_date' => $nextExam->exam_date,
            ];
        } else {
            // ✅ Return default values if no upcoming exam
            return [
                'exam_name' => 'No upcoming exam',
                'exam_date' => '-',
            ];
        }
    }


    static public function getExamTimetable($exam_id, $class_id)
    {
        return ExamScheduleModel::select('exam_schedule.*', 'subject.name as subject_name', 'subject.type as subject_type')
            ->join('subject', 'subject.id', '=', 'exam_schedule.subject_id')
            ->where('exam_schedule.exam_id', '=', $exam_id)
            ->where('exam_schedule.class_id', '=', $class_id)

            ->get();
    }

    static public function getSubject($exam_id, $class_id)
    {
        return ExamScheduleModel::select('exam_schedule.*', 'subject.name as subject_name', 'subject.type as subject_type')
            ->join('subject', 'subject.id', '=', 'exam_schedule.subject_id')
            ->where('exam_schedule.exam_id', '=', $exam_id)
            ->where('exam_schedule.class_id', '=', $class_id)
            ->get();
    }

    static public function getExamTimetableTeacher($teacher_id)
    {
        return ExamScheduleModel::select('exam_schedule.*', 'class.name as class_name', 'subject.name as subject_name', 'exam.name as exam_name')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'exam_schedule.class_id')
            ->join('class', 'class.id', '=', 'exam_schedule.class_id')
            ->join('subject', 'subject.id', '=', 'exam_schedule.subject_id')
            ->join('exam', 'exam.id', '=', 'exam_schedule.exam_id')
            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->get();
    }

    static public function getMark($student_id, $exam_id, $class_id, $subject_id)
    {
        return MarksRegisterModel::CheckAlreadyMarked($student_id, $exam_id, $class_id, $subject_id);
    }
}
