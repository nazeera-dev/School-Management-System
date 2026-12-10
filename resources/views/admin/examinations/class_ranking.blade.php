 @extends('layouts.app')

 @section('content')
     <div class="content-wrapper">
         <section class="content-header">
             <div class="container-fluid">
                 <div class="row mb-2">
                     <div class="col-sm-6">
                         <h1>Class Ranking</h1>
                     </div>
                     <div class="col-sm-6 text-right">
                         <a href="{{ url('/admin/examinations/marks_register') }}" class="btn btn-primary">Back to Marks
                             Register</a>
                     </div>
                 </div>
             </div>
         </section>

         <section class="content">
             <div class="container-fluid">
                 <div class="row">
                     <div class="col-md-12">

                         <!-- Search Card -->
                         <div class="card">
                             <div class="card-header">
                                 <h3 class="card-title">Search Ranking</h3>
                             </div>
                             <form method="get" action="">
                                 <div class="card-body">
                                     <div class="row">
                                         <div class="form-group col-md-3">
                                             <label>Exam</label>
                                             <select class="form-control" name="exam_id" required>
                                                 <option value="">Select</option>
                                                 @foreach ($getExam as $exam)
                                                     <option value="{{ $exam->id }}"
                                                         {{ Request::get('exam_id') == $exam->id ? 'selected' : '' }}>
                                                         {{ $exam->name }}
                                                     </option>
                                                 @endforeach
                                             </select>
                                         </div>

                                         <div class="form-group col-md-3">
                                             <label>Class</label>
                                             <select class="form-control" name="class_id" required>
                                                 <option value="">Select</option>
                                                 @foreach ($getClass as $class)
                                                     <option value="{{ $class->id }}"
                                                         {{ Request::get('class_id') == $class->id ? 'selected' : '' }}>
                                                         {{ $class->name }}
                                                     </option>
                                                 @endforeach
                                             </select>
                                         </div>

                                         <div class="form-group col-md-3">
                                             <button class="btn btn-primary" type="submit"
                                                 style="margin-top: 30px;">Search</button>
                                             <a href="{{ url('admin/examinations/class_ranking') }}" class="btn btn-success"
                                                 style="margin-top: 30px;">Reset</a>
                                         </div>
                                     </div>
                                 </div>
                             </form>
                         </div>

                         <!-- Ranking Results -->
                         @if (!empty($marks))
                             <div class="card">
                                 <div class="card-header">
                                     <h3 class="card-title">Ranking Results</h3>
                                     <a href="{{ url('admin/class_ranking/pdf?exam_id=' . Request::get('exam_id') . '&class_id=' . Request::get('class_id')) }}"
                                         class="btn btn-danger  float-right" target="_blank">
                                         Download PDF
                                     </a>

                                 </div>
                                 <div class="card-body p-0" style="overflow:auto;">
                                     <table class="table table-striped">
                                         <thead class="table-dark">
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
                                                 <tr
                                                     @if ($mark->rank == 1) style="background-color:#fff6b2;font-weight:bold;" @endif>
                                                     <td>{{ $mark->rank }}</td>
                                                     <td>{{ $student->name ?? 'Unknown' }}</td>
                                                     <td>{{ $mark->total_obtained }}</td>
                                                 </tr>
                                             @endforeach
                                         </tbody>
                                     </table>
                                 </div>
                             </div>
                         @endif

                     </div>
                 </div>
             </div>
         </section>
     </div>
 @endsection
