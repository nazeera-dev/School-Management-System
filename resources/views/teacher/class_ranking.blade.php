 @extends('layouts.app')

 @section('content')
     <div class="content-wrapper">
         <section class="content-header">
             <div class="container-fluid">
                 <h1>Class Ranking</h1>
             </div>
         </section>

         <section class="content">
             <div class="container-fluid">

                 <div class="card">
                     <div class="card-header">
                         <h3 class="card-title">Search Class Ranking</h3>
                     </div>

                     <form method="get" action="">
                         <div class="card-body">
                             <div class="row">

                                 <div class="form-group col-md-3">
                                     <label>Exam</label>
                                     <select name="exam_id" class="form-control">
                                         <option value="">Select</option>
                                         @foreach ($getExam as $exam)
                                             <option value="{{ $exam->exam_id }}">{{ $exam->exam_name }}</option>
                                         @endforeach
                                     </select>

                                 </div>

                                 <div class="form-group col-md-3">
                                     <label>Class</label>
                                     <select class="form-control" name="class_id" required>
                                         <option value="">Select</option>
                                         @foreach ($getClass as $class)
                                             <option {{ Request::get('class_id') == $class->class_id ? 'selected' : '' }}
                                                 value="{{ $class->class_id }}">{{ $class->class_name }}</option>
                                         @endforeach
                                     </select>
                                 </div>

                                 <div class="form-group col-md-3">
                                     <button class="btn btn-primary" type="submit"
                                         style="margin-top: 30px;">Search</button>
                                     <a href="{{ url('teacher/class_ranking') }}" class="btn btn-success"
                                         style="margin-top: 30px;">Reset</a>
                                 </div>

                             </div>
                         </div>
                     </form>
                 </div>

                 @if (!empty($marks) && count($marks) > 0)
                     <div class="card">
                         <div class="card-header">
                             <h3 class="card-title">Ranking Results</h3>
                             <a href="{{ url('teacher/class_ranking/pdf?exam_id=' . Request::get('exam_id') . '&class_id=' . Request::get('class_id')) }}"
                                 class="btn btn-danger float-right" target="_blank">
                                 Download PDF
                             </a>
                         </div>
                         <div class="card-body p-0" style="overflow:auto;">

                             <table class="table table-bordered table-striped">
                                 <thead>
                                     <tr>
                                         <th>Rank</th>
                                         <th>Student Name</th>
                                         <th>Total Marks</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     @foreach ($marks as $mark)
                                         @php
                                             $student = \App\Models\User::find($mark->student_id);
                                         @endphp
                                         <tr>
                                             <td><b>{{ $mark->rank }}</b></td>
                                             <td>{{ $student->name }} {{ $student->last_name }}</td>
                                             <td>{{ $mark->total_obtained }}</td>
                                         </tr>
                                     @endforeach
                                 </tbody>
                             </table>
                         </div>
                     </div>
                 @endif

             </div>
         </section>
     </div>
 @endsection
