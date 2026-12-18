  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
          <li class="nav-item">
              <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
          <!-- Messages Dropdown Menu -->
          <li class="nav-item dropdown">

              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                  <a href="#" class="dropdown-item">
                      <!-- Message Start -->
                      <div class="media">
                          <img src="{{ asset('dist/img/user1-128x128.jpg') }}" alt="User Avatar"
                              class="img-size-50 mr-3 img-circle">
                          <div class="media-body">
                              <h3 class="dropdown-item-title">
                                  Brad Diesel
                                  <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                              </h3>
                              <p class="text-sm">Call me whenever you can...</p>
                              <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                          </div>
                      </div>
                      <!-- Message End -->
                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="#" class="dropdown-item">
                      <!-- Message Start -->
                      <div class="media">
                          <img src="{{ asset('dist/img/user8-128x128.jpg') }}" alt="User Avatar"
                              class="img-size-50 img-circle mr-3">
                          <div class="media-body">
                              <h3 class="dropdown-item-title">
                                  John Pierce
                                  <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                              </h3>
                              <p class="text-sm">I got your message bro</p>
                              <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                          </div>
                      </div>
                      <!-- Message End -->
                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="#" class="dropdown-item">
                      <!-- Message Start -->
                      <div class="media">
                          <img src="{{ asset('dist/img/user3-128x128.jpg') }}" alt="User Avatar"
                              class="img-size-50 img-circle mr-3">
                          <div class="media-body">
                              <h3 class="dropdown-item-title">
                                  Nora Silvester
                                  <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                              </h3>
                              <p class="text-sm">The subject goes here</p>
                              <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                          </div>
                      </div>
                      <!-- Message End -->
                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
              </div>
          </li>

          <li class="nav-item">
              <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                  <i class="fas fa-expand-arrows-alt"></i>
              </a>
          </li>
          <!-- #region -->
      </ul>
  </nav>
  <!-- /.navbar -->


  <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      {{-- <a href="javascript:;" class="brand-link" style="text-align:center;">
          <span class="brand-text font-weight-light">Student Management System
              {{ $getRecord->logo }}</span>
      </a> --}}

      <a href="javascript:;" class="brand-link">
          @php($setting = \App\Models\SettingModel::getSingle())

          @if (!empty($setting?->logo))
              <img src="{{ url('upload/setting/' . $setting->logo) }}" alt="School Logo"
                  class="brand-image brand-image-center">
          @endif

          <span class="brand-text d-block mt-2">
              {{ $setting->school_name ?? 'Student Management System' }}
          </span>
      </a>

      <style>
          /* AdminLTE sets .brand-image { float:left; ... } */
          .brand-image-center {
              float: none !important;
              display: block;
              margin: 0 auto !important;
              max-height: 64px;
              width: auto;
          }

          .brand-link {
              text-align: center !important;
          }
      </style>


      <!-- Sidebar -->
      <div class="sidebar" style="overflow-y: auto; height: calc(100vh - 100px);">
          <!-- Sidebar user panel (optional) -->
          <div class="user-panel mt-1 pb-1 mb-1 d-flex">
              <div class="image">
                  <img style="height:40px; width: 40px;" src="{{ Auth::user()->getProfileDirect() }}"
                      class="img-circle elevation-2" alt="{{ Auth::user()->name }}">
              </div>
              <div class="info">
                  <a href="#" class="d-block">{{ Auth::user()->name }}</a>
              </div>
          </div>

          <!-- Sidebar Menu -->
          <nav class="mt-2">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                  data-accordion="false">

                  @if (Auth::user()->user_type == 1)
                      <li class="nav-item">
                          <a href="{{ url('admin/dashboard') }}"
                              class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                              <i class="nav-icon fas fa-tachometer-alt"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('admin/admin/list') }}"
                              class="nav-link @if (Request::segment(2) == 'admin') active @endif">
                              <i class="nav-icon fas fa-user-shield"></i>
                              <p>Admin</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('admin/principal/list') }}"
                              class="nav-link @if (Request::segment(2) == 'principal') active @endif">
                              <i class="nav-icon fas fa-chalkboard-teacher"></i>
                              <p>principal</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('admin/teacher/list') }}"
                              class="nav-link @if (Request::segment(2) == 'teacher') active @endif">
                              <i class="nav-icon fas fa-chalkboard-teacher"></i>
                              <p>Teacher</p>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a href="{{ url('admin/student/list') }}"
                              class="nav-link @if (Request::segment(2) == 'student') active @endif">
                              <i class="nav-icon fas fa-user-graduate"></i>
                              <p>Student</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('admin/parent/list') }}"
                              class="nav-link @if (Request::segment(2) == 'parent') active @endif">
                              <i class="nav-icon far fa-user"></i>
                              <p>Parent</p>
                          </a>
                      </li>

                      <li class="nav-item @if (Request::segment(2) == 'class' ||
                              Request::segment(2) == 'subject' ||
                              Request::segment(2) == 'assign_subject' ||
                              Request::segment(2) == 'assign_class_teacher') menu-is-opening menu-open @endif">

                          <a href="#" class="nav-link  @if (Request::segment(2) == 'class' ||
                                  Request::segment(2) == 'subject' ||
                                  Request::segment(2) == 'assign_subject' ||
                                  Request::segment(2) == 'assign_class_teacher') active @endif">
                              <i class="nav-icon fas fa-school"></i>
                              <p>
                                  Academics
                                  <i class="fas fa-angle-left right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('admin/class/list') }}"
                                      class="nav-link  @if (Request::segment(2) == 'class') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Class</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ url('admin/subject/list') }}"
                                      class="nav-link  @if (Request::segment(2) == 'subject') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Subject</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ url('admin/assign_subject/list') }}"
                                      class="nav-link  @if (Request::segment(2) == 'assign_subject') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Assign Subject</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ url('admin/assign_class_teacher/list') }}"
                                      class="nav-link  @if (Request::segment(2) == 'assign_class_teacher') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Assign Class Teacher</p>
                                  </a>
                              </li>
                          </ul>
                      </li>

                      <li class="nav-item @if (Request::segment(2) == 'attendance') menu-is-opening menu-open @endif">
                          <a href="#" class="nav-link @if (Request::segment(2) == 'attendance') active @endif">
                              <i class="nav-icon fas fa-calendar-check"></i>
                              <p>
                                  Attendance
                                  <i class="fas fa-angle-left right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('admin/attendance/student') }}"
                                      class="nav-link @if (Request::segment(3) == 'student') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Student Attendance</p>
                                  </a>
                              </li>
                          </ul>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('admin/attendance/report') }}"
                                      class="nav-link @if (Request::segment(3) == 'report') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Attendance Report</p>
                                  </a>
                              </li>
                          </ul>
                      </li>




                      <li class="nav-item @if (Request::segment(2) == 'examinations') menu-is-opening menu-open @endif">
                          <a href="#" class="nav-link @if (Request::segment(2) == 'examinations') active @endif">
                              <i class="nav-icon fas fa-file-signature"></i>
                              <p>
                                  Examinations
                                  <i class="fas fa-angle-left right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('admin/examinations/exam/list') }}"
                                      class="nav-link @if (Request::segment(3) == 'exam') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Exam</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ url('admin/examinations/marks_grade') }}"
                                      class="nav-link @if (Request::segment(3) == 'marks_grade') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Marks Grade</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ url('admin/examinations/exam_schedule') }}"
                                      class="nav-link @if (Request::segment(3) == 'exam_schedule') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Exam Schedule</p>
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="{{ url('admin/examinations/marks_register') }}"
                                      class="nav-link @if (Request::segment(3) == 'marks_register') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Marks Register</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ url('admin/examinations/class_ranking') }}"
                                      class="nav-link @if (Request::segment(3) == 'class_ranking') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Marks Ranking</p>
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="{{ url('admin/examinations/marks_completion') }}" class="nav-link">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Marks Completion</p>
                                  </a>
                              </li>

                          </ul>
                      </li>



                      <li class="nav-item @if (Request::segment(2) == 'communicate') menu-is-opening  menu-open @endif">
                          <a href="#" class="nav-link @if (Request::segment(2) == 'communicate') active @endif">
                              <i class="nav-icon fas fa-comments"></i>
                              <p>
                                  Communicate
                                  <i class="fas fa-angle-left right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('admin/communicate/notice_board') }}"
                                      class="nav-link @if (Request::segment(3) == 'notice_board') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Notice Board</p>
                                  </a>
                              </li>
                          </ul>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('admin/communicate/send_email') }}"
                                      class="nav-link @if (Request::segment(3) == 'send_email') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Send Email</p>
                                  </a>
                              </li>
                          </ul>
                      </li>








                      <li class="nav-item">
                          <a href="{{ url('admin/my_account') }}"
                              class="nav-link @if (Request::segment(2) == 'my_account') active @endif">
                              <i class="nav-icon fas fa-user-circle"></i>
                              <p>My Account</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('admin/change_password') }}"
                              class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                              <i class="nav-icon fas fa-key"></i>
                              <p>Change Password</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('admin/setting') }}" class="nav-link">
                              <i class="nav-icon fas fa-tools"></i>
                              <p>Settings</p>
                          </a>
                      </li>
                  @elseif(Auth::user()->user_type == 2)
                      <li class="nav-item">
                          <a href="{{ url('teacher/dashboard') }}"
                              class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                              <i class="nav-icon fas fa-tachometer-alt"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('teacher/my_student') }}"
                              class="nav-link @if (Request::segment(2) == 'my_student') active @endif">
                              <i class="nav-icon fas fa-user-graduate"></i>
                              <p>My Students</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('teacher/my_class_subject') }}"
                              class="nav-link @if (Request::segment(2) == 'my_class_subject') active @endif">
                              <i class="nav-icon fas fa-chalkboard"></i>
                              <p>My Class & Subject</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('teacher/my_notice_board') }}"
                              class="nav-link @if (Request::segment(2) == 'my_notice_board') active @endif">
                              <i class="nav-icon fas fa-bullhorn"></i>
                              <p>My Notice Board</p>
                          </a>
                      </li>



                      <li class="nav-item @if (Request::segment(2) == 'attendance') menu-is-opening menu-open @endif">
                          <a href="#" class="nav-link @if (Request::segment(2) == 'attendance') active @endif">
                              <i class="nav-icon fas fa-table"></i>
                              <p>
                                  Attendance
                                  <i class="fas fa-angle-left right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('teacher/attendance/student') }}"
                                      class="nav-link @if (Request::segment(3) == 'student') active @endif">
                                      <i class="nav-icon fas fa-calendar-check"></i>
                                      <p>Student Attendance</p>
                                  </a>
                              </li>
                          </ul>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('teacher/attendance/report') }}"
                                      class="nav-link @if (Request::segment(3) == 'report') active @endif">
                                      <i class="nav-icon fas fa-file-alt"></i>
                                      <p>Attendance Report</p>
                                  </a>
                              </li>
                          </ul>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('teacher/my_exam_timetable') }}"
                              class="nav-link @if (Request::segment(2) == 'my_exam_timetable') active @endif">
                              <i class="nav-icon fas fa-calendar-alt"></i>
                              <p>
                                  My Exam Timetable
                              </p>
                          </a>
                      </li>


                      <li class="nav-item">
                          <a href="{{ url('teacher/marks_register') }}"
                              class="nav-link @if (Request::segment(2) == 'marks_register') active @endif">
                              <i class="nav-icon fas fa-clipboard-check"></i>
                              <p>
                                  Marks Register
                              </p>
                          </a>
                      </li>


                      <li class="nav-item">
                          <a href="{{ url('teacher/class_ranking') }}"
                              class="nav-link @if (Request::segment(3) == 'class_ranking') active @endif">
                              <i class="nav-icon fas fa-medal"></i>
                              <p>Marks Ranking</p>
                          </a>
                      </li>




                      <li class="nav-item">
                          <a href="{{ url('teacher/my_account') }}"
                              class="nav-link @if (Request::segment(2) == 'my_account') active @endif">
                              <i class="nav-icon fas fa-user-circle"></i>
                              <p>My Account</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('teacher/change_password') }}"
                              class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                              <i class="nav-icon fas fa-key"></i>
                              <p>Change Password</p>
                          </a>
                      </li>
                      </li>
                  @elseif(Auth::user()->user_type == 3)
                      <li class="nav-item">
                          <a href="{{ url('student/dashboard') }}"
                              class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                              <i class="nav-icon fas fa-tachometer-alt"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('student/my_subject') }}"
                              class="nav-link @if (Request::segment(2) == 'my_subject') active @endif">
                              <i class="nav-icon fas fa-book"></i>
                              <p>My Subject</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('student/my_attendance') }}"
                              class="nav-link @if (Request::segment(2) == 'my_attendance') active @endif">
                              <i class="nav-icon fas fa-calendar-check"></i>
                              <p>My Attendance</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('student/my_exam_timetable') }}"
                              class="nav-link @if (Request::segment(2) == 'my_exam_timetable') active @endif">
                              <i class="nav-icon fas fa-calendar-alt"></i>
                              <p>
                                  My Exam Timetable
                              </p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('student/my_exam_result') }}"
                              class="nav-link @if (Request::segment(2) == 'my_exam_result') active @endif">
                              <i class="nav-icon fas fa-medal"></i>
                              <p>
                                  My Exam Result
                              </p>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a href="{{ url('student/my_notice_board') }}"
                              class="nav-link @if (Request::segment(2) == 'my_notice_board') active @endif">
                              <i class="nav-icon fas fa-bullhorn"></i>
                              <p>My Notice Board</p>
                          </a>
                      </li>


                      <li class="nav-item">
                          <a href="{{ url('student/my_account') }}"
                              class="nav-link @if (Request::segment(2) == 'my_account') active @endif">
                              <i class="nav-icon fas fa-user-circle"></i>
                              <p>My Account</p>
                          </a>
                      </li>


                      <li class="nav-item">
                          <a href="{{ url('student/change_password') }}"
                              class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                              <i class="nav-icon fas fa-key"></i>
                              <p>Change Password</p>
                          </a>
                      </li>
                  @elseif(Auth::user()->user_type == 4)
                      <li class="nav-item">
                          <a href="{{ url('parent/dashboard') }}"
                              class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                              <i class="nav-icon fas fa-tachometer-alt"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('parent/my_notice_board') }}"
                              class="nav-link @if (Request::segment(2) == 'my_notice_board') active @endif">
                              <i class="nav-icon fas fa-bullhorn"></i>
                              <p>My Notice Board</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('parent/my_student') }}"
                              class="nav-link @if (Request::segment(2) == 'my_student') active @endif">
                              <i class="nav-icon fas fa-user-friends"></i>
                              <p>My Children</p>
                          </a>
                      </li>


                      <li class="nav-item">
                          <a href="{{ url('parent/my_account') }}"
                              class="nav-link @if (Request::segment(2) == 'my_account') active @endif">
                              <i class="nav-icon fas fa-user-circle"></i>
                              <p>My Account</p>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a href="{{ url('parent/change_password') }}"
                              class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                              <i class="nav-icon fas fa-key"></i>
                              <p>Change Password</p>
                          </a>
                      </li>
                  @elseif (Auth::user()->user_type == 5)
                      <li class="nav-item">
                          <a href="{{ url('principal/dashboard') }}"
                              class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                              <i class="nav-icon fas fa-tachometer-alt"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a href="{{ url('principal/list') }}"
                              class="nav-link @if (Request::segment(2) == 'principal') active @endif">
                              <i class="nav-icon fas fa-chalkboard-teacher"></i>
                              <p>principal</p>
                          </a>
                      </li>
                      <li class="nav-item @if (Request::segment(2) == 'communicate') menu-is-opening  menu-open @endif">
                          <a href="#" class="nav-link @if (Request::segment(2) == 'communicate') active @endif">
                              <i class="nav-icon fas fa-comments"></i>
                              <p>
                                  Communicate
                                  <i class="fas fa-angle-left right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('principal/communicate/notice_board') }}"
                                      class="nav-link @if (Request::segment(3) == 'notice_board') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Notice Board</p>
                                  </a>
                              </li>
                          </ul>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ url('principal/communicate/send_email') }}"
                                      class="nav-link @if (Request::segment(3) == 'send_email') active @endif">
                                      <i class="far fa-circle nav-icon"></i>
                                      <p>Send Email</p>
                                  </a>
                              </li>
                          </ul>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('principal/my_account') }}"
                              class="nav-link @if (Request::segment(2) == 'my_account') active @endif">
                              <i class="nav-icon fas fa-user-circle"></i>
                              <p>My Account</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('profile/change_password') }}"
                              class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                              <i class="nav-icon fas fa-key"></i>
                              <p>Change Password</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ url('principal/setting') }}" class="nav-link">
                              <i class="nav-icon fas fa-tools"></i>
                              <p>Settings</p>
                          </a>
                      </li>
                  @endif

                  <li class="nav-item mb-2">
                      <a href="{{ url('logout') }}" class="nav-link">
                          <i class="nav-icon fas fa-sign-out-alt"></i>
                          <p>Log out</p>
                      </a>
                  </li>
              </ul>
          </nav>

          <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
  </aside>
