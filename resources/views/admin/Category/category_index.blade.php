@extends('admin.layouts.layouts')
@section('section')
   
    <div class="page-wrapper">
        <div class="content container-fluid">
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

            <div class="page-header">
               

                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Add Category</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('category.index') }}"> Category </a></li>
                            <li class="breadcrumb-item active">Add Category</li>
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
                                <form action="{{ route('category.store') }}" method="POST">
                                    @csrf
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Add Category</label>
                                        <input type="text" name="category_name" value="{{ old('category_name') }}" class="form-control" placeholder="NSDC">


                                    </div>
                                </div>
                                <div class="col-md-6"></div>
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
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th width="100">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categoryData as $key => $_categoryData)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $_categoryData->category_name }}</td>
                                            <td>{{ $_categoryData->status }}</td>
                                            <td><a href="{{ route('category.edit', $_categoryData->id) }}"><i class="feather-edit"></i></a>
                                                {{-- <a href="{{ route('category.destroy', $_categoryData->id) }}"><i class="feather-trash"> --}}
                                                    <form action="{{ route('category.destroy', $_categoryData->id) }}" method="POST" style="display: inline;"  onsubmit="return confirmDelete();">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button style="border: none; background: none; padding: 0; margin: 0; cursor: pointer;">
                                                            <i class="feather-trash"></i>
                                                        </button>
                                                    </form>
                                            </td>
                                        </tr> 
                                        @endforeach
                                        
                                        {{-- <tr>
                                            <td>2</td>
                                            <td>Professional Management</td>
                                            <td><a href="#"><i class="feather-edit"></i></a>
                                                <a href="#"><i class="feather-trash"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Vocational Courses</td>
                                            <td><a href="#"><i class="feather-edit"></i></a>
                                                <a href="#"><i class="feather-trash"></i></a>
                                            </td>
                                        </tr> --}}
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
            if (confirm('Are you sure you want to remove this Category?')) {
                // If the user confirms, the form will be submitted.
                return true;
            } else {
                // If the user cancels, the form submission will be prevented.
                return false;
            }
        }
    </script> 
@endsection
