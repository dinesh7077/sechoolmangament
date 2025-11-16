@extends('admin.layouts.layouts')
@section('section')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                {{-- <div class="row">
                <div class="col"> --}}

                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Add Course</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('course.index') }}">Course </a></li>
                            <li class="breadcrumb-item active">Add Course</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <!--  <div class="card-header">
                                                      <h5 class="card-title">Add 10Th Class Student</h5>
                                                    </div> -->
                        <div class="card-body">
                            <form action="{{ route('course.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Select Category</label>

                                            <select class="form-control form-select" name="category_id" required>
                                                <option value="" selected>--- Select ---</option>
                                                {{-- <option value="NSDC">NSDC</option>
                                                <option value="Professional Management">Professional Management</option> --}}
                                                @foreach ($category as $_category)
                                                    <option value="{{ $_category->id }}">{{ $_category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Add Sub Category</label>

                                            <input type="text" name="sub_category_name"
                                                value="{{ old('sub_category_name') }}" class="form-control"
                                                placeholder="Health Care" required>


                                        </div>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Content</label>
                                            <textarea class="form-control" id="content" name="content" required>{{ old('content') }}</textarea>

                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-12">
                                        <h5 class="form-title"><span>Some more courses video for you</span></h5>
                                    </div>
                                    <div id="courses_container" class="row">
                                        <div class="col-lg-5 col-md-5">
                                            <div class="form-group">
                                                <label>Video Title</label>
                                                <input type="text" name="video_title[]" value="" class="form-control" placeholder="Video Title">
                                            </div>
                                        </div>
                                        <div class="col-lg-5 col-md-5">
                                            <div class="form-group">
                                                <label>Video Url</label>
                                                <input type="text" name="video_url[]" value="" class="form-control" placeholder="Video Url (YouTube)">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <div class="form-group">
                                                <label class="d-block">&nbsp;</label>
                                                <a href="#" class="close_row">X</a>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-2 col-md-2">
                                            <div class="form-group">
                                                <label class="d-block">&nbsp;</label>
                                                <a href="#" id="add_course">+Add More</a>
                                            </div>
                                        </div>
                                    </div>
                                     --}}
                                {{-- <div class="page-wrapper"> --}}
                                    <!-- ... Rest of your code ... -->
                                    <div class="row">
                                        <div class="col-12">
                                            <h5 class="form-title"><span>Some more courses video for you</span></h5>
                                        </div>
                                        <div class="courses_container"> <!-- Change ID to class here -->
                                            <!-- Initial Row -->
                                            <div class="row">
                                                <div class="col-lg-5 col-md-5">
                                                    <div class="form-group">
                                                        <label>Video Title</label>
                                                        <input type="text" name="video_title[]" value=""
                                                            class="form-control" placeholder="Video Title" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-5 col-md-5">
                                                    <div class="form-group">
                                                        <label>Video Url</label>
                                                        <input type="text" name="video_url[]" value=""
                                                            class="form-control" placeholder="Video Url (YouTube)" required>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-lg-2 col-md-2">
                                                    <div class="form-group">
                                                        <label class="d-block">&nbsp;</label>
                                                        <a href="#" class="close_row">X</a>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            <!-- More rows added dynamically will also have the same structure as above -->
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-2 col-md-2">
                                                <div class="form-group">
                                                    <label class="d-block">&nbsp;</label>
                                                    <a href="#" id="add_course">+ Add More</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- ... Rest of your code ... -->
                                {{-- </div> --}}

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select class="form-control form-select" name="status">
                                            <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="Deactive" {{ old('status') == 'Deactive' ? 'selected' : '' }}>
                                                Deactive</option>
                                        </select>

                                    </div>
                                </div>



                                <div class="form-group mb-0 row">
                                    <div class="col-md-10">
                                        <button class="btn btn-primary" type="submit">Submit</button>
                                    </div>
                                </div>

                        </div>
                        </form>
                    </div>

                </div>
            </div>


            <!-- --------------------third-section-open------------------------- -->








        </div>





    </div>
    </div>

    <footer>
        <p>Copyright © 2023 Raghav Educon.</p>
    </footer>
    </div>
    </div>





    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace("content");
    </script>
<script>
        $(document).ready(function() {
            $('#add_course').click(function(e) {
                e.preventDefault();
                let add_rows = '<div class="row">\
                        <div class="col-lg-5 col-md-5">\
                            <div class="form-group">\
                                <label>Video Title</label>\
                                <input type="text" name="video_title[]" value="" class="form-control" placeholder="Video Title">\
                            </div>\
                        </div>\
                        <div class="col-lg-5 col-md-5">\
                            <div class="form-group">\
                                <label>Video Url</label>\
                                <input type="text" name="video_url[]" value="" class="form-control" placeholder="Video Url (YouTube)">\
                            </div>\
                        </div>\
                        <div class="col-lg-2 col-md-2">\
                            <div class="form-group">\
                                <label class="d-block">&nbsp;</label>\
                                <a href="#" class="close_row">X</a>\
                            </div>\
                        </div>\
                    </div>';
                $('.courses_container').append(add_rows);
            });

            $('.courses_container').on('click', '.close_row', function(e) {
                e.preventDefault();
                $(this).closest('.row').remove();
            });
        });
    </script>


@endsection
