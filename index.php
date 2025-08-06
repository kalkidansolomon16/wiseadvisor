<?php
include_once '_m.class/cl_queries.php';
session_start();
$q = new CL_QUERIES();
$hotels = $q->get_service_providers_by_cat(1);
$car_rentals = $q->get_service_providers_by_cat(8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content=" Qzency" />
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/boxicons.min2.css" />
    <!-- <link rel="stylesheet"href="https://unpkg.com/boxicons@latest/css/boxicons.min.css"> -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/bootstrap-icons.css" />
    <link rel="stylesheet" href="assets/css/jquery.fancybox.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/daterangepicker.css" />
    <link rel="stylesheet" href="assets/css/select2.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link href="assets/fontawesome/css/fontawesome.css" rel="stylesheet" />
    <link href="assets/fontawesome/css/brands.css" rel="stylesheet" />
    <link href="assets/fontawesome/css/solid.css" rel="stylesheet" />
    <link href="assets/fontawesome/css/sharp-thin.css" rel="stylesheet" />
    
    <title>Wise Advisor</title>
    <link rel="icon" href="assets/image/svg/tourpeak-small.svg" />
    <style>
        .search-container
        {
            position: relative;
        }
        #suggestions
        {
            width: 100%;
            background: #fff;
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            border-radius: 20px;
            padding: 10px;
            height: 300px; /* set your desired height */
            overflow-y: auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .suggestion-item {
            padding: 10px;
            cursor: pointer;
        }

        .suggestion-item:hover {
            background: #f0f0f0;
        }

        .suggestion-item {
    display: flex;
    align-items: center;
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
    transition: background 0.2s;
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-item:hover {
    background: #f9f9f9;
}

.suggestion-thumb {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    object-fit: cover;
    margin-right: 15px;
}

.suggestion-info {
    display: flex;
    flex-direction: column;
}

.suggestion-name {
    font-weight: 600;
    font-size: 16px;
}

.suggestion-location {
    font-size: 13px;
    color: #666;
}



    </style>
    

</head>

<body>
    <!-- scroll top -->
    <div class="circle-container">
        <svg class="circle-progress svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- Login Modal -->
   

    <!-- header section start -->
    <?php include("includes/header.php"); ?>
    <!--  header section end -->

    <!-- banner section four start -->
    <br>
    <div class="banner-section mb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="filter-wrapper">
                        <div class="nav-buttons" style="display: flex;align-items: center;justify-content: center;">
                            <!-- <ul class="nav nav-pills" id="pills-tab2" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="tour-tab" data-bs-toggle="pill"
                                        data-bs-target="#tour" type="button" role="tab" aria-controls="tour"
                                        aria-selected="true">
                                        <i class="fa-solid fa-hotel"></i>
                                        Hotels
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link two" id="hotel-tab" data-bs-toggle="pill"
                                        data-bs-target="#hotel" type="button" role="tab" aria-controls="hotel"
                                        aria-selected="false">
                                        <i class="fa-solid fa-utensils"></i>
                                        Restaurants
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="visa-tab" data-bs-toggle="pill"
                                        data-bs-target="#visa" type="button" role="tab" aria-controls="visa"
                                        aria-selected="false">
                                        <i class="fa-solid fa-calendar-days"></i>
                                        Events
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="activities-tab" data-bs-toggle="pill"
                                        data-bs-target="#activities" type="button" role="tab"
                                        aria-controls="activities" aria-selected="false">
                                        <i class="fa-solid fa-compass"></i>
                                        Tour
                                    </button>
                                </li>
                            </ul> -->
                        </div>
                        <div class="search-container">
                            <div class="filter-group">
                                <div class="tab-content" id="pills-tab2Content">
                                    <div class="tab-pane fade show active" id="tour" role="tabpanel">
                                        <form>

                                            <div class="filter-area">
                                                <div class="row g-xl-4 gy-4">
                                                    <div class="col-xl-12 col-sm-6">
                                                        <div class="single-search-box">
                                                            <div class="searchbox-input" style="width:100%">
                                                                <label>Destination</label>
                                                                <input type="" name="" id="searchInput" placeholder="Search hotels..." onkeyup="showSuggestions(this.value)" autocomplete="off" style="width:100%">
                                                            </div>
                                                            <button style="background: none;"><i class="bx  bx-search bx-md"></i> </button>
                                                        </div>

                                                    </div>
                                                    
                                                </div>
                                            </div>
                                            
                                        </form>
                                    </div>
                                    <div class="tab-pane fade" id="hotel" role="tabpanel">
                                        
                                    </div>
                                    <div class="tab-pane fade" id="visa" role="tabpanel">

                                    </div>
                                    <div class="tab-pane fade" id="activities" role="tabpanel">
                                       
                                    </div>
                                </div>
                            </div>
                            <div id="suggestions"></div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-6 position-relative wow animate fadeInLeft" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <div class="banner-content">
                        <div class="sub-title-tag">
                            
                            <span> Adventure Awaits </span>
                        </div>
                        <h1>
                            Explore the World One <span>Adventure</span>
                            <br class="break-line" />at a Time
                        </h1>
                        <p>
                            Save up to 40% on the best attractions, tours and activities
                            with Tripfy
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="banner-write-image">
                        <img src="assets/image/banner-img/banner-gril.png" alt="" style="border-radius: 15px;" />
                    </div>
                </div>
            </div>
            
        </div>
    </div>  
    <!-- banner section four end -->

    <!--promotions card four start -->
    <div class="promotion-section-four mb-120 pt-120">
        <div class="container">
            <div class="tour-slider-area">
                <div class="row">
                    <div class="col-lg-12 mb-40">
                        <div class="swiper promotion-card-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="promotion-card">
                                        <a href="">
                                            <img src="assets/image/promotion-card-image-1.png" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="promotion-card">
                                        <a href="">
                                            <img src="assets/image/promotion-card-image-2.png" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="promotion-card">
                                        <a href="">
                                            <img src="assets/image/promotion-card-image-1.png" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="promotion-card">
                                        <a href="">
                                            <img src="assets/image/promotion-card-image-2.png" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="promotion-card">
                                        <a href="">
                                            <img src="assets/image/promotion-card-image-1.png" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="promotion-card">
                                        <a href="">
                                            <img src="assets/image/promotion-card-image-2.png" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 d-flex justify-content-center">
                        <div class="promotion-pagination-area">
                            <div class="promotion-pagination"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--promotions card four end -->

    <!--  Popular Destinations section start-->
    <div class="popular-destination-section mb-120">
        <div class="container">
            <div class="row mb-50">
                <div class="col-lg-12 d-flex align-items-center justify-content-between flex-wrap ">
                    <div class="section-title-four wow animate fadeInLeft" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <div class="sub-title-four">
                           
                            <span>Popular Places</span>
                        </div>
                        <div class="title">
                            <h2>On Wise Advisor</h2>
                        </div>
                    </div>
                    <div class="popular-slider-btn wow animate fadeInRight" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <div class="slider-btn popular-card-prev">
                          <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        </div>
                        <div class="slider-btn popular-card-next">
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tour-slider-area">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="swiper tour-card-slider-four">
                            <div class="swiper-wrapper">
                                <?php
                                for($i=0;$i<count($hotels);$i++)
                                {
                                    ?>
                                    <div class="swiper-slide">
                                        <div class="popular-card">
                                            <div class="popular-image">
                                                <img src="_m.class/<?php echo $hotels[$i]['cover_image'];?>" alt="">
                                            </div>
                                            <div class="popular-content">
                                                <a href="detail.php?id=<?php echo $hotels[$i]['id']?>">
                                                    <h3><?php echo $hotels[$i]['name']?></h3>
                                                </a>
                                                <p><?php echo $hotels[$i]['city']?></p>
                                            </div>
                                            <div class="tour-amount">
                                                <h4>188</h4>
                                                <h6>Tour</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="swiper tour-card-slider-four">
                            <div class="swiper-wrapper">
                                <?php
                                for($i=0;$i<count($hotels);$i++)
                                {
                                    ?>
                                    <div class="swiper-slide">
                                        <div class="popular-card">
                                            <div class="popular-image">
                                                <img src="_m.class/<?php echo $hotels[$i]['cover_image'];?>" alt="">
                                            </div>
                                            <div class="popular-content">
                                                <a href="detail.php?id=<?php echo $hotels[$i]['id']?>"> 
                                                    <h3><?php echo $hotels[$i]['name']?></h3>
                                                </a>
                                                <p><?php echo $hotels[$i]['city']?></p>
                                            </div>
                                            <div class="tour-amount">
                                                <h4>188</h4>
                                                <h6>Tour</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="col-lg-12 d-flex justify-content-center">
                                <div class="tour-pagination-area">
                                    <div class="tour-pagination"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--  Popular Destinations section end-->

    <!-- Who we are section four start -->
    <div class="who-we-are-section-four">
        <div class="container">
            <div class="row pt-80 mb-60">
                <div class="col-lg-12 text-center">
                    <div class="section-title-four wow animate fadeInUp" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <div class="sub-title-four two">
                           
                            <span>Who we are</span>
                        </div>
                        <div class="title">
                            <h2>Our main goal is to Provide best Travel solutions</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row d-flex justify-content-between  pb-80 ">
                <div class="col-lg-4 wow animate fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="left-side-image">
                        <img src="assets/image/who-we-are-image-left.png" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="center-content-item">
                        <div class="top-description wow animate fadeInUp" data-wow-delay="200ms"
                            data-wow-duration="1500ms">
                            <p>WiseAdvisor is an online platform connecting travelers with top hospitality service providers in Ethiopia. We empower you to discover and book everything from budget-friendly hotels and authentic restaurants to experienced tour guides, reliable car rentals, and professional event organizers.
We bring together genuine traveler experiences, providing trusted, high-quality options for confident travel decisions. Additionally, we promote independent quality service providers through value-driven advertising on our WiseAdvisor digital platforms, ensuring they reach the right audience and grow their businesses effectively.</p>
                        </div>
                        <ul class="middle-card-item">
                            <li class="single-item wow animate fadeInUp" data-wow-delay="200ms"
                                data-wow-duration="1500ms">
                                <div class="icon">
                                   
                                </div>
                                <h3>Safety First</h3>
                                <p>Safety First Ensuring Toward Secure Adventure</p>
                            </li>
                            <li class="single-item wow animate fadeInUp" data-wow-delay="400ms"
                                data-wow-duration="1500ms">
                                <div class="icon two">
                                    
                                </div>
                                <h3>Trusted Guide</h3>
                                <p>Trusted Guides Leading the Way to Safe Adventures</p>
                            </li>
                            <li class="single-item wow animate fadeInUp" data-wow-delay="600ms"
                                data-wow-duration="1500ms">
                                <div class="icon three">
                                    
                                </div>
                                <h3>Time Saving</h3>
                                <p>Time Saving Strategies for Effortless Adventures</p>
                            </li>
                        </ul>
                        <div class="bottom-description wow animate fadeInUp" data-wow-delay="800ms"
                            data-wow-duration="1500ms">
                            <p>Join us today and start showcasing your tours, activities, and attraction tickets.</p>
                        </div>
                        <div class="end-button">
                            <a class="primary-btn bg-green" href="">Discover More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 wow animate fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="right-side-image">
                        <div class="top-image">
                            <img src="assets/image/who-we-are-image-top.png" alt="">
                        </div>
                        <div class="bottom-image">
                            <img src="assets/image/who-we-are-image-bottom.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Who we are section four end -->

    <!-- tour package section start -->
    <div class="tour-package-section-four">
        <div class="container  position-relative   ">
            <div class="row pt-80 mb-60">
                <div class="col-lg-12 text-center wow animate fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <div class="section-title-four">
                        <div class="sub-title-four two">
                           
                            <span>Wise Advisor</span>
                        </div>
                        <div class="title">
                            <h2>What we have for you</h2>
                        </div>
                    </div>
                    <hr>
                    <div style="display: flex;align-items: center;justify-content: center;"/>
                        <ul class="nav nav-pills" id="experienceTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="Tour-tab" data-bs-toggle="tab"
                                    data-bs-target="#Tour" type="button" role="tab" aria-controls="tour"
                                    aria-selected="true">
                                    <i class="fa-solid fa-hotel"></i>
                                    Hotels
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link two" id="Hotel-tab" data-bs-toggle="tab"
                                    data-bs-target="#Hotel" type="button" role="tab" aria-controls="hotel"
                                    aria-selected="false">
                                    <i class="fa-solid fa-car"></i>
                                    Car Rentals
                                </button>
                            </li>
                            <!-- <li class="nav-item" role="presentation">
                                <button class="nav-link" id="experience-tab" data-bs-toggle="tab"
                                    data-bs-target="#Transport" type="button" role="tab" aria-controls="visa"
                                    aria-selected="false">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    Events
                                </button>
                            </li> -->
                            
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="tab-content" id="experienceTabContent">
                        <div class="tab-pane fade show active" id="Tour" role="tabpanel" aria-labelledby="Tour-tab">
                            <div class="swiper tour-package-slider-four">
                                <div class="swiper-wrapper">
                                    
                                    <?php
                                    
                                    for($i=0;$i<count($hotels);$i++)
                                    {
                                        ?>
                                        <div class="swiper-slide">
                                            <div class="package-card">
                                                <div class="package-card-img-wrap">
                                                    <a href="detail.php?id=<?php echo $hotels[$i]['id']?>" class="card-img image-container">
                                                        <img src="_m.class/<?php echo $hotels[$i]['cover_image'];?>"/>
                                                        <!-- <img src="_m.class/resize.php?src=_m.class/<?php //echo $hotels[$i]['cover_image'];?>&w=424&h=230"/> -->
                                                    </a>
                                                    <div class="batch">
                                                        <a><span class="featured">Featured</span></a>
                                                    </div>
                                                    <div class="review">
                                                        <div class="icon">
                                                            
                                                        </div>
                                                        <span>4.8</span>
                                                    </div>
                                                </div>
                                                <div class="package-card-content">
                                                    <div class="card-content-top">
                                                        <ul>
                                                            <li>
                                                                <div class="icon">
                                                                    
                                                                </div>
                                                                <span><?php echo $hotels[$i]['city'];?></span>
                                                            </li>
                                                            <li>
                                                                <div class="icon">
                                                                    
                                                                </div>
                                                                <span>7 Days / 8 Nights</span>
                                                            </li>
                                                        </ul>
                                                        <h5>
                                                            <a href="detail.php?id=<?php echo $hotels[$i]['id']?>"><?php echo $hotels[$i]['name'];?></a>
                                                        </h5>
                                                    </div>
                                                    <div class="card-content-bottom">
                                                        <div class="price-area">
                                                            <h6>Start From</h6>
                                                            <!-- <h5>$799 <del>$999</del> <span>/ person</span></h5> -->
                                                        </div>
                                                        <a href="detail.php?id=<?php echo $hotels[$i]['id'];?>" class="primary-btn small">View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    
                                    
                                </div>
                                <div class="col-lg-12 d-flex justify-content-center pt-40">
                                    <div class="tour-pagination-area">
                                        <div class="tour-pagination"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Hotel" role="tabpanel" aria-labelledby="Tour-tab">
                            <div class="swiper tour-package-slider-four">
                                <div class="swiper-wrapper">
                                    <?php
                                    for($i=0;$i<count($car_rentals);$i++)
                                    {
                                        ?>
                                        <div class="swiper-slide">
                                            <div class="experience-card">
                                                <div class="package-card-img-wrap">
                                                    <a href="" class="card-img image-container2">
                                                        <img src="_m.class/<?php echo $car_rentals[$i]['cover_image']?>" alt="" />
                                                    </a>
                                                    <div class="batch">
                                                        <span class="featured">Car rental</span>
                                                    </div>
                                                    <div class="review">
                                                        <div class="icon">
                                                          
                                                        </div>
                                                        <span>4.8</span>
                                                    </div>
                                                </div>
                                                <div class="package-card-content">
                                                    <div class="card-content-top">
                                                        <h5>
                                                            <a href="">
                                                                <?php echo $car_rentals[$i]['name']?>
                                                            </a>
                                                        </h5>
                                                        <div class="location">
                                                            <div class="icon">
                                                            
                                                            </div>
                                                            <span>Addis Ababa</span>
                                                        </div>
                                                    </div>
                                                    <div class="card-content-center">
                                                        <div class="price-area">
                                                            <h5>900 Br <del>1200</del><span>/ Day</span></h5>
                                                            <h6>Inclueds Texes & Fees</h6>
                                                        </div>
                                                        <a href="detail.php?id=<?php echo $car_rentals[$i]['id']?>" class="primary-btn small-black">Book now
                                                        </a>
                                                    </div>
                                                    <div class="card-content-bottom">
                                                        <a href="#"><span>*Free cancellation up to 24 hours before
                                                                check-in</span></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>

                                </div>
                                <div class="col-lg-12 d-flex justify-content-center pt-40">
                                    <div class="tour-pagination-area">
                                        <div class="tour-pagination"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="tab-pane fade" id="Transport" role="tabpanel"
                            aria-labelledby="Tour-tab">
                            <div class="swiper tour-package-slider-four">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-1.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured">Trending</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                               
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                ***

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Ride the Wind: Thrilling
                                                            Parasailing
                                                            Adventure</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$79 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-2.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured two">Popular</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                                
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                               
                                                               ****

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Dive Deep: Scuba Exploration of
                                                            Underwater
                                                            Wonders</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                               
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$69 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-3.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured three">30% off</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                            
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Zip the Heights: Forest Canopy
                                                            Ziplining Adventure</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$79 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-6.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured">Trending</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                                
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                ****

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Reach New Heights: Scenic Hiking
                                                            Adventure</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                               
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                              
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$79 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-7.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured three">30% off</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                               
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Soar the Skies: Exhilarating
                                                            Paragliding Experience</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$69 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-1.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured">Trending</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                               
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                ***

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Ride the Wind: Thrilling
                                                            Parasailing
                                                            Adventure</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                               
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$79 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-2.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured two">Popular</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                               
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                ***

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Dive Deep: Scuba Exploration of
                                                            Underwater
                                                            Wonders</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$69 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="activity-card-four">
                                            <div class="activity-card-img-wrap">
                                                <a href="" class="card-img"><img
                                                        src="assets/image/packages-image-3.png" alt="" /></a>
                                                <a class="batch">
                                                    <span class="featured three">30% off</span>
                                                </a>
                                            </div>
                                            <div class="activity-card-content">
                                                <div class="card-content-top">
                                                    <ul class="top-content">
                                                        <li>
                                                            <div class="icon">
                                                                
                                                            </div>
                                                            <span>Stockholm, Sweden</span>
                                                        </li>
                                                        <li>
                                                            <div class="star">
                                                                ***

                                                            </div>
                                                            <span>(03)</span>
                                                        </li>
                                                    </ul>
                                                    <h5><a href="">Zip the Heights: Forest Canopy
                                                            Ziplining Adventure</a></h5>
                                                    <div class="middle-item">
                                                        <ul class="card-feature">
                                                            <li class="single-feature">
                                                                >
                                                                <span>Epic Views</span>
                                                            </li>
                                                            <li class="single-feature">
                                                                
                                                                <span>Safe Flights</span>
                                                            </li>
                                                            <li class="single-feature">
                                                               
                                                                <span>Pure Thrill</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-content-bottom">
                                                    <a href="activities-details.html" class="primary-btn small-four">View Details</a>
                                                    <div class="price-area">
                                                        <h5>$79 <del>99</del> <span>/ person</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 d-flex justify-content-center pt-40">
                                    <div class="tour-pagination-area">
                                        <div class="tour-pagination"></div>
                                    </div>
                                </div>
                                <div class="tour-slider-btn-four">
                                    <div class="slider-btn tour-card-prev">
                                        
                                    </div>
                                    <div class="slider-btn tour-card-next">
                                        
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
                <div class="tour-package-btn-four">
                    <div class="slider-btn tour-package-prev">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    </div>
                    <div class="slider-btn tour-package-next">
                       <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tour package section end -->

    <!-- visa service section start -->
    <div class="visa-service-section pt-120">
        <div class="container">
            <div class="row mb-50">
                <div class="col-lg-12 text-center">
                    <div class="section-title-four wow animate fadeInLeft" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <div class="sub-title-four two">
                           
                            <span>Car rental Service</span>
                        </div>
                        <div class="title">
                            <h2>Hassle-Free Car rental Services</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="visa-service-slider-wrap">
            <div class="row g-4">
                <div class="custom-col">
                    <div class="visa-easy-card">
                        <div class="top-content">
                            <h2>Let's get you a car</h2>
                            <p>We'll help you find a car that suites your expectation</p>
                        </div>
                        <div class="middle-area-wrapper">
                            <div class="left-content">
                                <ul class="number">
                                    <li class="single-number">
                                        <h2 class="counter">11</h2>
                                        <span>Regions</span>
                                    </li>
                                    <li class="single-number">
                                        <h2 class="counter">24</h2>
                                        <span>Cities</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="middle-image">
                                <img src="assets/image/visa-girl-boy.png" alt="">
                            </div>
                            <div class="right-side-item">
                                <p>Enjoy Exclusive Deals At Top Destination Globaly.</p>
                            </div>
                            <div class="bottom-btn">
                                <a href="#" class="primary-btn white-two">View All
                                   
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-8 col-lg-8 mb-15">
                    <div class="swiper visa-project-slider">
                        <div class="swiper-wrapper">
                            <?php
                            for($i=0;$i<count($car_rentals);$i++)
                            {
                                ?>
                                <div class="swiper-slide">
                                    <div class="visa-card-two">
                                        <div class="top-icon">
                                            <i class="fa-solid fa-car"></i>
                                        </div>
                                        <div class="visa-card-img-wrap">
                                            <a href="detail.php?id=<?php echo $car_rentals[$i]['id']?>" class="card-img">
                                                <div class="image-container2">
                                                    <img src="_m.class/<?php echo $car_rentals[$i]['cover_image'];?>" alt="" />
                                                </div>
                                                

                                            </a>
                                        </div>
                                        <div class="visa-card-content">
                                            <h5>
                                                <a href="detail.php?id=<?php echo $car_rentals[$i]['id']?>"><?php echo $car_rentals[$i]['name'];?></a>
                                            </h5>
                                            <ul class="visa-card-meta">
                                                <li class="single-meta">
                                                    <div class="icon">
                                                       
                                                    </div>
                                                    <span>SUVs</span>
                                                </li>
                                                <li class="single-meta">
                                                    <div class="icon">
                                                        
                                                    </div>
                                                    <span>Mid Bus</span>
                                                </li>
                                                <li class="single-meta">
                                                    <div class="icon">
                                                        
                                                    </div>
                                                    <span>Min Van</span>
                                                </li>
                                                <li class="single-meta">
                                                    <div class="icon">
                                                       
                                                    </div>
                                                    <span>Sedans</span>
                                                </li>
                                                <li class="single-meta">
                                                    <div class="icon">
                                                        
                                                    </div>
                                                    <span>Professional Driver</span>
                                                </li>
                                                <li class="single-meta">
                                                    <div class="icon">
                                                        
                                                    </div>
                                                    <span>Limo</span>
                                                </li>
                                            </ul>
                                            <div class="card-content-bottom">
                                                <div class="price-area">
                                                    Click to view details
                                                </div>
                                                <a href="detail.php?id=<?php echo $car_rentals[$i]['id']?>" class="primary-btn small-black-four">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                            
                            

                        </div>
                    </div>
                </div>
                <div class="col-lg-12 d-flex justify-content-center">
                    <div class="visa-pagination-area">
                        <div class="visa-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- visa service section end -->

    <!-- why-choose us section four start -->
    <div class="why-choose-us-section-four pt-120 mb-120">
        <div class="container">
            <div class="row mb-50">
                <div class="col-lg-12 text-center wow animate fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <div class="section-title-four">
                        <div class="sub-title-four two">
                            
                            <span>Wise Advisor</span>
                        </div>
                        <div class="title">
                            <h2>Your Trusted Travel Partner</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row gy-xl-5 g-4 ">
                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="travel-card-four">
                        <div class="top-content">
                            <div class="icon">
                                <img src="assets/image/svg/adventure.svg">
                            </div>
                            <h3>Expertly Curated Adventures</h3>
                        </div>
                        <p>Discover the best of your city and beyond with handpicked experiences designed by local experts, tailored to your interests and preferences.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                    <div class="travel-card-four style-2">
                        <div class="top-content">
                            <div class="icon">
                                 <img src="assets/image/svg/deal.svg">
                            </div>
                            <h3>Unbeatable Value & Savings</h3>
                        </div>
                        <p>Enjoy the best deals on tours, stays, and attractions with exclusive discounts and offers you won’t find anywhere else.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                    <div class="travel-card-four style-3">
                        <div class="top-content">
                            <div class="icon">
                                <img src="assets/image/svg/support.svg">
                            </div>
                            <h3>24/7 Personalized <br class="break-line"> Support</h3>
                        </div>
                        <p>Our local support team is always on hand to assist you before, during, and after your trip — ensuring a stress-free experience.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="800ms" data-wow-duration="1500ms">
                    <div class="travel-card-four style-4">
                        <div class="top-content">
                            <div class="icon">
                                <img src="assets/image/svg/choice.svg">
                            </div>
                            <h3>Sustainable Travel Choices</h3>
                        </div>
                        <p>Travel responsibly with options that support local communities and protect the environment, while offering authentic experiences.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="1000ms" data-wow-duration="1500ms">
                    <div class="travel-card-four style-5">
                        <div class="top-content">
                            <div class="icon">
                                 <img src="assets/image/svg/local.svg">
                            </div>
                            <h3>Local Knowledge, Global Standards</h3>
                        </div>
                        <p>Get the perfect mix of insider local tips and reliable service. We connect you with the best guides, places, and adventures.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="1200ms" data-wow-duration="1500ms">
                    <div class="travel-card-four style-6">
                        <div class="top-content">
                            <div class="icon">
                                <img src="assets/image/svg/rating.svg">
                            </div>
                            <h3>Rated & Trusted by Thousands</h3>
                        </div>
                        <p>Join a growing community of travelers who rely on us for unforgettable journeys, local insights, and outstanding service.</p>
                    </div>
                </div>

            </div>
        </div>
        <div class="right-side-girl-shape">
            <img src="assets/image/why-choose-us-four-girl.png" alt="">
        </div>
        <div class="left-side-ballon">
            <img src="assets/image/why-choose-us-four-ballon.png" alt="">
        </div>
    </div>
    <!-- why-choose us section four end -->

  

   

    <!-- Our Blogs section four start -->
    <div class="our-blogs-section-four pt-120 mb-120">
        <div class="container">
            <div class="row mb-50">
                <div class="col-lg-12 text-center wow animate fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <div class="section-title-four">
                        <div class="sub-title-four two">
                            
                            <span>Our Blogs</span>
                        </div>
                        <div class="title">
                            <h2>Our Tourists View on Tourpeak</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4 d-flex align-items-center justify-content-center">
                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="blog-card">
                        <div class="blog-card-img-wrap">
                            <a href="" class="card-img"><img
                                    src="assets/image/blog-card-four-1.png" alt=""></a>
                            <div class="batch"> <span class="featured">Tips & Tricks</span>
                            </div>
                        </div>
                        <div class="blog-card-content">
                            <ul class="top-content">
                                <li>
                                    <div class="icon">
                                        
                                    </div>
                                    <a href="#">By Admin</a>
                                </li>
                                <li>
                                    <div class="icon">
                                       
                                    </div>
                                    <a href="#"><span>Dec 12, 2024</span></a>
                                </li>
                            </ul>
                            <div class="card-content-top">
                                <h5>
                                    <a href="">Visa Application Tips: Avoid These Common
                                        Mistakes</a>
                                </h5>
                            </div>
                            <a href="" class="view-btn two">
                                <span>Continue reading</span>
                               
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                    <div class="blog-card">
                        <div class="blog-card-img-wrap">
                            <a href="" class="card-img"><img
                                    src="assets/image/blog-card-four-2.png" alt=""></a>
                            <div class="batch"> <span class="featured two">Cautions</span>
                            </div>
                        </div>
                        <div class="blog-card-content">
                            <ul class="top-content">
                                <li>
                                    <div class="icon">
                                       
                                    </div>
                                    <a href="#">By Admin</a>
                                </li>
                                <li>
                                    <div class="icon">
                                        
                                    </div>
                                    <a href="#"><span>Dec 12, 2024</span></a>
                                </li>
                            </ul>
                            <div class="card-content-top">
                                <h5>
                                    <a href="">Top Mistakes to Avoid When Planning Your Dream
                                        Vacation</a>
                                </h5>
                            </div>
                            <a href="" class="view-btn two">
                                <span>Continue reading</span>
                                
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                    <div class="blog-card">
                        <div class="blog-card-img-wrap">
                            <a href="" class="card-img"><img
                                    src="assets/image/blog-card-four-3.png" alt=""></a>
                            <div class="batch">
                                <span class="featured">Destination</span>
                            </div>
                        </div>
                        <div class="blog-card-content">
                            <ul class="top-content">
                                <li>
                                    <div class="icon">
                                       
                                    </div>
                                    <a href="#">By Admin</a>
                                </li>
                                <li>
                                    <div class="icon">
                                       
                                    </div>
                                    <a href="#"><span>Dec 12, 2024</span></a>
                                </li>
                            </ul>
                            <div class="card-content-top">
                                <h5>
                                    <a href="">The Ultimate Guide to Stress-Free International
                                        Travel</a>
                                </h5>
                            </div>
                            <a href="" class="view-btn two">
                                <span>Continue reading</span>
                              
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Blogs section four end -->

    <!-- footer section four start -->
    <?php include('includes/footer.php');?>
    <!-- footer section four end -->




    <!--  Main jQuery  -->

    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!-- Popper and Bootstrap JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Swiper slider JS -->
    <!-- Counterup JS -->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <!-- swiper -->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <script src="assets/js/jquery.fancybox.min.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/daterangepicker.min.js"></script>
    <script src="assets/js/select2.min.js"></script>

    <!-- Wow  JS -->
    <script src="assets/js/wow.min.js"></script>
    <!-- GSAP  JS -->
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.getElementById("searchInput").addEventListener("focus", () => {
            const suggestionBox = document.getElementById("suggestions");
            suggestionBox.style.display = "block";
        });

        // Hide suggestions when clicking outside
        document.addEventListener("click", function(event) {
            const suggestionBox = document.getElementById("suggestions");
            const searchInput = document.getElementById("searchInput");

            if (!suggestionBox.contains(event.target) && event.target !== searchInput) {
                suggestionBox.style.display = "none";
            }
        });
                let debounceTimer;
        function showSuggestions(inputText)
        {
            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(() => {
                const suggestionBox = document.getElementById("suggestions");
                suggestionBox.innerHTML = "";

                if (inputText.length < 1) {
                    suggestionBox.style.display = "none";
                    return;
                }

                fetch("search_suggestions.php?q=" + encodeURIComponent(inputText))
                    .then(response => response.json())
                    .then(suggestions => {
                        if (suggestions.length === 0)
                        {
                            suggestionBox.style.display = "none";
                            return;
                        }

                        suggestions.forEach(item => {
                            const div = document.createElement("div");
                            div.className = "suggestion-item";
                            div.innerHTML = `
                            <img src="${item.cover_image}" alt="${item.name}" class="suggestion-thumb">
                            <div class="suggestion-info">
                                <span class="suggestion-name">${item.name}</span>
                                <span class="suggestion-location">${item.city}</span>
                            </div>`;
                            div.onclick = () => {
                                window.location.href = `detail.php?id=${item.id}`;
                            };
                            suggestionBox.appendChild(div);
                        });

                        suggestionBox.style.display = "block";
                    });
            }, 300); // adjust delay here (300ms works well)
        }



    </script>

   
</body>

</html>