@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit NoticeBoard</h1>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <form method="post" action="">
                                {{ csrf_field() }}
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="form-control" value="{{ $getRecord->title }}"
                                            name="title" required placeholder="Title">
                                    </div>
                                    <div class="form-group">
                                        <label>Notice Date</label>
                                        <input type="date" class="form-control" value="{{ $getRecord->notice_date }}"
                                            name="notice_date" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Publish Date</label>
                                        <input type="date" class="form-control" value="{{ $getRecord->publish_date }}"
                                            name="publish_date" required>
                                    </div>

                                    @php
                                        $message_to_student = $getRecord->getMessageToSingle($getRecord->id, 3);
                                        $message_to_parent = $getRecord->getMessageToSingle($getRecord->id, 4);
                                        $message_to_teacher = $getRecord->getMessageToSingle($getRecord->id, 2);
                                    @endphp

                                    <div class="form-group">
                                        <label style="display: block;">Message To </label>

                                        <label style="margin-right: 50px;">
                                            <input {{ !empty($message_to_student) ? 'checked' : '' }} type="checkbox"
                                                value="3" name="message_to[]"> Student
                                        </label>

                                        <label style="margin-right: 50px;">
                                            <input {{ !empty($message_to_parent) ? 'checked' : '' }} type="checkbox"
                                                value="4" name="message_to[]"> Parent
                                        </label>

                                        <label>
                                            <input {{ !empty($message_to_teacher) ? 'checked' : '' }} type="checkbox"
                                                value="2" name="message_to[]"> Teacher
                                        </label>
                                    </div>


                                    <div class="form-group">
                                        <label>Message</label>
                                        <textarea id="compose-textarea" name="message" class="form-control" style="height: 300px">{{ $getRecord->message }}
                    </textarea>
                                    </div>

                                </div>

                                <div class="card-footer">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmUpdate(this.form)">
                                        Update
                                    </button>
                                    <a href="{{ url('admin/communicate/notice_board') }}" class="btn btn-secondary btn-lg">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
@endsection

@section('script')
    <script src="{{ url('public/plugins/summernote/summernote-bs4.min.js') }}"></script>



    <script type="text/javascript">
        $(function() {
            $('#compose-textarea').summernote({
                height: 300,
                codemirror: {
                    theme: 'monokai'
                }
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmUpdate(form) {
            Swal.fire({
                title: 'Confirm Update',
                text: "Are you sure you want to update this record?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745', // green for success
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endsection
