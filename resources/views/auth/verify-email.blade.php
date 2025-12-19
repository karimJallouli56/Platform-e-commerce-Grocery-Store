<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta content="Codescandy" name="author" />
    <title>Verify Email - FreshCart</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" type="image/x-icon" />
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/feather-webfont/dist/feather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" />
</head>

<body>

<!-- Navbar -->
<div class="border-bottom shadow-sm">
    <nav class="navbar navbar-light py-2">
        <div class="container justify-content-center justify-content-lg-between">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo/freshcart-logo.svg') }}" alt="FreshCart Logo" class="d-inline-block align-text-top" />
            </a>
        </div>
    </nav>
</div>

<main>
    <!-- Section -->
    <section class="my-lg-14 my-8">
        <div class="container">
            <div class="row justify-content-center align-items-center">

                <!-- Image -->
                <div class="col-12 col-md-6 col-lg-4 order-lg-1 order-2">
                    <img src="{{ asset('assets/images/svg-graphics/fp-g.svg') }}" alt="Verify Email Graphic" class="img-fluid" />
                </div>

                <!-- Content -->
                <div class="col-12 col-md-6 offset-lg-1 col-lg-4 order-lg-2 order-1 d-flex align-items-center">
                    <div class="w-100">
                        <div class="mb-lg-9 mb-5 text-center">
                            <h1 class="mb-2 h2 fw-bold">Verify Your Email</h1>
                            <p class="text-muted">
                                Before getting started, could you verify your email address by clicking the link we just emailed to you?
                                If you didn’t receive the email, we will gladly send you another.
                            </p>
                        </div>

                        @if (session('status') == 'verification-link-sent')
                            <div class="alert alert-success" role="alert">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </div>
                        @endif

                        <!-- Resend Email Form -->
                        <form method="POST" action="{{ route('verification.send') }}" class="d-grid gap-2 mb-3">
                            @csrf
                            <x-primary-button>
                                {{ __('Resend Verification Email') }}
                            </x-primary-button>
                        </form>

                        <!-- Logout Form -->
                        <form method="POST" action="{{ route('logout') }}" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                {{ __('Log Out') }}
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <!-- Optional Footer Content -->
    </div>
</footer>

<!-- Scripts -->
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/theme.min.js') }}"></script>

</body>
</html>
