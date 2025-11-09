<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Management Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{route('home')}}">SM-System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav m-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route('home')}}">Add Student</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{route('allstudents')}}">All Student</a>
        </li>
        </ul>
        <form action="{{ route('viewstudent') }}" method="GET" class="d-flex mb-3" role="search">
         <input class="form-control me-2" type="search" name="id" placeholder="Search by ID" aria-label="Search" value="{{ request('id') }}">
          @error('id')
            <span class="text-danger">{{$message}}</span>
          @enderror
         <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    </div>
  </div>
</nav>
<body>

    @yield('main')


      <!-- Bootstrap JS -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
      const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.onmouseenter = Swal.stopTimer;
          toast.onmouseleave = Swal.resumeTimer;
        }
      });
      </script>
    @if (session()->has('msg'))
      <script>
      Toast.fire({
        icon: '{{ session('msg')['icon'] ?? 'Success' }}',
        title: '{{ session('msg')['msg'] ?? 'successfull' }}'
      });
      </script>
        @endif
</body>
</html>
