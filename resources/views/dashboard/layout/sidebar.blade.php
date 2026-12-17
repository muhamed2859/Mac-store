<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from demo.plainadmin.com/inv' by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 06 Oct 2025 10:09:15 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="{{ asset('dashboard-assets')}}/images/favicon.svg" type="image/x-icon" />
  <title>PlainAdmin Demo | Bootstrap 5 Admin Template</title>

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

<body>
  <!-- ======== Preloader =========== -->

  <!-- ======== Preloader =========== -->

  <!-- ======== sidebar-nav start =========== -->
  <aside class="sidebar-nav-wrapper">
    <div class="navbar-logo1">
      <a href="{{route('dashboard.index')}}">
        <img class="mx-5" src="{{ asset('dashboard-assets')}}/images/logo/images1.png" alt="logo" />
      </a>
    </div>
    <nav class="sidebar-nav">
      <ul>
        <li class="nav-item nav-item-has-children">
          <a href="{{route('dashboard.index')}}" >
            <span class="text">Dashboard</span>
          </a>
        </li>

        <li class="nav-item nav-item-has-children">
          <a href="#0" data-bs-toggle="collapse" data-bs-target="#ddmenu_1" aria-controls="ddmenu_1"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="text">Users</span>
          </a>
        </li>

        <li class="nav-item nav-item-has-children">
          <a href="{{route('admin.index')}}" >
            <span class="text">Admins</span>
          </a>
        </li>

         <li class="nav-item nav-item-has-children">
          <a href="{{route('category.index')}}" >
            <span class="text">Category</span>
          </a>
        </li>

         <li class="nav-item nav-item-has-children">
          <a href="{{route('product.index')}}" >
            <span class="text">Product</span>
          </a>
        </li>

        <li class="nav-item nav-item-has-children">
          <a href="{{ route('order.index') }}">
            <span class="text">Order</span>
          </a>
        </li>
      </ul>
    </nav>

  </aside>
  <div class="overlay"></div>
