<?php

namespace App\Http\Controllers;

use App\Models\ExamModel;
use App\Models\ClassModel;
use App\Models\MarksGradeModel;
use App\Models\ClassSubjectModel;
use App\Models\ExamScheduleModel;
use App\Models\SettingModel;
use App\Models\User;
use App\Models\AssignClassTeacherModel;
use App\Models\MarksRegisterModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;

class ExaminationsController extends Controller
{
    public function exam_list()
    {
        $data['getRecord'] = ExamModel::getRecord();
        $data['header_title'] = "Exam List";
        return view('admin.examinations.exam.list', $data);
    }

    public function exam_add()
    {
        $data['header_title'] = "Add New Exam";
        return view('admin.examinations.exam.add', $data);
    }

    public function exam_insert(Request $request)
    {
        $exam = new ExamModel;
        $exam->name = trim($request->name);
        $exam->note = trim($request->note);
        $exam->created_by = Auth::user()->id;
        $exam->save();

        return redirect('admin/examinations/exam/list')->with('success', 'Exam successfully created');
    }

    public function exam_edit($id)
    {
        $data['getRecord'] = ExamModel::getSingle($id);

        if (!empty($data['getRecord'])) {
            $data['header_title'] = "Edit Exam";
            return view('admin.examinations.exam.edit', $data);
        } else {
            abort(404);
        }
    }
    public function exam_update($id, Request $request)
    {
        $exam = ExamModel::getSingle($id);
        $exam->name = trim($request->name);
        $exam->note = trim($request->note);
        $exam->save();

        return redirect('admin/examinations/exam/list')->with('success', 'Exam successfully updated');
    }

    public function exam_delete($id)
    {
        $getRecord = ExamModel::getSingle($id);

        if (!empty($getRecord)) {
            $getRecord->is_delete = 1;  // Mark as deleted
            $getRecord->save();

            return redirect()->back()->with('success', 'Exam successfully deleted');
        } else {
            abort(404);  // If the record is not found, return a 404 error
        }
    }

    public function exam_schedule(Request $request)
    {
        // Assigns the string 'exam_schedule' to the variable $data['header_title']
        $data['getClass'] = ClassModel::getClass();
        $data['getExam'] = ExamModel::getExam();

        $result = [];

        // Check if the class_id is available
        if ($request->has('class_id')) {
            $getSubject = ClassSubjectModel::MySubject($request->get('class_id'));

            foreach ($getSubject as $value) {
                $dataS = [
                    'subject_id' => $value->subject_id,
                    'class_id' => $value->class_id,
                    'subject_name' => $value->subject_name,
                    'subject_type' => $value->subject_type,
                ];

                // Get the exam schedule for the subject
                $ExamSchedule = ExamScheduleModel::getRecordSingle(
                    $request->get('exam_id'),
                    $request->get('class_id'),
                    $value->subject_id
                );

                if (!empty($ExamSchedule)) {
                    $dataS['exam_date'] = $ExamSchedule->exam_date;
                    $dataS['start_time'] = $ExamSchedule->start_time;
                    $dataS['end_time'] = $ExamSchedule->end_time;
                    $dataS['room_number'] = $ExamSchedule->room_number;
                    $dataS['full_marks'] = $ExamSchedule->full_marks;
                    $dataS['passing_mark'] = $ExamSchedule->passing_mark;
                } else {
                    $dataS['exam_date'] = '';
                    $dataS['start_time'] = '';
                    $dataS['end_time'] = '';
                    $dataS['room_number'] = '';
                    $dataS['full_marks'] = '';
                    $dataS['passing_mark'] = '';
                }

                // Add the subject data to the result
                $result[] = $dataS;
            }
        }

        $data['getRecord'] = $result;
        $data['header_title'] = "Exam Schedule";

        // Return the view with the data array passed to it
        return view('admin.examinations.exam_schedule', $data);
    }



