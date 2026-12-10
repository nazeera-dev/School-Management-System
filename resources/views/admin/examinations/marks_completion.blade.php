@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>{{ $header_title }}</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <!-- 🔍 Search Form -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="get" action="">
                            <div class="row">
                                <!-- Exam Dropdown -->
                                <div class="form-group col-md-4">
                                    <label>Exam Name</label>
                                    <select name="exam_id" class="form-control" required>
                                        <option value="">-- Select Exam --</option>
                                        @foreach ($examList as $exam)
                                            <option value="{{ $exam->id }}"
                                                {{ $selectedExam == $exam->id ? 'selected' : '' }}>
                                                {{ $exam->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Class Dropdown -->
                                <div class="form-group col-md-4">
                                    <label>Class Name</label>
                                    <select name="class_id" class="form-control">
                                        <option value="">-- All Classes --</option>
                                        @foreach ($classList as $class)
                                            <option value="{{ $class->id }}"
                                                {{ $selectedClass == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Buttons -->
                                <div class="form-group col-md-4 align-self-end">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                    <a href="{{ url('admin/examinations/marks_completion') }}"
                                        class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 📊 Results Table -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Marks Completion Overview</h3>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="bg-light">
                                <tr>
                                    <th>Exam Name</th>
                                    <th>Class</th>
                                    <th>Subjects</th>
                                    <th>Students</th>
                                    <th>Expected Marks</th>
                                    <th>Entered Marks</th>
                                    <th>Completion %</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($records as $row)
                                    <tr>
                                        <td>{{ $row['exam_name'] }}</td>
                                        <td>{{ $row['class_name'] }}</td>
                                        <td>{{ $row['subjects'] }}</td>
                                        <td>{{ $row['students'] }}</td>
                                        <td>{{ $row['expected'] }}</td>
                                        <td>{{ $row['entered'] }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-{{ $row['color'] }}" role="progressbar"
                                                    style="width: {{ $row['completion'] }}%">
                                                    {{ $row['completion'] }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $row['color'] }}">{{ $row['status'] }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No data found</td>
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
