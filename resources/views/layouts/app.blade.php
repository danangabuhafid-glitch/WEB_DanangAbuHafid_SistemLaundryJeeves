<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" type="image/png" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/images/logos/jeeves-logo.png') }}" />
  <link rel="stylesheet" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/css/styles.css') }}" />
  <title>@yield('title', 'Jeeves')</title>
</head>
<body>
  <div class="preloader d-flex align-items-center justify-content-center">
    <div class="position-relative d-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
      <!-- Logo (Inside) -->
      <img src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/images/logos/jeeves-logo.png') }}" alt="loader" class="img-fluid position-absolute" style="width: 70px; z-index: 2;" />
      <!-- Spinner (Outside) -->
      <div class="spinner-border text-primary position-absolute" role="status" style="width: 120px; height: 120px; border-width: 4px; z-index: 1;">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
  </div>
  <div id="main-wrapper">
    <!-- Sidebar Start -->
    <aside class="left-sidebar with-vertical">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="{{ route('dashboard') }}" class="text-nowrap logo-img">
            <img src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/images/logos/jeeves-logo.png') }}" class="dark-logo" alt="Logo-Dark" style="width: 150px;" />
            <img src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/images/logos/jeeves-logo.png') }}" class="light-logo" alt="Logo-light" style="width: 150px;" />
          </a>
          <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
            <i class="ti ti-x"></i>
          </a>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">MENU</span>
            </li>
            <!-- Dummy element to prevent sidebarmenu.js from crashing and overwriting dashboard link -->
            <a href="#" id="get-url" class="d-none"></a>

            <!-- Dashboard -->
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
                <span><i class="ti ti-aperture"></i></span>
                <span class="hide-menu">Halaman Utama</span>
              </a>
            </li>

            @if(auth()->user()->level->level_name == 'Administrator')
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">MASTER DATA</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('master.customers.index') }}" aria-expanded="false">
                <span><i class="ti ti-users"></i></span>
                <span class="hide-menu">Pelanggan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('master.services.index') }}" aria-expanded="false">
                <span><i class="ti ti-wash-machine"></i></span>
                <span class="hide-menu">Layanan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('master.users.index') }}" aria-expanded="false">
                <span><i class="ti ti-user-circle"></i></span>
                <span class="hide-menu">Pengguna</span>
              </a>
            </li>
            @endif

            @if(in_array(auth()->user()->level->level_name, ['Operator', 'Administrator']))
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">OPERASIONAL</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('transactions.index') }}" aria-expanded="false">
                <span><i class="ti ti-shopping-cart"></i></span>
                <span class="hide-menu">Transaksi</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('pickups.index') }}" aria-expanded="false">
                <span><i class="ti ti-package"></i></span>
                <span class="hide-menu">Pengambilan</span>
              </a>
            </li>
            @endif

            @if(in_array(auth()->user()->level->level_name, ['Pimpinan', 'Administrator']))
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">MANAJEMEN</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('reports.index') }}" aria-expanded="false">
                <span><i class="ti ti-file-text"></i></span>
                <span class="hide-menu">Laporan</span>
              </a>
            </li>
            @endif
          </ul>
        </nav>

        <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
          <div class="hstack gap-3">
            <div class="john-img">
              <img src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="40" height="40" alt="user" />
            </div>
            <div class="john-title">
              <h6 class="mb-0 fs-4 fw-semibold">{{ auth()->user()->name }}</h6>
              <span class="fs-2">{{ auth()->user()->level->level_name }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
              @csrf
              <button type="submit" class="border-0 bg-transparent text-primary" tabindex="0" aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
                <i class="ti ti-power fs-6"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </aside>
    <!-- Sidebar End -->
    
    <div class="page-wrapper">
      <!-- Header Start -->
      <header class="topbar">
        <div class="with-vertical">
          <nav class="navbar navbar-expand-lg p-0">
            <ul class="navbar-nav">
              <li class="nav-item nav-icon-hover-bg rounded-circle ms-n2">
                <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                  <i class="ti ti-menu-2"></i>
                </a>
              </li>
            </ul>
            <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
              <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <!-- Dark Mode Toggle -->
                <li class="nav-item nav-icon-hover-bg rounded-circle">
                  <a class="nav-link" href="javascript:void(0)" id="themeToggle">
                    <i class="ti ti-moon fs-6" id="themeIcon"></i>
                  </a>
                </li>
                <!-- Profile Dropdown -->
                <li class="nav-item dropdown">
                  <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="d-flex align-items-center">
                      <div class="user-profile-img">
                        <img src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="35" height="35" alt="user" />
                      </div>
                    </div>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
                    <div class="message-body">
                      <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 dropdown-item">
                        <i class="ti ti-user fs-6"></i>
                        <p class="mb-0 fs-3">Profil Saya</p>
                      </a>
                      <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary mx-3 mt-2 d-block w-85">Keluar</button>
                      </form>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </header>
      <!-- Header End -->
      
      <div class="body-wrapper position-relative min-vh-100 pb-5">
        <div class="container-fluid">

          @yield('content')
        </div>
        
        <!-- Footer -->
        <footer class="footer py-3 text-center bg-white border-top mt-auto" style="position: absolute; bottom: 0; width: 100%;">
          <div class="container-fluid">
            <span class="text-muted fw-semibold">Danang Abu Hafid 2026 | WP | Ukom</span>
          </div>
        </footer>
      </div>
    </div>
  </div>

  <style>
    .premium-toast {
      background: linear-gradient(135deg, #166534 0%, #15803d 50%, #16a34a 100%);
      color: #fff;
      border-radius: 14px;
      box-shadow: 0 12px 35px rgba(34,197,94,.35);
      display: flex;
      align-items: center;
      padding: 16px 20px;
      gap: 16px;
      position: relative;
      overflow: hidden;
      min-width: 320px;
      max-width: 400px;
      margin-bottom: 1rem;
    }
    
    .premium-toast.premium-danger {
      background: linear-gradient(135deg, #991b1b 0%, #b91c1c 50%, #ef4444 100%);
      box-shadow: 0 12px 35px rgba(239,68,68,.35);
    }

    .premium-toast .icon {
      font-size: 24px;
      background: rgba(255,255,255,0.2);
      width: 40px;
      height: 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .premium-toast .content {
      flex: 1;
    }

    .premium-toast .content h4 {
      margin: 0 0 4px 0;
      font-size: 16px;
      font-weight: 700;
      color: #fff;
    }

    .premium-toast .content p {
      margin: 0;
      font-size: 13px;
      opacity: 0.9;
      line-height: 1.4;
    }

    .premium-toast .close-btn {
      cursor: pointer;
      font-size: 20px;
      opacity: 0.7;
      padding: 5px;
      display: flex;
      align-items: flex-start;
      height: 100%;
      align-self: flex-start;
    }
    .premium-toast .close-btn:hover {
      opacity: 1;
    }

    .premium-toast .progress-bar-custom {
      position: absolute;
      bottom: 0;
      left: 0;
      height: 4px;
      width: 100%;
      background: rgba(255,255,255,0.2);
    }

    .premium-toast .progress-bar-custom::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background: #7ed49e;
      transform: scaleX(0);
      transform-origin: left;
      animation: fillProgress 10s linear forwards;
    }

    .premium-toast.premium-danger .progress-bar-custom::after {
      background: #fca5a5;
    }

    @keyframes fillProgress {
      100% { transform: scaleX(1); }
    }
    
    /* Premium Sidebar Hover Effect */
    .sidebar-nav ul .sidebar-item .sidebar-link {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      margin: 2px 12px;
    }
    
    /* Fix for Collapsed (Mini) Sidebar */
    [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .sidebar-nav ul .sidebar-item .sidebar-link {
      margin: 2px 8px;
      width: calc(100% - 16px);
      display: flex;
      justify-content: center;
    }
    [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .sidebar-nav ul .sidebar-item .sidebar-link.active {
      background: transparent !important;
      box-shadow: none !important;
    }
    [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .sidebar-nav ul .sidebar-item .sidebar-link.active i {
      color: #13deb9 !important;
    }
    [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .sidebar-nav ul .sidebar-item .sidebar-link i {
      margin-right: 0 !important;
    }
    [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .brand-logo img {
      width: 100% !important;
      max-width: 65px;
      margin-left: 0;
    }
    [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .fixed-profile {
      display: none !important;
    }

    /* Premium Table Row Hover */
    .table tbody tr {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table tbody tr:hover {
      transform: scale(1.01) translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      position: relative;
      z-index: 10;
      background-color: var(--bs-primary-bg-subtle) !important;
    }
    [data-bs-theme="dark"] .table tbody tr:hover {
      background-color: #2a3447 !important;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    
    .sidebar-nav ul .sidebar-item .sidebar-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, rgba(19, 222, 185, 0.15) 0%, rgba(19, 222, 185, 0.05) 100%);
      transform: translateX(-100%);
      transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 0;
    }
    
    .sidebar-nav ul .sidebar-item .sidebar-link:hover {
      color: #13deb9 !important;
      transform: translateX(6px);
      box-shadow: -4px 4px 15px rgba(19, 222, 185, 0.12);
    }
    
    .sidebar-nav ul .sidebar-item .sidebar-link:hover::before {
      transform: translateX(0);
    }
    
    .sidebar-nav ul .sidebar-item .sidebar-link span,
    .sidebar-nav ul .sidebar-item .sidebar-link i {
      position: relative;
      z-index: 1;
      transition: all 0.3s ease;
    }
    
    .sidebar-nav ul .sidebar-item .sidebar-link:hover i {
      color: #13deb9 !important;
      transform: scale(1.15) rotate(5deg);
    }
    /* Theme Transition */
    .theme-transition,
    .theme-transition *,
    .theme-transition *::before,
    .theme-transition *::after {
      transition: background-color 0.5s ease, color 0.5s ease, border-color 0.5s ease, box-shadow 0.5s ease !important;
    }
    
    #themeIcon {
      transition: all 0.3s ease;
    }
    
    /* Dark Mode Logo Fix (Turns black logo on white bg to white logo on transparent bg) */
    [data-bs-theme="dark"] .logo-img img,
    [data-bs-theme="dark"] .preloader img {
      filter: invert(1) grayscale(100%) brightness(200%);
      mix-blend-mode: screen;
    }
  </style>

  <!-- Toast Wrapper -->
  <div style="position: fixed !important; top: 80px !important; right: 20px !important; z-index: 99999 !important; display: flex; flex-direction: column; align-items: flex-end; pointer-events: none;">
    @if(session('success'))
      <div class="toast premium-toast border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="10000" style="pointer-events: auto;">
        <div class="icon">
          <i class="ti ti-check"></i>
        </div>
        <div class="content">
          <h4>Sukses</h4>
          <p>{{ session('success') }}</p>
        </div>
        <div class="close-btn" data-bs-dismiss="toast" aria-label="Close">
          <i class="ti ti-x"></i>
        </div>
        <div class="progress-bar-custom"></div>
      </div>
    @endif

    @if(session('error'))
      <div class="toast premium-toast premium-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="10000" style="pointer-events: auto;">
        <div class="icon">
          <i class="ti ti-alert-circle"></i>
        </div>
        <div class="content">
          <h4>Kesalahan</h4>
          <p>{{ session('error') }}</p>
        </div>
        <div class="close-btn" data-bs-dismiss="toast" aria-label="Close">
          <i class="ti ti-x"></i>
        </div>
        <div class="progress-bar-custom"></div>
      </div>
    @endif
  </div>

  <!-- Global Transaction Detail Modal -->
  <div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header border-bottom-0 pb-0">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0" id="transactionDetailModalBody">
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="mt-2 text-muted">Memuat detail transaksi...</div>
            </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
  <script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/js/theme/app.init.js') }}"></script>
  <script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/js/theme/theme.js') }}"></script>
  <script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/js/theme/app.min.js') }}"></script>
  <script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/js/theme/sidebarmenu.js') }}"></script>
  
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Toast Setup
      var toastElList = [].slice.call(document.querySelectorAll('.toast'));
      var toastList = toastElList.map(function (toastEl) {
        return new bootstrap.Toast(toastEl);
      });
      toastList.forEach(toast => toast.show());

      // Dark Mode Logic
      const themeToggle = document.getElementById('themeToggle');
      const themeIcon = document.getElementById('themeIcon');
      const htmlElement = document.documentElement;

      // Check Local Storage on load
      const savedTheme = localStorage.getItem('theme') || 'light';
      htmlElement.setAttribute('data-bs-theme', savedTheme);
      if(savedTheme === 'dark') {
          themeIcon.classList.replace('ti-moon', 'ti-sun');
      }

      themeToggle.addEventListener('click', function() {
          // Add transition class to body to animate all elements smoothly
          document.body.classList.add('theme-transition');
          
          let currentTheme = htmlElement.getAttribute('data-bs-theme');
          let newTheme = currentTheme === 'light' ? 'dark' : 'light';
          
          htmlElement.setAttribute('data-bs-theme', newTheme);
          localStorage.setItem('theme', newTheme);
          
          // Animate the icon
          themeIcon.style.transform = 'rotate(180deg)';
          themeIcon.style.opacity = '0';
          
          setTimeout(() => {
              if(newTheme === 'dark') {
                  themeIcon.classList.replace('ti-moon', 'ti-sun');
              } else {
                  themeIcon.classList.replace('ti-sun', 'ti-moon');
              }
              themeIcon.style.transform = 'rotate(0deg)';
              themeIcon.style.opacity = '1';
          }, 150);

          // Remove transition class after animation completes to avoid lagging during regular use
          setTimeout(() => {
              document.body.classList.remove('theme-transition');
          }, 600);
      });
    });
  </script>
  <script>
    // Global listener for opening transaction details in modal
    document.addEventListener('click', function(e) {
        const link = e.target.closest('.link-show-detail');
        if (link) {
            e.preventDefault();
            const url = link.getAttribute('href');
            
            const modalBody = document.getElementById('transactionDetailModalBody');
            modalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-2 text-muted">Memuat detail transaksi...</div>
                </div>
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('transactionDetailModal'));
            modal.show();
            
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                modalBody.innerHTML = html;
                
                // Animasi progress bar (jika ada)
                setTimeout(() => {
                    const bars = modalBody.querySelectorAll('.tracking-progress-bar');
                    bars.forEach(bar => {
                        bar.style.width = bar.getAttribute('data-target-width');
                    });
                }, 150);
            })
            .catch(error => {
                console.error(error);
                modalBody.innerHTML = '<div class="alert alert-danger m-4">Gagal memuat detail transaksi. Silakan coba lagi.</div>';
            });
        }
    });
  </script>
  @stack('scripts')
  <script>
    // Failsafe to ensure preloader doesn't block clicks if theme.js is cached/fails
    window.addEventListener('load', function() {
        var preloader = document.querySelector('.preloader');
        if (preloader) {
            setTimeout(function() {
                preloader.style.pointerEvents = 'none';
                preloader.style.opacity = '0';
                setTimeout(function() {
                    preloader.style.display = 'none';
                }, 1000);
            }, 500);
        }
    });
  </script>
</body>
</html>
