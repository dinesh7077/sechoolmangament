<!DOCTYPE html>
<html lang="en">
<head>
  @include('admin.include.head')

</head>
<body>
<div class="main-wrapper">
 

  @include('admin.include.header')
  @include('admin.include.menu')

@yield('section')
</div>


@include('admin.include.script')
</body>
</html>
