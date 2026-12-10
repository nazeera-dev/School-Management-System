<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksGradeModel extends Model
{
    use HasFactory;
    protected $table = 'marks_grade';

    static public function getSingle($id)
    {
        return self::find($id);
    }

    static public function getRecord()
    {
        return MarksGradeModel::select('marks_grade.*', 'users.name as created_name')
            ->join('users', 'users.id', '=', 'marks_grade.created_by')
            ->get();
    }

    static public function getGrade($totalMark)
    {
        $return = MarksGradeModel::select('marks_grade.*')
            ->where('percent_from', '<=', $totalMark)
            ->where('percent_to', '>=', $totalMark)
            ->first();

        return !empty($return->name) ? $return->name : '';
    }
}
