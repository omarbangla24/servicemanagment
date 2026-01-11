  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          @if (auth()->user()->roles === 'admin')
              <li class="nav-item">
                  <a class="nav-link {{ Request::is('dashboard*') ? '' : 'collapsed' }}"
                      href="{{ route('indexDashboard') }}">
                      <i class="bi bi-grid"></i>
                      <span>Dashboard</span>
                  </a>
              </li><!-- End Dashboard Nav -->

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('users*') || Request::is('staff*') || Request::is('customers*') ? '' : 'collapsed' }}"
                      data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-database"></i><span>Management</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="components-nav"
                      class="nav-content collapse {{ Request::is('users*') || Request::is('staff*') || Request::is('customers*') ? 'show' : '' }}"
                      data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="{{ route('indexUser') }}"
                              class="{{ Request::is('users*') ? 'text-primary' : '' }}">
                              <i class="bi bi-person" style="font-size: 1.2rem;"></i><span>Users</span>
                          </a>
                      </li>
                      <li>
                          <a href="{{ route('indexStaff') }}"
                              class="{{ Request::is('staff*') ? 'text-primary' : '' }}">
                              <i class="bi bi-person" style="font-size: 1.2rem;"></i><span>Staff</span>
                          </a>
                      </li>
                      <li>
                          <a href="{{ route('indexCustomer') }}"
                              class="{{ Request::is('customers*') ? 'text-primary' : '' }}">
                              <i class="bi bi-person" style="font-size: 1.2rem;"></i><span>Customers</span>
                          </a>
                      </li>
                  </ul>
              </li><!-- End Components Nav -->

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('services*') ? '' : 'collapsed' }}"
                      href="{{ route('indexService') }}">
                      <i class="bi bi-bag"></i>
                      <span>Services</span>
                  </a>
              </li>

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('services/category*') ? '' : 'collapsed' }}"
                      href="{{ route('indexCategory') }}">
                      <i class="bi bi-tags"></i>
                      <span>Service Categories</span>
                  </a>
              </li>

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('reservationlist*') ? '' : 'collapsed' }}"
                      href="{{ route('indexReservationAdmin') }}">
                      <i class="bi bi-calendar-event"></i>
                      <span>Reservations</span>
                  </a>
              </li>

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('system*') ? '' : 'collapsed' }}"
                      href="{{ route('indexSystem') }}">
                      <i class="bi bi-journal-bookmark"></i>
                      <span>Settings</span>
                  </a>
              </li>

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('staff-menus*') ? '' : 'collapsed' }}"
                      href="{{ route('staffMenus.index') }}">
                      <i class="bi bi-list-check"></i>
                      <span>Staff Menu Config</span>
                  </a>
              </li>

              <li class="nav-item">
                  <a class="nav-link {{ Request::is('developer*') ? '' : 'collapsed' }}"
                      href="{{ route('developer.index') }}">
                      <i class="bi bi-code-square"></i>
                      <span>Developer Zone</span>
                  </a>
              </li>
          @elseif (auth()->user()->roles === 'staff')
              @php
                  $staff = auth()->user()->staff;
                  $menus = \App\Models\StaffMenu::orderBy('label')->get();
                  $permissions = $staff && is_array($staff->menu_permissions) ? $staff->menu_permissions : [];
              @endphp
              <li class="nav-item">
                  <a class="nav-link {{ Request::is('dashboard*') ? '' : 'collapsed' }}"
                      href="{{ route('indexDashboard') }}">
                      <i class="bi bi-grid"></i>
                      <span>Dashboard</span>
                  </a>
              </li>
              @foreach ($menus as $menu)
                  @php
                      $allowed = empty($permissions) || in_array($menu->key, $permissions, true);
                  @endphp
                  @if ($allowed)
                      <li class="nav-item">
                          <a class="nav-link {{ Request::is($menu->request_pattern) ? '' : 'collapsed' }}"
                              href="{{ route($menu->route) }}">
                              @php
                                  $iconClass = $menu->icon ?: 'bi bi-circle';
                              @endphp
                              <i class="{{ $iconClass }}"></i>
                              <span>{{ $menu->label }}</span>
                          </a>
                      </li>
                  @endif
              @endforeach
              {{-- <li class="nav-item">
                  <a class="nav-link {{ Request::is('reservations*') ? '' : 'collapsed' }}"
                      href="{{ route('indexReservation') }}">
                      <i class="bi bi-calendar-plus"></i>
                      <span>Add Reservation</span>
                  </a>
              </li> --}}
          @elseif (auth()->user()->roles === 'customer')
              <li class="nav-item">
                  <a class="nav-link {{ Request::is('dashboard*') ? '' : 'collapsed' }}"
                      href="{{ route('indexDashboard') }}">
                      <i class="bi bi-grid"></i>
                      <span>Dashboard</span>
                  </a>
              </li><!-- End Dashboard Nav -->
              <li class="nav-item">
                  <a class="nav-link {{ Request::is('reservations*') ? '' : 'collapsed' }}"
                      href="{{ route('indexReservation') }}">
                      <i class="bi bi-grid"></i>
                      <span>Reservations</span>
                  </a>
              </li>
          @endif
      </ul>

  </aside><!-- End Sidebar-->
