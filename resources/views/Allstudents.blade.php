@extends('layouts.headerfooter')
@section('main')
  {{-- {{dd($students);}} --}}
  <div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-3">
      <div class="card-header bg-primary text-white text-center py-3">
        <h4 class="mb-0">🎓 All Registered Students</h4>
      </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead>
              <tr class="text-center">
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Department</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Action</th>
              </tr>
            </thead>
              @forelse ($students as $student)
              <tbody>
              <tr>
                <td class="text-center">{{$student->id}}</td>
                <td>{{$student->first_name}}</td>
                <td>{{$student->last_name}}</td>
                <td class="text-center">{{$student->age}}</td>
                <td class="text-center">{{$student->gender}}</td>
                <td>{{$student->department}}</td>
                <td>{{$student->contact}}</td>
                <td>{{$student->address}}</td>
                <td class="text-center">
                  <a href="{{ route('editstudent',$student) }}" class="btn btn-success btn-sm">Edit</a>
                  <a href="{{ route('deletestudent',$student) }}" class="btn btn-danger btn-sm ms-1">Delete</a>
                </td>
              </tr>
            </tbody>
            @empty
            <h4 class="text-center">No Student Found!</h4>
           @endforelse
          
          </table>
        </div>
      </div><nav>{{$students->links()}}</nav>
    </div>
  </div>
  
@endsection