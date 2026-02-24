<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WelcomeLovers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./styles/header.css">
    <link rel="stylesheet" href="./styles/about.css">
    <link rel="stylesheet" href="./styles/style.css">
    <link rel="stylesheet" href="./styles/modal.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
    <nav class="navbar" style="background-color:black;">
        <div class="container">
            <div class="logo-wrapper">
                <a class="logo" href="index.php">Welcome<strong>Lovers</strong><i class="bi bi-balloon-heart"></i> </a>
            </div>
            <ul class="navbar-links">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#works">Works</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">SignUp</a></li>
            </ul>
        </div>

    </nav>



    <div class="slider">
        <!-- list Items -->
        <div class="list">
            <div class="item active">
                <img src="./images/wedding1.jpeg">
                <div class="content">

                    <h2>WEDDING</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, neque?
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum, ex.
                    </p>
                    <button type="button" class="plan-event-btn" onclick="location.href='./userregister.php'" >Plan Event</button>

                </div>
            </div>

            <div class="item">
                <img src="./images/header.jpg">
                <div class="content">

                    <h2>GET</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, neque?
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum, ex.
                    </p>
                   <button type="button" class="plan-event-btn" onclick="location.href='./userregister.php'" >Plan Event</button>

                </div>
            </div>
            <div class="item">
                <img src="./images/party.jpg">
                <div class="content">

                    <h2>PARTY</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, neque?
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum, ex.
                    </p>
                   <button type="button" class="plan-event-btn" onclick="location.href='./userregister.php'" >Plan Event</button>

                </div>
            </div>

            <div class="item">
                <img src="./images/travel.jpeg">
                <div class="content">

                    <h2>Travel</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, neque?
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum, ex.
                    </p>
                   <button type="button" class="plan-event-btn" onclick="location.href='./userregister.php'" >Plan Event</button>

                </div>
            </div>


        </div>


        <!-- button arrows -->
        <div class="arrows" style="display: none;">
            <button id="prev">
                << /button>
                    <button id="next">></button>
        </div>
        <!-- thumbnail -->
        <div class="thumbnail">
            <div class="item active">
                <img src="./images/wedding1.jpeg">
                <div class="content">
                    Weddings
                </div>
            </div>
            <div class="item">
                <img src="./images/header.jpg">
                <div class="content">
                    Get Together
                </div>
            </div>
            <div class="item">
                <img src="./images/party.jpg">
                <div class="content">
                    Music Parties
                </div>
            </div>
            <div class="item">
                <img src="./images/travel.jpeg">
                <div class="content">
                    Travel
                </div>
            </div>

        </div>
    </div>




    <!-- Modal -->
    <div class="modal fade" id="accounts" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" >
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Choose Account</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5> <a href="./userregister.php">User Login</a></h5>
                    <h5> <a href="./hotelregister.php">Hotel Login</a></h5>
                    <h5> <a href="">Salon Login</a></h5>
                    <h5> <a href="">Photography Login</a></h5>
                    <h5> <a href="">Shop Login</a></h5>
                </div>
    
            </div>
        </div>
    </div>

    <!-- About section -->
    <section class="about bg-light" id="about">
        <div class="container">

            <div class="box">
                <h2 class="title">
                    Explore Opportunities to Plan Your Own Event or Create New Services for Users
                </h2>
                <p>
                    Embark on a journey of creativity and connection as you plan your event or craft new, delightful services for users—with love woven into every detail.
                </p>
                <ul>
                    <li>
                        <i class="fa fa-check" aria-hidden="true"></i>
                        <span>Personalized Events</span>
                    </li>
                    <li>
                        <i class="fa fa-check" aria-hidden="true"></i>
                        <span>Innovative Service Design</span>

                    </li>
                    <li>
                        <i class="fa fa-check" aria-hidden="true"></i>
                        <span>Passion-Driven Approach</span>
                    </li>
                </ul>

                <div class="about-bottom">
                    <img src="./images/signature.svg" alt="" class="signature">
                    <div class="about-name-wrapper">
                        <div class="about-name-dark">Vishwa Jayarathna</div>
                        <div class="about-rol">Founder of WelcomeLovers</div>
                    </div>
                </div>
            </div>

            <div class="about-img">
                <div class="img">
                    <img src="./images/wedding3.jpeg" alt="">
                </div>
            </div>

        </div>
    </section>
    <!-- About section -->


    <!-- Services section -->
    <section class="services bg-dark" id="services">
        <div class="heading">
            <h2 class="section-title"><span>Our Services</span></h2>
            <p class="section-title2">Quverra tristique justo duis vitae diam neque nivamus aestan ateuene artinaelition
                finibus viverra nec lacus setlie suscipe tristique.</p>
        </div>
        <div class="container">

            <div class="box border-01">
                <div class="item">
                    <i class="fa-solid fa-camera" style="font-size: 50px; Color:white;"></i>
                    <a href="services-page.html">
                        <h6>Photography</h6>
                        <p>Photography bibendum eros amet vacun the vulputate in the vitae miss.</p>
                    </a>
                </div>
            </div>
            <div class="box border-02">
                <div class="item">
                    <i class="fa-solid fa-video" style="font-size: 50px; Color:white;"></i>
                    <a href="services-page.html">
                        <h6>Videography</h6>
                        <p>Videography bibendum eros amen vacun the vulputate in the vitae miss.</p>
                    </a>
                </div>
            </div>

            <div class="box border-03">
                <div class="item">
                    <i class="fa-solid fa-hotel" style="font-size: 50px; Color:white;"></i>

                    <a href="services-page.html">
                        <h6>Hotels</h6>
                        <p>Photo Retouching bibenum eros amen vacun the vulputate the vitae miss.</p>
                    </a>
                </div>
            </div>


            <div class="box border-04">
                <div class="item">
                    <i class="fa-solid fa-gift" style="font-size: 50px; Color:white;"></i>
                    <a href="services-page.html">
                        <h6>Gifts</h6>
                        <p>Aerial Photography bibendum eros amen vacun the vulputate in the miss.</p>
                    </a>
                </div>
            </div>




            <div class="box border-05">
                <div class="item">
                    <i class="fa-solid fa-spa" style="font-size: 50px; Color:white;"></i>
                    <a href="services-page.html">
                        <h6>Salons</h6>
                        <p>Lightning Setup bibendum eros amen vacus duru in the vitae miss.</p>
                    </a>
                </div>
            </div>
            <div class="box border-06">
                <div class="item">
                    <i class="fa-solid fa-restroom" style="font-size: 50px; Color:white;"></i>
                    <a href="services-page.html">
                        <h6>Rooms</h6>
                        <p>Video Color Grading bibendum amen vacus the vulputate in the vitae.</p>
                    </a>
                </div>
            </div>

        </div>
    </section>
    <!-- Services section -->



    <!-- Works Gallery -->
    <section class="gallery bg-dark" id="works">
        <div class="heading">
            <h2 class="title">My Works</h2>
        </div>
        <div class="container">
            <ul>
                <li class="active" data-filter="*">All</li>
                <li data-filter=".personal">Personal</li>
                <li data-filter=".wedding">Wedding</li>
                <li data-filter=".event">Event</li>
                <li data-filter=".fashion">Fashion</li>
                <li data-filter=".product">Product</li>
            </ul>
        </div>
        <div class="container">
            <div class="grid-wrapper">
                <div class="image tall">
                    <img src="./images/album/pexels-photo-1055613.jpg" alt="" />
                </div>
                <div class="image wide">
                    <img src="./images/album/pexels-photo-1738986.jpg" alt="" />
                </div>
                <div class="image tall">
                    <img src="./images/album/pexels-photo-2970287.jpg" alt="" />

                </div>
                <div class="image">
                    <img src="./images/album/pexels-photo-1722206.jpg" alt="" />

                </div>
                <div class="image ">
                    <img src="./images/album/pexels-photo-3494648.jpg" alt="" />
                </div>



            </div>
        </div>
    </section>
    <!--  Works Gallery -->

    <!-- Contact section -->
    <section class="contact bg-light" id="contact">
        <div class="container">

            <div class="box">
                <h2 class="title">
                    Need help? Let's work together!
                </h2>
                <ul>
                    <li>
                        <i class="fa fa-phone" aria-hidden="true"></i>
                        <span>+94 750216593</span>
                    </li>
                    <li>
                        <i class="fa fa-at" aria-hidden="true"></i>
                        <span>vishwa@gmail.com</span>

                    </li>
                    <li>
                        <i class="fa fa-location-pin" aria-hidden="true"></i>
                        <span>Grizziling Hills, Hanthana, Kandy</span>
                    </li>
                </ul>

            </div>

            <div class="box">
                <div class="box-r">
                    <div class="form-box">
                        <div class="form-title">
                            <h2>Get in touch</h2>
                        </div>
                        <form action="" method="post">
                            <div class="one-line">
                                <div class="box-input">
                                    <i class="far fa-user"></i>
                                    <input type="text" name="" id="" class="text" placeholder="Full Name..">
                                </div>
                                <div class="box-input">
                                    <i class="fa fa-phone"></i>
                                    <input type="text" name="" id="" class="text" placeholder="your phone">
                                </div>
                            </div>

                            <div class="box-input">
                                <i class="fa fa-at"></i>
                                <input type="email" name="" id="" class="text" placeholder="email..">
                            </div>
                            <div class="box-input">
                                <textarea name="" id="" cols="30" rows="5" placeholder="your address.."></textarea>
                            </div>
                            <button class="btn-send">Contact us</button>
                        </form>
                    </div>


                </div>

            </div>

        </div>
    </section>
    ]

        <!--==================== PRODUCTS ====================-->
        <section class="product section container" id="products">
                <h2 class="section__title-center">
                    Check out our <br> products
                </h2>

                <p class="product__description">
                    Here are some selected plants from our showroom, all are in excellent 
                    shape and has a long life span. Buy and enjoy best quality.
                </p>

                <div class="product__container grid">
                    <article class="product__card">
                        <div class="product__circle"></div>

                        <img src="assets/img/product1.png" alt="" class="product__img">

                        <h3 class="product__title">Cacti Plant</h3>
                        <span class="product__price">$19.99</span>

                        <button class="button--flex product__button">
                            <i class="ri-shopping-bag-line"></i>
                        </button>
                    </article>

                    <article class="product__card">
                        <div class="product__circle"></div>

                        <img src="assets/img/product2.png" alt="" class="product__img">

                        <h3 class="product__title">Cactus Plant</h3>
                        <span class="product__price">$11.99</span>

                        <button class="button--flex product__button">
                            <i class="ri-shopping-bag-line"></i>
                        </button>
                    </article>

                    <article class="product__card">
                        <div class="product__circle"></div>

                        <img src="assets/img/product3.png" alt="" class="product__img">

                        <h3 class="product__title">Aloe Vera Plant</h3>
                        <span class="product__price">$7.99</span>

                        <button class="button--flex product__button">
                            <i class="ri-shopping-bag-line"></i>
                        </button>
                    </article>

                    <article class="product__card">
                        <div class="product__circle"></div>

                        <img src="assets/img/product4.png" alt="" class="product__img">

                        <h3 class="product__title">Succulent Plant</h3>
                        <span class="product__price">$5.99</span>

                        <button class="button--flex product__button">
                            <i class="ri-shopping-bag-line"></i>
                        </button>
                    </article>

                    <article class="product__card">
                        <div class="product__circle"></div>

                        <img src="assets/img/product5.png" alt="" class="product__img">

                        <h3 class="product__title">Succulent Plant</h3>
                        <span class="product__price">$10.99</span>

                        <button class="button--flex product__button">
                            <i class="ri-shopping-bag-line"></i>
                        </button>
                    </article>

                    <article class="product__card">
                        <div class="product__circle"></div>

                        <img src="assets/img/product6.png" alt="" class="product__img">

                        <h3 class="product__title">Green Plant</h3>
                        <span class="product__price">$8.99</span>

                        <button class="button--flex product__button">
                            <i class="ri-shopping-bag-line"></i>
                        </button>
                    </article>
                </div>
            </section>



    <!-- Footer -->
    <footer class="footer">
        <div class="newsletter">
            <div class="container">
                <div class="box">
                    <h2>Sign up to get latest update</h2>
                    <p>Sign up for our monthly newsletter for the latest news &amp; articles</p>
                </div>
                <div class="form">
                    <form>
                        <input type="email" name="email" placeholder="Enter Email Address" required="">
                        <button>Subscribe Now</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="second-footer">
            <div class="container">
                <div class="box">
                    <div class="logo-wrapper">
                        <a class="logo" href="index.php"> Welcome<strong>Lovers</strong><i class="bi bi-balloon-heart"></i> </a>
                    </div>
                    <div class="text">
                        <p>We Made planning easy</p>
                    </div>
                </div>
                <div class="box">
                    <h3 class="title" style="color:white">Quick Links</h3>
                    <ul>
                    <li><a href="about.html" data-bs-toggle="modal" data-bs-target="#accounts">SignUp</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="services.html">Services</a></li>
                        <li><a href="works.html">Works</a></li>
                        <li><a href="blog.html">Blog</a></li>
                    </ul>
                </div>

                <div class="box">
                    <h3 class="title" style="color:white">Contact</h3>
                    <ul>
                        <li>
                            <i class="fa fa-phone" style="color:white"></i>
                            <span>
                                +94 750216593
                            </span>
                        </li>
                        <li>
                            <i class="fa fa-at" style="color:white"></i>
                            <span>
                                vishwa@gmail.com
                            </span>
                        </li>
                        <li>
                            <span>
                                Grizziling Hills, Hanthana, Kandy
                            </span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <div class=" copyright">
            <div class="box">
                <p class="">Copyright © 2023 by <a href="#">mjaylk</a>. All rights reserved.</p>
            </div>
            <div class="box">
                <ul class="social-icons">
                    <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
                    <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
            </div>
        </div>
        </div>
    </footer>

    <script src="./scripts/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>