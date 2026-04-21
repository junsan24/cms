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

            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                            <div class="card-body">

                                <div class="tab-content text-muted bg-white">

                                    <div class="tab-pane active pt-4" id="profile_setting" role="tabpanel">
                                        <div class="row">

                                            <div class="row">
                                                <div class="col-lg-12 col-xl-12">
                                                    <div class="card border mb-0">

                                                        <div class="card-header">
                                                            <div class="row align-items-center">
                                                                <div class="col">
                                                                    <h4 class="card-title mb-0">Add Review</h4>
                                                                </div><!--end col-->
                                                            </div>
                                                        </div>

                                                        <form method="POST" action="{{ route('admin.reviews.store') }}" enctype="multipart/form-data">
                                                        @csrf
                                                            <div class="card-body">
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Name</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="name" class="form-control" type="text">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Position</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="position" class="form-control" type="text">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Message</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <textarea class="form-control" id="message" name="message"></textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Rate</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <select name="rate" id="simpleinput" class="form-select" aria-label="Default select example">
                                                                            <option selected="">Select...</option>
                                                                            <option value="1">1</option>
                                                                            <option value="2">2</option>
                                                                            <option value="3">3</option>
                                                                            <option value="4">4</option>
                                                                            <option value="5">5</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">User Photo</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="photo" id="photo" class="form-control" type="file">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <img id="showImage" src="{{ !empty($profile->photo) ? asset('upload/user/'.$profile->photo) : asset('upload/user/noimage.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
                                                                </div>

                                                                <div class="form-group row">
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <button type="submit" class="btn btn-primary">Add Review</button>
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