    public function exam_schedule_insert(Request $request)
    {


        ExamScheduleModel::deleteRecord($request->exam_id, $request->class_id);
        if (!empty($request->schedule)) {
            foreach ($request->schedule as $schedule) {

                if (!empty($schedule['subject_id']) && !empty($schedule['exam_date']) && !empty($schedule['start_time']) && !empty($schedule['end_time']) && !empty($schedule['room_number']) && !empty($schedule['full_marks']) && !empty($schedule['passing_mark'])) {

                    $exam = new ExamScheduleModel;
                    $exam->exam_id = $request->exam_id;
                    $exam->class_id = $request->class_id;
                    $exam->subject_id = $schedule['subject_id'];
                    $exam->exam_date = $schedule['exam_date'];
                    $exam->start_time = $schedule['start_time'];
                    $exam->end_time = $schedule['end_time'];
                    $exam->room_number = $schedule['room_number'];
                    $exam->full_marks = $schedule['full_marks'];
                    $exam->passing_mark = $schedule['passing_mark'];
                    $exam->created_by = Auth::user()->id;
                    $exam->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Exam Schedule successfully saved');
    }


    public function exam_schedule_delete(Request $request)
    {
        // Validate input
        $request->validate([
            'exam_id' => 'required|integer',
            'class_id' => 'required|integer',
        ]);

        // Delete all schedules for this exam and class
        ExamScheduleModel::where('exam_id', $request->exam_id)
            ->where('class_id', $request->class_id)
            ->delete();

        return redirect()->back()->with('success', 'All exam schedules deleted successfully.');
    }


    public function marks_register(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getExam'] = ExamModel::getExam();
        $data['header_title'] = "Marks Register";

        // Only run this when user has chosen exam and class
        if (!empty($request->get('exam_id')) && !empty($request->get('class_id'))) {
            $data['getSubject'] = ExamScheduleModel::getSubject($request->get('exam_id'), $request->get('class_id'));
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));

            // ✅ Check if results exist
            if (empty($data['getSubject']) || count($data['getSubject']) == 0) {
                return redirect()->back()->with('error', 'No subjects found for this exam and class.');
            }

            if (empty($data['getStudent']) || count($data['getStudent']) == 0) {
                return redirect()->back()->with('error', 'No students found for this class.');
            }
        }

        return view('admin.examinations.marks_register', $data);
    }

    public function marks_register_teacher(Request $request)
    {
        $teacherId = Auth::user()->id;

        // Fetch classes and exams assigned to this teacher
        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup($teacherId);
        $data['getExam'] = ExamScheduleModel::getExamTeacher($teacherId);

        // Initialize empty collections (to avoid Blade errors)
        $data['getSubject'] = collect();
        $data['getStudent'] = collect();

        // Fetch subjects & students when both exam and class are selected
        if ($request->filled('exam_id') && $request->filled('class_id')) {
            $data['getSubject'] = ExamScheduleModel::getSubject(
                $request->exam_id,
                $request->class_id
            );
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }

        $data['header_title'] = "Marks Register";

        return view('teacher.marks_register', $data);
    }


    public function submit_marks_register(Request $request)
    {
        $validation = 0;
        if (!empty($request->mark)) {
            foreach ($request->mark as $mark) {

                $getExamSchedule = ExamScheduleModel::getSingle($mark['id']);
                $full_marks = $getExamSchedule->full_marks;



                $practical = !empty($mark['practical']) ? $mark['practical'] : 0;
                $exam = !empty($mark['exam']) ? $mark['exam'] : 0;

                $full_marks = !empty($mark['full_marks']) ? $mark['full_marks'] : 0;
                $passing_mark = !empty($mark['passing_mark']) ? $mark['passing_mark'] : 0;

                $total_mark =  $practical + $exam;

                if ($full_marks >= $total_mark) {


                    $getMark = MarksRegisterModel::CheckAlreadyMarked($request->student_id, $request->exam_id, $request->class_id, $mark['subject_id']);
                    if (!empty($getMark)) {
                        $save = $getMark;
                    } else {
                        $save = new MarksRegisterModel;
                        $save->created_by = Auth::user()->id;
                    }


                    $save->student_id = $request->student_id;
                    $save->exam_id = $request->exam_id;
                    $save->class_id = $request->class_id;
                    $save->subject_id = $mark['subject_id'];

                    $save->practical = $practical;
                    $save->exam = $exam;

                    $save->full_marks = $full_marks;
                    $save->passing_mark = $passing_mark;

                    $save->total_mark = $total_mark;

                    $save->save();
                } else {
                    $validation = 1;
                }
            }
            if ($validation == 0) {
                $json['message'] = "Mark Register successfully saved";
            } else {
                $json['message'] = "Mark Register successfully saved. Some Subject mark greater than full mark";
            }

            // ✅ Update ranks dynamically
            MarksRegisterModel::calculateClassRanking($request->class_id, $request->exam_id);


            echo json_encode($json);
        }
    }

    public function single_submit_marks_register(Request $request)
    {

        $id = $request->id;
        $getExamSchedule = ExamScheduleModel::getSingle($id);
        $full_marks = $getExamSchedule->full_marks;
        $practical = !empty($request->practical) ? $request->practical : 0;
        $exam = !empty($request->exam) ? $request->exam : 0;
        $total_mark =  $practical + $exam;

        // If both marks are not entered, mark as Absent
        if ($practical == null && $exam == null) {
            $getGrade = 'AB';
        }
        if ($full_marks >= $total_mark) {
            $getMark = MarksRegisterModel::CheckAlreadyMarked($request->student_id, $request->exam_id, $request->class_id, $request->subject_id);
            if (!empty($getMark)) {
                $save = $getMark;
            } else {
                $save = new MarksRegisterModel;
                $save->created_by = Auth::user()->id;
            }

            $save->student_id = $request->student_id;
            $save->exam_id = $request->exam_id;
            $save->class_id = $request->class_id;
            $save->subject_id = $request->subject_id;
            $save->practical = $practical;
            $save->exam = $exam;

            $save->full_marks = $getExamSchedule->full_marks;
            $save->passing_mark = $getExamSchedule->passing_mark;

            $save->total_mark = $total_mark;

            $save->save();

            $json['message'] = "Mark Register successfully saved";
        } else {
            $json['message'] = "Total mark greater than 100";
        }

        // Update ranks dynamically
        MarksRegisterModel::calculateClassRanking($request->class_id, $request->exam_id);
        echo json_encode($json);
    }


    //     public function single_submit_marks_register(Request $request)
    // {
    //     $id = $request->id;
    //     $getExamSchedule = ExamScheduleModel::getSingle($id);

    //     if (!$getExamSchedule) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Exam schedule not found'
    //         ], 404);
    //     }

    //     $full_marks = (float) $getExamSchedule->full_marks;
    //     $practical  = $request->practical !== null && $request->practical !== '' ? (float)$request->practical : 0;
    //     $exam       = $request->exam !== null && $request->exam !== '' ? (float)$request->exam : 0;
    //     $total_mark = $practical + $exam;

    //     // 🟡 If both fields truly empty => Absent
    //     if ($request->practical === null && $request->exam === null) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Student marked as Absent (AB)'
    //         ]);
    //     }

    //     // ❌ If total exceeds allowed marks
    //     if ($total_mark > $full_marks) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Total mark greater than allowed full marks (' . $full_marks . ')'
    //         ], 400);
    //     }

    //     // ✅ Otherwise save or update record
    //     $getMark = MarksRegisterModel::CheckAlreadyMarked(
    //         $request->student_id,
    //         $request->exam_id,
    //         $request->class_id,
    //         $request->subject_id
    //     );

    //     $save = $getMark ?? new MarksRegisterModel;
    //     if (!$getMark) {
    //         $save->created_by = Auth::user()->id;
    //     }

    //     $save->student_id   = $request->student_id;
    //     $save->exam_id      = $request->exam_id;
    //     $save->class_id     = $request->class_id;
    //     $save->subject_id   = $request->subject_id;
    //     $save->practical    = $practical;
    //     $save->exam         = $exam;
    //     $save->full_marks   = $getExamSchedule->full_marks;
    //     $save->passing_mark = $getExamSchedule->passing_mark;
    //     $save->total_mark   = $total_mark;
    //     $save->save();

    //     // 🔄 Update ranking
    //     MarksRegisterModel::calculateClassRanking($request->class_id, $request->exam_id);

    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Mark Register successfully saved'
    //     ]);
    // }


    public function marks_grade()
    {
        $data['getRecord'] = MarksGradeModel::getRecord();
        $data['header_title'] = "Marks Grade";
        return view('admin.examinations.marks_grade.list', $data);
    }
    public function marks_grade_add()
    {
        $data['header_title'] = "Add New Marks Grade";
        return view('admin.examinations.marks_grade.add', $data);
    }
    public function marks_grade_insert(Request $request)
    {
        $mark = new MarksGradeModel;
        $mark->name = trim($request->name);
        $mark->percent_from = trim($request->percent_from);
        $mark->percent_to = trim($request->percent_to);
        $mark->created_by = Auth::user()->id;
        $mark->save();

        return redirect('admin/examinations/marks_grade')->with('success', 'Grade successfully created');
    }

    public function marks_grade_edit($id)
    {
        $data['getRecord'] = MarksGradeModel::getSingle($id);
        $data['header_title'] = "Edit Marks Grade";
        return view('admin.examinations.marks_grade.edit', $data);
    }
    public function marks_grade_update($id, Request $request)
    {
        $mark = MarksGradeModel::getSingle($id);
        $mark->name = trim($request->name);
        $mark->percent_from = trim($request->percent_from);
        $mark->percent_to = trim($request->percent_to);
        $mark->save();

        return redirect('admin/examinations/marks_grade')->with('success', "Marks Grade successfully Updated");
    }

    public function marks_grade_delete($id)
    {
        $mark = MarksGradeModel::getSingle($id);
        $mark->delete();

        return redirect('admin/examinations/marks_grade')->with('success', "Marks Grade successfully deleted");
    }







    //Student side
    public function MyExamTimetable(Request $request)
    {
        // Get the class_id of the authenticated user
        $class_id = Auth::user()->class_id;

        // Fetch exams for the class
        $getExam = ExamScheduleModel::getExam($class_id);
        $result = array();

        // Loop through each exam
        foreach ($getExam as $value) {
            $dataE = array();
            $dataE['name'] = $value->exam_name;

            // Get exam timetable for each exam
            $getExamTimetable = ExamScheduleModel::getExamTimetable($value->exam_id, $class_id);
            $resultS = array();

            // Loop through each subject in the exam timetable
            foreach ($getExamTimetable as $valueS) {
                $dataS = array();
                $dataS['subject_name'] = $valueS->subject_name;
                $dataS['exam_date'] = $valueS->exam_date;
                $dataS['start_time'] = $valueS->start_time;
                $dataS['end_time'] = $valueS->end_time;
                $dataS['room_number'] = $valueS->room_number;
                $dataS['full_marks'] = $valueS->full_marks;
                $dataS['passing_mark'] = $valueS->passing_mark;

                // Add each subject timetable to the result array
                $resultS[] = $dataS;
            }

            // Add the exam timetable to the exam data
            $dataE['timetable'] = $resultS;

            // Add the exam data to the result array
            $result[] = $dataE;
        }

        // Set the data to be passed to the view
        $data['getRecord'] = $result;
        $data['header_title'] = "My Exam Timetable";

        // Return the view with the data array
        return view('student.my_exam_timetable', $data);
    }

    public function myExamResult()
    {
        $result = []; // Store results
        $hasExams = false; // Track if exams exist at all

        // ✅ Get all exams for the logged-in student
        $getExam = MarksRegisterModel::getExam(Auth::user()->id);

        if ($getExam->isEmpty()) {
            return redirect()->back()->with('error', 'No exams found yet.');
        }

        foreach ($getExam as $value) {
            $hasExams = true;

            // ✅ Get exam info
            $examInfo = ExamModel::getSingle($value->exam_id);

            if (!$examInfo) {
                continue; // Skip missing exams
            }

            // ✅ If exam exists but is not published
            if ($examInfo->is_published == 0) {
                // Skip showing results but show friendly message after loop
                continue;
            }

            // ✅ Get subjects for this exam
            $getExamSubject = MarksRegisterModel::getExamSubject($value->exam_id, Auth::user()->id);

            if (empty($getExamSubject)) {
                continue; // Skip if no marks yet
            }

            $data = [];
            $data['exam_name'] = $value->exam_name;
            $data['exam_id'] = $value->exam_id;

            $dataSubject = [];

            foreach ($getExamSubject as $exam) {
                $AllSubjectMarks = $exam['practical'] + $exam['exam'];

                $dataSubject[] = [
                    'subject_name'   => $exam['subject_name'],
                    'practical'      => $exam['practical'],
                    'exam'           => $exam['exam'],
                    'AllSubjectMarks' => $AllSubjectMarks,
                    'full_marks'     => $exam['full_marks'],
                    'passing_mark'   => $exam['passing_mark'],
                    'total_mark'     => $exam['total_mark'],
                    'rank'           => $exam['rank'],
                ];
            }

            $data['subject'] = $dataSubject;
            $result[] = $data;
        }

        // ✅ Handle different cases
        if (!$hasExams) {
            return redirect()->back()->with('error', 'No exams found yet.');
        }

        if (empty($result)) {
            return redirect()->back()->with('error', 'Results are not released yet or marks not uploaded.');
        }

        // ✅ Show published results
        $data['getRecord'] = $result;
        $data['header_title'] = "My Exam Result";

        return view('student.my_exam_result', $data);
    }



    public function myExamResultPrint(Request $request)
    {
        $student_id = $request->student_id;
        $exam_id = $request->exam_id;

        $data = [];
        $data['getStudent'] = User::getSingle($student_id);
        $data['getExam'] = ExamModel::getSingle($exam_id);
        $data['getClass'] = MarksRegisterModel::getClass($exam_id, $student_id);
        $data['getSetting'] = SettingModel::getSingle(); // ✅ this creates $getSetting

        $getExamSubject = MarksRegisterModel::getExamSubject($exam_id, $student_id);

        $dataSubject = [];
        foreach ($getExamSubject as $exam) {
            $AllSubjectMarks = $exam['practical'] + $exam['exam'];

            $dataS = [
                'subject_name' => $exam['subject_name'],
                'practical' => $exam['practical'],
                'exam' => $exam['exam'],
                'AllSubjectMarks' => $AllSubjectMarks,
                'full_marks' => $exam['full_marks'],
                'passing_mark' => $exam['passing_mark'],
                'total_mark' => $exam['total_mark'],
                'rank' => $exam['rank'],
            ];

            $dataSubject[] = $dataS;
        }
        $data['show_watermark'] = in_array(Auth::user()->user_type, [3, 4]);

        $data['getExamMark'] = $dataSubject;

        return view('exam_result_print', $data);
    }


    //teacher side work
    public function MyExamTimetableTeacher()
    {
        $result = array();
        $getClass = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::user()->id);
        foreach ($getClass as $class) {
            $dataC = array();
            $dataC['class_name'] = $class->class_name;

            $getExam = ExamScheduleModel::getExam($class->class_id);
            $examArray = array();
            foreach ($getExam as $exam) {
                $dataE = array();
                $dataE['exam_name'] = $exam->exam_name;

                $getExamTimetable = ExamScheduleModel::getExamTimetable($exam->exam_id, $class->class_id);
                $subjectArray = array();
                foreach ($getExamTimetable as $valueS) {
                    $dataS = array();
                    $dataS['subject_name'] = $valueS->subject_name;
                    $dataS['exam_date'] = $valueS->exam_date;
                    $dataS['start_time'] = $valueS->start_time;
                    $dataS['end_time'] = $valueS->end_time;
                    $dataS['room_number'] = $valueS->room_number;
                    $dataS['full_marks'] = $valueS->full_marks;
                    $dataS['passing_mark'] = $valueS->passing_mark;
                    $subjectArray[] = $dataS;
                }

                $dataE['subject'] = $subjectArray;
                $examArray[] = $dataE;
            }

            $dataC['exam'] = $examArray;
            $result[] = $dataC;
        }

        $data['getRecord'] = $result;
        $data['header_title'] = "My Exam Timetable";
        return view('teacher.my_exam_timetable', $data);
    }

