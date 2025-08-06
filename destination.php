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
                        <h1>Destination</h1>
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

    <!-- destination section start -->
    <div class="destinatio-section mb-120">
        <div class="container">
            <div class="row g-4 gy-4 mb-50">
                <?php
                $destinations = $q->get_destinations();
                for($i=0;$i<count($destinations);$i++)
                {
                    ?>
                    <div class="col-lg-3 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <div class="destination-card">
                            <div class="destination-card-two">
                                <a href="city.php?city=<?php echo $destinations[$i]['city'];?>" class="card-img">
                                    <img src="assets/image/card-img/<?php echo $destinations[$i]['city'];?>.png" alt="" />
                                </a>
                                <div class="card-content-wrap">
                                    <div class="card-content">
                                        <h4><?php echo $destinations[$i]['city'];?></h4>
                                    </div>
                                </div>
                                <div class="card-content-wrap"></div>
                            </div>
                            <div class="card-content-bottom">
                                <div class="card-function">
                                    <a href="city.php?city=<?php echo $destinations[$i]['city'];?>"><?php echo $destinations[$i]['business_count'];?><span> Destinations</span></a>
                                </div>
                                <p>
                                    Hotels, Resorts, Car rentals and more..
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
                

            </div>
            
        </div>
    </div>
    <!-- destination section end -->

    

  



   
  

   

 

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