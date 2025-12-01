
<!DOCTYPE html>
<html>
    

<head>
    <meta charset="utf-8">
    <title>STI College Muñoz-EDSA | Care</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--Link ng cdnjs-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!--Link ng consultation css-->
    <link rel="stylesheet" href="consultation.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!--Link ng favicon-->
    <link rel="icon" href="https://www.stimunoz.edu.ph/wp-content/uploads/2023/03/cropped-STI-College-Munoz-EDSA.png">

</head>

<body>

    <!--Simula ng header navbar section part-->

    <header>

        <!--so that each session is unique or smt-->
        <?php
        session_start();
        if (isset($_SESSION['username'])) {
            $username = $_SESSION['username'];
        }
        else {
            $username = "There are no logged in users.";
        }

        ?>
        <!--Logo name mga pre-->
        <a href="http://clinictest.local/logout.php" class="logo"><span>S</span>TI <span>C</span>are. | Welcome: <?php echo $username; ?></a>

        <!--navbar link-->
        <nav class="navbar">
           <ul>
    <li><a href="#home">home</a></li>
    <li><a href="#about">about us</a></li>
    <li><a href="#doctor">staff</a></li>
    <li><a href="#review">review</a></li>
    <li><a href="#contact">contact</a></li>
    <li><a href="#blog">blog</a></li>

    <?php if (!isset($_SESSION['username'])): ?>
        <!-- Show only when not logged in -->
        <li><a href="login.php" style="color: blue;">Sign-In</a></li>
    <?php else: ?>
        <!-- Show only when logged in -->
        <li><a href="logout.php" style="color: red;">Log Out</a></li>
    <?php endif; ?>
</ul>

        </nav>


        <div class="fas fa-bars"></div>
    </header>
    <!--End ng header navbar section part-->

    <!--Simula ng home section part-->

    <section id="home" class="home">

        <div class="row">

            <!--Picture ng home image-->
            <div class="image">
                <img src="consultationpic.webp" alt="">
            </div>

            <!--Home Heading-->
            <div class="content">
    <h1><span>Stay</span>Safe, <span>Stay</span>Healthy.</h1>
    <p>Group1 All Rights | Reserved 2025-2026</p>

    <!-- Always visible -->
    <a href="schedule.php"><button class="button">Clinic Schedule</button></a>

    <?php if (!isset($_SESSION['username'])): ?>
        <!-- Show these if NOT logged in -->
        <a href="createaccount.php"><button class="button">Create Account</button></a>
    <?php endif; ?>
