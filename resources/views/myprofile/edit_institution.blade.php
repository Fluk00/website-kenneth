@extends('layouts.app')
@section('content')
<main class="h-100 has-header">
    <!-- Header -->
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="{{ url('myprofile#pageinstitution') }}" class="btn btn-light back-btn">
                    <i class="bi bi-arrow-left"> </i>Cancel
                </a>
            </div>
            <div class="col align-self-center text-center">
                <h5>Institution</h5>
            </div>
            <div class="col-auto">
                <a href="notifications.html" target="_self" class="btn btn-light btn-44">
                    <i class="bi bi-bell"></i>
                    <span class="count-indicator"></span>
                </a>
            </div>
        </div>
    </header>
    <!-- Header ends -->

    <!-- main page content -->
    <div class="main-container container">
        <!-- user information -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="row">
                    <div class="col-auto">
                        <figure class="avatar avatar-60 rounded-10">
                            <img src="{{ !empty($data->photomember) ? $data->photomember : asset('assets/img/user1.jpg') }}"
                                alt="Profile Picture">
                        </figure>
                    </div>
                    <div class="col px-0 align-self-center">
                        <h5>{{ $data->name ?? '' }}</h5>
                        <p class="text-muted">{{ $data->phone1 ?? '' }} {{ $data->email ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- profile information -->
        <div class="row mb-3">
            <div class="col">
                <h6>Institution</h6>
            </div>
        </div>

        <form action="{{ url('myprofile/institution') }}" method="post" id="institutionForm">
            @csrf
            <div class="row h-100 mb-4">
                <div class="col-12 col-md-4">
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control" name="institutionname"
                            value="{{ $data->institutionname ?? '' }}" placeholder="Location" id="institutionname">
                        <label for="institutionname">Location</label>
                        <p class="text-danger" id="institutionname-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control" name="institutionaddress"
                            value="{{ $data->institutionaddress ?? '' }}" placeholder="Address" id="institutionaddress">
                        <label for="institutionaddress">Address</label>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control" name="institutionschedule"
                            value="{{ $data->institutionschedule ?? '' }}" placeholder="Schedule"
                            id="institutionschedule">
                        <label for="institutionschedule">Schedule</label>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group form-floating mb-3">
                        <select class="form-control" name="institutionisworker" id="institutionisworker">
                            <option value="1" {{ (isset($data->institutionisworker) && $data->institutionisworker == 1)
                                ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ (isset($data->institutionisworker) && $data->institutionisworker == 0)
                                ? 'selected' : '' }}>No</option>
                        </select>
                        <label for="institutionisworker">Is Institution Worker?</label>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control" name="institutionministry"
                            value="{{ $data->institutionministry ?? '' }}" placeholder="Work Name"
                            id="institutionministry">
                        <label for="institutionministry">Work Name</label>
                    </div>
                </div>
            </div>

            <!-- Toast Confirmation -->
            <div class="position-fixed bottom-0 start-50 translate-middle-x z-index-10" id="konfirmasi">
                <div class="toast toast-save mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true"
                    id="toastSimpan" data-bs-animation="true">
                    <div class="toast-header">
                        <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">
                        <strong class="me-auto">PERHATIAN!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        <div class="row">
                            <div class="col save">
                                Apakah Anda yakin ingin menyimpan ini?
                            </div>
                            <div class="col delete">
                                Apakah Anda yakin ingin menghapus ini?
                            </div>
                            <div class="col-auto align-self-center ps-0">
                                <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>
                                <a href="{{ url('myprofile/institution/delete') }}"
                                    class="btn btn-sm btn-default btn-delete">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-container container">
                <div class="row h-100">
                    <div class="col-md-6 mb-1">
                        <button class="btn btn-lg btn-default w-100 shadow" type="button"
                            onclick="return save()">Save</button>
                    </div>
                    <div class="col-md-6 mb-1">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white" type="button"
                            onclick="return hapus()">Delete</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- main page content ends -->
</main>
@endsection

@section('script')
<script>
    function save() {
            let isInvalid = false;
            const location = $('#institutionname').val();

            if (!location) {
                $('#institutionname-empty').css('display', '');
                isInvalid = true;
            } else {
                $('#institutionname-empty').css('display', 'none');
            }

            if (!isInvalid) {
                $('.toast-save').toast('show');
                $(".btn-save").show();
                $(".save").show();
                $(".btn-delete").hide();
                $(".delete").hide();
            }
        }

        function hapus() {
            $('.toast-save').toast('show');
            $(".btn-save").hide();
            $(".save").hide();
            $(".btn-delete").show();
            $(".delete").show();
        }
</script>
@endsection