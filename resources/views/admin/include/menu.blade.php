
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">
        <ul>
           
          <li class="{{ Request::is('dashbord') ? 'active' : '' }}"> <a href="{{ route('dashbord') }}" class="active"><i class="feather-grid"></i> <span> Dashboard</span> </a>
           <!--  <ul>
              <li><a href="index.html" class="active">Admin Dashboard</a></li>
            </ul> -->
          </li>
          <li class="submenu {{ Request::is('category*') ? 'active' : '' }}"> <a href="#"><i class="fas fa-graduation-cap"></i> <span>Category </span> <span class="menu-arrow"></span></a>
            <ul>
              <li><a href="{{ route('category.index') }}">Add Category</a></li>
              <!-- <li><a href="add-sub-category.html">Add Sub Category</a></li>
                -->
            </ul>
          </li>
          <li class="submenu {{ Request::is('course*') ? 'active' : '' }}"> <a href="#"><i class="fas fa-eye"></i> <span> Course </span> <span class="menu-arrow"></span></a>
            <ul>
              <li><a href="{{ route('course.create') }}">Add Course</a></li>
              <li><a href="{{ route('course.index') }}">View Course</a></li>
              
            </ul>
          </li>
           <li class="{{ Request::is('testimonials*') ? 'active' : '' }}"> <a href="{{ route('testimonials.index') }}"><i class="fas fa-edit"></i> <span>Testimonials </span></a> </li>
         <li class="{{ Request::is('view-enquiry') ? 'active' : '' }}"> <a href="{{ route('view-enquiry') }}"><i class="fas fa-book-reader"></i> <span>View Enquiry </span></a> </li>
         <li class="{{ Request::is('student*') ? 'active' : '' }}"> <a href="{{ route('student.index') }}"><i class="fas fa-book-reader"></i> <span>View Students </span></a> </li>

           
        </ul>
      </div>
    </div>
  </div>