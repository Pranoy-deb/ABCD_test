@extends('layouts.headerfooter')
@section('main')


  <div class="col-lg-4 mx-auto mt-5">
    <div class="card">
      <div class="card-header bg-primary text-white text-center py-3">
        <h4 class="mb-0">🎓 Student Management Form</h4>
      </div>

      <div class="card-body p-4">
        <form action="{{ route('storestudent')}}" method="POST">
            @csrf
          <div class="row g-3">
            <!-- First Name -->
            <div class="col-md-6">
              <label class="form-label">First Name</label>
              <input type="text" value="{{old('first_name')}}" name="first_name"  class="form-control" placeholder="Enter first name" >
              @error('first_name')
              <span class="text-danger">{{$message}}</span>
               @enderror
            </div>

            <!-- Last Name -->
            <div class="col-md-6">
              <label class="form-label">Last Name</label>
              <input type="text" value="{{old('last_name')}}" name="last_name" class="form-control" placeholder="Enter last name" >
            @error('last_name')
              <span class="text-danger">{{$message}}</span>
            @enderror
            </div>

            <!-- Age -->
            <div class="col-6">
              <label class="form-label">Age</label>
              <input type="number" value="{{old('age')}}" name="age" class="form-control" placeholder="Enter age">
              @error('age')
              <span class="text-danger">{{$message}}</span>
               @enderror
            </div>

          <!-- Gender -->
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select class="form-select" name="gender">
              <option disabled {{ old('gender') ? '' : 'selected' }}>Choose...</option>
              <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
              <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
              <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
          </div>


            <!-- Department -->
            <div class="col-12">
              <label class="form-label">Department</label>
              <input type="text" value="{{old('department')}}" name="department" class="form-control" placeholder="e.g. Computer Science">
              @error('department')
              <span class="text-danger">{{$message}}</span>
               @enderror
            </div>

            <!-- Contact -->
            <div class="col-12">
              <label class="form-label">Contact Number</label>
              <input type="tel" name="contact" value="{{old('contact')}}" class="form-control" placeholder="e.g. +8801XXXXXXXXX" >
              @error('contact')
              <span class="text-danger">{{$message}}</span>
               @enderror
            </div>

            <!-- Address -->
            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea class="form-control" name="address" rows="2" placeholder="Enter full address" >{{old('address')}}</textarea>
              @error('address')
              <span class="text-danger">{{$message}}</span>
               @enderror
            </div>
          </div>

          <!-- Submit Button -->
          <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-4">Submit</button>
            <button type="reset" class="btn btn-secondary px-4 ms-2">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection