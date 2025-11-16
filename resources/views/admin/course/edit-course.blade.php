@extends('admin.layouts.layouts')
@section('section')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Update Course</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('course.index') }}">Course </a></li>
                            <li class="breadcrumb-item active">Update Course</li>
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
                            <form action="{{ route('course.update', $course->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Select Category</label>

                                            <select class="form-control form-select" name="category_id">
                                                <option value="">--- Select ---</option>
                                                @foreach ($category as $_category)
                                                    <option value="{{ $_category->id }}" {{ ($course->category_id == $_category->id) ? 'selected' : '' }}>{{ $_category->category_name }}
                                                    </option>
                                                @endforeach
                                                {{-- <option value="Professional Management">Professional Management</option> --}}

                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Add Sub Category</label>

                                            <input type="text" name="sub_category_name"
                                                value="{{ $course->sub_category_name }}" class="form-control"
                                                placeholder="Health Care">


                                        </div>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Content</label>
                                            <textarea class="form-control" name="content" id="content"> {{ $course->content }}</textarea>

                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <h5 class="form-title"><span>Some more courses video for you</span></h5>
                                    </div>
                                    
                                    @foreach ($more_course as $moreCourse)
                                        @if ($course->id == $moreCourse->courses_id)
                                            <div class="row courses_container">
                                                <div class="col-lg-5 col-md-5">
                                                    <div class="form-group">
                                                        <label>Video Title</label>
                                                        <input type="hidden" name="more_course_id[]" value="{{ $moreCourse->id }}" id="">
                                                        <input type="text" name="video_title[]" value="{{ $moreCourse->video_title }}" class="form-control first-video-title" placeholder="Video Title">
                                                    </div>
                                                </div>
                                                <div class="col-lg-5 col-md-5">
                                                    <div class="form-group">
                                                        <label>Video Url</label>
                                                        <input type="text" name="video_url[]" value="{{ $moreCourse->video_url }}" class="form-control" placeholder="Video Url (YouTube)">
                                                    </div>
                                                </div>
                                                {{-- <div class="col-lg-2 col-md-2">
                                                    <div class="form-group">
                                                        <label class="d-block">&nbsp;</label>
                                                        <a href="#" class="close_row">X</a>
                                                    </div>
                                                </div> --}}
                                            </div>
                                        @endif
                                    @endforeach
                                    
                                    <div class="row">
                                        <div class="col-lg-2 col-md-2">
                                            <div class="form-group">
                                                <label class="d-block">&nbsp;</label>
                                                <a href="#" id="add_rows">+Add More</a>
                                            </div>
                                        </div>
                                    </div>
                                     

                                    
                                    {{-- <div class="row"> --}}

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control form-select" name="status">
                                                <option value="Active"
                                                    @if ($course->status == 'Active') selected @else @endif>
                                                    Active</option>
                                                <option value="Deactive"
                                                    @if ($course->status == 'Deactive') selected @else @endif>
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
        $('#add_rows').click(function(event) {
            event.preventDefault();
    
            let add_rows = '<div class="row courses_container">\
                <div class="col-lg-5 col-md-5">\
                    <div class="form-group">\
                        <label>Video Title</label>\
                        <input type="text" name="video_title[]" value="" class="form-control first-video-title" placeholder="Video Title" required>\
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
    
            $(this).closest('.row').before(add_rows);
            // Add event listener for dynamically added first-video-title field
            $('.first-video-title').on('input', function() {
                validateFirstVideoTitle();
            });
        });
    
        $(document).on('click', '.close_row', function(event) {
            event.preventDefault();
            $(this).closest('.courses_container').remove();
        });
    
        // Function to validate the first video title
        function validateFirstVideoTitle() {
            const firstTitle = $('.first-video-title').eq(0).val();
            if (firstTitle.trim() === '') {
                $('.first-video-title').eq(0).get(0).setCustomValidity('This field is required');
            } else {
                $('.first-video-title').eq(0).get(0).setCustomValidity('');
            }
        }
    
        // Call validation on page load
        validateFirstVideoTitle();
    });
    </script>
    

    
@endsection
