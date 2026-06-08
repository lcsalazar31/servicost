@extends('layouts.app')



@section('content')
    <main class="main-wrapper clearfix">
                <!-- Page Title Area -->
                <div class="row page-title clearfix">
                    <div class="page-title-left">
                        <h6 class="page-title-heading mr-0 mr-r-5">Dashboard</h6>
                        <p class="page-title-description mr-0 d-none d-md-inline-block">statistics, charts and events</p>
                    </div>
                    <!-- /.page-title-left -->
                    <div class="page-title-right d-none d-sm-inline-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Home</li>
                        </ol>
                    </div>
                    <!-- /.page-title-right -->
                </div>
                <!-- /.page-title -->
                <!-- =================================== -->
                <!-- Different data widgets ============ -->
                <!-- =================================== -->
                <div class="widget-list row">
                    <div class="widget-holder col-md-6">
                        <div class="widget-bg">
                            <div class="widget-heading widget-heading-empty-border">
                                <h5 class="widget-title">Total Revenue</h5>
                            </div>
                            <div class="widget-body">
                                <div style="height: 295px">
                                    <canvas id="chartJsTotalRevenue" height="200"></canvas>
                                </div>
                            </div>
                            <!-- /.widget-body -->
                        </div>
                        <!-- /.widget-bg -->
                    </div>
                    <!-- /.widget-holder -->
                    <div class="col-md-3">
                        <div class="widget-holder widget-sm widget-border-radius">
                            <div class="widget-bg">
                                <div class="widget-heading"><span class="widget-title my-0 fs-12 fw-600">Advertising Credits</span>  <i class="widget-heading-icon feather feather-zap"></i>
                                </div>
                                <!-- /.widget-heading -->
                                <div class="widget-body">
                                    <div class="counter-w-info">
                                        <div class="counter-title">
                                            <div class="d-flex justify-content-center align-items-end"><span data-toggle="sparklines" data-height="20" data-bar-width="3" data-type="bar" data-chart-range-min="0" data-bar-spacing="3" data-bar-color="#ff6b88"><!-- 2,4,5,3,2,3,5,3,2,3,5,4,2 --> </span><span class="counter ml-3 ml-0-rtl mr-3-rtl fs-42"
                                                id="counter-4">670</span>
                                            </div>
                                            <!-- /.d-flex -->
                                        </div>
                                        <!-- /.counter-title -->
                                        <div class="counter-info text-center mt-2 mb-3"><span class="badge bg-success fs-13"><i class="feather feather-arrow-up"></i> 18% increase</span>
                                        </div>
                                        <!-- /.counter-info -->
                                    </div>
                                    <!-- /.counter-w-info -->
                                </div>
                                <!-- /.widget-body -->
                            </div>
                            <!-- /.widget-bg -->
                        </div>
                        <!-- /.widget-holder -->
                        <div class="widget-holder widget-sm widget-border-radius">
                            <div class="widget-bg">
                                <div class="widget-heading"><span class="widget-title my-0 fs-12 fw-600">Completed Tasks</span>  <i class="widget-heading-icon feather feather-anchor"></i>
                                </div>
                                <!-- /.widget-heading -->
                                <div class="widget-body">
                                    <div class="counter-w-info">
                                        <div class="counter-title">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <div data-toggle="circle-progress" data-start-angle="30" data-thickness="6" data-size="50" data-value="0.58" data-line-cap="round" data-empty-fill="#E2E2E2" data-fill="{&quot;gradient&quot;: [&quot;#40E4C2&quot;, &quot;#0087FF&quot;], &quot;gradientAngle&quot;: -90}"></div><span class="counter ml-3 ml-0-rtl mr-3-rtl fs-42" id="counter-3">432</span>
                                            </div>
                                            <!-- /.d-flex -->
                                        </div>
                                        <!-- /.counter-title -->
                                        <div class="counter-info text-center mt-2 mb-3"><span class="badge bg-success fs-13"><i class="feather feather-arrow-up"></i> 5% increase</span>
                                        </div>
                                        <!-- /.counter-info -->
                                    </div>
                                    <!-- /.counter-w-info -->
                                </div>
                                <!-- /.widget-body -->
                            </div>
                            <!-- /.widget-bg -->
                        </div>
                        <!-- /.widget-holder -->
                    </div>
                    <!-- /.col-md-3 -->
                    <div class="widget-holder widget-sm widget-border-radius col-md-3">
                        <div class="widget-bg">
                            <div class="widget-heading"><span class="widget-title my-0 fs-12 fw-600">Completed Tasks</span>  <i class="widget-heading-icon feather feather-anchor"></i>
                            </div>
                            <!-- /.widget-heading -->
                            <div class="widget-body">
                                <div style="height: 200px">
                                    <canvas id="chartJsDoughnutLegend"></canvas>
                                </div>
                                <!-- /.pol-relative -->
                                <div class="row mt-4 mb-1">
                                    <div class="col-5 ml-auto">
                                        <p class="heading-font-family fs-13 mb-3"><i class="fa fa-square mr-2 mr-0-rtl ml-2-rtl" style="color: #4671bd"></i> Google</p>
                                        <p class="heading-font-family fs-13 mb-3"><i class="fa fa-square mr-2 mr-0-rtl ml-2-rtl" style="color: #199bfc"></i> Facebook</p>
                                    </div>
                                    <!-- /.col-6 -->
                                    <div class="col-5 mr-auto">
                                        <p class="heading-font-family fs-13 mb-3"><i class="fa fa-square mr-2 mr-0-rtl ml-2-rtl" style="color: #54c273"></i> Youtube</p>
                                        <p class="heading-font-family fs-13 mb-3"><i class="fa fa-square mr-2 mr-0-rtl ml-2-rtl" style="color: #25d7fb"></i> Twitter</p>
                                    </div>
                                    <!-- /.col-4 -->
                                </div>
                                <!-- /.row -->
                            </div>
                            <!-- /.widget-body -->
                        </div>
                        <!-- /.widget-bg -->
                    </div>
                    <!-- /.widget-holder -->
                </div>
                <!-- /.widget-list -->
                <hr>
                
                <!-- /.widget-list -->
                <hr>
                <div class="widget-list row">
                    <div class="col-12 col-lg-5 widget-holder widget-full-content">
                        <div class="widget-bg">
                            <div class="widget-body clearfix">
                                <div class="widget-user-profile">
                                    <figure class="profile-wall-img">
                                        <img src="assets/demo/user-widget-bg.jpeg" alt="User Wall">
                                    </figure>
                                    <div class="profile-body">
                                        <figure class="profile-user-avatar thumb-md">
                                            <img src="assets/demo/users/user1.jpg" alt="User Wall">
                                        </figure>
                                        <h6 class="h3 profile-user-name">Scott Adams</h6><a href="#" class="heading-font-family color-primary fs-12 fw-700">http://instagram.com/scott</a>
                                        <hr class="profile-seperator">
                                        <div class="profile-user-description mb-4">
                                            <p class="mb-0">Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim.</p>
                                        </div>
                                        <!-- /.profile-user-description -->
                                        <div class="mb-4 pb-1"><a href="page-profile.html" class="btn btn-outline-primary btn-rounded btn-lg px-5 border-thick text-uppercase mr-2 mr-0-rtl ml-2-rtl fw-700 fs-11 heading-font-family">Edit Profile</a> 
                                            <a href="page-profile.html" class="btn btn-primary btn-circle btn-md fs-18"><i class="feather feather-settings"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- /.d-flex -->
                                    <div class="row columns-border-bw border-top">
                                        <div class="col-4 d-flex flex-column justify-content-center align-items-center py-4">
                                            <h6 class="my-0"><span class="counter" id="counter-0">274</span></h6><small>Comments</small>
                                        </div>
                                        <!-- /.col-4 -->
                                        <div class="col-4 d-flex flex-column justify-content-center align-items-center py-4">
                                            <h6 class="my-0"><span class="counter" id="counter-1">2,483</span></h6><small>Followers</small>
                                        </div>
                                        <!-- /.col-4 -->
                                        <div class="col-4 d-flex flex-column justify-content-center align-items-center py-4">
                                            <h6 class="my-0"><span class="counter" id="counter-2">146</span></h6><small>Following</small>
                                        </div>
                                        <!-- /.col-4 -->
                                    </div>
                                    <!-- /.row -->
                                </div>
                                <!-- /.widget-user-profile -->
                            </div>
                            <!-- /.widget-body -->
                        </div>
                        <!-- /.widget-bg -->
                    </div>
                    <!-- /.widget-holder -->
                    <div class="widget-holder widget-outside-header col-lg-7 mb-4 mb-lg-0">
                        <div class="widget-heading">
                            <h5 class="widget-title"><i class="material-icons mr-2">error_outline</i> Activity</h5>
                            <div class="widget-actions">
                                <div class="predefinedRanges badge badge-pill bg-success px-3 cursor-pointer heading-font-family" data-plugin-options='{

    	                 "locale": {

    		                 "format": "MMM YYYY"

    	                 }

                     }'><span></span>  <i class="feather feather-chevron-down ml-1"></i>
                                </div>
                            </div>
                            <!-- /.widget-actions -->
                        </div>
                        <!-- /.widget-heading -->
                        <div class="widget-bg">
                            <div class="widget-body pb-0"><a class="btn btn-block color-primary fw-bold fs-12 lh-39 py-0">See all activities ...</a>
                                <hr class="widget-seperator m-0">
                                <div class="widget-user-activities-2 fs-13">
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-pink text-uppercase fw-bold fs-11 px-3 mx-2">Invitation</a>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color">You've been invited to <strong>30s Hikers Meetup</strong></a></h5><small class="headings-font-family text-muted mx-2">today</small>
                                    </div>
                                    <!-- /.single -->
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-pink text-uppercase fw-bold fs-11 px-3 mx-2">Message</a>
                                        <figure class="thumb-xxs mr-b-0 mx-2">
                                            <a href="#">
                                                <img src="assets/demo/users/user2.jpg" class="rounded-circle" alt="User 1">
                                            </a>
                                        </figure>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color"><strong>Steve Smith</strong> sent a message</a></h5><small class="headings-font-family text-muted mx-2">2 days ago</small>
                                    </div>
                                    <!-- /.single -->
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-teal text-uppercase fw-bold fs-11 px-3 mx-2">To Do</a>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color">Meeting with Nathan on Thursday</a></h5><small class="headings-font-family text-muted mx-2">3 days ago</small>
                                    </div>
                                    <!-- /.single -->
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-info text-uppercase fw-bold fs-11 px-3 mx-2">Reminder</a>
                                        <div class="user-avatar-list">
                                            <a href="#" class="thumb-xxs">
                                                <img src="assets/demo/users/user4.jpg" class="rounded-circle" alt="User 4">
                                            </a>
                                            <a href="#" class="thumb-xxs">
                                                <img src="assets/demo/users/user3.jpg" class="rounded-circle" alt="User 3">
                                            </a>
                                            <a href="#" class="thumb-xxs">
                                                <img src="assets/demo/users/user2.jpg" class="rounded-circle" alt="User 2">
                                            </a>
                                        </div>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color"><strong>WordCamp</strong> Meeting, Illinois</a></h5><small class="headings-font-family text-muted mx-2">4 days ago</small>
                                    </div>
                                    <!-- /.single -->
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-pink text-uppercase fw-bold fs-11 px-3 mx-2">Message</a>
                                        <figure class="thumb-xxs mr-b-0 mx-2">
                                            <a href="#">
                                                <img src="assets/demo/users/user6.jpg" class="rounded-circle" alt="User 1">
                                            </a>
                                        </figure>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color"><strong>Marsha Hoffman</strong> sent a message</a></h5><small class="headings-font-family text-muted mx-2">5 days ago</small>
                                    </div>
                                    <!-- /.single -->
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-success text-uppercase fw-bold fs-11 px-3 mx-2">Files</a>
                                        <h5 class="single-title flex-none mx-2">File Uploaded:</h5>
                                        <figure class="thumb-xxs mr-b-0 mx-2">
                                            <a href="#">
                                                <img src="assets/demo/blog-post-1-thumb.jpg" class="rounded-circle" alt="User 1">
                                            </a>
                                        </figure>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color"><strong>force.gif</strong> <span class="mx-1 text-muted">(128KB)</span></a></h5><small class="headings-font-family text-muted mx-2">5 days ago</small>
                                    </div>
                                    <!-- /.single -->
                                    <div class="single"><a href="#" class="btn btn-xs btn-rounded btn-teal text-uppercase fw-bold fs-11 px-3 mx-2">To Do</a>
                                        <h5 class="single-title mx-2"><a href="#" class="headings-color">Meeting with Nathan on Thursday</a></h5><small class="headings-font-family text-muted mx-2">3 days ago</small>
                                    </div>
                                    <!-- /.single -->
                                </div>
                                <!-- /.widget-user-activities -->
                            </div>
                            <!-- /.widget-body -->
                        </div>
                        <!-- /.widget-bg -->
                    </div>
                    <!-- /.widget-holder -->
                </div>
                <!-- /.widget-list -->
            </main>
@endsection

@section('content-script')
    <script type="text/javascript">
        document.getElementById("li_inicio").classList.add("active");
        
        document.getElementById("li_configuracion").classList.remove("active");
    </script>
@endsection
