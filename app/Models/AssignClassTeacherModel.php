<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AssignClassTeacherModel extends Model
{
    use HasFactory;

    protected $table = 'assign_class_teacher';

    static public function getSingle($id)
    {
        return self::find($id);
    }

    static public function getRecord()
    {
        $return = self::select('assign_class_teacher.*', 'class.name as class_name', 'teacher.name as teacher_name',  'teacher.last_name as teacher_lastname',  'teacher.email as teacher_email',  'users.name as created_by_name')
            ->join('users as teacher', 'teacher.id', '=', 'assign_class_teacher.teacher_id')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->join('users', 'users.id', '=', 'assign_class_teacher.created_by');
        // Apply search filter if a search term is present

        $search = request()->get('search');
        if (!empty($search)) {
            $return = $return->where(function ($query) use ($search) {
                // ✅ first condition must be "where"
                $query->where(DB::raw('LOWER(CONCAT(teacher.name, " ", teacher.last_name))'), 'like', '%' . strtolower($search) . '%')
                    ->orWhere(DB::raw('LOWER(users.email)'), 'like', '%' . strtolower($search) . '%')
                    ->orWhere(DB::raw('LOWER(users.gender)'), 'like', '%' . strtolower($search) . '%')
                    ->orWhere(DB::raw('LOWER(class.name)'), 'like', "%$search%")
                    ->orWhere(DB::raw('LOWER(users.name)'), 'like', "%$search%") // Example: Searching across teacher name, class, created by name
                    // Allow searching by Active or Inactive status
                    ->orWhere(DB::raw('LOWER(CASE WHEN assign_class_teacher.status = 0 THEN "active" ELSE "inactive" END)'), 'like', "%$search%");
                $columns = DB::getSchemaBuilder()->getColumnListing('users');
                foreach ($columns as $column) {
                    if (in_array($column, ['id', 'created_at', 'updated_at'])) continue;
                    $query->orWhere(DB::raw('LOWER(users.' . $column . ')'), 'like', '%' . strtolower($search) . '%');
                }
            });
        }

        // Apply additional filters (class, status, date)
        if (!empty(request()->get('class_id'))) {
            $return = $return->where('assign_class_teacher.class_id', '=', request()->get('class_id'));
        }



        if (!empty(request()->get('status'))) {
            $status = (request()->get('status') == 100) ? 0 : 1;
            $return = $return->where('assign_class_teacher.status', '=', $status);
        }

        if (!empty(request()->get('date'))) {
            $return = $return->whereDate('assign_class_teacher.created_at', '=', request()->get('date'));
        }

        $return = $return->where('assign_class_teacher.is_delete', '=', 0)
            ->orderBy('assign_class_teacher.id', 'desc')
            ->paginate(100);

        return $return;
    }

    static public function getAlreadyFirst($class_id, $teacher_id)
    {
        return self::where('class_id', '=', $class_id)
            ->where('teacher_id', '=', $teacher_id)
            ->first();
    }

    static public function getAssignTeacherID($class_id)
    {
        return self::where('class_id', '=', $class_id)
            ->where('is_delete', '=', 0)
            ->get();
    }

    static public function deleteTeacher($class_id)
    {
        return self::where('class_id', '=', $class_id)
            ->delete();
    }

    static public function getMyClassSubject($teacher_id)
    {
        return  self::select('assign_class_teacher.*', 'class.name as class_name', 'subject.name as subject_name', 'subject.type as subject_type')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
            ->join('subject', 'subject.id', '=', 'class_subject.subject_id')
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('subject.status', '=', 0)
            ->where('subject.is_delete', '=', 0)
            ->where('class_subject.status', '=', 0)
            ->where('class_subject.is_delete', '=', 0)

            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->get();
    }

    static public function getMyClassSubjectCount($teacher_id)
    {
        return  AssignClassTeacherModel::select('assign_class_teacher.id')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
            ->join('subject', 'subject.id', '=', 'class_subject.subject_id')
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('subject.status', '=', 0)
            ->where('subject.is_delete', '=', 0)
            ->where('class_subject.status', '=', 0)
            ->where('class_subject.is_delete', '=', 0)

            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->count();
    }
    // static public function getMyClassSubjectGroupTeacher($teacher_id)
    // {
    //     return AssignClassTeacherModel::select('assign_class_teacher.*', 'class.name as class_name', 'class.id as class_id')
    //         ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
    //         ->where('assign_class_teacher.is_delete', '=', 0)
    //         ->where('assign_class_teacher.status', '=', 0)
    //         ->where('subject.status', '=', 0)
    //         ->where('subject.is_delete', '=', 0)
    //         ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
    //         ->groupBy('assign_class_teacher.class_id')
    //         ->get();
    // }


    static public function getMyClassSubjectGroupCount($teacher_id)
    {
        return AssignClassTeacherModel::select('assign_class_teacher.id')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)

            ->count();
    }
    static public function getMyClassSubjectGroup($teacher_id)
    {
        return AssignClassTeacherModel::select('assign_class_teacher.*', 'class.name as class_name', 'class.id as class_id')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->groupBy('assign_class_teacher.class_id')
            ->get();
    }
}
