@extends('admin.layouts.layouts')
@section('section')
    <div class="main-wrapper">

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
                    <div class="row">
                        <div class="col">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif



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
                                    <form action="{{ route('testimonials.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Name</label>
                                                <input type="text" class="form-control" name="name"
                                                    value="{{ old('name') }}" placeholder="Leslie Alexander">


                                            </div>
                                        </div>
                                        <div class="col-md-6"></div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Designation</label>
                                                <input type="text" name="designation" class="form-control"
                                                    value="{{ old('designation') }}" placeholder="Designation">


                                            </div>
                                        </div>

                                        <div class="col-md-6"></div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Testimonials Photo</label>
                                                <input type="file" name="file" class="form-control"
                                                    value="{{ old('file') }}" placeholder="Designation">
                                                <span>Photo Size= width=100px, height=100px</span>

                                            </div>
                                        </div>

                                        <div class="col-md-6"></div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Testimonials Content</label>

                                                <textarea class="form-control" name="testimonials_content">{{ old('testimonials_content') }}</textarea>

                                            </div>
                                        </div>




                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select class="form-control form-select" name="status">
                                                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                                    <option value="Deactive" {{ old('status') == 'Deactive' ? 'selected' : '' }}>Deactive</option>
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


                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">List View</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th width="70">Sr no.</th>
                                                <th>Name</th>
                                                <th>Designation</th>
                                                <th>Testimonials Photo</th>
                                                <th>Testimonials Content</th>
                                                <th>Status</th>
                                                <th width="100">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($testimonials as $key => $_testimonials)
                                                <tr>
                                                    <td>{{ $key+1 }}</td>
                                                    <td>{{ $_testimonials->name }}</td>
                                                    <td>{{ $_testimonials->designation }}</td>
                                                    <td><img src="{{ asset('testimonials_image/' . $_testimonials->file) }}"
                                                            style="width:100px; height:100px;"></td>
                                                    <td>{{ $_testimonials->testimonials_content }}</td>
                                                    <td>{{ $_testimonials->status }}</td>

                                                    <td><a href="{{ route('testimonials.edit', $_testimonials->id) }}"><i
                                                                class="feather-edit"></i></a>
                                                        {{-- <a href="#"><i class="feather-trash"></i></a> --}}
                                                        <form
                                                            action="{{ route('testimonials.destroy', $_testimonials->id) }}"
                                                            method="POST" style="display: inline;" onsubmit="return confirmDelete();">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button
                                                                style="border: none; background: none; padding: 0; margin: 0; cursor: pointer;">
                                                                <i class="feather-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
        <footer>
            <p>Copyright © 2023 Raghav Educon.</p>
        </footer>
    </div>
    </div>
    <script>
        function confirmDelete() {
            if (confirm('Are you sure you want to remove this Testimonials ?')) {
                // If the user confirms, the form will be submitted.
                return true;
            } else {
                // If the user cancels, the form submission will be prevented.
                return false;
            }
        }
    </script> 
@endsection
