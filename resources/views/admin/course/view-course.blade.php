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
    
                {{-- Display errors for video_title array --}}
                @foreach ($errors->get('video_title.*') as $error)
                    <li>{{ $error }}</li>
                @endforeach
    
                {{-- Display errors for video_url array --}}
                @foreach ($errors->get('video_url.*') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
   

        <div class="page-header">
            
            <div class="row">
                <div class="col">
                    
                    <h3 class="page-title">List View</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('course.index') }}">Course </a></li>
                        <li class="breadcrumb-item active">Add Course</li>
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
                                        <th>Category</th>
                                        <th>Sub Category</th>
                                        <th>Content</th>
                                        {{-- <th>Video Title</th>
                                        <th>Video Url</th> --}}
                                        <th>Status</th>
                                        <th width="100">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($courses as $key => $_course)
                                        
                                   
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $_course->category->category_name }}</td>
                                        <td>{{ $_course->sub_category_name }}</td>
                                        <td>{!! strip_tags($_course->content) !!}</td>
                                        {{-- <td>{{ $_course->video_title }}</td>
                                        <td>{{ $_course->video_url }}</td> --}}
                                        <td>{{ $_course->status }}</td>
                                        
                                        <td><a href="{{ route('course.edit', $_course->id) }}"><i class="feather-edit"></i></a>
                                                <form action="{{ route('course.destroy', $_course->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete();">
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
                                        <td>1</td>
                                        <td>NSDC</td>
                                        <td>Health Care</td>
                                        <td>Lorem ipsum dolor sit amet consectetur. Condimentum et eget faucibus
                                            tempor. Amet odio diam mattis volutpat sed platea sed pulvinar. Arcu
                                            ut urna sagittis sit eu ante ut urna facilisis. In viverra dui
                                            malesuada adipiscing velit erat eu. Commodo justo id amet
                                            scelerisque gravida id neque. Euismod nisi venenatis arcu nibh
                                            pellentesque nam bibendum proin consequat. Lectus congue congue
                                            vitae enim dignissim justo. Sagittis eu et tellus morbi maecenas
                                            egestas ullamcorper euismod vulputate. Nulla in elit in amet vitae
                                            aliquam.</td>
                                        <td>Healthcare Field with Full Case Study</td>
                                        <td>...</td>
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
<script>
    function confirmDelete() {
        if (confirm('Are you sure you want to remove this Courses ?')) {
            // If the user confirms, the form will be submitted.
            return true;
        } else {
            // If the user cancels, the form submission will be prevented.
            return false;
        }
    }
</script> 
@endsection
