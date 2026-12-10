 @extends('layouts.app')

 @section('content')
     <div class="content-wrapper">
         <!-- Content Header (Page header) -->
         <div class="content-header">
             <div class="container-fluid">
                 <div class="row mb-2">
                     <div class="col-sm-12">
                         <h1 class="m-0">Dashboard</h1>
                     </div>
                 </div>
             </div>
         </div>
         <!-- /.content-header -->

         <!-- Main content -->
         <section class="content">
             <div class="container-fluid">
                 <!-- Small boxes (Stat box) -->
                 <div class="row">
                     {{-- <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>150</h3>

                                <p>New Orders</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-bag"></i>
                            </div>
                            <a href="{{ url('admin/teacher/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div> --}}

                     <div class="col-lg-3 col-6">
                         <!-- small box -->
                         <div class="small-box bg-success">
                             <div class="inner">
                                 <h3>{{ $TotalStudent }}</h3>

                                 <p>Total Student</p>
                             </div>
                             <div class="icon">
                                 <i class="fas fa-user-graduate"></i>
                             </div>
                             <a href="{{ url('teacher/my_student') }}" class="small-box-footer">More info <i
                                     class="fas fa-arrow-circle-right"></i></a>
                         </div>
                     </div>


                     <div class="col-lg-3 col-6">
                         <!-- small box -->
                         <div class="small-box bg-primary">
                             <div class="inner">
                                 <h3>{{ $TotalSubject }}</h3>

                                 <p>Total Subject</p>
                             </div>
                             <div class="icon">
                                 <i class="fas fa-book-open"></i>
                             </div>
                             <a href="{{ url('teacher/my_class_subject') }}" class="small-box-footer">More info <i
                                     class="fas fa-arrow-circle-right"></i></a>
                         </div>
                     </div>

                     <div class="col-lg-3 col-6">
                         <!-- small box -->
                         <div class="small-box bg-warning">
                             <div class="inner">
                                 <h3>{{ $TotalClass }}</h3>

                                 <p>Total Class</p>
                             </div>
                             <div class="icon">
                                 <i class="fas fa-school"></i>
                             </div>
                             <a href="{{ url('teacher/my_class_subject') }}" class="small-box-footer">More info <i
                                     class="fas fa-arrow-circle-right"></i></a>
                         </div>
                     </div>
                     <div class="col-lg-3 col-6">
                         <!-- small box -->
                         <div class="small-box bg-dark">
                             <div class="inner">
                                 <h3>{{ $TotalNotice }}</h3>

                                 <p>Total Notices</p>
                             </div>
                             <div class="icon">
                                 <i class="fas fa-bullhorn"></i>
                             </div>
                             <a href="{{ url('teacher/my_notice_board') }}" class="small-box-footer">More info <i
                                     class="fas fa-arrow-circle-right"></i></a>
                         </div>
                     </div>

                 </div>

                 <!-- Marks Completion Summary Table -->
                 <div class="card mt-4">
                     <div class="card-header bg-primary text-white">
                         <h3 class="card-title">Marks Completion Summary</h3>
                     </div>
                     <div class="card-body table-responsive p-0">
                         <table class="table table-bordered table-striped text-center">
                             <thead>
                                 <tr>
                                     <th>Exam</th>
                                     <th>Class</th>
                                     <th>Subjects</th>
                                     <th>Students</th>
                                     <th>Expected</th>
                                     <th>Entered</th>
                                     <th>Completion %</th>
                                     <th>Status</th>
                                 </tr>
                             </thead>

                             <tbody>
                                 @forelse ($marksCompletion as $row)
                                     <tr>
                                         <td>{{ $row['exam_name'] }}</td>
                                         <td>{{ $row['class_name'] }}</td>
                                         <td>{{ $row['subjects'] }}</td>
                                         <td>{{ $row['students'] }}</td>
                                         <td>{{ $row['expected'] }}</td>
                                         <td>{{ $row['entered'] }}</td>
                                         <td>
                                             <div class="progress" style="height: 20px;">
                                                 <div class="progress-bar bg-{{ $row['color'] }}"
                                                     style="width: {{ $row['completion'] }}%">
                                                     {{ $row['completion'] }}%
                                                 </div>
                                             </div>
                                         </td>
                                         <td><span class="badge bg-{{ $row['color'] }}">{{ $row['status'] }}</span></td>
                                     </tr>
                                 @empty
                                     <tr>
                                         <td colspan="8">No marks data available</td>
                                     </tr>
                                 @endforelse

                             </tbody>
                         </table>
                     </div>
                 </div>




             </div>
         </section>

     </div>
 @endsection
