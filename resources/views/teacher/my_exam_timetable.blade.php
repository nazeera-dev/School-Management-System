 @extends('layouts.app')

 @section('content')
     <div class="content-wrapper">
         <!-- Content Header (Page header) -->
         <section class="content-header">
             <div class="container-fluid">
                 <div class="row mb-2">
                     <div class="col-sm-6">
                         <h1>My Exam Timetable</h1>
                     </div>
                 </div>
             </div><!-- /.container-fluid -->
         </section>

         <!-- Main content -->
         <section class="content">
             <div class="container-fluid">
                 <div class="row">
                     <div class="col-md-12">


                         @include('layouts._message')

                         @foreach ($getRecord as $value)
                             <h2 style="font-size: 32px; margin-bottom: 15px;">Class : <span
                                     style="color:blue">{{ $value['class_name'] }}</span></h2>

                             @foreach ($value['exam'] as $exam)
                                 <div class="card">

                                     <div class="card-header">
                                         <h3 class="card-title"> Exam Name:<b>{{ $exam['exam_name'] }}</b></h3>
                                     </div><!-- /.card-header -->

                                     <div class="card-body p-0">
                                         <table class="table table-striped">
                                             <thead>
                                                 <tr>
                                                     <th>Subject Name</th>
                                                     <th>Day</th>
                                                     <th>Exam Date</th>
                                                     <th>Start Time</th>
                                                     <th>End Time</th>
                                                     <th>Room Number</th>
                                                     <th>Full Marks</th>
                                                     <th>Passing Marks</th>
                                                 </tr>
                                             </thead>
                                             <tbody>
                                                 @foreach ($exam['subject'] as $values)
                                                     <tr>
                                                         <td>{{ $values['subject_name'] }}</td>
                                                         <td>{{ date('l', strtotime($values['exam_date'])) }}</td>
                                                         <td>{{ date('d-m-y', strtotime($values['exam_date'])) }}</td>
                                                         <td>{{ date('h:i A', strtotime($values['start_time'])) }}</td>
                                                         <td>{{ date('h:i A', strtotime($values['end_time'])) }}</td>
                                                         <td>{{ $values['room_number'] }}</td>
                                                         <td>{{ $values['full_marks'] }}</td>
                                                         <td>{{ $values['passing_mark'] }}</td>
                                                     </tr>
                                                 @endforeach


                                             </tbody>
                                         </table>
                                     </div><!-- /.card-body -->
                                 </div><!-- /.card -->
                             @endforeach
                         @endforeach


                     </div><!-- /.col -->
                 </div><!-- /.row -->
             </div><!-- /.container-fluid -->
         </section><!-- /.content -->
     </div><!-- /.content-wrapper -->
 @endsection
