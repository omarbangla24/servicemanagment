  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

      <div class="d-flex align-items-center justify-content-between">
          <i class="bi bi-list toggle-sidebar-btn"></i>
          <a href="{{ route('indexDashboard') }}" class="logo d-flex align-items-center  mx-3">
              <img src="{{ asset('img/DataLogo/' . $systemData->logo) }}" alt="Logo" style="max-width: 200px;">
              <span class="d-none d-lg-block">{{ $systemData->name }}</span>
          </a>
      </div><!-- End Logo -->

      <nav class="header-nav ms-auto">
          <ul class="d-flex align-items-center">

              @php
                  use App\Models\Reservation;

                  $newReservationCount = 0;

                  if (auth()->check() && auth()->user()->roles === 'admin') {
                      $today = now()->toDateString();
                      $newReservationCount = Reservation::whereDate('booking_date', $today)
                          ->whereIn('status', ['upcoming', 'verification'])
                          ->count();
                  }
              @endphp

              @if (auth()->check() && auth()->user()->roles === 'admin')
                  <li class="nav-item dropdown">
                      <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                          <i class="bi bi-bell"></i>
                          @if ($newReservationCount > 0)
                              <span class="badge bg-primary badge-number">{{ $newReservationCount }}</span>
                          @endif
                      </a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
                          <li class="dropdown-header">
                              You have {{ $newReservationCount }} new reservation(s)
                              <a href="{{ route('indexReservationAdmin') }}">
                                  <span class="badge rounded-pill bg-primary p-2 ms-2">View</span>
                              </a>
                          </li>
                      </ul>
                  </li>
              @endif

              <li class="nav-item dropdown pe-3">

                  <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
                      data-bs-toggle="dropdown">
                      @if (auth()->user()->roles === 'staff')
                          <img src="{{ asset('img/DataStaff/' . auth()->user()->staff->photo) }}" alt="Profile"
                              class="rounded-circle">
                      @elseif (auth()->user()->roles === 'customer')
                          <img src="{{ asset('img/DataCustomer/' . auth()->user()->customers->photo) }}" alt="Profile"
                              class="rounded-circle">
                      @endif
                      <span class="d-none d-md-block dropdown-toggle ps-2">
                          @if (auth()->user()->roles === 'admin')
                              {{ auth()->user()->admins->name ?? '' }}
                          @elseif (auth()->user()->roles === 'staff')
                              {{ auth()->user()->staff->name ?? '' }}
                          @elseif (auth()->user()->roles === 'customer')
                              {{ auth()->user()->customers->name ?? '' }}
                          @endif
                      </span>
                  </a>

                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                      <li class="dropdown-header">
                          @if (auth()->user()->roles === 'admin')
                              <h6>{{ auth()->user()->admins->name ?? '' }}</h6>
                              <span>{{ auth()->user()->roles }}</span>
                          @elseif (auth()->user()->roles === 'staff')
                              <h6>{{ auth()->user()->staff->name ?? '' }}</h6>
                              <span>{{ auth()->user()->roles }}</span>
                          @elseif (auth()->user()->roles === 'customer')
                              <h6>{{ auth()->user()->customers->name ?? '' }}</h6>
                              <span>{{ auth()->user()->roles }}</span>
                          @endif
                      </li>
                      <li>
                          <hr class="dropdown-divider">
                      </li>

                      {{-- <li>
                          <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                              <i class="bi bi-gear"></i>
                              <span>Account Settings</span>
                          </a>
                      </li> --}}
                      <li>
                          <hr class="dropdown-divider">
                      </li>

                      <li>
                          <form action="{{ route('outAuth') }}" method="post">
                              @csrf
                              <button type="submit" class="dropdown-item d-flex align-items-center"> <i
                                      class="bi bi-box-arrow-right"></i>
                                  <span>Logout</span></button>
                          </form>
                      </li>

                  </ul><!-- End Profile Dropdown Items -->
              </li><!-- End Profile Nav -->

          </ul>
      </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
