<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksRegisterModel extends Model
{
    use HasFactory;
    protected $table = 'marks_register';

    static public function CheckAlreadyMarked($student_id, $exam_id, $class_id, $subject_id)
    {
        return MarksRegisterModel::where('student_id', '=', $student_id)
            ->where('exam_id', '=', $exam_id)
            ->where('class_id', '=', $class_id)
            ->where('subject_id', '=', $subject_id)
            ->first();
    }
    static public function getExam($student_id)
    {
        return MarksRegisterModel::select("marks_register.*", 'exam.name as exam_name')
            ->join('exam', 'exam.id', '=', 'marks_register.exam_id') // Join exam table to fetch exam name
            ->where('marks_register.student_id', '=', $student_id) // Filter by student_id
            ->groupBy('marks_register.exam_id') // Group by exam_id to avoid duplicate results
            ->get(); // Retrieve the results
    }

    static public function getExamSubject($exam_id, $student_id)
    {
        return MarksRegisterModel::select(
            'marks_register.*',
            'exam.name as exam_name',
            'subject.name as subject_name',
            'users.name as student_name'
        )
            ->join('exam', 'exam.id', '=', 'marks_register.exam_id')
            ->join('subject', 'subject.id', '=', 'marks_register.subject_id')
            ->join('users', 'users.id', '=', 'marks_register.student_id')
            ->where('marks_register.exam_id', '=', $exam_id)
            ->where('marks_register.student_id', '=', $student_id)
            ->get();
    }
    static public function getClass($exam_id, $student_id)
    {
        return MarksRegisterModel::select('class.name as class_name')
            ->join('exam', 'exam.id', '=', 'marks_register.exam_id')
            ->join('class', 'class.id', '=', 'marks_register.class_id')
            ->join('users', 'users.id', '=', 'marks_register.student_id')
            ->where('marks_register.exam_id', '=', $exam_id)
            ->where('marks_register.student_id', '=', $student_id)
            ->first();
    }

    public static function updateStudentRank($student_id, $exam_id, $class_id, $rank)
    {
        return self::where('student_id', $student_id)
            ->where('exam_id', $exam_id)
            ->where('class_id', $class_id)
            ->update(['rank' => $rank]);
    }

    public static function getClassExamTotals($class_id, $exam_id)
    {
        return self::select('student_id')
            ->selectRaw('SUM(total_mark) as total_obtained')
            ->where('class_id', $class_id)
            ->where('exam_id', $exam_id)
            ->groupBy('student_id')
            ->orderByDesc('total_obtained')
            ->get();
    }

    public static function calculateClassRanking($class_id, $exam_id)
    {
        // ✅ Get total marks per student
        $marks = self::select('student_id')
            ->selectRaw('SUM(total_mark) as total_obtained')
            ->where('class_id', $class_id)
            ->where('exam_id', $exam_id)
            ->groupBy('student_id')
            ->orderByDesc('total_obtained')
            ->get();

        // ✅ Ranking logic (handles ties)
        $rank = 1;
        $previous_mark = null;
        $skip = 0;

        foreach ($marks as $mark) {
            if ($previous_mark !== null && $mark->total_obtained < $previous_mark) {
                $rank += $skip + 1;
                $skip = 0;
            } elseif ($previous_mark !== null && $mark->total_obtained == $previous_mark) {
                $skip++;
            }

            $mark->rank = $rank;
            $previous_mark = $mark->total_obtained;

            // ✅ Optionally save rank in DB
            self::where('student_id', $mark->student_id)
                ->where('exam_id', $exam_id)
                ->where('class_id', $class_id)
                ->update(['rank' => $mark->rank]);
        }

        return $marks; // return ranked collection
    }

    public static function getMarksCompletionByTeacher($teacherId)
    {
        $data = [];

        // Get today's date
        $today = now()->toDateString();

        // 🧭 Get all active exams that have finished (based on exam_schedule)
        $examList = \App\Models\ExamModel::where('is_delete', 0)
            ->whereIn('id', function ($query) use ($today) {
                $query->select('exam_id')
                    ->from('exam_schedule')
                    ->whereDate('exam_date', '<', $today);
            })
            ->orderBy('id', 'desc')
            ->get();

        // 👩‍🏫 Get teacher’s assigned classes
        $assignments = \App\Models\AssignClassTeacherModel::where('teacher_id', $teacherId)
            ->where('is_delete', 0)
            ->get();

        // 🎓 Preload student counts by class (for performance)
        $studentCounts = \App\Models\User::getTeacherStudentCountByClass($teacherId);

        foreach ($examList as $exam) {
            foreach ($assignments as $assign) {

                $class = \App\Models\ClassModel::find($assign->class_id);
                if (!$class) continue;

                // 📚 Count subjects from exam_schedule for this exam & class
                $subjectCount = \App\Models\ExamScheduleModel::where('exam_id', $exam->id)
                    ->where('class_id', $assign->class_id)
                    ->distinct('subject_id')
                    ->count('subject_id');

                // 🎓 Get student count for this class (from preloaded data)
                $studentCount = $studentCounts[$class->name] ?? 0;

                // ⛔ Skip if no students or subjects
                if ($studentCount <= 0 || $subjectCount <= 0) continue;

                // 📊 Expected marks entries = total students × total subjects
                $expected = $studentCount * $subjectCount;


                // ✅ Entered marks for active students
                $entered = self::join('users', 'users.id', '=', 'marks_register.student_id')
                    ->where('marks_register.exam_id', $exam->id)
                    ->where('marks_register.class_id', $assign->class_id)
                    ->where('users.user_type', 3)
                    ->where('users.is_delete', 0)
                    ->where('users.status', 0)
                    ->count('marks_register.id'); // ✅ count each mark record



                // 📈 Completion %
                $completion = ($expected > 0) ? round(($entered / $expected) * 100, 2) : 0;
                $completion = min($completion, 100);

                // 🎯 Determine completion status
                if ($completion >= 100) {
                    $status = 'Completed';
                    $color = 'success';
                } elseif ($completion >= 50) {
                    $status = 'Partial';
                    $color = 'warning';
                } elseif ($completion > 0) {
                    $status = 'Started';
                    $color = 'info';
                } else {
                    $status = 'Incomplete';
                    $color = 'danger';
                }

                // 🧾 Push results
                $data[] = [
                    'exam_name'   => $exam->name,
                    'class_name'  => $class->name,
                    'subjects'    => $subjectCount,
                    'students'    => $studentCount,
                    'expected'    => $expected,
                    'entered'     => $entered,
                    'completion'  => $completion,
                    'status'      => $status,
                    'color'       => $color,
                ];
            }
        }

        return $data;
    }
}
