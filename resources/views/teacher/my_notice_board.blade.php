@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>My Notice Board</h1>
                    </div>

                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card  ">
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label>Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title"
                                                value="{{ Request::get('title') }}">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>Notice Date From</label>
                                            <input type="date" class="form-control" name="notice_date_from"
                                                value="{{ Request::get('notice_date_from') }}">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label>Notice Date To</label>
                                            <input type="date" class="form-control" name="notice_date_to"
                                                value="{{ Request::get('notice_date_to') }}">
                                        </div>










                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('teacher/my_notice_board') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @forelse ($getRecord as $value)
                        <div class="col-md-12">
                            <div class="card card-primary card-outline">
                                <div class="card-body p-0">
                                    <div class="mailbox-read-info">
                                        <h4>{{ $value->title }}</h4>
                                        <h6 style="font-weight:bold;font-size:16px; margin-top: 10px;">
                                            {{ date('d-m-y', strtotime($value->notice_date)) }}</h6>



                                    </div>
                                    <!-- /.mailbox-controls -->
                                    <div class="mailbox-read-message">
                                        {!! $value->message !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning text-center w-100 mt-3">
                            <strong>No results found!</strong>
                        </div>
                    @endforelse

                    @if (!empty($getRecord))
                        <div class="col-md-12">
                            <div style="padding: 10px; float: right;">
                                {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
@endsection