</div>

        </div>
    </section>
            </div>
        </div>
    </section>
    <!--End ng home section part-->










    <!--Start ng "About us"-->

    <section id="about" class="about">

        <h1 class="heading">about our facility</h1>
        <h3 class="title">learn and explore our facility</h3>

        <div class="box-container">

            <!--Dito magsisimula-->
            <div class="box">
                <!--Picture ng "about" images-->
                <div class="images">
                    <img src="photo1.jpg" alt="">
                </div>

                <!--About heading and text-->
                <div class="content">
                    <h3>Medicine Service</h3>
                    <p>A clinic feature that offers basic over-the-counter medicines and prescribed treatments for minor illnesses or injuries. 
                        Students and staff can receive the recommended medication and guidance from the school nurse or health personnel.</p>
                    <a href="medicine.php"><button class="button">learn more</button></a>
                </div>
            </div>
            <!--Dito magtatapos-->

            <!--Dito magsisimula-->
            <div class="box">
                <!--Picture ng "about" images-->
                <div class="images">
                    <img src="photo2.webp" alt="">
                </div>

                <!--About heading and text-->
                <div class="content">
                    <h3>Campus Health Events</h3>
                    <p>An Organized activity within the campus that promotes physical, mental, 
                        or overall well-being of students, faculty, and staff. 
                        It can take up many forms such as free vaccinnation, blood-donation, and mental-health awareness campaign. </p>
                    <a href="campushealth.php"><button class="button">learn more</button></a>
                </div>
            </div>
            <!--Dito magtatapos-->

            <!--Dito magsisimula-->
            <div class="box">
                <!--Picture ng "about" images-->
                <div class="images">
                    <img src="photo3.jpg" alt="">
                </div>

                    <!--About heading and text-->
                    <div class="content">
                        <h3>Campus Clinic Booking</h3>
                            <p>An online scheduling feature that lets students reserve an appointment with the school clinic. 
                            It helps manage visit times, reduce waiting, and ensure that medical staff can prepare for each consultation.</p>
                        <?php if (isset($_SESSION['username'])): ?>
                            <!-- IF logged in -->
                            <a href="booking.php"><button class="button">Book Appointment</button></a>
                        <?php else: ?>
                            <!-- If NOT logged in -->
                        <a href="login.php" onclick="return alert('Please log in first!');">
                        <button class="button">Book Appointment</button>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!--Dito magtatapos-->
        </div>
    </section>


     <!--End ng "About us"-->

















     <!--"Staff card" start-->

        <section id="doctor" class="card">

            <div class="container">

                <h1 class="heading">staff</h1>
                <h3 class="title">our professional and experienced staff of STI College Muñoz-EDSA.</h3>

                    <div class="box-container">
                    
                     <!--Start here ng image-->
                        <div class="box">
                        <img src="doctor1.jpg" alt="">

                        <div class="content">
                            <a href="#">
                                <h2>Nurse Angela Delacruz</h2>
                            </a>
                            <p>5 years experience in the STI College Muñoz-EDSA</p>

                            <!--card icons-->
                            <div class="icons">
                                <a href="#" class="fab fa-facebook-f"></a>
                                <a href="#" class="fab fa-twitter"></a>
                                <a href="#" class="fab fa-instagram"></a>
                            </div>
                        </div>
                        </div>
                        <!--End here ng image-->
                        
                         <!--Start here ng image-->
                        <div class="box">
                        <img src="doctor2.jpg" alt="">

                        <div class="content">
                            <a href="#">
                                <h2>Nurse Jaime Estrada</h2>
                            </a>
                            <p>1 year experience in STI College Muñoz-EDSA</p>

                            <!--card icons-->
                            <div class="icons">
                                <a href="#" class="fab fa-facebook-f"></a>
                                <a href="#" class="fab fa-twitter"></a>
                                <a href="#" class="fab fa-instagram"></a>
                            </div>
                        </div>
                        </div>
                        <!--End here ng image--> 

                         <!--Start here ng image-->
                        <div class="box">
                        <img src="doctor3.avif" alt="">

                        <div class="content">
                            <a href="#">
                                <h2>Assistant Amy Alonzo</h2>
                            </a>
                            <p>15 years of experience in STI College Muñoz-EDSA</p>

                            <!--card icons-->
                            <div class="icons">
                                <a href="#" class="fab fa-facebook-f"></a>
                                <a href="#" class="fab fa-twitter"></a>
                                <a href="#" class="fab fa-instagram"></a>
                            </div>
                        </div>
                        </div>
                        <!--End here ng image--> 
                </div>
            </div>
        </section>
     <!--"Staff card" end-->










     

     <!--Review ng patient start-->
        <section id="review" class="review">

            <h1 class="heading">our patient review</h1>
            <h3 class="title">what patient say about us</h3>
        

            <div class="box-container">

                <!--Start here-->
                <div class="box">
                    <i class="fas fa-quote-left"></i>
                    <p>The service was amazing! The staff are very accomodating and helpful.</p>

                    <div class="images">
                        <img src="anon.jpg" alt="">

                        <div class="info">
                            <h3>John Anon</h3>
                            <span>date: 9/09/2025</span>
                        </div>
                    </div>
                </div>
                <!--End here-->

                <!--Start here-->
                <div class="box">
                    <i class="fas fa-quote-left"></i>
                    <p>I used the digital platform booking instead of going to clinic, because i'm not feeling well. But, I managed to get a bed and the staffs are nice.</p>

                    <div class="images">
                        <img src="anon.jpg" alt="">

                        <div class="info">
                            <h3>Alexa Delacruz</h3>
                            <span>date: 9/17/2025</span>
                        </div>
                    </div>
                </div>
                <!--End here-->

                <!--Start here-->
                <div class="box">
                    <i class="fas fa-quote-left"></i>
                    <p>The platform is working really fast and I managed to know the name of the staffs and what time they operate.</p>

                    <div class="images">
                        <img src="anon.jpg" alt="">

                        <div class="info">
                            <h3>Nico Cruz</h3>
                            <span>date: 11/11/2025</span>
                        </div>
                    </div>
                </div>
                <!--End here-->
            </div>
            </section>











            
     <!--Review ng patient end-->

          <!--Contact section start-->

          <section id="contact" class="contact">

            <h1 class="heading">contact us</h1>
            <h3 class="title">you can talk to us any times.</h3>

            <div class="row">

                <!--form images-->
                <div class="images">
                    <img src="https://www.shutterstock.com/image-vector/contact-us-form-template-web-600nw-1520366042.jpg" alt="">
                </div>

                <div class="form-container">

                <input type="text" placeholder="full name" name="" id="">
                <input type="email" placeholder="enter your email" name="" id="">

                <input type="number" placeholder="phone" name="" id="">
                <textarea name="" cols="30" rows="10" id=""></textarea>
                <input type="submit" value="send">
                </div>
            </div>

          </section>

          
          
          
          
          
          <!--Contact section end-->












          <!--Blog section Start-->

          <section id="blog" class="blog">
            
            <h1 class="heading">blog</h1>
            <h3 class="title">A space where the campus clinic shares health tips, event updates, wellness articles, 
                and stories about student health initiatives. It keeps the community informed and encourages healthy habits.</h3>

            <div class="box-container">

                  <!--Start Here-->
                  <div class="box">
                    <!--images-->
                    <img src="endemic.png" alt="">

                    <div class="content">
                        <a href="#">
                            <h2>Prevent Endemic</h2>
                        </a>
                        <p>Ways of preventing endemic in campus</p>
                        <!--Button-->
                    </div>
                  </div>
                    <!--End here-->

                    <!--Start Here-->
                  <div class="box">
                    <!--images-->
                    <img src="sick.png" alt="">

                    <div class="content">
                        <a href="#">
                            <h2>What to do when sick?</h2>
                        </a>
                        <p>Ways of preventing spreading contagious inside campus</p>
                        <!--Button-->
                    </div>
                  </div>
                    <!--End here-->

                    <!--Start Here-->
                  <div class="box">
                    <!--images-->
                    <img src="mental.jpg" alt="">

                    <div class="content">
                        <a href="#">
                            <h2>Mental Health Awareness</h2>
                        </a>
                        <p>It's time to check about the wellness of the students</p>
                        <a href="mentalhealth.php"><button class="button">learn more</button></a>
                        <!--Button-->
                    </div>
                  </div>
                    <!--End here-->
            </div>
          </section>

            <!--Blog section end-->

            <!--Footer section start here-->

            <section class="footer">

                <div class="box">
                    <h2 class="logo"><span>S</span>TI <span>C</span>ares</h2>

                    <p>A campus wellness initiative of STI College Muñoz-EDSA that provides students with health services,
                         wellness programs, and helpful resources. Showing that the school cares for the physical and mental well-being of the entire community.</p>
                </div>

                <div class="box">
                    <h2 class="logo"><span>S</span>hare</h2>

                    <a href="#">Facebook</a>
                    <a href="#">Instagram</a>
                    <a href="#">X</a>
                    <a href="#">Youtube</a>
                </div>

                <div class="box">
                    <h2 class="logo"><span>L</span>inks</h2>

                    <a href="#">home</a>
                    <a href="#">about</a>
                    <a href="#">doctor</a>
                    <a href="#">review</a>
                    <a href="#">contact</a>
                    <a href="#">blog</a>
                </div>


                <h1 class="credit">created by <span>Group 1</span>| all rights reserved.</h1>
            </section>






            <!--Footer section end here-->












    <!--Link ng jquery cdn-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--custom js file link-->
    <script src="consultation.js"></script>
</body>

</html>