    //Parent Side
    public function ParentMyExamTimetable($student_id)
    {
        $getStudent = User::getSingle($student_id);

        if (!$getStudent || !$getStudent->class_id) {
            return redirect()->back()->with('error', 'Student or class not found.');
        }


        $class_id = $getStudent->class_id;

        $getExam = ExamScheduleModel::getExam($class_id);
        $result = [];
        foreach ($getExam as $value) {
            $dataE = array();
            $dataE['name'] = $value->exam_name;

            $getExamTimetable = ExamScheduleModel::getExamTimetable($value->exam_id, $class_id);
            $results = array();
            foreach ($getExamTimetable as $values) {
                $dataS = array();
                $dataS['subject_name'] = $values->subject_name;
                $dataS['exam_date'] = $values->exam_date;
                $dataS['start_time'] = $values->start_time;
                $dataS['end_time'] = $values->end_time;
                $dataS['room_number'] = $values->room_number;
                $dataS['full_marks'] = $values->full_marks;
                $dataS['passing_mark'] = $values->passing_mark;
                $resultS[] = $dataS;
            }
            $dataE['exam'] = $resultS;
            $result[] = $dataE;
        }

        $data['getRecord'] = $result;
        $data['getStudent'] = $getStudent;
        $data['header_title'] = "Exam Timetable";
        return view('parent.exam_timetable', $data);
    }
    // public function ParentMyExamResult($student_id)
    // {
    //     $getStudent = User::getSingle($student_id);
    //     $result = array(); // Initialize an empty array for storing results

