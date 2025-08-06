<?php
include_once '_m.class/cl_queries.php';
session_start();
$q = new CL_QUERIES();
$provider = $q->get_service_provider_by_id($_GET['id']);
$applicable_rating = $q->get_rating_by_cat($provider['category_id']);
$reviews = $q->get_service_reviews($_GET['id']);
if (empty($_SESSION['csrf_token']))
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token!");
    }

    
    $review = htmlspecialchars(trim($_POST['review']));

    $len = $_POST['len'];
    for($i=0;$i<$len;$i++)
    {
        if(isset($_POST['rating'.$i]))
        {
            $rating = $_POST['rating'.$i];
            $q->rate($applicable_rating[$i]['c_id'],$rating,$provider['id'],$_SESSION['user_id']);
        }

    }

    $g_rating = $_POST['rating']; 
    if($q->give_review($_SESSION['user_id'], $g_rating, $review, $_GET['id']))
    {
        //unset($_SESSION['csrf_token']);
        header("location:detail.php?id=".$_GET['id']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Basic SEO -->
    <title><?php echo $provider['name']; ?> | <?php echo $provider['city']; ?> | Book Now</</title>
    <meta name="description" content="Discover <?php echo $provider['name']; ?> in <?php echo $provider['city']; ?>. Spacious rooms, fine dining, spa, and pool. Check availability and book your stay online now.">

    <!-- Open Graph (for Facebook, LinkedIn, etc.) -->
    <meta property="og:title" content="<?php echo $provider['name']; ?> | <?php echo $provider['city']; ?>">
    <meta property="og:description" content="Book your stay at the elegant <?php echo $provider['name']; ?> in <?php echo $provider['city']; ?>. Enjoy premium rooms, gourmet dining, and exclusive amenities.">
    <meta property="og:image" content="https://wiselyadvisor.com/_m.class/<?php echo $provider['cover_image']; ?>">
    <meta property="og:url" content="https://wiselyadvisor.com/detail.php?id=<?php echo $_GET['id'];?>">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $provider['name']; ?> | <?php echo $provider['city']; ?>">
    <meta name="twitter:description" content="Relax in style at <?php echo $provider['name']; ?> in <?php echo $provider['city']; ?>. Premium rooms, spa, dining, and more. Book now.">
    <meta name="twitter:image" content="https://wiselyadvisor.com/_m.class/<?php echo $provider['cover_image']; ?>">

    <!-- Additional optional SEO meta -->
    <meta name="keywords" content="hotel in <?php echo $provider['city']; ?>, luxury hotel <?php echo $provider['city']; ?>, book hotel Ethiopia, Grand Royal Hotel, hotel room booking">
    <meta name="author" content="Your Company Name">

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
    
    <link rel="icon" href="assets/image/svg/tourpeak-small.svg" />
</head>

<body>
    <!-- scroll top -->
    <div class="circle-container">
        <svg class="circle-progress svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- Login Modal -->
    <div class="modal login-modal" id="user-loginp" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                <div class="modal-header">
                    <img src="assets/image/login-modal-header-img.jpg" alt="" />
                </div>
                <div class="modal-body">
                    <div class="login-registration-form">
                        <div class="form-title">
                            <h2>Sign in to continue</h2>
                            <p>Enter your email address for Login.</p>
                        </div>
                        <form>
                            <div class="form-inner mb-20">
                                <input type="text" placeholder="User name or Email *" />
                            </div>
                            <div class="form-inner mb-20">
                                <input type="password" placeholder="Type your password*" id="password" class="form-control"/>
                                <i class="toggle-password bi bi-eye-slash"></i>
                            </div>
                            
                            <button type="submit" class="login-btn mb-25">Sign In</button>
                            <div class="divider">
                                <span>or</span>
                            </div>
                            <a href="google.php?login=<?php echo $_GET['id'];?>" class="google-login-btn">
                                <div class="icon">
                                    <img src="assets/image/svg/google-icon.svg" alt="" />
                                </div>
                                Sign in with Google
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <!-- header section start -->
    <?php include("includes/header.php"); ?>
    <!--  header section end -->

    
    <!--  header section end -->

     <!-- breadcrumb-section start -->
    <div class="mb-120">
        
    </div>
    <!-- breadcrumb-section end -->

   

    <!-- package details section start -->
    <div class="hotel-details-section">
        <div class="container">
            <div class="row gy-md-5">
                <div class="col-lg-8">
                    <div class="hotel-details-area">
                        <div class="tab-content" id="myTab5Content">
                            <div class="tab-pane fade show active" id="city-one" role="tabpanel"
                                aria-labelledby="city-one">
                                <div class="package-img">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="city-two" role="tabpanel" aria-labelledby="city-two">
                                <div class="package-img">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="city-three" role="tabpanel" aria-labelledby="city-three">
                                <div class="package-img">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="city-four" role="tabpanel" aria-labelledby="city-four">
                                <div class="package-img">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="city-five" role="tabpanel" aria-labelledby="city-five">
                                <div class="package-img">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" />
                                </div>
                            </div>
                        </div>
                        <ul class="nav nav-tabs" id="myTab5" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="city-one-Tab" data-bs-toggle="tab"
                                    data-bs-target="#city-one" type="button" role="tab" aria-controls="city-one"
                                    aria-selected="true">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" width="150" />
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="city-two-Tab" data-bs-toggle="tab"
                                    data-bs-target="#city-two" type="button" role="tab" aria-controls="city-two"
                                    aria-selected="false">
                                   <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" width="150" />
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="city-three-Tab" data-bs-toggle="tab"
                                    data-bs-target="#city-three" type="button" role="tab" aria-controls="city-three"
                                    aria-selected="false">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" width="150" />
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="city-four-Tab" data-bs-toggle="tab"
                                    data-bs-target="#city-four" type="button" role="tab" aria-controls="city-four"
                                    aria-selected="false">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" width="150" />
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="modal-image active">
                                    <img src="_m.class/<?php echo $provider['cover_image']; ?>" alt="" width="150" />
                                    <button class="StartSlideShowFirstImage">
                                        <span><i class="bi bi-eye"></i>View More</span>
                                    </button>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="hotel-room-details">
                        <div class="left-content">
                            <div class="top-item">
                                <h3><?php echo $provider['name'];?></h3>
                            </div>
                           
                        </div>
                        <ul class="location-area-and-share">
                            <li class="left-side">
                                <br>
                                <span><?php echo $provider['region'];?><a id="scroll-btn">See on map</a></span>
                            </li>
                            
                        </ul>
                    </div>
                    <div class="overview-area">
                        <h3>Overview</h3>
                        <div class="first-paragraph">
                            <p>
                                <?php echo $provider['description'];?>
                            </p>
                        </div>
                    </div>

                    <?php
                    if($provider['category_id']==1)
                        include_once 'amenaties/hotel.php';
                    if($provider['category_id']==8)
                        include_once 'amenaties/cnt.php';
                    ?>

                </div>
                <div class="col-lg-4">
                    <div class="booking-form-wrap mb-30 wow animate fadeInUp" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <h4><?php echo $provider['name']; ?></h4>
                        <div class="sidebar-booking-form">
                            <form>
                                
                                <div class="booking-form-item-type">
                                    <h5>Address</h5>
                                    <div class="number-input-item adults">
                                        <label class="number-input-lable">
                                            City
                                            <span><?php echo $provider['city'];?></span>
                                        </label>
                                    </div>
                                    <div class="number-input-item adults">
                                        <label class="number-input-lable">
                                            Region
                                            <span><?php echo $provider['region'];?></span>
                                        </label>
                                    </div>

                                </div>
                                <hr>
                                <div class="booking-form-item-type">
                                    <h5>Social</h5>
                                    <div class="checkbox-container">
                                        <style>
                                            .social-item {
                                                list-style: none;
                                                padding: 0;
                                                margin: 0;
                                                display: flex;
                                                gap: 10px; /* space between icons */
                                            }

                                            .social-item li {
                                                display: inline-block;
                                            }

                                            .social-item a {
                                                text-decoration: none;
                                                color: inherit;
                                                font-size: 24px; /* adjust icon size if needed */
                                            }
                                        </style>
                                        <ul class="social-item">
                                            <li><a target="new" href="<?php echo $provider['facebook_url']?>"><i class="bi bi-facebook"></i></a></li>
                                            <li><a target="new" href="<?php echo $provider['instagram_url']?>"><i class="bi bi-instagram"></i></a></li>
                                            <li><a target="new" href="<?php echo $provider['linkedin_url']?>"><i class="bi bi-linkedin"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div>
                                    <br>
                                    <a href="tel:<?php echo $provider['phone']?>" style="width:100%" class="btn btn-success">Call</a>

                                </div>
                                
                            </form>
                        </div>
                    </div>
                   
                    
                </div>
                <div class="col-lg-8">
                 
                    <div class="customer-reviews-wrap">
                        <h3>Customer Reviews</h3>
                        <div class="review-and-progress" id="scroll-section">
                            <div class="border-area">
                                <div class="review-content">
                                    <div class="star-area">
                                        <div class="icon">
                                           <i class="bi bi-star-fill" style="color:orange;"></i> 
                                        </div>
                                        <?php
                                        $t_rating = 0;
                                        $r_count = 1;
                                        if(count($reviews)>0)
                                        {
                                            for($i=0;$i<count($reviews);$i++)
                                            {
                                                $rate = $reviews[$i]['g_rating'];
                                                $t_rating+=$rate;
                                            }
                                            $r_count = count($reviews);
                                        }
                                        ?>
                                        <span><?php echo $t_rating/$r_count;?>/5</span>
                                    </div>
                                    <h6>Excellent</h6>
                                    <span><?php echo $r_count;?> customer reviews</span>
                                </div>
                                <div class="skill-wrapper">
                                    <?php
                                    
                                    for($i=0;$i<count($applicable_rating);$i++)
                                    {
                                        $rate = $q->get_provider_rating($provider['id'],$applicable_rating[$i]['c_id']);
                                        $total_rating = 0;
                                        $rc = 1;
                                        for($j=0;$j<count($rate);$j++)
                                        {
                                            $total_rating+=$rate[$j]['rate'];
                                        }
                                        if(count($rate)>0)
                                            $rc = count($rate);

                                        ?>
                                        <div class="progress-item">
                                            <h6><?php echo $applicable_rating[$i]['rating'];?></h6>
                                            <div class="progress">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="0"
                                                    aria-valuemin="0" aria-valuemax="150" style="max-width: <?php echo $total_rating/$rc*20;?>%"></div>
                                            </div>
                                            <span><?php echo number_format($total_rating/$rc,1);?></span>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    

                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="comment-area">
                        <?php
                        
                        for($i=0;$i<count($reviews);$i++)
                        {
                            ?>
                            <div class="single-comment">
                                <div class="image">
                                    <img class="circle-crops" style="max-width:50px" src="<?php echo $reviews[$i]['profile'];?>" alt="" />
                                </div>
                                <div class="content">
                                    <div class="top-content">
                                        <div class="author-and-star">
                                            <h5><?php echo $reviews[$i]['first_name'];?></h5>
                                            <div class="star" style="margin-right: 15px;">
                                                <i class="bi bi-star<?php if($reviews[$i]['g_rating']>=1) echo '-fill';?>"></i>
                                                <i class="bi bi-star<?php if($reviews[$i]['g_rating']>=2) echo '-fill';?>"></i>
                                                <i class="bi bi-star<?php if($reviews[$i]['g_rating']>=3) echo '-fill';?>"></i>
                                                <i class="bi bi-star<?php if($reviews[$i]['g_rating']>=4) echo '-fill';?>"></i>
                                                <i class="bi bi-star<?php if($reviews[$i]['g_rating']>=5) echo '-fill';?>"></i>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="date" >
                                            <span style="font-size:12px;color: #ccc;"> 
                                                <?php
                                                $datetime_obj = new DateTime($reviews[$i]['created_at']);
                                                $date = $datetime_obj->format('Y-m-d');
                                                echo $date;
                                                ?>
                                            </span>
                                        </div>
                                    <p>
                                        <?php echo $reviews[$i]['comment'];?>
                                    </p>
                                </div>
                            </div>
                            <br>
                            <?php
                        }
                        ?>
                        
                        
                    </div>
                    <?php
                    if(isset($_SESSION['user_id']))
                    {
                        ?>
                        <div class="leave-and-feedback-area">
                            <h3>Leave a Feedback</h3>
                            <p>
                               
                            </p>
                        </div>
                        <div class="contact-form-wrapper">
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                <div class="row g-4">
                                   
                                    <ul class="review-areas">
                                        <?php
                                        for($i=0;$i<count($applicable_rating);$i++)
                                        {
                                            ?>
                                            <li class="single-review" style="display: flex; ">
                                                <span class="col-6"><?php echo $applicable_rating[$i]['rating'];?></span>
                                                <div class="star col-6" >
                                                    <div class="star-rating">
                                                      <input type="radio" id="star5<?php echo $i;?>" name="rating<?php echo $i;?>" value="5" />
                                                      <label for="star5<?php echo $i;?>" title="5 stars">☆</label>
                                                      <input type="radio" id="star4<?php echo $i;?>" name="rating<?php echo $i;?>" value="4" />
                                                      <label for="star4<?php echo $i;?>" title="4 stars">☆</label>
                                                      <input type="radio" id="star3<?php echo $i;?>" name="rating<?php echo $i;?>" value="3" />
                                                      <label for="star3<?php echo $i;?>" title="3 stars">☆</label>
                                                      <input type="radio" id="star2<?php echo $i;?>" name="rating<?php echo $i;?>" value="2" />
                                                      <label for="star2<?php echo $i;?>" title="2 stars">☆</label>
                                                      <input type="radio" id="star1<?php echo $i;?>" name="rating<?php echo $i;?>" value="1" />
                                                      <label for="star1<?php echo $i;?>" title="1 star">☆</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <?php
                                        }
                                        ?>
                                        <input type="hidden" name="len" value="<?php echo count($applicable_rating);?>">
                                        
                                        
                                    </ul>
                                    <div class="col-md-12">
                                        <h5>Overall Rating</h5>
                                        <div class="star-rating" style="font-size: 45px;">
                                            <input type="radio" id="star5g" name="rating" value="5" />
                                            <label for="star5g" title="5 stars">☆</label>
                                            <input type="radio" id="star4g" name="rating" value="4" />
                                            <label for="star4g" title="5 stars">☆</label>
                                            <input type="radio" id="star3g" name="rating" value="3" />
                                            <label for="star3g" title="5 stars">☆</label>
                                            <input type="radio" id="star2g" name="rating" value="2" />
                                            <label for="star2g" title="5 stars">☆</label>
                                            <input type="radio" id="star1g" name="rating" value="1" />
                                            <label for="star1g" title="5 stars">☆</label>
                                        </div>
                                        <div class="form-inner">
                                            <textarea name="review" placeholder="Describe your review *"></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div class="form-inner">
                                            <button class="primary-submit seven" type="submit">
                                              Submit
                                                
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php
                    }
                    else
                    {
                       ?>
                       <a class="primary-submit seven" href="#" data-bs-toggle="modal" data-bs-target="#user-loginp">Give Review</a>
                       <br>
                       <?php 
                    }
                    ?>

                </div>
                
            </div>
            <div class="others-image-wrap d-none">
                <a href="assets/image/card-img/details-image-one-big.png" data-fancybox="images"></a>
                <a href="assets/image/card-img/details-image-two-big.png" data-fancybox="images"></a>
                <a href="assets/image/card-img/details-image-three-big.png" data-fancybox="images"></a>
                <a href="assets/image/card-img/details-image-four-big.png" data-fancybox="images"></a>
                <a href="assets/image/card-img/details-image-five-big.png" data-fancybox="images"></a>
                <a href="assets/image/card-img/details-image-six-big.png" data-fancybox="images"></a>
            </div>
        </div>
    </div>
    <!-- package details section end -->
    <!-- footer section three start -->
    

   



    <!-- footer section four start -->
    <?php include('includes/footer.php');?>
    <!-- footer section four end -->




    <!--  Main jQuery  -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery-3.7.1.min.js"></script>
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
</body>

</html>