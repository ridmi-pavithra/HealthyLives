<!--Group ID: 24/Y1/S1/MTR-10-->

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home</title>

    <link rel="icon" type="image/x-icon" href="images/logo2.png">

    <script src="js/myScript.js"></script>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/styles.css">

</head>

<body>

    <!--Header starts here-->
    <header>

        <img id="logo" src="images/logo.png" width="100px" height="100px">

        <nav class="navbar">
            
            <ul class="tabs">

                <li class="mlist"><a href="index.php"> Home </a></li>
                <li class="mlist"><a href="html/about.html"> About us </a></li>
                <li class="mlist">

                    <a href="#services-section"> Services </a>

                    <div class="drop-down">
                        <ul>
                            <li><a href="html/appointment.html"> Book Appointments </a></li>
                            <li><a href="php/telemedicine.php"> Telemedicine </a></li>
                            <li><a href="php/packages.php">Health Checkup Packages</a></li>
                            <li><a href="html/bmi.html">BMI Calculator</a></li>
                            <li><a href="html/diet.html">Diet Plan</a></li>
                            <li><a href="php/workout.php">Workout Plan</a></li>
                            <li><a href="php/payment.php">Make Payments Online</a></li>
                        </ul>
                    </div>

                </li>
                <li class="mlist">

                    <a href="#">Resources</a>

                    <div class="drop-down">
                        <ul>
                            <li><a href="html/blog.html">Health Blog</a></li>
                            <li><a href="html/health conditions.html">Health Conditions Guide</a></li>
                        </ul>
                    </div>

                </li>
                <li class="mlist">

                    <a href="#">Support</a>

                    <div class="drop-down">
                        <ul>
                            <li><a href="php/donation.php">Donations</a></li>
                            <li><a href="php/feedback.php">Feedback</a></li>
                        </ul>
                    </div>
                </li>
                <li class="mlist-login"><a href="php/login.php"><button class="button" id="login-button">Login</button></a></li>
                <li class="mlist" id="mlist-profile"><a href="php/profile.php"><img src="images/profile.png" class="profile-icon" title="Go to profile"></a></li>

            </ul> 

        </nav>

    </header>
    <!--Header ends here-->

    <!--Home starts here-->
    <section class="home" id="home">

        <section id="overview-section">
            <div class="slideshow-container">
                <div class="mySlides">
            
                    <video autoplay muted loop style="width:100%">
                      <source src="videos/v1.mp4" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
            
                </div>
            
                <div class="mySlides">
                    <video autoplay muted loop style="width:100%">
                      <source src="videos/v2.mp4" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
            
                </div>
            
                <div class="mySlides">
            
                    <video autoplay muted loop style="width:100%">
                      <source src="videos/v3.mp4" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
            
                </div>

                
                <div class="mySlides">
            
                    <video autoplay muted loop style="width:100%">
                      <source src="videos/v5.mp4" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
            
                </div>
                <div class="mySlides">
            
                    <video autoplay muted loop style="width:100%">
                      <source src="videos/v6.mp4" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
            
                </div>
            
                <div class="mySlides">
            
                    <video autoplay muted loop style="width:100%">
                      <source src="videos/v7.mp4" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
            
                </div>

                
                <div class="welcome-message">
                    <p>Welcome to Healthy Lives!<br> Explore holistic wellness with us</p>
                </div>
            
            </div>
            <div id="site-overview">
                <div id="video-container">
                    <video alt="Video" id="video" controls muted loop>
                        <source src="videos/video.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div id="summary">
                    <p>"Healthy Lives" is your one-stop destination for holistic health and wellness. Our platform offers personalized health plans, convenient access to healthcare through online doctor appointments and telemedicine consultations, and health checkup packages tailored to different age groups. Users can assess their health status with our BMI calculator and access information on various health conditions. Engage with our health blog and community, explore diet and workout resources, and contribute to charitable causes through donations. Empower yourself to lead a healthier life with "Healthy Lives".</p>
                    <br><br>
                    <a href="#contact-us"><button class="button" id="learnMore-button">Learn More</button></a>
                </div>
            </div>
        </section>

        <section id="services-section">

            <div class="home-headings" id="service-heading"><h1>Services</h1></div>

            <div class="services-container">
                <div class="row">
                    
                    <div class="services" id="service-1">
                        <a href="html/appointment.html">
                            <img src="images/service-1.png" alt="Service 1" class="service-img">
                        </a>
                        <h3>Book Appointments Online</h3>
                        <p>For your convenience, we provide online appointment booking.</p>
                    </div>
                    
                    <div class="services" id="service-2">
                        <a href="php/telemedicine.php">
                            <img src="images/service-2.png" alt="Service 2" class="service-img">
                        </a>
                        <h3>Telemedicine</h3>
                        <p>For remote consultations, our telemedicine service is available.</p>
                    </div>

                    <div class="services" id="service-3">
                        <a href="php/packages.php">
                            <img src="images/service-3.png" alt="Service 3" class="service-img">
                        </a>
                        <h3>Health Checkup Packages</h3>
                        <p>We offer personalized health checkup packages tailored to your unique needs.</p>
                    </div>
            
            
                </div>
            
                <div class="row">
                    <div class="services" id="service-4">
                        <a href="html/bmi.html">
                            <img src="images/service-4.png" alt="Service 4" class="service-img">
                        </a>
                        <h3>BMI Calculator</h3>
                        <p>Use our BMI calculator to assess your health status.</p>
                    </div>
            
                    <div class="services" id="service-5">
                        <a href="html/diet.html">
                            <img src="images/service-5.png" alt="Service 5" class="service-img">
                        </a>
                        <h3>Diet Planning</h3>
                        <p>We offer personalized diet plans tailored to your unique needs.</p>
                    </div>
                    <div class="services" id="service-6">
                        <a href="php/workout.php">
                            <img src="images/service-6.png" alt="Service 6" class="service-img">
                        </a>
                        <h3>Workout Planning</h3>
                        <p>We offer personalized workout plans tailored to your unique needs.</p>
                    </div>
                </div>
            
            </div>
        </section>

        <section id="contact-us">
            <div class="home-headings" id="contact-us-heading"><h1>Contact Us</h1></div>

            <div class="contact-us-container">
                
                <div class="contact-details">
                    <img src="images/location.png">
                    <h3>Address</h3>
                    <p>Healthy Lives<br>25 Main Street<br>Matara, Sri Lanka.</p>
                </div>
                        
                <div class="contact-details">
                    <img src="images/phone.png">
                    <h3>Phone</h3>
                    <a href="tel:+94-041-2233624">+94-041-2233624</a>
                </div>
                    
                <div class="contact-details">
                    <img src="images/email.png">
                    <h3>Email</h3>
                    <a href="mailto:healthylives@gmail.com">healthylives@gmail.com</a>
                </div>
                
                </div>
            </div>
        </section>

    </section>
    <!--Home ends here-->

    <!--Footer starts here-->
    <footer>
        <div class="footer-container">
           <div class="footer-obj" id="footer-overview">
               <img src="images/logo-white.jpeg" alt="logo" id="footer-logo">
               <h4>Empowering Wellness, Enriching Lives.</h4>

               <ul id="follow-icons">
                <li><a href="https://www.facebook.com/healthylives.lk/"><img src="images/facebook.png"></a></li>
                <li><a href="https://www.instagram.com/healthylives.lk/"><img src="images/instagram.png"></a></li>
                <li><a href="https://twitter.com/healthyliveslk"><img src="images/twitter.png"></a></li>
               </ul>

           </div>

           <div class="vertical-line"></div>

           <div class="footer-obj" id="footer-links1">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="html/about.html">About Us</a></li>
                <li><a href="#contact-us">Contact Us</a></li>
                <li><a href="#services-section">Services</a></li>
                <li><a href="php/feedback.php">Feedback</a></li>
                <li><a href="php/donation.php">Donations</a></li>
            </ul>
           </div>

           <div class="footer-obj" id="footer-link2">
            <ul>
                <li><a href="html/blog.html">Health Blog</a></li>
                <li><a href="html/FAQs.html">FAQs</a></li>
                <li><a href="html/terms.html">Terms & Conditions</a></li>
                <li><a href="html/privacy.html">Privacy Policy</a></li>
            </ul>
           </div>

           <div class="vertical-line"></div>

           <div class="footer-obj" id="footer-news">
            <h3>Subscribe to our wellness newsletter</h3>
            <p>Stay informed and inspired! Subscribe to our newsletter<br>for the latest updates, health tips, and exclusive offers<br>delivered straight to your inbox.</p><br>
            <input type="email" name="newsLetter" id="newsLetter" placeholder="Email address">
            <button value="Subscribe" id="newsletter-btn">Subscribe</button>
            </div> 

        </div>
        
        <br><br><br><br><br><br><br>
        <p id="copyright">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Copyright &copy; 2024 Healthy Lives (24_Y1_S1_MTR-10)</p>
        
    </footer>
    <!--Footer ends here-->

</body>

<script>
    let slideIndex = 0; // Start at the first slide
    showSlides();
    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
    
        // Hide all slides
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
    
        // Move to the next slide
         slideIndex++;
    
        // Reset slideIndex if it exceeds the number of slides
         if (slideIndex > slides.length) {
            slideIndex = 1;
        }
    
         // Display the current slide
         slides[slideIndex-1].style.display = "block";
    
        // Call showSlides() again after 1.5 seconds 
        setTimeout(showSlides, 1500); // Change 3500 to the desired interval in milliseconds
    }

</script>
        
</html>
