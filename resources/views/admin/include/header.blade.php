<div class="header">
    <div class="header-left"> <a href="index.html" class="logo"> <img src="{{asset('assets/img/logo.jpg')}}" alt="Logo"> </a> <a href="index.html" class="logo logo-small"> <img src="assets/img/logo-small.png" alt="Logo" width="30" height="30"> </a> </div>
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
      <li class="nav-item zoom-screen me-2"> <a href="#" class="nav-link header-nav-list win-maximize"> <img src="{{asset('assets/img/icons/header-icon-04.svg')}}" alt> </a> </li>
      <li class="nav-item dropdown has-arrow new-user-menus"> <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown"> <span class="user-img"> <img class="rounded-circle" src="{{asset('assets/img/profiles/avatar-01.jpg')}}" width="31" alt="Ryan Taylor">
        <div class="user-text">
           <p class="text-muted mb-0">Administrator</p>
        </div>
        </span> </a>
        <div class="dropdown-menu">
          <a class="dropdown-item" href="{{ route('change_password') }}">Change Password</a> <a class="dropdown-item" href="{{ route('admin-logout') }}">Logout</a> </div>
      </li>
    </ul>
  </div>