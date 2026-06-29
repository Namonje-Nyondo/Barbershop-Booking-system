<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'DaHustla Barbershop')</title>

    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">s

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />

    @stack('styles')
  </head>
  <body>
    <div class="container-scroller">

      <!-- Sidebar -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
          <a class="sidebar-brand brand-logo" href="{{ url('/dashboard') }}">DaHustla</a>
          <a class="sidebar-brand brand-logo-mini" href="{{ url('/dashboard') }}">DH</a>
        </div>
        <ul class="nav">
          <li class="nav-item profile">
            <div class="profile-desc">
              <div class="profile-pic">
                <div class="count-indicator">
                  <span class="mdi mdi-account-circle" style="font-size: 2.2rem;"></span>
                </div>
                <div class="profile-name">
                  <h5 class="mb-0 font-weight-normal">{{ auth()->user()->name ?? 'Admin' }}</h5>
                  <span>Barbershop Admin</span>
                </div>
              </div>
              <a href="#" id="profile-dropdown" data-bs-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>
              <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list" aria-labelledby="profile-dropdown">
                <a href="{{ url('/settings') }}" class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-dark rounded-circle">
                      <i class="mdi mdi-cog text-primary"></i>
                    </div>
                  </div>
                  <div class="preview-item-content">
                    <p class="preview-subject ellipsis mb-1 text-small">Account settings</p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="dropdown-item preview-item border-0 bg-transparent w-100 text-start">
                    <div class="preview-thumbnail">
                      <div class="preview-icon bg-dark rounded-circle">
                        <i class="mdi mdi-logout text-danger"></i>
                      </div>
                    </div>
                    <div class="preview-item-content">
                      <p class="preview-subject ellipsis mb-1 text-small">Log out</p>
                    </div>
                  </button>
                </form>
              </div>
            </div>
          </li>
          <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
              <span class="menu-icon"><i class="mdi mdi-speedometer"></i></span>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link {{ request()->is('bookingManagement') ? 'active' : '' }}" href="{{ url('/bookingManagement') }}">
              <span class="menu-icon"><i class="mdi mdi-calendar-check"></i></span>
              <span class="menu-title">Bookings</span>
            </a>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link {{ request()->is('analytics') ? 'active' : '' }}" href="{{ url('/analytics') }}">
              <span class="menu-icon"><i class="mdi mdi-content-cut"></i></span>
              <span class="menu-title">Services</span>
            </a>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link {{ request()->is('settings') ? 'active' : '' }}" href="{{ url('/settings') }}">
              <span class="menu-icon"><i class="mdi mdi-account-circle"></i></span>
              <span class="menu-title">Profile</span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- Sidebar ends -->

      <div class="container-fluid page-body-wrapper">

        <!-- Top navbar -->
        <nav class="navbar p-0 fixed-top d-flex flex-row">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini" href="{{ url('/dashboard') }}">DH</a>
          </div>
          <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
              <span class="mdi mdi-menu"></span>
            </button>
            <ul class="navbar-nav navbar-nav-right ms-auto">
              <li class="nav-item dropdown">
                <a class="nav-link" id="profileDropdown" href="#" data-bs-toggle="dropdown">
                  <div class="navbar-profile">
                    <span class="mdi mdi-account-circle" style="font-size: 1.6rem; color:#6c757d;"></span>
                    <p class="mb-0 d-none d-sm-block navbar-profile-name">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="profileDropdown">
                  <h6 class="p-3 mb-0">Profile</h6>
                  <div class="dropdown-divider"></div>
                  <a href="{{ url('/settings') }}" class="dropdown-item preview-item">
                    <div class="preview-thumbnail">
                      <div class="preview-icon bg-dark rounded-circle">
                        <i class="mdi mdi-cog text-success"></i>
                      </div>
                    </div>
                    <div class="preview-item-content">
                      <p class="preview-subject mb-1">Settings</p>
                    </div>
                  </a>
                  <div class="dropdown-divider"></div>
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item preview-item border-0 bg-transparent w-100 text-start">
                      <div class="preview-thumbnail">
                        <div class="preview-icon bg-dark rounded-circle">
                          <i class="mdi mdi-logout text-danger"></i>
                        </div>
                      </div>
                      <div class="preview-item-content">
                        <p class="preview-subject mb-1">Log out</p>
                      </div>
                    </button>
                  </form>
                </div>
              </li>
            </ul>
            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
              <span class="mdi mdi-format-line-spacing"></span>
            </button>
          </div>
        </nav>
        <!-- Top navbar ends -->

        <div class="main-panel">
          <div class="content-wrapper">
            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
          </div>
          <!-- content-wrapper ends -->

          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">DaHustla Barbershop &copy; {{ date('Y') }}</span>
            </div>
          </footer>
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/misc.js') }}"></script>
    <script src="{{ asset('assets/js/settings.js') }}"></script>

    @stack('scripts')
    <script>
      // Auto-hide flash alerts after 2 seconds
      document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.alert').forEach(function (el) {
          setTimeout(function () {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 500);
          }, 2000);
        });

        // Global confirm dialog for forms with data-confirm
        function confirmDialog(message) {
          return new Promise(function (resolve) {
            // Create overlay
            var overlay = document.createElement('div');
            overlay.style.position = 'fixed';
            overlay.style.left = '0';
            overlay.style.top = '0';
            overlay.style.right = '0';
            overlay.style.bottom = '0';
            overlay.style.background = 'rgba(0,0,0,0.5)';
            overlay.style.display = 'flex';
            overlay.style.alignItems = 'center';
            overlay.style.justifyContent = 'center';
            overlay.style.zIndex = '2000';

            var box = document.createElement('div');
            box.style.background = '#fff';
            box.style.color = '#000';
            box.style.padding = '20px';
            box.style.borderRadius = '8px';
            box.style.maxWidth = '420px';
            box.style.width = '90%';
            box.style.boxSizing = 'border-box';
            box.style.textAlign = 'center';

            var msg = document.createElement('div');
            msg.style.marginBottom = '16px';
            msg.textContent = message;

            var btnRow = document.createElement('div');
            btnRow.style.display = 'flex';
            btnRow.style.justifyContent = 'center';
            btnRow.style.gap = '10px';

            var yes = document.createElement('button');
            yes.className = 'btn btn-sm btn-danger';
            yes.textContent = 'Yes';

            var no = document.createElement('button');
            no.className = 'btn btn-sm btn-secondary';
            no.textContent = 'Cancel';

            btnRow.appendChild(no);
            btnRow.appendChild(yes);
            box.appendChild(msg);
            box.appendChild(btnRow);
            overlay.appendChild(box);
            document.body.appendChild(overlay);

            no.addEventListener('click', function () {
              document.body.removeChild(overlay);
              resolve(false);
            });

            yes.addEventListener('click', function () {
              document.body.removeChild(overlay);
              resolve(true);
            });
          });
        }

        // Intercept form submissions with data-confirm
        document.addEventListener('submit', function (e) {
          var form = e.target;
          if (form && form.matches && form.matches('[data-confirm]')) {
            var msg = form.getAttribute('data-confirm') || 'Are you sure?';
            e.preventDefault();
            confirmDialog(msg).then(function (confirmed) {
              if (confirmed) {
                // submit programmatically
                form.submit();
              }
            });
          }
        }, true);
      });
    </script>
  </body>
</html>