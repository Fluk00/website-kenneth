<?php

$temph1 = Session::get('temph1');
$temph2 = Session::get('temph2');
$temph3 = Session::get('temph3');
$temph4 = Session::get('temph4');
$browser = Session::get('browser');
$ip = Session::get('ip');
$id_user = Auth::guard('admin')->user()->id_member;
$id_group = Auth::guard('admin')->user()->id_group;

//$menu = DB::select("CALL sp_landing ('getmenu','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_group','','','','','','','','','','','','','','','','','','','')");
$menu = DB::select("CALL sp_global_menu ('getmenu','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_group','','','','','','','','','','','','','','','','','','','')");

// dump($menu);
$menu = explode(",", $menu[0]->listmenu);
// dump($menu);


?>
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
                                <a href="{{ url('myprofile') }}">
                                    <figure class="avatar avatar-44 rounded-15">
                                        <img src="{{ '../public/img/profile/'. Auth::guard('admin')->user()->photomember }}"
                                            alt="gambar">
                                    </figure>
                                </a>
                            </div>

                            <div class="col px-0 align-self-center">
                                <a href="{{ url('myprofile') }}">
                                    <p class="mb-1">{{ Auth::guard('admin')->user()->namemember ??
                                        Auth::guard('admin')->user()->name ?? '' }}</p>
                                    @if (trim((string) session('namechurch', '')) !== '')<p class="mb-1 size-12">{{ session('namechurch') }}</p>@endif

                                    <p class="text-muted size-12">20.12.001</p>
                                </a>

                            </div>

                            <div class="col-auto">
                                <a href="{{ url('mycard') }}" class="btn btn-44 btn-light">
                                    <i class="bi bi-credit-card size-32"></i>

                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf

                                </form>

                            </div>

                        </div>

                    </div>

                    <!--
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
                    -->

                </div>

            </div>

        </div>



        <!-- user emnu navigation -->

        <div class="row">
            <div class="col-12">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ url('index')}}">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-house-door"></i></div>

                            <div class="col">Home</div>

                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>

                        </a>

                    </li>

                    <hr>

                    <?php if (in_array("111", $menu)) : ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Master</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (in_array("11101", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/region') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">1. Region, Sector </div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11102", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/country') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">2. Country,Province, City</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11103", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/education') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">3. Edu, Occup, Hobby</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11104", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/age') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">4. Age, Blood, Ethnic</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11105", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/family') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">5. Family, Marriage</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11106", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/statusmember') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">6. Member, Mutation</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11107", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/ministry') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">7. Ministry, Commission</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11108", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/event') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">8. Event Reg , Nonreg</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11109", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/visit') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">9. Visit Priv, Rea, Sta</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11110", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/church') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">10. Institution, Verse</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11111", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/location') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">11. Location</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11112", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/qrgenerator') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">12. QR Code</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11113", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/mydevotional') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">13. Devotional</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>

                        </ul>

                    </li>

                    <?php endif ?>

                    <?php if (in_array("112", $menu)) : ?>
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Membership</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>

                        <ul class="dropdown-menu">
                            <?php if (in_array("11201", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/member') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Member</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11202", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/guest') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Guest</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if (in_array("113", $menu)) : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Schedules</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (in_array("11301", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/visit/request') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Visitation</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11302", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/devotional') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Devotional</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11202", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/events') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Events & News</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11303", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/qrgenerator') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">QR Code</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11304", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/schedule/reservation') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Reservation</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11305", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/schedule/personnels') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Personnels</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11306", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/calender') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Calender</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if (in_array("116", $menu)) : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Offering</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (in_array("11601", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/member') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Master</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11602", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Entries</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                            <?php if (in_array("11603", $menu)) : ?>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Report</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if (in_array("5", $menu)) : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Attendance</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Event Regular</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Event Non Regular</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Self Service</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Display</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Barcode Offline</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                        </ul>
                    </li>
                    <?php endif ?>



                    <li class="nav-item dropdown" style="display:none;">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Visitation</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/visit/request') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Request</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/visit/mysummary') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">My Visitation</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <!--
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/visit/schedule') }}">
                                <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col"  style="color:#52ffff;">Set Schedule</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/visit/summary') }}">
                                <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col"  style="color:#52ffff;">Visitation Summary</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/visit/finalreport') }}">
                                <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col"  style="color:#52ffff;">Final Report</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                            -->
                        </ul>
                    </li>

                    <?php if (in_array("6", $menu)) : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Report</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Attendence Graphical Report</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Attendence List Report</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Customized Report</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Emailer Perjamuan Kudus</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Member Attendance Report</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Visitation Report</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                        </ul>
                    </li>
                    <?php endif ?>


                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Report</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/report/member') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Member</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/report/attendance') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Attendance</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/report/visitation') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Visitation</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/report/devotional') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Devotional</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/report/attendance') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Attendance</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/report/event') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Event & News</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/highchart2') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Highchart 2</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                        </ul>
                    </li>

                    <?php if (in_array("121", $menu)) : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Config</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Config</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Auto Message</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/config/sysusergroup') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Group & User</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/config/sysmenu') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Menu</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                        </ul>
                    </li>
                    <?php endif ?>

                    <hr>
                    <?php if (in_array("11602", $menu)) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/myvisitation') }}" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-palette"></i></div>
                            <div class="col">My Visitation <i class="bi bi-star-fill text-warning small"></i></div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/myvisitation') }}" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-palette"></i></div>
                            <div class="col">My Offering <i class="bi bi-star-fill text-warning small"></i></div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/myvisitation') }}" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-palette"></i></div>
                            <div class="col">My Schedule <i class="bi bi-star-fill text-warning small"></i></div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/myvisitation') }}" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-palette"></i></div>
                            <div class="col">My Attendance <i class="bi bi-star-fill text-warning small"></i></div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>

                    <hr>

                    <!--
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">Member Features</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/visit/mysummary') }}">
                                <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="col"  style="color:#52ffff;">My Visitation</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a></li>
                        </ul>
                    </li>
                    -->




                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                            aria-expanded="false">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person"></i></div>
                            <div class="col">inCharge</div>
                            <div class="arrow"><i class="bi bi-plus plus"></i> <i class="bi bi-dash minus"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/contact') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar2"></i></div>
                                    <div class="col" style="color:#52ffff;">Contact</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/privacy') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Privacy</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/video') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Video</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link" href="{{ url('/promo') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Promo</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                            <li style="margin-left:15px;"><a class="dropdown-item nav-link"
                                    href="{{ url('/mysetting') }}">
                                    <div class="avatar avatar-40 rounded icon" style="color:#52ffff;"><i
                                            class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="col" style="color:#52ffff;">Setting</div>
                                    <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                </a></li>
                        </ul>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                            tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-box-arrow-right"></i></div>

                            <div class="col">Logout</div>

                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>

                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>