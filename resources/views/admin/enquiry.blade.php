@extends('admin.layouts.layouts')
@section('section')
{{-- <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Raghav Educon | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/plugins/feather/feather.css">
<link rel="stylesheet" href="assets/plugins/icons/flags/flags.css">
<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="main-wrapper">
  <div class="header">
    <div class="header-left"> <a href="index.html" class="logo"> <img src="assets/img/logo.jpg" alt="Logo"> </a> <a href="index.html" class="logo logo-small"> <img src="assets/img/logo-small.png" alt="Logo" width="30" height="30"> </a> </div>
    <div class="menu-toggle"> <a href="javascript:void(0);" id="toggle_btn"> <i class="fas fa-bars"></i> </a> </div>
  
    <a class="mobile_btn" id="mobile_btn"> <i class="fas fa-bars"></i> </a>
    <ul class="nav user-menu">
      <li class="nav-item dropdown noti-dropdown me-2"> <a href="#" class="dropdown-toggle nav-link header-nav-list" data-bs-toggle="dropdown"> <img src="assets/img/icons/header-icon-05.svg" alt> </a>
        <div class="dropdown-menu notifications">
          <div class="topnav-dropdown-header"> <span class="notification-title">Notifications</span> <a href="javascript:void(0)" class="clear-noti"> Clear All </a> </div>
          <div class="noti-content">
            <ul class="notification-list">
              <li class="notification-message"> <a href="#">
                <div class="media d-flex"> <span class="avatar avatar-sm flex-shrink-0"> <img class="avatar-img rounded-circle" alt="User Image" src="assets/img/profiles/avatar-02.jpg"> </span>
                  <div class="media-body flex-grow-1">
                    <p class="noti-details"><span class="noti-title">Carlson Tech</span> has approved <span class="noti-title">your estimate</span></p>
                    <p class="noti-time"><span class="notification-time">4 mins ago</span></p>
                  </div>
                </div>
                </a> </li>
              <li class="notification-message"> <a href="#">
                <div class="media d-flex"> <span class="avatar avatar-sm flex-shrink-0"> <img class="avatar-img rounded-circle" alt="User Image" src="assets/img/profiles/avatar-17.jpg"> </span>
                  <div class="media-body flex-grow-1">
                    <p class="noti-details"><span class="noti-title">John Hendry</span> sent a cancellation request <span class="noti-title">Apple iPhone XR</span></p>
                    <p class="noti-time"><span class="notification-time">8 mins ago</span></p>
                  </div>
                </div>
                </a> </li>
              <li class="notification-message"> <a href="#">
                <div class="media d-flex"> <span class="avatar avatar-sm flex-shrink-0"> <img class="avatar-img rounded-circle" alt="User Image" src="assets/img/profiles/avatar-13.jpg"> </span>
                  <div class="media-body flex-grow-1">
                    <p class="noti-details"><span class="noti-title">Mercury Software Inc</span> added a new product <span class="noti-title">Apple MacBook Pro</span></p>
                    <p class="noti-time"><span class="notification-time">12 mins ago</span></p>
                  </div>
                </div>
                </a> </li>
            </ul>
          </div>
          <div class="topnav-dropdown-footer"> <a href="#">View all Notifications</a> </div>
        </div>
      </li>
      <li class="nav-item zoom-screen me-2"> <a href="#" class="nav-link header-nav-list win-maximize"> <img src="assets/img/icons/header-icon-04.svg" alt> </a> </li>
      <li class="nav-item dropdown has-arrow new-user-menus"> <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown"> <span class="user-img"> <img class="rounded-circle" src="assets/img/profiles/avatar-01.jpg" width="31" alt="Ryan Taylor">
        <div class="user-text">
           <p class="text-muted mb-0">Administrator</p>
        </div>
        </span> </a>
        <div class="dropdown-menu">
          <a class="dropdown-item" href="change-password.html">Change Password</a> <a class="dropdown-item" href="login.html">Logout</a> </div>
      </li>
    </ul>
  </div>
  <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">
           <ul>
           
          <li> <a href="index.html" class="active"><i class="feather-grid"></i> <span> Dashboard</span> </a>
           <!--  <ul>
              <li><a href="index.html" class="active">Admin Dashboard</a></li>
            </ul> -->
          </li>
          <li class="submenu"> <a href="#"><i class="fas fa-graduation-cap"></i> <span>Category </span> <span class="menu-arrow"></span></a>
            <ul>
              <li><a href="add-category.html">Add Category</a></li>
             <!--  <li><a href="add-sub-category.html">Add Sub Category</a></li> -->
               
            </ul>
          </li>
          <li class="submenu"> <a href="#"><i class="fas fa-eye"></i> <span> Course </span> <span class="menu-arrow"></span></a>
            <ul>
              <li><a href="add-course.html">Add Course</a></li>
              <li><a href="view-course.html">View Course</a></li>
              
            </ul>
          </li>
           <li> <a href="testimonials.html"><i class="fas fa-edit"></i> <span>Testimonials </span></a> </li>
         <li class="active"> <a href="view-enquiry.html"><i class="fas fa-book-reader"></i> <span>View Enquiry </span></a> </li>
           
        </ul>
      </div>
    </div>
  </div> --}}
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
            <h3 class="page-title">View Enquiry</h3>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>
              
              <li class="breadcrumb-item active">View Enquiry</li>
            </ul>
          </div>
        </div>
      </div>
      

<div class="row">
<div class="col-lg-12">
<div class="card">
 
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered mb-0">
<thead>
<tr>
<th width="70">Sr no.</th>
<th>Name</th>
<th>Phone</th>
<th>Message</th>
 
<th width="100">Action</th>
</tr>
</thead>
<tbody>
@foreach ($enqury_data as $key=> $EnquryData)
<tr>
    <td>{{$key+1}}</td>
    <td>{{ $EnquryData->name }}</td>
    <td>{{ $EnquryData->phone }}</td>
     
    <td>{{ $EnquryData->message }}</td>
    <td>
        {{-- <a href="#"><i class="feather-edit"></i></a> --}}
        <form action="{{ route('delete-enquiry', $EnquryData->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete();">
            @csrf
           
            <button style="border: none; background: none; padding: 0; margin: 0; cursor: pointer;">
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
{{-- <script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/feather.min.js"></script>
<script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="assets/plugins/apexchart/apexcharts.min.js"></script>
<script src="assets/plugins/apexchart/chart-data.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/script_multi_select.js"></script>

</body>
</html> --}}


<script>
  function confirmDelete() {
      if (confirm('Are you sure you want to remove this Enquiry ?')) {
          // If the user confirms, the form will be submitted.
          return true;
      } else {
          // If the user cancels, the form submission will be prevented.
          return false;
      }
  }
</script> 
@endsection
