@extends('admin.layouts.layouts')
@section('section')
    <div class="page-wrapper">
        <div class="content container-fluid">


            <div class="row">
                <div class="col">

                    <div class="page-header">
                        <div class="row">
                            <div class="col">
                                <h3 class="page-title">View Students</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashbord') }}">Dashboard</a></li>

                                    <li class="breadcrumb-item active">View students</li>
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
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($students as $key => $_student)
                                                <td>{{ $key+1 }}</td>
                                                    <td>{{ $_student->name }}</td>
                                                    <td>{{ $_student->email }}</td>
                                                    <td>{{ $_student->phone }}</td>
                                                    <td>
                                                        <form action="{{ route('delete-students', $_student->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete();">
                                                            @csrf
                                                            @method('DELETE') <!-- Add this line -->
                                                            
                                                            <button style="border: none; background: none; padding: 0; margin: 0; cursor: pointer;">
                                                                <i class="feather-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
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
