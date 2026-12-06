<div class="sidebar-wrap  sidebar-pushcontent">
    <!-- Add overlay or fullmenu instead overlay -->
    <div class="closemenu text-muted">Close Menu</div>
    <div class="sidebar dark-bg">
        <!-- user information -->
        <div class="row my-3">
            <div class="col-12 ">
                <div class="card shadow-sm bg-opac text-white border-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <figure class="avatar avatar-44 rounded-15">
                                    <img src="{{ asset('assets/img/user1.jpg') }}" alt="">
                                </figure>
                            </div>
                            <div class="col px-0 align-self-center">
                                <p class="mb-1">Maxartkiller</p>
                                <p class="text-muted size-12">New York City, US</p>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="btn btn-44 btn-light">
                                    <i class="bi bi-box-arrow-right"></i>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card bg-opac text-white border-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h1 class="display-4">100.00</h1>
                                </div>
                                <div class="col-auto">
                                    <p class="text-muted">Wallet Balance</p>
                                </div>
                                <div class="col text-end">
                                    <p class="text-muted"><a href="addmoney.html" >+ Top up</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- user emnu navigation -->
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.html">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-house-door"></i></div>
                            <div class="col">Dashboard</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Master</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Region</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <!--
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Region</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Pooling</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Sector</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Wind</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            -->
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">City</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Ethnic</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Education</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Occupation</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Hobby</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Family Member</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Marriage Status</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Member Status</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Age Group</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Chruch</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Ministry</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Commission</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Event Reguler</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Event Non Reguler</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Mutation</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Visit Privacy</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Visit Reason</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="profile.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar2"></i></div>
                                <div class="col">Visit Status</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li><a class="dropdown-item nav-link" href="settings.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col">Verse</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="chat.html" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-chat-text"></i></div>
                            <div class="col">Messages</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="notifications.html" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-bell"></i></div>
                            <div class="col">Notification</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="blog.html" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-newspaper"></i></div>
                            <div class="col">Blogs</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="style.html" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-palette"></i></div>
                            <div class="col">Style <i class="bi bi-star-fill text-warning small"></i></div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="pages.html" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-file-earmark-text"></i></div>
                            <div class="col">Pages <span class="badge bg-info fw-light">new</span></div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="signin.html" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-box-arrow-right"></i></div>
                            <div class="col">Logout</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>