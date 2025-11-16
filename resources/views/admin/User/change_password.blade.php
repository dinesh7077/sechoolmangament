@extends('admin.layouts.layouts');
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
            <div class="row">
                <div class="col">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Change Password</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>

                            <li class="breadcrumb-item active">Change Password</li>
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
                            <form action="{{ route('new-password') }}" method="POST">
                                @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Old Password</label>
                                        <input type="password" name="password" value="{{ old('password') }}" class="form-control"
                                            placeholder="password">
                                    </div>
                                </div>
                                <div class="col-md-6"></div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="new_password" value="{{ old('new_password') }}" class="form-control"
                                            placeholder="password">
                                    </div>
                                </div>
                                <div class="col-md-6"></div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Confirm Password</label>
                                        <input type="password" name="confirm_password" value="{{ old('confirm_password') }}" class="form-control"
                                            placeholder="password">
                                    </div>
                                </div>
                                <!-- <div class="col-md-6"></div>
                       <div class="col-md-6">
                        <div class="form-group">
                          <label>Status</label>
                         <select class="form-control form-select">
                                <option>Active</option>
                                <option>Deactive</option>
                              </select>
      
                        </div>
                      </div> -->
                                <div class="form-group mb-0 row">
                                    <div class="col-md-10">
                                        <button class="btn btn-primary" type="submit">Change Password</button>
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
    {{-- </div> --}}
@endsection
