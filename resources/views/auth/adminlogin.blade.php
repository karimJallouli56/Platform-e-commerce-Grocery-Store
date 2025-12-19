<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta content="Codescandy" name="author" />
    <title>Sign in - FreshCart</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" type="image/x-icon" />

    <!-- CSS Libraries -->
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/feather-webfont/dist/feather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" />

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-M8S4MT3EYG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag("js", new Date());
        gtag("config", "G-M8S4MT3EYG");
    </script>

    <!-- Microsoft Clarity -->
    <script type="text/javascript">
        (function (c, l, a, r, i, t, y) {
            c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); };
            t = l.createElement(r); t.async = 1; t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "kuc8w5o9nt");
    </script>
</head>

<body>

    <!-- Navbar -->
    <div class="border-bottom shadow-sm">
        <nav class="navbar navbar-light py-2">
            <div class="container justify-content-center justify-content-lg-between">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('assets/images/logo/freshcart-logo.svg') }}" alt="FreshCart Logo"
                        class="d-inline-block align-text-top" />
                </a>
            </div>
        </nav>
    </div>

    <main>
        <section class="my-lg-14 my-8">
            <!-- Session Status -->
            <x-auth-session-status class="alert alert-success text-center mx-auto" style="width: 50%;"
                :status="session('status')" />
            <div class="container">

                <div class="row justify-content-center align-items-center">

                    <!-- Illustration -->
                    <div class="col-12 col-md-6 col-lg-4 order-lg-1 order-2">
                        <img src="{{ asset('assets/images/svg-graphics/signin-g.svg') }}" alt="Sign In Graphic"
                            class="img-fluid" />
                    </div>

                    <!-- Form Area -->
                    <div class="col-12 col-md-6 offset-lg-1 col-lg-4 order-lg-2 order-1">
                        <div class="mb-lg-9 mb-5">
                            <h1 class="mb-1 h2 fw-bold">Log in to FreshCart As Admin</h1>
                            <p>Welcome back! Enter your email to get started.</p>
                        </div>

                        <!-- Form -->
                        <form class="needs-validation" method="POST" action="{{ route('adminlogin') }}">
                            @csrf
                            <div class="row g-3">
                                <!-- Email Address -->
                                <div class="col-12">
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                                        :value="old('email')" required autofocus autocomplete="username"
                                        placeholder="Email" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <!-- Password -->
                                <div class="mt-4 col-12">
                                    <div class="password-field position-relative">
                                        <x-input-label for="password" :value="__('Password')" />
                                        <x-text-input id="password" class="block mt-1 w-full fakePassword"
                                            type="password" name="password" required autocomplete="current-password"
                                            placeholder="*****" />
                                        <span><i class="bi bi-eye-slash passwordToggler"></i></span>
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Remember Me and Forgot Password -->
                                <div class="d-flex justify-content-between">
                                    <div class="form-check">
                                        <label for="remember_me" class="form-check-label">
                                            <input id="remember_me" type="checkbox" class="form-check-input"
                                                name="remember">
                                            <span
                                                class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                                        </label>
                                    </div>
                                    <div>
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}">
                                                {{ __('Forgot your password?') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 d-grid">
                                    <x-primary-button>
                                        {{ __('Log in') }}
                                    </x-primary-button>
                                </div>
                            </div>
                        </form>
                    </div> <!-- End form column -->
                </div> <!-- End row -->
            </div> <!-- End container -->
        </section>
    </main>

    <footer class="footer">
        <div class="container">
        </div>
    </footer>
    <!-- JavaScript -->
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/password.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/validation.js') }}"></script>

</body>

</html>