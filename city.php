<?php
include_once '_m.class/cl_queries.php';
session_start();
$q = new CL_QUERIES();
$city = filter_input(INPUT_GET, 'city', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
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

     <!-- breadcrumb-section start -->
    <div class="breadcrumb-section mb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="banner-content">
                        <h1>Hotels in <?php echo $city;?></h1>
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item">
                                <a href="/">
                                    <div class="icon">
                                        

                                    </div>Home
                                </a>
                            </li>
                            <li class="active">Destination</li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-section end -->

    <!-- package sidebar section start -->
    <div class="hotel-section mb-120">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="row g-4 mb-50">
                        <?php
                        $providers = $q->get_provider_by_city($city);
                        for($i=0;$i<count($providers);$i++)
                        {
                            ?>
                            <div class="col-md-4  wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                             <div class="experience-card">
                                    <div class="package-card-img-wrap">
                                        <a href="detail.php?id=<?php echo $providers[$i]['id']?>" class="card-img">
                                            <img style="height:300px" src="_m.class/<?php echo $providers[$i]['cover_image'];?>" alt="" /></a>
                                        <div class="batch"><span class="featured">Hotel</span>
                                        </div>
                                        <div class="review">
                                            <div class="icon">
                                                <i class="bi bi-star-fill" style="color:orange;"></i> 
                                            </div>
                                            <span>4.8</span>
                                        </div>
                                    </div>
                                    <div class="package-card-content">
                                        <div class="card-content-top">
                                            <h5>
                                                <a href="detail.php?id=<?php echo $providers[$i]['id']?>"><?php echo $providers[$i]['name']?></a>
                                            </h5>
                                            <div class="location">
                                                <div class="icon">
                                                    <i class="bi bi-pin-map-fill" style="color:orange;"></i> 
                                                </div>
                                                <span><?php echo $providers[$i]['city'];?></span>
                                            </div>
                                        </div>
                                        <div class="card-content-center">
                                            <div class="price-area">
                                                Call to book
                                            </div>
                                            <a href="tel:<?php echo $providers[$i]['phone'];?>" class="primary-btn small-black">Call</a>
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
                    
                </div>
            </div>
        </div>
    </div>
    <!-- package sidebar section end -->

    

  



   
  

   

 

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