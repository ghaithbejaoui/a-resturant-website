<?php
session_start();
$timeoutMessage = '';
if (isset($_GET['timeout'])) {
    $timeoutMessage = "<p style='color:red; text-align:center;'>⏰ Session expirée. Veuillez vous reconnecter.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El-Hamhama</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" type="image/x-icon" href="img/logo.png">
    <script defer src="form.js"></script>
</head>

<body>
    <?= $timeoutMessage ?>
    <?php if (isset($_SESSION['client'])): ?>
        <div id="R-order">
        <a href="order.php">
        <span class="order-text" id="truckMsg">Ready to order? click me!</span>
        <img src="delivery-truck.png" alt="">
        </a>
        </div>
    <?php else: ?>
        <div id="R-order">
        <a href="inscription.php">
        <span class="order-text" id="truckMsg">Ready to order? try to login first</span>    
        <img src="delivery-truck.png" alt="">
        </a>
        </div>
    <?php endif; ?>
    
    
    
    <!--header Start-->
    <header>
        <div id="navbar">
            <img src="./img/logo.png" alt="Food lover logo" class="nav_img">
                <nav>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#menu">Menu</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#contact">Contact</a></li>

                        <?php if (isset($_SESSION['client']) && $_SESSION['client']['role'] == 'admin'): ?>
                        <li><a href="sales_dashboard.php">Dashboard</a></li>
                        <?php endif; ?>


                        <li>
                        <?php if (isset($_SESSION['client'])): ?>
                            <div class="dropdown">
                            <div class="connect-btn dropdown-toggle">
                                <img src="pngegg.png" alt="account icon">
                                <span><?php echo htmlspecialchars($_SESSION['client']['prenom']); ?></span>
                            </div>
                            <div class="dropdown-content">
                                <a href="account.php">My Account</a>
                                <?php if (isset($_SESSION['client']) && $_SESSION['client']['role'] === 'admin'): ?>
                                <a href="admin_dashboard.php">Admin dashboard</a>
                                <?php endif; ?>
                                <a href="order.php">order now</a>
                                <a href="myorder.php">my order</a>
                                <a href="logout.php">Logout</a>
                                
                            </div>
                            </div>
                        <?php else: ?>
                            <a href="inscription.php" class="connect-btn">
                            <img src="pngegg.png" alt="login icon">
                            <span>connect</span>
                            </a>
                        <?php endif; ?>
                        </li>

                    </ul>
                </nav>
        </div>
        <div class="content">
            <h1>welcome to <span class="primary-text">El-Hamhama </span>Restaurant</h1>
            <p>here you can find Most delicacies food in the world </p>
            <a href="#menu" class="btn btn-primary">See the menu</a>
        </div>
    </header>
    <!--Header End-->
    <main>
        <section id="about">
            <div class="container">
                <div class="title">
                    <h2>El-Hamhama history</h2>
                    <p>more than 25+ years of experience</p>
                </div>
                <div class="about-content">
                    <div>
                        <p>With over 25 years of culinary excellence, this restaurant has become a staple in the local
                            dining scene. Known for its commitment to quality and service, it offers a warm, inviting
                            atmosphere where guests can enjoy expertly crafted dishes made from the finest ingredients.
                            Over the years, the restaurant has built a loyal following, constantly evolving its menu
                            while staying true to its roots. Whether you're enjoying a casual meal or a special
                            celebration, this establishment provides an unforgettable dining experience, blending
                            tradition with innovation.</p>
                        
                    </div>
                    <img src="./img/about_img.png" alt="Pizza">
                </div>
            </div>
        </section>
        <!--about section End-->
        <!--offers section satart-->
        <section id="offers">
            <div class="container">
                <div class="title">
                    <h2>Our Special Offers</h2>
                    <p>More than 25+ years of experience</p>
                </div>
                <div class="offers-items">
                    <?php include 'load-specials.php'; ?>
                </div>
            </div>
        </section>
        <!-- Offers Section End -->
        <!-- Menu Section Start -->
        
        <section id="menu">
            <div class="container">
                <div class="title">
                    <h2>Our Menu</h2>
                    <p>Creating moments with every dish</p>
                    <div class="menu-buttons">
                    <button type="button" class="filter-btn" data-category="all">All</button>
                    <button type="button" class="filter-btn" data-category="breakfast">Breakfast</button>
                    <button type="button" class="filter-btn" data-category="lunch">Lunch</button>
                    <button type="button" class="filter-btn" data-category="dinner">Dinner</button>
                    <button type="button" class="filter-btn" data-category="desert">Dessert</button>
                    </div>
                    <div class="menu-items-left" id="menu-left">
                        <!-- PHP will load menu items here -->
                        <?php include 'load-menu.php'; ?>
                    </div>
                    <br>
                    <p>when you are ready to order click on the truck icon.</p>
                    <br>
                    <p>or from the option in your account</p>
                </div>
                
                
            </div>
        </section>

        <!-- Menu Section End -->
        <!-- Daytime section start-->
        <section id="daytime">
            <div class="container">
                <div class="daytime-items">
                    <div class="daytime-item">
                        <img src="./img/breckfastIcon.png" alt="Breakfast">
                        <h3>Breakfast</h3>
                        <p>8:00 am to 10:00 am</p>
                    </div>
                    <div class="daytime-item">
                        <img src="./img/lunchIcon.png" alt="Lunch">
                        <h3>Lunch</h3>
                        <p>4:00 pm to 7:00 pm</p>
                    </div>
                    <div class="daytime-item">
                        <img src="./img/dinnerIcon.png" alt="Dinner">
                        <h3>Dinner</h3>
                        <p>9:00 pm to 1:00 Am</p>
                    </div>
                    <div class="daytime-item">
                        <img src="./img/dessertIcon.png" alt="dessert">
                        <h3>Dessert</h3>
                        <p>All day</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Daytime section end-->
        <!-- Gallery Section Start -->
        <section id="gallery">
            <div class="container">
                <h2>Our Food Gallery</h2>
                <div class="img-gallery">
                    <img src="./img/gallery1.jpeg" alt="gallery1">
                    <img src="./img/gallery2.jpeg" alt="gallery2">
                    <img src="./img/gallery3.jpeg" alt="gallery3">
                    <img src="./img/gallery4.jpeg" alt="gallery4">
                    <img src="./img/gallery5.jpeg" alt="gallery5">
                    <img src="./img/gallery6.jpeg" alt="gallery6">
                </div>
            </div>
        </section>
        <!-- Gallary Section End -->
        <!-- Contact Section Start -->
        <section id="contact">
            <div class="container">
                <div class="contact-content">
                    <div class="contact-info">
                        <div>
                            <h3>ADDRESS</h3>
                            <p><i class="fa-solid fa-location-dot"></i>Chebaw,Oued-Lil,Tunis</p>
                            <p><i class="fa-solid fa-phone"></i> Phone: 98120120</p>
                            <p><i class="fa-regular fa-envelope"></i> support@El-Hamhama.com</p>
                        </div>
                        <div>
                            <h3>WORKING HOURS</h3>
                            <p>8:00 am to 11:00 pm on Weekdays</p>
                            <p>11:00 am to 1:00 Am on Weekends</p>
                        </div>
                        <div>
                            <h3>FOLLOW US</h3>
                            <a href="#"><i class="fa-brands fa-facebook-f"><img src="img/fb.png" alt="fb" id="icons"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"><img src="img/twitter.png" alt="twitter" id="icons"></i></a>
                            <a href="#"><i class="fa-brands fa-instagram"><img src="img/insta.png" alt="insta" id="icons"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact Section End -->
    </main>
    <footer id="footer">
        <p>Copyright &copy; 2025 All rights reserved | made by <b>GHIATH BEJAOUI,FADI SLITI </b></p>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownToggle = document.querySelector('.dropdown-toggle');
            const dropdownContent = document.querySelector('.dropdown-content');

            if (dropdownToggle && dropdownContent) {
            dropdownToggle.addEventListener('click', function (e) {
                e.stopPropagation(); // prevent closing immediately
                dropdownContent.classList.toggle('show');
            });

            // Click outside closes the dropdown
            document.addEventListener('click', function () {
                dropdownContent.classList.remove('show');
            });
            }
        });
    </script>
    <script>
        const orderDiv = document.getElementById('R-order');
        const orderLink = orderDiv.querySelector('a');

        let isDragging = false;
        let dragStarted = false;
        let offsetX = 0;
        let offsetY = 0;
        let isMoved = false;

        orderDiv.addEventListener('mousedown', (e) => {
            isDragging = true;
            dragStarted = false;
            offsetX = e.clientX - orderDiv.offsetLeft;
            offsetY = e.clientY - orderDiv.offsetTop;
            orderDiv.style.cursor = 'grabbing';
            e.preventDefault();
        });

        document.addEventListener('mousemove', (e) => {
            if (isDragging) {
            const moveX = e.clientX - offsetX;
            const moveY = e.clientY - offsetY;

            if (!isMoved) {
                // Remove bottom/right only on first drag
                orderDiv.style.bottom = 'auto';
                orderDiv.style.right = 'auto';
                isMoved = true;
            }

            orderDiv.style.left = `${moveX}px`;
            orderDiv.style.top = `${moveY}px`;
            dragStarted = true;
            }
        });

        document.addEventListener('mouseup', () => {
            if (isDragging) {
            isDragging = false;
            orderDiv.style.cursor = 'grab';
            }
        });

        orderLink.addEventListener('click', (e) => {
            if (dragStarted) {
            e.preventDefault();
            }
        });
    </script>
    <script>
        document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', (event) => {
        event.preventDefault(); // Stops scroll

        const category = button.getAttribute('data-category');

        fetch(`load-menu.php?category=${category}`)
            .then(response => response.text())
            .then(data => {
            document.getElementById('menu-left').innerHTML = data;
            })
            .catch(error => {
            console.error('Error:', error);
            });
        });
        });
    </script>
    <script>
        setTimeout(() => {
            const msg = document.querySelector('p[style*="Session expirée"]');
            if (msg) msg.style.display = 'none';
        }, 5000);
    </script> 
    <script>
        //mta3 l truck
        const msg = document.getElementById('truckMsg');
        const truck = document.getElementById('R-order');

        let hideTimeout = null;

        function showMessage() {
            msg.style.opacity = 1;
            msg.style.transform = 'translateX(0)';

            // Clear any previous hide timeout
            clearTimeout(hideTimeout);

            // Only hide it if it's NOT hovered
            hideTimeout = setTimeout(() => {
            if (!msg.matches(':hover') && !truck.matches(':hover')) {
                msg.style.opacity = 0;
                msg.style.transform = 'translateX(10px)';
            }
            }, 3000);
        }

        // Auto show every 15 seconds
        setInterval(showMessage, 15000);

        // Optional: also show when user hovers
        truck.addEventListener('mouseenter', () => {
            showMessage(); // show immediately
            clearTimeout(hideTimeout); // don’t auto-hide while hovering
        });

        truck.addEventListener('mouseleave', () => {
            // Start hiding again 1s after leaving
            hideTimeout = setTimeout(() => {
            msg.style.opacity = 0;
            msg.style.transform = 'translateX(10px)';
            }, 1000);
        });
    </script>


</body>
</html>