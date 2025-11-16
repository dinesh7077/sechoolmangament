<!DOCTYPE html>
<html lang="en">
<head>
@include('frontend.include.head')
</head>
<body>
<!--==============================
        TOPBAR  START
    ===============================-->
@include('frontend.include.topbar')
<!--==============================
        TOPBAR  END
    ===============================-->
<!--==============================
        MENU START
    ===============================-->
@include('frontend.include.header')
<!-- <div class="menu_search">
        <form>
            <input type="text" placeholder="Search">
            <button class="tf__common_btn" type="submit"><i class="far fa-search"></i> Search</button>
            <span class="close_search"><i class="far fa-times"></i></span>
        </form>
    </div> -->
<!--==============================
        MENU END
    ===============================-->
<!--==============================
        BANNER START
    ===============================-->



@yield('section')



<!--==============================
        INSTRUCTOR END
    ===============================-->
<!--==============================
        FOOTER START
    ===============================-->

    @include('frontend.include.footer')

<!--==============================
        FOOTER END
    ===============================-->
<!--==============================
        SCROLL BUTTON START
    ===============================-->
<div class="tf__scroll_btn"><i class="far fa-long-arrow-up"></i></div>
<!--==============================
        SCROLL BUTTON END
    ===============================-->
<!-- <script type="text/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script> -->
<!--jquery library js-->
@include('frontend.include.script')
 
</body>
</html>
