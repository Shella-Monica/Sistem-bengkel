
<div class="sidebar-wrapper sidebar-theme">
    <nav id="sidebar">
        <div class="navbar-nav theme-brand flex-row text-center">
            <div class="nav-logo w-50">
                <div class="nav-item theme-logo">
                    <a href="{{ url('dashboard') }}">
                   <div style="display: flex; justify-content: flex-start;">
    <img src="{{ asset('asset/cork/src/assets/img/logosjm1.png') }}" 
         class="navbar-logo" 
         alt="logo" width="160" height="80">
</div>
 </a>
                </div>
            </div>
            <div class="nav-item sidebar-toggle">
                <div class="btn-toggle sidebarCollapse">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        <ul class="list-unstyled menu-categories" id="accordionExample">
           {{--   <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </div>
            </li>--}}
            @if (@Auth::user()->role==24)
                
            
            <ul class="list-unstyled menu-categories" id="accordionExample">
            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Home</span>
                </div>
            </li>@endif
            <li class="menu @if ($web['page'] == 'dashboard') active @endif">
                <a href="{{ url('dashboard') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>
            @if (Auth::user()->role==24)
            @can('View Cashier')
                <li class="menu @if ($web['page'] == 'cashier') active @endif">
                    <a href="{{ url('cashier') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Kasir</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif
           {{--  <li class="menu @if ($web['page'] == 'dashboard') active @endif">
                <a href="{{ url('dashboard') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>
            @if (Auth::user()->role==24)
            @can('View Cashier')
                <li class="menu @if ($web['page'] == 'cashier') active @endif">
                    <a href="{{ url('cashier') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Kasir</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif--}} 
              @if (Auth::user()->role==24)
         @if (Auth::user()->can('View Item Category') || Auth::user()->can('View Item') || Auth::user()->can('View Service Category') || Auth::user()->can('View Service') || Auth::user()->can('View Mechanic') || Auth::user()->can('View Vendor'))
                <li class="menu menu-heading">
                    <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg><span>Data Master</span>
                    </div>
                </li>
            @endif
            @if (Auth::user()->can('View Item Category') || Auth::user()->can('View Item'))
                @php
                    $arrMenuItem = ['item_category', 'item'];
                @endphp
                <li class="menu {{ in_array($web['page'], $arrMenuItem) ? 'actice' : '' }}">
                    <a href="#item_menu" data-bs-toggle="collapse" aria-expanded="{{ in_array($web['page'], $arrMenuItem) ? 'true' : 'false' }}" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-layout">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="3" y1="9" x2="21" y2="9"></line>
                                <line x1="9" y1="21" x2="9" y2="9"></line>
                            </svg>
                            <span>Barang</span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                    </a>
                    <ul class="collapse submenu list-unstyled {{ in_array($web['page'], $arrMenuItem) ? 'show' : '' }}" id="item_menu" data-bs-parent="#accordionExample">
                        @can('View Item Category')
                            <li class="@if ($web['page'] == 'item_category') active @endif">
                                <a href="{{ url('item-category') }}"> Kategori Barang </a>
                            </li>
                        @endcan
                        @can('View Item')
                            <li class="@if ($web['page'] == 'item') active @endif">
                                <a href="{{ url('item') }}"> Data barang </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif
               
            @if (Auth::user()->can('View Service Category') || Auth::user()->can('View Service'))
                @php
                    $arrMenuService = ['service_category', 'service'];
                @endphp
                <li class="menu {{ in_array($web['page'], $arrMenuService) ? 'active' : '' }}">
                    <a href="#service_menu" data-bs-toggle="collapse" aria-expanded="{{ in_array($web['page'], $arrMenuService) ? 'true' : 'false' }}" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-zap">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                            </svg>
                            <span>Jasa</span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                    </a>
                    <ul class="collapse submenu list-unstyled {{ in_array($web['page'], $arrMenuService) ? 'show' : '' }}" id="service_menu" data-bs-parent="#accordionExample">
                        @can('View Service Category')
                            <li class="@if ($web['page'] == 'service_category') active @endif">
                                <a href="{{ url('service-category') }}"> Kategori Jasa </a>
                            </li>
                        @endcan
                        @can('View Service')
                            <li class="@if ($web['page'] == 'service') active @endif">
                                <a href="{{ url('service') }}"> Data Jasa </a>
                            </li>
                        </ul>
                    @endcan
                </li>
            @endif
             @endif

              @if (Auth::user()->role==24)
            @can('View Mechanic')
                <li class="menu {{ $web['page'] == 'mechanic' ? 'active' : '' }}">
                    <a href="{{ url('mechanic') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <span>Mekanik</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif
            @if (Auth::user()->role==24)
            @if (Auth::user()->can('View Transaction') || Auth::user()->can('View Purchase') || Auth::user()->can('View Stock Out') || Auth::user()->can('View Wage'))
                <li class="menu menu-heading">
                    <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg><span>Transaksi</span>
                    </div>
                </li>
            @endif
            @can('View Transaction')
                <li class="menu @if ($web['page'] == 'transaction') active @endif">
                    <a href="{{ url('transaction') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <span>Transaksi Penjualan</span>
                        </div>
                    </a>
                </li>
            @endcan
            @can('View Purchase')
                <li class="menu @if ($web['page'] == 'purchase') active @endif">
                    <a href="{{ url('purchase') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                           <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<g clip-path="url(#clip0_386_238)">
									<path
										d="M18.4088 14.4304H5.66788C4.86664 14.4304 4.18686 13.7993 4.18686 12.9981V1.90796C4.18686 0.834962 3.33725 -0.0390625 2.26898 -0.0390625H1.61835C1.35132 -0.0390625 1.13281 0.179444 1.13281 0.446473C1.13281 0.713502 1.35132 0.932008 1.61835 0.932008H2.26898C2.80304 0.932008 3.21579 1.3739 3.21579 1.90796V12.9981C3.21579 14.3382 4.3277 15.4016 5.66788 15.4016H18.4088C18.6759 15.4016 18.8944 15.1831 18.8944 14.9161C18.8944 14.6489 18.6759 14.4304 18.4088 14.4304Z"
										fill="currentColor" />
									<path
										d="M7.38678 16.1444C6.33301 16.1444 5.47852 16.9991 5.47852 18.0527C5.47852 19.1063 6.33301 19.9609 7.38678 19.9609C8.4404 19.9609 9.2949 19.1063 9.2949 18.0527C9.2949 16.9991 8.4404 16.1444 7.38678 16.1444ZM7.38678 18.9899C6.86722 18.9899 6.44959 18.5674 6.44959 18.0527C6.44959 17.5331 6.8721 17.1156 7.38678 17.1156C7.90146 17.1156 8.32383 17.538 8.32383 18.0527C8.32871 18.5722 7.90635 18.9899 7.38678 18.9899Z"
										fill="currentColor" />
									<path
										d="M15.3061 16.1444C14.2525 16.1444 13.3978 16.9991 13.3978 18.0527C13.3978 19.1063 14.2525 19.9609 15.3061 19.9609C16.3597 19.9609 17.2144 19.1063 17.2144 18.0527C17.2144 16.9991 16.355 16.1444 15.3061 16.1444ZM15.3061 18.9899C14.7865 18.9899 14.3691 18.5674 14.3691 18.0527C14.3691 17.5331 14.7914 17.1156 15.3061 17.1156C15.8257 17.1156 16.2433 17.538 16.2433 18.0527C16.2433 18.5722 15.8208 18.9899 15.3061 18.9899Z"
										fill="currentColor" />
									<path
										d="M14.5778 3.0686C14.5778 2.5878 14.1846 2.19458 13.7038 2.19458H9.28528C8.80447 2.19458 8.41125 2.5878 8.41125 3.0686V6.71027C8.41125 7.19093 8.80447 7.5843 9.28528 7.5843H13.7038C14.1844 7.5843 14.5778 7.19093 14.5778 6.71027V3.0686ZM9.38233 6.61307V4.62226H13.5582V6.61307H9.38233ZM13.5582 3.16565V3.65119H9.38233V3.16565H13.5582Z"
										fill="currentColor" />
									<path
										d="M11.1789 8.89514C11.1789 8.41449 10.7857 8.02112 10.3048 8.02112H5.88635C5.4057 8.02112 5.01233 8.41449 5.01233 8.89514V12.5368C5.01233 13.0175 5.40555 13.4108 5.88635 13.4108H10.3048C10.7857 13.4108 11.1789 13.0175 11.1789 12.5368V8.89514ZM5.9834 12.4398V10.4489H10.1591V12.4398H5.9834ZM10.1593 8.99234V9.47788H5.9834V8.99234H10.1593Z"
										fill="currentColor" />
									<path
										d="M17.9767 8.89514C17.9767 8.41449 17.5835 8.02112 17.1027 8.02112H12.6842C12.2034 8.02112 11.8102 8.41449 11.8102 8.89514V12.5368C11.8102 13.0175 12.2034 13.4108 12.6842 13.4108H17.1027C17.5835 13.4108 17.9767 13.0175 17.9767 12.5368V8.89514ZM12.7813 12.4398V10.4489H16.957V12.4398H12.7813ZM16.957 8.99234V9.47788H12.7813V8.99234H16.957Z"
										fill="currentColor" />
								</g>
								<defs>
									<clipPath id="clip0_386_238">
										<rect width="20" height="20" fill="white" />
									</clipPath>
								</defs>
							</svg>
                        <span>Pembelian Barang</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif

      {{--   @if (Auth::user()->role==24)
        @can('View Transaction')
        <li class="menu @if ($web['page'] == 'transaction') active @endif">
            <a href="{{ url('transaction') }}" aria-expanded="false" class="dropdown-toggle">
                <div class="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Transaksi Penjualan</span>
                </div>
            </a>
        </li>
        @endcan
        @endif--}} 

      
               {{--   @if (Auth::user()->role ==24)
                @can('View Purchase')
                <li class="menu @if ($web['page'] == 'purchase') active @endif">
                    <a href="{{ url('purchase') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_386_238)">
                                    <path
                                        d="M18.4088 14.4304H5.66788C4.86664 14.4304 4.18686 13.7993 4.18686 12.9981V1.90796C4.18686 0.834962 3.33725 -0.0390625 2.26898 -0.0390625H1.61835C1.35132 -0.0390625 1.13281 0.179444 1.13281 0.446473C1.13281 0.713502 1.35132 0.932008 1.61835 0.932008H2.26898C2.80304 0.932008 3.21579 1.3739 3.21579 1.90796V12.9981C3.21579 14.3382 4.3277 15.4016 5.66788 15.4016H18.4088C18.6759 15.4016 18.8944 15.1831 18.8944 14.9161C18.8944 14.6489 18.6759 14.4304 18.4088 14.4304Z"
                                        fill="currentColor" />
                                    <path
                                        d="M7.38678 16.1444C6.33301 16.1444 5.47852 16.9991 5.47852 18.0527C5.47852 19.1063 6.33301 19.9609 7.38678 19.9609C8.4404 19.9609 9.2949 19.1063 9.2949 18.0527C9.2949 16.9991 8.4404 16.1444 7.38678 16.1444ZM7.38678 18.9899C6.86722 18.9899 6.44959 18.5674 6.44959 18.0527C6.44959 17.5331 6.8721 17.1156 7.38678 17.1156C7.90146 17.1156 8.32383 17.538 8.32383 18.0527C8.32871 18.5722 7.90635 18.9899 7.38678 18.9899Z"
                                        fill="currentColor" />
                                    <path
                                        d="M15.3061 16.1444C14.2525 16.1444 13.3978 16.9991 13.3978 18.0527C13.3978 19.1063 14.2525 19.9609 15.3061 19.9609C16.3597 19.9609 17.2144 19.1063 17.2144 18.0527C17.2144 16.9991 16.355 16.1444 15.3061 16.1444ZM15.3061 18.9899C14.7865 18.9899 14.3691 18.5674 14.3691 18.0527C14.3691 17.5331 14.7914 17.1156 15.3061 17.1156C15.8257 17.1156 16.2433 17.538 16.2433 18.0527C16.2433 18.5722 15.8208 18.9899 15.3061 18.9899Z"
                                        fill="currentColor" />
                                    <path
                                        d="M14.5778 3.0686C14.5778 2.5878 14.1846 2.19458 13.7038 2.19458H9.28528C8.80447 2.19458 8.41125 2.5878 8.41125 3.0686V6.71027C8.41125 7.19093 8.80447 7.5843 9.28528 7.5843H13.7038C14.1844 7.5843 14.5778 7.19093 14.5778 6.71027V3.0686ZM9.38233 6.61307V4.62226H13.5582V6.61307H9.38233ZM13.5582 3.16565V3.65119H9.38233V3.16565H13.5582Z"
                                        fill="currentColor" />
                                    <path
                                        d="M11.1789 8.89514C11.1789 8.41449 10.7857 8.02112 10.3048 8.02112H5.88635C5.4057 8.02112 5.01233 8.41449 5.01233 8.89514V12.5368C5.01233 13.0175 5.40555 13.4108 5.88635 13.4108H10.3048C10.7857 13.4108 11.1789 13.0175 11.1789 12.5368V8.89514ZM5.9834 12.4398V10.4489H10.1591V12.4398H5.9834ZM10.1593 8.99234V9.47788H5.9834V8.99234H10.1593Z"
                                        fill="currentColor" />
                                    <path
                                        d="M17.9767 8.89514C17.9767 8.41449 17.5835 8.02112 17.1027 8.02112H12.6842C12.2034 8.02112 11.8102 8.41449 11.8102 8.89514V12.5368C11.8102 13.0175 12.2034 13.4108 12.6842 13.4108H17.1027C17.5835 13.4108 17.9767 13.0175 17.9767 12.5368V8.89514ZM12.7813 12.4398V10.4489H16.957V12.4398H12.7813ZM16.957 8.99234V9.47788H12.7813V8.99234H16.957Z"
                                        fill="currentColor" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_386_238">
                                        <rect width="20" height="20" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        <span>Pembelian Barang</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif
            @if (Auth::user()->role==24)
            @can('View Item Category')
            <li class="menu @if ($web['page'] == 'item_category') active @endif">
                <a href="item-category" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Kategori Barang</span>
                    </div>
                </a>
            </li>
            @endcan
            @endif
            @if (Auth::user()->role ==24)@can('View Item')
            <li class="menu @if ($web['page'] == 'item') active @endif">
                <a href="item" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Data Barang</span>
                    </div>
                </a>
            </li>
            @endcan
            @endif
            @if (Auth::user()->role == 24)
            @can('View Service Category')
            <li class="menu @if ($web['page'] == 'service_category') active @endif">
                <a href="service-category" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Kategori Jasa</span>
                    </div>
                </a>
            </li>
        @endcan
        @endif
         @if (Auth::user()->role == 24)
            @can('View Service')
            <li class="menu @if ($web['page'] == 'service') active @endif">
                <a href="service" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Data Jasa</span>
                    </div>
                </a>
            </li>
            @endcan
            @endif--}}
           
            @if (Auth::user()->role==26)
            @can('View User Management')
            <li class="menu @if ($web['page'] == 'user_management') active @endif">
                <a href="user-management" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>User Management</span>
                    </div>
                </a>
            </li>
        @endcan
        @endif
          
          {{--   @if (Auth::user()->role == 26)
            @can('View Bonus')
                <li class="menu @if ($web['page'] == 'bonus') active @endif">
                    <a href="{{ url('bonus') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-pie-chart">
                                <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                                <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                            </svg>
                            <span>Bonus Mekanik</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif--}} 
            


            @if (Auth::user()->role == 26)
            @can('View Report')
                <li class="menu @if ($web['page'] == 'report') active @endif">
                    <a href="{{ url('report') }}" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file">
                                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                <polyline points="13 2 13 9 20 9"></polyline>
                            </svg>
                            <span>Laporan</span>
                        </div>
                    </a>
                </li>
            @endcan
            @endif
        </ul>
    </nav>

</div>
