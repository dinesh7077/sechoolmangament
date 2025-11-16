@extends('admin.layouts.layouts')
@section('section')
   
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Update Category</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('category.index') }}"> Category </a></li>
                            <li class="breadcrumb-item active">Update Category</li>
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
                                <form action="{{ route('category.update', $category->id) }}" method="POST">
                                    @csrf
                                 @method('PUT')
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Add Category</label>
                                        <input type="text" name="category_name" class="form-control" value="{{ $category->category_name }}" placeholder="NSDC">


                                    </div>
                                </div>
                                <div class="col-md-6"></div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select class="form-control form-select" name="status">
                                            <option value="Active" @if($category->status=='Active') selected @else @endif>Active</option>
                                            <option value="Deactive" @if($category->status=='Deactive') selected @else @endif>Deactive</option>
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
