{{-- <!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
  
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<div class="container">

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">

                    <div class="row">
                        <div class="col-lg-12">

                            <div class="p-5">

                                <!-- Heading -->
                                <div class="text-center mb-4">
                                    <h1 class="h4 text-gray-900">Admin Login</h1>
                                </div>

                                <!-- Login Form -->
                                <form class="user" method="POST" action="{{ route('admin.login') }}">
                                    @csrf

                                    <!-- Name -->
                                    <div class="form-group mb-3">
                                        <input type="text" 
                                            class="form-control form-control-user"
                                            name="name"
                                            placeholder="Enter Name" required>
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group mb-3">
                                        <input type="email" 
                                            class="form-control form-control-user"
                                            name="email"
                                            placeholder="Enter Email" required>
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group mb-4">
                                        <input type="password" 
                                            class="form-control form-control-user"
                                            name="password"
                                            placeholder="Enter Password" required>
                                    </div>

                                    <!-- Submit Button -->
                              <div class="form-group">

    <button type="submit"
        class="btn btn-primary btn-user w-100 mb-2">
        Login
    </button>

    <button type="submit"
        class="btn btn-danger btn-user w-100">
        Logout
    </button>

</div>

                                    <!-- Error Message -->
                                    @if(session('error'))
                                        <div class="alert alert-danger mt-2">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                </form>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap core JavaScript-->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Core plugin JavaScript-->
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Custom scripts for all pages-->
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<!-- Page level plugins -->
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<!-- Page level custom scripts -->
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
 --}}   
