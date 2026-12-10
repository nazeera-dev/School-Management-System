<?php

namespace App\Exports;

use App\Models\StudentAttendanceModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportAttendance implements FromCollection, WithMapping, WithHeadings
{
    /**
     * Fetch attendance data (without pagination)
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Fetch all attendance records (modify if filtering needed)
        return StudentAttendanceModel::getRecord();
    }

    /**
     * Map each record for Excel export
     *
     * @param mixed $value
     * @return array
     */
    public function map($value): array
    {
        // Combine student name
        $student_name = $value->student_name . ' ' . $value->student_name_last;

        // Convert attendance type
        $attendance_type = '';
        if ($value->attendance_type == 1) {
            $attendance_type = 'Present';
        } elseif ($value->attendance_type == 2) {
            $attendance_type = 'Late';
        } elseif ($value->attendance_type == 3) {
            $attendance_type = 'Absent';
        }

        return [

            $value->student_id,
            $student_name,
            $value->class_name,
            $attendance_type,
            date('d-m-Y', strtotime($value->attendance_date)),
            $value->created_name,
            date('d-m-Y', strtotime($value->created_at)),
        ];
    }

    /**
     * Define column headings
     *
     * @return array
     */
    public function headings(): array
    {
        return [

            'Student ID',
            'Student Name',
            'Class Name',
            'Attendance Type',
            'Attendance Date',
            'Created By',
            'Created Date',
        ];
    }
}