    //     // Get all exams for the logged-in user
    //     $getExam = MarksRegisterModel::getExam($student_id);

    //     // Loop through each exam
    //     foreach ($getExam as $value) {
    //         $data = array();
    //         $data['exam_name'] = $value->exam_name; // Store exam name in the data array
    //         $data['exam_id'] = $value->exam_id;

    //         // Get subjects related to the current exam
    //         $getExamSubject = MarksRegisterModel::getExamSubject($value->exam_id,  $student_id);

    //         $data['getClass'] = MarksRegisterModel::getClass($value->exam_id, $student_id);




    //         $dataSubject = array(); // Initialize an empty array for subjects

    //         // Loop through each subject related to the exam
    //         foreach ($getExamSubject as $exam) {

    //             $AllSubjectMarks = $exam['practical'] + $exam['exam'];
    //             $dataS = array(); // Initialize an empty array for subject data

    //             // Store subject-related information in the data array
    //             $dataS['subject_name'] = $exam['subject_name'];
    //             $dataS['practical'] = $exam['practical'];
    //             $dataS['exam'] = $exam['exam'];
    //             $dataS['AllSubjectMarks'] = $AllSubjectMarks;
    //             $dataS['full_marks'] = $exam['full_marks'];
    //             $dataS['passing_mark'] = $exam['passing_mark'];
    //             $dataS['rank'] = $exam['rank'];

