<nav class="navbar-expand-lg tf__main_menu">
    <div class="container">
        <div class="row">
            <div class="col-lg-2">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('frontend/images/logo.jpg') }}" class="img-fluid w-100">
                </a>
                <a class="toggleMenu" href="#">
                    <i class="far fa-bars menu_bar_icon"></i>
                </a>
            </div>
            <div class="col-lg-10">
                @if (!session('USER_LOGIN'))
                    <div class="header-action-icon-2 dropdown">
                        <a href="#" class="my_account"><i class="far fa-user" aria-hidden="true"></i> My
                            Account</a>
                        <div class="dropdown-content">
                            <a href="{{ route('student.login') }}">Login</a>
                            <a href="{{ route('student.ragister') }}"> Create an Account</a>
                            {{-- <a href="{{ route('student.change_password') }}">Change Password</a> --}}
                            {{-- <a href="index.html">Log Out</a> --}}
                        </div>
                    </div>
                @else
                    <div class="header-action-icon-2 dropdown">
                        <a href="#" class="my_account"><i class="far fa-user" aria-hidden="true"></i>
                            {{ session('USER_NAME') }}</a>
                        <div class="dropdown-content">
                            {{-- <a href="{{ route('student.login') }}">Login</a> --}}
                            {{-- <a href="{{ route('student.ragister') }}"> Create an Account</a> --}}
                            <a href="{{ route('student.change_password') }}">Change Password</a>
                            <a href="{{ route('student.logout') }}">Log Out</a>
                        </div>
                    </div>
                @endif
                <div class="navbar-collapse mtb-40">
                    <ul class="nav2">
                        <li>
                            <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a>
                        </li>
                        <li>
                            <a href="{{ route('about_us') }}"
                                class="{{ Request::is('about_us') ? 'active' : '' }}">About us</a>
                        </li>
                        <li class="test">
                            <a href="#"
                                class="parent {{ Request::is('courses*') ? 'active' : ''}}">Our
                                Courses
                                <i class="far fa-angle-down" aria-hidden="true"></i>
                            </a>
                            <ul>
                                @foreach (get_category() as $_category)
                                    <li>
                                        <a href="#"
                                            class="{{ Request::is('courses/'.$_category->category_name.'*') ? 'active' : '' }}">{{ $_category->category_name }}</a>
                                        <ul>
                                            @php
                                                $courses = courses($_category->id);
                                            @endphp
                                            @foreach ($courses as $_course)
                                                <li>
                                                    <a href="{{ route('more_courses', ['category_id' => $_category->category_name, 'sub_category_name' => $_course->sub_category_name]) }}"
                                                        class="{{ Request::fullUrl() == route('more_courses', ['category_id' => $_category->category_name, 'sub_category_name' => $_course->sub_category_name]) ? 'active' : '' }}">
                                                        {{ $_course->sub_category_name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </li>

                        <li>
                            <a href="{{ route('contact_us') }}"
                                class="{{ Request::is('contact_usa') ? 'active' : '' }}">Enquiry</a>
                        </li>
                        <li>
                            <a href="{{ route('contact_us') }}"
                                class="{{ Request::is('contact_us') ? 'active' : '' }}">Contact Us</a>
                        </li>
                        <div class="tf__right_menu d-flex flex-wrap">
                            <li><a class="signin" href="#">+91 8881 022 224</a></li>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
