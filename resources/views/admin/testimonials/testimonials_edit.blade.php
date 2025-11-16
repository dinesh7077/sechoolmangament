@extends('admin.layouts.layouts')
@section('section')
    <div class="main-wrapper">
       
        <div class="page-wrapper">
            <div class="content container-fluid">
                <div class="page-header">
                    <div class="row">
                        <div class="col">
                            <h3 class="page-title">Testimonials</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>

                                <li class="breadcrumb-item active">Testimonials</li>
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

                                <div class="row">
                                    <form action="{{ route('testimonials.update',$testimonialn->id) }}" enctype="multipart/form-data" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text" class="form-control" name="name" value="{{ $testimonialn->name }}" placeholder="Leslie Alexander">


                                        </div>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Designation</label>
                                            <input type="text" name="designation" value="{{ $testimonialn->designation }}" class="form-control" placeholder="Designation">


                                        </div>
                                    </div>

                                    <div class="col-md-6"></div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Testimonials Photo</label>               
                                            <input type="file" name="file" class="form-control" placeholder="Designation">
                                            @if ($testimonialn->file)
                                            <img src="{{ asset('testimonials_image/' . $testimonialn->file) }}"
                                                height="50" width="50" />
                                        @endif
                                            <span>Photo Size= width=100px, height=100px</span>

                                        </div>
                                    </div>

                                    <div class="col-md-6"></div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Testimonials Content</label>

                                            <textarea class="form-control" name="testimonials_content">{{ $testimonialn->testimonials_content }}</textarea>

                                        </div>
                                    </div>




                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control form-select" name="status">
                                                <option value="Active" @if($testimonialn->status=='Active') selected @else @endif>Active</option>
                                                <option value="Deactive" @if($testimonialn->status=='Deactive') selected @else @endif>Deactive</option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="form-group mb-0 row">
                                        <div class="col-md-10">
                                            <button class="btn btn-primary" type="submit">Submit</button>
                                        </div>
                                    </div>
                                </form>
                                </div>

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
   
@endsection