    //             // Add subject data to the subjects array
    //             $dataSubject[] = $dataS;
    //         }

    //         // Add the subjects array to the main data array
    //         $data['subject'] = $dataSubject;

    //         // Store the data array in the results array
    //         $result[] = $data;
    //     }



    //     $data['getStudent'] = $getStudent;
    //     $data['getRecord'] = $result;

    //     $data['header_title'] = "My Exam Result"; // Set the header title
    //     return view('parent.my_exam_result', $data); // Return the view with the data

    // }



    public function ParentMyExamResult($student_id)
    {
        $getStudent = User::getSingle($student_id);
        $result = []; // Store published exam results
        $hasExams = false; // Track if exams exist

        // ✅ Get all exams for this student
        $getExam = MarksRegisterModel::getExam($student_id);

        if ($getExam->isEmpty()) {
            return redirect()->back()->with('error', 'No exams found for this student.');
        }

        foreach ($getExam as $value) {
            $hasExams = true;

            // ✅ Fetch exam record
            $examInfo = ExamModel::getSingle($value->exam_id);

            // ✅ Skip if exam not found or not yet published
            if (!$examInfo || $examInfo->is_published == 0) {
                continue;
            }

            // ✅ Get subjects for this exam
            $getExamSubject = MarksRegisterModel::getExamSubject($value->exam_id, $student_id);

            // ✅ Skip if marks are not yet entered
            if (empty($getExamSubject)) {
                continue;
            }

            $data = [];
            $data['exam_name'] = $value->exam_name;
            $data['exam_id'] = $value->exam_id;

            // ✅ Get class info
            $data['getClass'] = MarksRegisterModel::getClass($value->exam_id, $student_id);

            $dataSubject = [];

            foreach ($getExamSubject as $exam) {
                $AllSubjectMarks = $exam['practical'] + $exam['exam'];

                $dataSubject[] = [
                    'subject_name'   => $exam['subject_name'],
                    'practical'      => $exam['practical'],
                    'exam'           => $exam['exam'],
                    'AllSubjectMarks' => $AllSubjectMarks,
                    'full_marks'     => $exam['full_marks'],
                    'passing_mark'   => $exam['passing_mark'],
                    'rank'           => $exam['rank'],
                ];
            }

            $data['subject'] = $dataSubject;
            $result[] = $data;
        }

        // ✅ Handle cases where no results are published
        if (!$hasExams) {
            return redirect()->back()->with('error', 'No exams found for this student.');
        }

        if (empty($result)) {
            return redirect()->back()->with('error', 'Exam results are not released yet or marks are not uploaded.');
        }

        // ✅ Display results
        $data['getStudent'] = $getStudent;
        $data['getRecord'] = $result;
        $data['header_title'] = "My Exam Result";

        return view('parent.my_exam_result', $data);
    }


