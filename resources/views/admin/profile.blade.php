@extends('admin.master')

@section('content')
    <script
        src="https://code.jquery.com/jquery-4.0.0.min.js"
        integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao="
        crossorigin="anonymous">
    </script>

    <div class="content">
        <!-- Start Content-->
        <div class="container-xxl">
            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">Profile</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Components</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                            <div class="card-body">

                                <div class="align-items-center">
                                    <div class="d-flex align-items-center">

                                        <img src="{{ !empty($profile->photo) ? asset('upload/user/'.$profile->photo) : asset('upload/user/noimage.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">

                                        <div class="overflow-hidden ms-4">
                                            <h4 class="m-0 text-dark fs-20">{{ $profile->name }}</h4>
                                            <p class="my-1 text-muted fs-16">{{ $profile->email }}</p>
                                        </div>
                                    </div>
                                </div>

                                <ul class="nav nav-underline border-bottom pt-2" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active p-2" id="setting_tab" data-bs-toggle="tab" href="#profile_setting" role="tab">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-school"></i></span>
                                            <span class="d-none d-sm-block">Setting</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content text-muted bg-white">

                                    <div class="tab-pane active pt-4" id="profile_setting" role="tabpanel">
                                        <div class="row">

                                            <div class="row">
                                                <div class="col-lg-6 col-xl-6">
                                                    <div class="card border mb-0">

                                                        <div class="card-header">
                                                            <div class="row align-items-center">
                                                                <div class="col">
                                                                    <h4 class="card-title mb-0">Personal Information</h4>
                                                                </div><!--end col-->
                                                            </div>
                                                        </div>

                                                        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                                                        @csrf
                                                            <div class="card-body">
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Name</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="name" class="form-control" type="text" value="{{
                                                                        $profile->name }}">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Email</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="email" class="form-control" type="email" value="{{
                                                                        $profile->email }}">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Phone</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="phone" class="form-control" type="text" value="{{
                                                                        $profile->phone }}">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Address</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <textarea class="form-control" id="address" name="address">{{
                                                                        $profile->address }}</textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Photo</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="photo" id="photo" class="form-control" type="file">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <img id="showImage" src="{{ !empty($profile->photo) ? asset('upload/user/'.$profile->photo) : asset('upload/user/noimage.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
                                                                </div>

                                                                <div class="form-group row">
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                                                    </div>
                                                                </div>

                                                            </div><!--end card-body-->
                                                        </form>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6 col-xl-6">
                                                    <div class="card border mb-0">

                                                        <div class="card-header">
                                                            <div class="row align-items-center">
                                                                <div class="col">
                                                                    <h4 class="card-title mb-0">Change Password</h4>
                                                                </div><!--end col-->
                                                            </div>
                                                        </div>

                                                        <form method="POST" action="{{ route('admin.password.update') }}">
                                                        @csrf
                                                            <div class="card-body mb-0">
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Old Password</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="old_password" id="old_password" class="form-control {{ $errors->get('old_password') ? 'is-invalid' : '' }}" type="password" placeholder="Old Password">
                                                                        <x-input-error :messages="$errors->get('old_password')" class="mt-2" />
                                                                    </div>
                                                                </div>
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">New Password</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="new_password" id="new_password" class="form-control {{ $errors->get('new_password') ? 'is-invalid' : '' }}" type="password" placeholder="New Password">
                                                                        <x-input-error :messages="$errors->get('new_password')" class="mt-2" />
                                                                    </div>
                                                                </div>
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Confirm Password</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="new_password_confirmation" id="new_password_confirmation" class="form-control" type="password" placeholder="Confirm Password">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <button type="submit" class="btn btn-primary">Change Password</button>
                                                                    </div>
                                                                </div>

                                                            </div><!--end card-body-->
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div> <!-- end education -->

                                </div> <!-- Tab panes -->
                            </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- container-fluid -->
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#photo').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            })
        })
    </script>
@endsection
