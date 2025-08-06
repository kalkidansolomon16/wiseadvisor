 <div class="modal login-modal" id="user-login" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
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
                        <a href="google.php" class="google-login-btn">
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
 <header class="header-area style-4">
        <div class="container-fluid container-tour d-flex flex-nowrap align-items-center justify-content-between">
            <div class="header-logo">
                <a href="index.php"><img alt="image" class="img-fluid" src="assets/image/logo.png"/></a>
            </div>
            <div class="main-menu">
                <div class="mobile-logo-area d-lg-none d-flex justify-content-between">
                    <div class="mobile-logo-wrap">
                        <a href="index.php"><img alt="image" class="img-fluid" src="assets/image/svg/tripfy-logo.svg"/></a>
                    </div>
                    <div class="menu-close-btn">
                        <i class="bi bi-x"></i>
                    </div>
                </div>
                <ul class="menu-list">
                    <li> <a href="index.php" class="drop-down">Explore</a></li>
                    <li> <a href="destination.php" class="drop-down">Destinations</a></li>
                    <li> <a href="" class="drop-down">Review</a></li>
                    <li class="menu-item-has-children">
                        <a href="#" class="drop-down">More</a><i class="bi bi-plus dropdown-icon"></i>
                        <ul class="sub-menu">
                            <li>
                                <a href="">Tour and Traveles</a>
                            </li>
                            <li>
                                <a href="">Catering</a>
                            </li>
                            <li>
                                <a href="">Event</a>
                            </li>
                        </ul>
                    </li>
                     <li> <a href="" class="drop-down">Contact</a></li>
                    
                    
                </ul>
                <div class="btn-area d-lg-none d-flex justify-content-center">
                    <a class="primary-btn" href=""> Let’s Talk </a>
                </div>
            </div>
            <div class="nav-right d-flex jsutify-content-end align-items-center">
                <div class="hotline-area d-xl-flex d-none">
                    <div class="icon">
                        <i class="bx bx-phone-outgoing bx-md"></i>
                    </div>
                    <div class="content">
                        <span>Whatsapp</span>
                        <h6><a href="tel:990737621432">+251911111111</a></h6>
                    </div>
                </div>
                
                <div class="sidebar-button mobile-menu-btn">
                    <i class="bx bx-menu bx-lg"></i> 
                </div>
                <div class="right-sidebar-button">
                    <?php
                    
                    if(isset($_SESSION['user_email']))
                    {
                        $email = $_SESSION['user_email'];
                        $user = $q->get_user($email);
                        ?>
                        <a href="#" style="color:black;" id="profilePic">
                            <img class="circle-crop"  src="<?php echo $user['profile'];?>">
                        </a>
                        <div class="userdropdown-menu" id="profileDropdown">
                            <!-- <a href="">Edit Profile</a> -->
                            <a href="logout.php">Logout</a>
                        </div>
                        <?php
                    }
                    else
                    {
                        ?>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#user-login" style="color:black;">
                            <i class="bx bx-user-circle bx-md"></i> 
                        </a>
                        <?php
                    }
                    ?>
                    
                </div>
                
            </div>
        </div>
    </header>