    public function class_ranking(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getExam'] = ExamModel::getExam();
        $data['header_title'] = "Class Ranking";

        if (!empty($request->class_id) && !empty($request->exam_id)) {
            $class_id = $request->class_id;
            $exam_id = $request->exam_id;

            // Get total marks per student in this class for the exam
            $marks = MarksRegisterModel::select('student_id')
                ->selectRaw('SUM(total_mark) as total_obtained')
                ->where('class_id', $class_id)
                ->where('exam_id', $exam_id)
                ->groupBy('student_id')
                ->orderByDesc('total_obtained')
                ->get();

            // Ranking logic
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

                // Optionally save rank in database (if you want)
                MarksRegisterModel::where('student_id', $mark->student_id)
                    ->where('exam_id', $exam_id)
                    ->update(['rank' => $mark->rank]);
            }

            $data['marks'] = $marks;
        } else {
            $data['marks'] = [];
        }

        return view('admin.examinations.class_ranking', $data);
    }

    public function class_ranking_teacher(Request $request)
    {

        $teacher_id = Auth::user()->id;

        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup($teacher_id);
        $data['getExam']  = ExamScheduleModel::getExamTeacher($teacher_id);

        $data['header_title'] = "Class Ranking";
        $data['marks'] = [];

        if (!empty($request->class_id) && !empty($request->exam_id)) {
            $data['marks'] = MarksRegisterModel::calculateClassRanking(
                $request->class_id,
                $request->exam_id
            );
        }

        return view('teacher.class_ranking', $data);
    }

    // public function class_ranking_pdf(Request $request)
    // {
    //     $exam_id  = $request->exam_id;
    //     $class_id = $request->class_id;

    //     $data = [];
    //     $data['marks'] = MarksRegisterModel::getClassExamTotals($class_id, $exam_id);
    //     $data['exam_name'] = ExamModel::find($exam_id)->name ?? 'N/A';
    //     $data['class_name'] = ClassModel::find($class_id)->name ?? 'N/A';
    //     $data['getSetting'] = SettingModel::getSingle(); // ✅ for logo + school name
    //     $data['marks'] = MarksRegisterModel::calculateClassRanking($class_id, $exam_id);

    //     $pdf = Pdf::loadView('class_ranking_pdf', $data)->setPaper('a4', 'portrait');

    //     return $pdf->download('Class_Ranking_Report.pdf');
    // }

    public function class_ranking_pdf(Request $request)
    {
        $exam_id  = $request->exam_id;
        $class_id = $request->class_id;

        $data = [];
        $data['exam_name'] = ExamModel::find($exam_id)->name ?? 'N/A';
        $data['class_name'] = ClassModel::find($class_id)->name ?? 'N/A';
        $data['setting'] = SettingModel::getSingle(); // ✅ for logo + school name
        $data['marks'] = MarksRegisterModel::calculateClassRanking($class_id, $exam_id); // Sorted data

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('class_ranking_pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('Class_Ranking_Report.pdf');
    }


    public function publishExam($id)
    {
        $exam = ExamModel::find($id);
        $exam->is_published = 1;
        $exam->save();

        // Optionally send notifications to all students
        // $students = User::where('user_type', 'student')->get();
        // foreach ($students as $student) {
        //     $student->notify(new ExamResultReleased($exam->name));
        // }

        return redirect()->back()->with('success', 'Exam results published successfully!');
    }

    public function unpublishExam($id)
    {
        $exam = ExamModel::find($id);
        $exam->is_published = 0;
        $exam->save();

        return redirect()->back()->with('warning', 'Exam results have been unpublished.');
    }

    public function marksCompletion(Request $request)
    {
        $data = [];

        // 🧾 Dropdown data
        $examList = \App\Models\ExamModel::where('is_delete', 0)->orderBy('name')->get();
        $classList = \App\Models\ClassModel::where('is_delete', 0)->orderBy('name')->get();

        // 🧮 Filter exams if selected
        $examQuery = \App\Models\ExamModel::where('is_delete', 0);
        if (!empty($request->exam_id)) {
            $examQuery->where('id', $request->exam_id);
        }
        $exams = $examQuery->orderBy('id', 'desc')->get();

        foreach ($exams as $exam) {

            // 🎓 Get classes that actually have scheduled subjects for this exam
            $examClasses = \App\Models\ExamScheduleModel::where('exam_id', $exam->id)
                ->select('class_id')
                ->distinct()
                ->get();

            if ($examClasses->isEmpty()) {
                $data[] = [
                    'exam_name'   => $exam->name,
                    'class_name'  => 'N/A',
                    'subjects'    => 0,
                    'students'    => 0,
                    'expected'    => 0,
                    'entered'     => 0,
                    'completion'  => 0,
                    'status'      => 'No Schedule Found',
                    'color'       => 'secondary',
                ];
                continue;
            }

            foreach ($examClasses as $classRef) {

                if (!empty($request->class_id) && $request->class_id != $classRef->class_id) {
                    continue; // filter by class
                }

                $class = \App\Models\ClassModel::find($classRef->class_id);
                if (!$class) continue;

                // 👩‍🎓 Active students in this class
                $studentCount = \App\Models\User::where('class_id', $class->id)
                    ->where('user_type', 3)
                    ->where('is_delete', 0)
                    ->where('status', 0) // ✅ match teacher logic
                    ->count();

                // 📘 Subjects scheduled for this exam & class
                $subjectCount = \App\Models\ExamScheduleModel::where('exam_id', $exam->id)
                    ->where('class_id', $class->id)
                    ->distinct('subject_id')
                    ->count('subject_id');

                // ⛔ Skip if no students or subjects
                if ($studentCount <= 0 || $subjectCount <= 0) continue;

                // 📊 Expected marks entries
                $expected = $studentCount * $subjectCount;

                // ✍️ Entered marks
                $entered = \App\Models\MarksRegisterModel::join('users', 'users.id', '=', 'marks_register.student_id')
                    ->where('marks_register.exam_id', $exam->id)
                    ->where('marks_register.class_id', $class->id)
                    ->where('users.user_type', 3)
                    ->where('users.is_delete', 0)
                    ->where('users.status', 0)
                    ->count('marks_register.id');

                // 📈 Completion %
                $completion = ($expected > 0) ? round(($entered / $expected) * 100, 2) : 0;
                $completion = min($completion, 100);

                // 🟢 Status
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

        return view('admin.examinations.marks_completion', [
            'records'       => $data,
            'header_title'  => 'Marks Completion Dashboard',
            'examList'      => $examList,
            'classList'     => $classList,
            'selectedExam'  => $request->exam_id,
            'selectedClass' => $request->class_id,
        ]);
    }
}
