<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from demo.plainadmin.com/signin by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 06 Oct 2025 10:09:00 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="{{ asset('dashboard-assets')}}/images/favicon.svg" type="image/x-icon" />
  <title>Sign In | PlainAdmin Demo</title>

  <!-- ========== All CSS files linkup ========= -->
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/bootstrap.min.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/lineicons.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/quill/bubble.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/quill/snow.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/fullcalendar.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/morris.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/datatable.css" />
  <link rel="stylesheet" href="{{ asset('dashboard-assets')}}/css/main.css" />
</head>

<body >

    <!-- ========== header end ========== -->

    <!-- ========== signin-section start ========== -->
    <section class="signin-section">
      <div class="container-fluid">
        <!-- ========== title-wrapper start ========== -->
        <div class="title-wrapper pt-10">
          <div class="row align-items-center">
            <div class="col-md-6">
              <div class="title">
                <h1 class=" text-primary">Sign in</h1>
              </div>
            </div>
            <!-- end col -->

          </div>
          <!-- end row -->
        </div>
        <!-- ========== title-wrapper end ========== -->

        <div class="row g-0 auth-row">
          <div class="col-lg-6">
            <div class="auth-cover-wrapper bg-primary-100">
              <div class="auth-cover">
                <div class="title text-center">
                  <h1 class="text-primary mb-10">Welcome Back</h1>
                  <p class="text-medium">
                    Sign in to your Existing account to continue
                  </p>
                </div>
                <div class="cover-image">
                  <img src="{{ asset('dashboard-assets')}}/images/auth/signin-image.svg" alt="" />
                </div>
                <div class="shape-image">
                  <img src="{{ asset('dashboard-assets')}}/images/auth/shape.svg" alt="" />
                </div>
              </div>
            </div>
          </div>
          <!-- end col -->
          <div class="col-lg-6">
            <div class="signin-wrapper">
              <div class="form-wrapper">
                <h6 class="mb-15">Sign In Form</h6>
                <p class="text-sm mb-25">
                  Start creating the best possible user experience for you
                  customers.
                </p>
                <form action="{{route('dashboard.check')}}" method="POST">
                    @csrf
                  <div class="row">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Email" />
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                      <div class="input-style-1">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Password" />
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-xxl-6 col-lg-12 col-md-6">
                      <div class="form-check checkbox-style mb-30">
                        <input class="form-check-input" type="checkbox" value="" id="checkbox-remember" />
                        <label class="form-check-label" for="checkbox-remember">
                          Remember me next time</label>
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-xxl-6 col-lg-12 col-md-6">
                      <div class="text-start text-md-end text-lg-start text-xxl-end mb-30">
                        <a href="reset-password.html" class="hover-underline">
                          Forgot Password?
                        </a>
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                      <div class="button-group d-flex justify-content-center flex-wrap">
                        <button class="main-btn primary-btn btn-hover w-100 text-center">
                          Sign In
                        </button>
                      </div>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
                <div class="singin-option pt-40">
                  <p class="text-sm text-medium text-center text-gray">
                    Easy Sign In With
                  </p>
                  <div class="button-group pt-40 pb-40 d-flex justify-content-center flex-wrap">
                    <button class="main-btn primary-btn-outline m-2">
                      <i class="lni lni-facebook-fill mr-10"></i>
                      Facebook
                    </button>
                    <button class="main-btn danger-btn-outline m-2">
                      <i class="lni lni-google mr-10"></i>
                      Google
                    </button>
                  </div>
                  <p class="text-sm text-medium text-dark text-center">
                    Don’t have any account yet?
                    <a href="signup.html">Create an account</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <!-- end col -->
        </div>
        <!-- end row -->
      </div>
    </section>
    <!-- ========== signin-section end ========== -->


  </main>
  <!-- ======== main-wrapper end =========== -->

  <!-- ============ Theme Option Start ============= -->
  <button class="option-btn">
    <i class="lni lni-cog"></i>
  </button>
  <div class="option-overlay"></div>
  <div class="option-box">
    <div class="option-header">
      <h5>Settings</h5>
      <button class="option-btn-close text-gray">
        <i class="lni lni-close"></i>
      </button>
    </div>
    <h6 class="mb-10">Layout</h6>
    <ul class="mb-30">
      <li><button class="leftSidebarButton active">Left Sidebar</button></li>
      <li><button class="rightSidebarButton">Right Sidebar</button></li>
    </ul>

    <h6 class="mb-10">Theme</h6>
    <ul class="d-flex flex-wrap align-items-center">
      <li>
        <button class="lightThemeButton active">
          Light Theme + Sidebar 1
        </button>
      </li>
      <li><button class="darkThemeButton">Dark Theme + Sidebar 1</button></li>
    </ul>

    <div class="promo-box">
      <div class="promo-icon">
        <img class="mx-auto" src="{{ asset('dashboard-assets')}}/images/logo/logo-icon-big.svg" alt="Logo">
      </div>
      <h3>Upgrade to PRO</h3>
      <p>Improve your development process and start doing more with PlainAdmin PRO!</p>
      <a href="https://plainadmin.com/pro" target="_blank" rel="nofollow" class="main-btn primary-btn btn-hover">
        Upgrade to PRO
      </a>
    </div>
  </div>
  <!-- ============ Theme Option End ============= -->

  <!-- ========= All Javascript files linkup ======== -->
  <script src="{{ asset('dashboard-assets')}}/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/Chart.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/apexcharts.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/dynamic-pie-chart.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/moment.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/fullcalendar.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/jvectormap.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/world-merc.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/polyfill.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/quill.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/datatable.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/Sortable.min.js"></script>
  <script src="{{ asset('dashboard-assets')}}/js/main.js"></script>
</body>


<!-- Mirrored from demo.plainadmin.com/signin by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 06 Oct 2025 10:09:01 GMT -->
</html>
