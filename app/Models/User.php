<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        //'password' => 'hashed',
    ];

    static public function getSingle($id)
    {
        return self::find($id);
    }
    static public function getTotalUser($user_type)
    {
        return self::select('users.id')
            ->where('user_type', '=', $user_type)
            ->where('is_delete', '=', 0)
            ->count();
    }





    static public function SearchUser($search)
    {
        $return = self::select('users.*')
            ->where(function ($query) use ($search) {
                $query->where('users.name', 'like', '%' . $search . '%')
                    ->orWhere('users.last_name', 'like', '%' . $search . '%');
            })
            ->limit(10)
            ->get();

        return $return;
    }


    static public function getAdmin()
    {
        $return = self::select('users.*')
            ->where('user_type', '=', 1)
            ->where('is_delete', '=', 0);
        // Using global helper `request()` to access the input
        if (!empty(request()->get('name'))) {
            $return = $return->where('name', 'like', '%' . request()->get('name') . '%');
        }

        if (!empty(request()->get('email'))) {
            $return = $return->where('email', 'like', '%' . request()->get('email') . '%');
        }

        if (!empty(request()->get('date'))) {
            $return = $return->whereDate('created_at', '=', request()->get('date'));
        }



        $return = $return->orderBy('id', 'desc')
            ->Paginate(3);

        return $return;
    }

    // static public function getTeacher()
    // {
    //     $return = self::select('users.*')
    //         ->where('users.user_type', '=', 2)
    //         ->where('users.is_delete', '=', 0);

    //     // Get the search term
    //     $search = request()->get('search');
    //     if (!empty($search)) {
    //         $return = $return->where(function ($query) use ($search) {
    //             // Search the full name (name + last_name)
    //             $query->Where(DB::raw('LOWER(CONCAT(users.name, " ", users.last_name))'), 'like', '%' . strtolower($search) . '%');

    //             // Dynamically search across other columns in the users table
    //             $columns = DB::getSchemaBuilder()->getColumnListing('users');
    //             foreach ($columns as $column) {
    //                 if (in_array($column, ['id', 'created_at', 'updated_at', 'name', 'last_name', 'email'])) {
    //                     continue;
    //                 }

    //                 $query->orWhere(DB::raw('LOWER(users.' . $column . ')'), 'like', '%' . strtolower($search) . '%');
    //             }
    //         });
    //     }

    //     // Additional filters
    //     if (request()->has('status') && request()->get('status') !== '') {
    //         $return = $return->where('users.status', '=', request()->get('status'));
    //     }


    //     if (!empty(request()->get('gender'))) {
    //         $return = $return->where('users.gender', '=', request()->get('gender'));
    //     }

    //     if (!empty(Request()->get('admission_date'))) {
    //         $return = $return->whereDate('users.admission_date', '=', request()->get('admission_date'));
    //     }

    //     // Pagination

    //     $return = $return->orderBy('users.id', 'desc')
    //         ->Paginate(3);

    //     return $return;
    // }

    static public function getTeacher()
    {
        $return = self::select('users.*')
            ->where('users.user_type', '=', 2)
            ->where('users.is_delete', '=', 0);

        //  Search Filter
        $search = request()->get('search');
        if (!empty($search)) {
            $return = $return->where(function ($query) use ($search) {

                $query->where(DB::raw('LOWER(CONCAT(users.name, " ", users.last_name))'), 'like', '%' . strtolower($search) . '%')
                    ->orWhere(DB::raw('LOWER(users.email)'), 'like', '%' . strtolower($search) . '%')
                    ->orWhere(DB::raw('LOWER(users.gender)'), 'like', '%' . strtolower($search) . '%');

                $columns = DB::getSchemaBuilder()->getColumnListing('users');
                foreach ($columns as $column) {
                    if (in_array($column, ['id', 'created_at', 'updated_at'])) continue;
                    $query->orWhere(DB::raw('LOWER(users.' . $column . ')'), 'like', '%' . strtolower($search) . '%');
                }
            });
        }

        // 🧩 Status Filter
        if (request()->filled('status')) {
            $return = $return->where('users.status', request()->get('status'));
        }

        // 🧩 Gender Filter
        if (!empty(request()->get('gender'))) {
            $return = $return->where('users.gender', request()->get('gender'));
        }

        // 🗓️ Date of Joining Filter
        if (!empty(request()->get('admission_date'))) {
            $return = $return->whereDate('users.admission_date', request()->get('admission_date'));
        }

        return $return->orderBy('users.id', 'desc')->paginate(3);
    }

    static public function getTeacherClass()
    {
        $return = self::select('users.*')
            ->where('users.user_type', '=', 2)
            ->where('users.status', 0)
            ->where('users.is_delete', '=', 0);
        $return = $return->orderBy('users.id', 'desc')
            ->get();

        return $return;
    }

    static public function getTeacherClassWithStatus()
    {
        return self::select('users.*', 'assign_class_teacher.class_id')
            ->leftJoin('assign_class_teacher', function ($join) {
                $join->on('assign_class_teacher.teacher_id', '=', 'users.id')
                    ->where('assign_class_teacher.is_delete', 0);
            })
            ->where('users.user_type', 2)
            ->where('users.status', 0)
            ->where('users.is_delete', 0)
            ->orderBy('users.id', 'desc')
            ->get();
    }



    static public function getStudent()
    {
        $return = self::select('users.*', 'class.name as class_name', 'parent.name as parent_name', 'parent.last_name as parent_last_name')
            ->join('users as parent', 'parent.id', '=', 'users.parent_id', 'left')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', '=', 3)
            ->where('users.is_delete', '=', 0);


        // Get the search term
        $search = request()->get('search');
        if (!empty($search)) {
            $return = $return->where(function ($query) use ($search) {
                // Search the full name (name + last_name)
                $query->orWhere(DB::raw('LOWER(CONCAT(users.name, " ", users.last_name))'), 'like', '%' . strtolower($search) . '%');

                // Include search on the class name (class.name)
                $query->orWhere('class.name', 'like', '%' . strtolower($search) . '%');

                // Dynamically search across other columns in the users table
                $columns = DB::getSchemaBuilder()->getColumnListing('users');  // Get all column names of the 'users' table
                foreach ($columns as $column) {
                    // Skip columns like 'id', 'created_at', 'updated_at', 'name', 'last_name'
                    if (in_array($column, ['id', 'created_at', 'updated_at', 'name', 'last_name'])) {
                        continue;
                    }

                    // Apply case-insensitive search using LOWER() for both column and search term
                    $query->orWhere(DB::raw('LOWER(users.' . $column . ')'), 'like', '%' . strtolower($search) . '%');
                }
            });
        }


        // Additional filters (optional)
        if (!empty(request()->get('class_id'))) {
            $return = $return->where('users.class_id', '=', request()->get('class_id'));
        }

        if (!empty(request()->get('status'))) {
            $return = $return->where('users.status', '=', request()->get('status'));
        }

        if (!empty(request()->get('gender'))) {
            $return = $return->where('users.gender', '=', request()->get('gender'));
        }

        if (!empty(request()->get('religion'))) {
            $return = $return->where('users.religion', '=', request()->get('religion'));
        }
        if (!empty(Request()->get('date_of_birth'))) {
            $return = $return->whereDate('users.date_of_birth', '=', request()->get('date_of_birth'));
        }
        if (!empty(Request()->get('admission_date'))) {
            $return = $return->whereDate('users.admission_date', '=', request()->get('admission_date'));
        }

        $return = $return->orderBy('users.id', 'desc')
            ->Paginate(5);

        return $return;
    }

    public static function getStudentCountByClass()
    {
        return self::where('user_type', 3) // Only students
            ->where('is_delete', 0)
            ->where('status', 1)
            ->whereNotNull('class_id')
            ->select('class_id', DB::raw('COUNT(*) as total_students'))
            ->groupBy('class_id')
            ->pluck('total_students', 'class_id')
            ->toArray();
    }


    static public function getParent()
    {
        $return = self::select('users.*')
            ->where('user_type', '=', 4)
            ->where('is_delete', '=', 0);



        // Get the search term
        $search = request()->get('search');
        if (!empty($search)) {
            $return = $return->where(function ($query) use ($search) {
                // Search the full name (name + last_name)
                $query->orWhere(DB::raw('LOWER(CONCAT(users.name, " ", users.last_name))'), 'like', '%' . strtolower($search) . '%');



                // Dynamically search across other columns in the users table
                $columns = DB::getSchemaBuilder()->getColumnListing('users');  // Get all column names of the 'users' table
                foreach ($columns as $column) {
                    // Skip columns like 'id', 'created_at', 'updated_at', 'name', 'last_name'
                    if (in_array($column, ['id', 'created_at', 'updated_at', 'name', 'last_name'])) {
                        continue;
                    }

                    // Apply case-insensitive search using LOWER() for both column and search term
                    $query->orWhere(DB::raw('LOWER(users.' . $column . ')'), 'like', '%' . strtolower($search) . '%');
                }
            });
        }


        // Additional filters (optional)
        if (!empty(request()->get('status'))) {
            $return = $return->where('users.status', '=', request()->get('status'));
        }

        if (!empty(request()->get('gender'))) {
            $return = $return->where('users.gender', '=', request()->get('gender'));
        }

        $return = $return->orderBy('users.id', 'desc')
            ->Paginate(3);

        return $return;
    }


    static public function getEmailSingle($email)
    {
        return User::where('email', '=', $email)->first();
    }

    static public function getTokenSingle($remember_token)
    {
        return User::where('remember_token', '=', $remember_token)->first();
    }

    public function getProfile()
    {
        if (!empty($this->profile_pic) && file_exists('upload/profile/' . $this->profile_pic)) {
            return url('upload/profile/' . $this->profile_pic);
        } else {
            return url('upload/profile/user.png');
        }
    }
    public function getProfileDirect()
    {
        if (!empty($this->profile_pic) && file_exists('upload/profile/' . $this->profile_pic)) {
            return url('upload/profile/' . $this->profile_pic);
        } else {
            return url('upload/profile/user.png');
        }
    }

    // In User model
    public static function getReligion()
    {
        return self::whereNotNull('religion') // Filter out null values
            ->where('religion', '!=', '') // Filter out empty values
            ->distinct()
            ->pluck('religion'); // Get unique religions
    }
    //     static public function getParent()
    // {
    //     $return = self::select('parent.*')
    //             ->where('is_delete', '=', 0);



    //             // Get the search term
    //             $search = request()->get('search');
    //             if (!empty($search)) {
    //                 $return = $return->where(function($query) use ($search) {
    //                     // Search the full name (name + last_name)
    //                     $query->orWhere(DB::raw('LOWER(CONCAT(parent.name, " ", parent.last_name))'), 'like', '%' . strtolower($search) . '%');



    //                     // Dynamically search across other columns in the users table
    //                     $columns = DB::getSchemaBuilder()->getColumnListing('parent');  // Get all column names of the 'users' table
    //                     foreach ($columns as $column) {
    //                         // Skip columns like 'id', 'created_at', 'updated_at', 'name', 'last_name'
    //                         if (in_array($column, ['id', 'created_at', 'updated_at', 'name', 'last_name'])) {
    //                             continue;
    //                         }

    //                         // Apply case-insensitive search using LOWER() for both column and search term
    //                         $query->orWhere(DB::raw('LOWER(parent.' . $column . ')'), 'like', '%' . strtolower($search) . '%');
    //                     }
    //                 });
    //             }


    //           // Additional filters (optional)


    //             if (!empty(request()->get('status'))) {
    //                 $return = $return->where('parent.status', '=', request()->get('status'));
    //             }

    //             if (!empty(request()->get('gender'))) {
    //                 $return = $return->where('parent.gender', '=', request()->get('gender'));
    //             }

    //     $return = $return->orderBy('parent.id', 'desc')
    //              ->Paginate(3);

    //     return $return;

    // }


    // static public function getSearchStudent()
    // {

    //     if (!empty(request()->get('id')) || !empty(request()->get('name')) || !empty(request()->get('last_name')) || !empty(request()->get('email'))) {

    //         $return = self::select('users.*', 'class.name as class_name', 'parent.name as parent_name')
    //             ->join('users as parent', 'parent.id', '=', 'users.parent_id', 'left')
    //             ->join('class', 'class.id', '=', 'users.class_id', 'left')
    //             ->where('users.user_type', '=', 3)
    //             ->where('users.is_delete', '=', 0);

    //         if (!empty(request()->get('id'))) {
    //             $return = $return->where('users.id', '=', request()->get('id'));
    //         }

    //         if (!empty(request()->get('name'))) {
    //             $return = $return->where('users.name', 'like', '%' . request()->get('name') . '%');
    //         }

    //         if (!empty(request()->get('last_name'))) {
    //             $return = $return->where('users.last_name', 'like', '%' . request()->get('last_name') . '%');
    //         }

    //         if (!empty(request()->get('email'))) {
    //             $return = $return->where('users.email', 'like', '%' . request()->get('email') . '%');
    //         }
    //         if (!empty(request()->get('class_id'))) {
    //             $return = $return->where('users.class_id', request()->get('class_id'));
    //         }

    //         // Sorting and limiting results
    //         $return = $return->orderBy('users.id', 'desc')
    //             ->limit(50)
    //             ->get();

    //         return $return;
    //     }
    // }

    static public function getSearchStudent()
    {
        // ✅ If no filters, return an empty collection
        if (
            empty(request()->get('id')) &&
            empty(request()->get('name')) &&
            empty(request()->get('last_name')) &&
            empty(request()->get('email')) &&
            empty(request()->get('class_id'))
        ) {
            return collect(); // Safe empty collection
        }

        // ✅ Build the query
        $return = self::select('users.*', 'class.name as class_name', 'parent.name as parent_name')
            ->leftJoin('users as parent', 'parent.id', '=', 'users.parent_id')
            ->leftJoin('class', 'class.id', '=', 'users.class_id')
            ->where('users.user_type', 3)
            ->where('users.is_delete', 0);

        // 🔍 Apply filters
        if (!empty(request()->get('id'))) {
            $return->where('users.id', request()->get('id'));
        }

        if (!empty(request()->get('name'))) {
            $return->where('users.name', 'like', '%' . request()->get('name') . '%');
        }

        if (!empty(request()->get('last_name'))) {
            $return->where('users.last_name', 'like', '%' . request()->get('last_name') . '%');
        }

        if (!empty(request()->get('email'))) {
            $return->where('users.email', 'like', '%' . request()->get('email') . '%');
        }

        if (!empty(request()->get('class_id'))) {
            $return->where('users.class_id', request()->get('class_id'));
        }

        // 📑 Sort + limit + get
        return $return->orderBy('users.id', 'desc')
            ->limit(50)
            ->get();
    }


    static public function getMyStudentCount($parent_id)
    {
        $return = self::select('users.id')
            ->join('users as parent', 'parent.id', '=', 'users.parent_id')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', '=', 3)
            ->where('users.parent_id', '=', $parent_id)
            ->where('users.is_delete', '=', 0)
            ->count();

        return $return;
    }
    static public function getMyStudent($parent_id)
    {
        $return = self::select('users.*', 'class.name as class_name', 'parent.name as parent_name')
            ->join('users as parent', 'parent.id', '=', 'users.parent_id')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', '=', 3)
            ->where('users.parent_id', '=', $parent_id)
            ->where('users.is_delete', '=', 0)
            ->orderBy('users.id', 'desc')
            ->get();

        return $return;
    }

    public static function getMyParent($student_id)
    {
        $return = self::select('parent.*', 'class.name as class_name', 'student.name as student_name')
            ->from('users as student')
            ->join('users as parent', 'parent.id', '=', 'student.parent_id')
            ->join('class', 'class.id', '=', 'student.class_id', 'left')
            ->where('student.user_type', '=', 3) // 3 = student
            ->where('student.id', '=', $student_id)
            ->where('student.is_delete', '=', 0)
            ->get();

        return $return;
    }


    static public function getTeacherStudent($teacher_id)
    {
        $return = self::select('users.*', 'class.name as class_name')
            ->join('class', 'class.id', '=', 'users.class_id')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'class.id')
            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->where('users.user_type', '=', 3)
            ->where('users.status', '=', 0)
            ->where('users.is_delete', '=', 0);

        $return = $return->orderBy('users.id', 'desc')
            ->groupBy('users.id')
            ->paginate(20);

        return $return;
    }

    static public function getTeacherStudentCountByClass($teacher_id)
    {
        return self::join('class', 'class.id', '=', 'users.class_id')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'class.id')
            ->where('assign_class_teacher.teacher_id', $teacher_id)
            ->where('assign_class_teacher.status', 0)
            ->where('assign_class_teacher.is_delete', 0)
            ->where('users.user_type', 3)
            ->where('users.status', 0)
            ->where('users.is_delete', 0)
            ->select('class.id as class_id', 'class.name as class_name', DB::raw('COUNT(users.id) as total_students'))
            ->groupBy('class.id', 'class.name')
            ->pluck('total_students', 'class_name')
            ->toArray();
    }




    // static public function getStudentClass($class_id)
    // {
    //     return self::select('users.*')
    //         ->where('users.user_type', '=', 3)
    //         ->where('users.is_delete', '=', 0)
    //         ->where('users.class_id', '=', $class_id)
    //         ->orderBy('users.id', 'desc')
    //         ->get();
    // }

    // public static function getMyClassSubjectCount($teacher_id)
    // {
    //     return AssignClassTeacherModel::select('assign_class_teacher.id')
    //         ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
    //         ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
    //         ->join('subject', 'subject.id', '=', 'class_subject.subject_id')
    //         ->where('assign_class_teacher.is_delete', 0)
    //         ->where('assign_class_teacher.status', 0)
    //         ->where('subject.status', 0)
    //         ->where('subject.is_delete', 0)
    //         ->where('class_subject.status', 0)
    //         ->where('class_subject.is_delete', 0)
    //         ->where('assign_class_teacher.teacher_id', $teacher_id)
    //         ->count();
    // }
    public static function getTeacherStudentCount($teacher_id)
    {
        return self::join('class', 'class.id', '=', 'users.class_id')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'class.id')
            ->where('assign_class_teacher.teacher_id', $teacher_id)
            ->where('assign_class_teacher.status', 0)
            ->where('assign_class_teacher.is_delete', 0)
            ->where('users.user_type', 3) // 3 = Student
            ->where('users.is_delete', 0)
            ->distinct('users.id') // ensures unique students even if teacher handles multiple subjects
            ->count('users.id');
    }





    static public function getUser($user_type)
    {
        return self::select('users.*')
            ->where('user_type', '=', $user_type)
            ->where('is_delete', '=', 0)
            ->get();
    }


    static public function getStudentClass($class_id)
    {
        return self::select('users.id', 'users.name', 'users.last_name', 'users.roll_number')
            ->where('users.user_type', '=', 3)
            ->where('users.is_delete', '=', 0)
            ->where('users.class_id', '=', $class_id)
            ->orderBy('users.id', 'desc')
            ->get();
    }

    static public function getAttendance($student_id, $class_id, $attendance_date)
    {
        return StudentAttendanceModel::CheckAlreadyAttendance($student_id, $class_id, $attendance_date);
    }

    public static function getMyStudentIds($parent_id)
    {
        $return = self::select('users.id')
            ->join('users as parent', 'parent.id', '=', 'users.parent_id')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', '=', 3)
            ->where('users.parent_id', '=', $parent_id)
            ->where('users.is_delete', '=', 0)
            ->orderBy('users.id', 'desc')
            ->get();

        $student_ids = array();
        foreach ($return as $value) {
            $student_ids[] = $value->id;
        }

        return $student_ids;
    }

    public static function getMyStudentClassIds($parent_id)
    {
        $return = self::select('users.class_id')
            ->join('users as parent', 'parent.id', '=', 'users.parent_id')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', '=', 3)
            ->where('users.parent_id', '=', $parent_id)
            ->where('users.is_delete', '=', 0)
            ->orderBy('users.id', 'desc')
            ->get();

        $Class_ids = array();
        foreach ($return as $value) {
            $Class_ids[] = $value->Class_ids;
        }

        return $Class_ids;
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }
}
