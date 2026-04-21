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
                                                                    <h4 class="card-title mb-0">Edit Banner</h4>
                                                                </div><!--end col-->
                                                            </div>
                                                        </div>

                                                        <form method="POST" action="{{ route('admin.banner.update') }}" enctype="multipart/form-data">
                                                        @csrf

                                                            <input type="hidden" name="id" value="{{$banner->id}}">
                                                            <input type="hidden" name="banner" value="{{$banner->image}}">

                                                            <div class="card-body">
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Title</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="title" class="form-control" type="text" value="{{ $banner->title }}">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Description</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <textarea class="form-control" id="description" name="description">{{ $banner->description }}</textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Link</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="link" class="form-control" type="text" value="{{ $banner->link }}">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Button Text</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="link_text" class="form-control" type="text" value="{{ $banner->link_text }}">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Banner</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input name="image" id="image" class="form-control" type="file">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3 row">
                                                                    <img id="showImage" src="{{ asset('upload/banner/'.$banner->image) }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
                                                                </div>

                                                                <div class="form-group row">
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <button type="submit" class="btn btn-primary">Update Banner</button>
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
            $('#image').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            })
        })
    </script>
@endsection
