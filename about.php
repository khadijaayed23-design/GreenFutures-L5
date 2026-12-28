<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenFutures | Renewable Energy</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <header>
        <nav class="navbar">
            <div class="logo">Green<span>Futures</span></div>
            

            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Renewable Energy</a></li>
                <li><a href="get_involved.php">Get_Involved</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="index.phpcontact.php">Latest News</a></li>
                <li><a href="policy.php">Policy Advocacy</a></li>
                <li><a href="resources.php">Resources</a></li>
<?php if ($loggedIn): ?>

    <li>
        <a href="account.php">My Account</a>
    </li>

<?php else: ?>

    <li>
        <a href="login.html">Log In</a>
    </li>

<?php endif; ?>

                <!-- <li>
    <a href="account.php" class="account-icon" title="My Account">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="3.5"></circle>
            <path d="M4.8 20c.8-3.5 3.2-5.4 7.2-5.4s6.4 1.9 7.2 5.4"></path>
        </svg>
    </a>
</li> -->
            </ul>

            <div class="dropdown">
  <button class="dropbtn">Menu</button>
  <div class="dropdown-content">
                <a href="index.php">Home</a></li>
                <a href="about.php">About Renewable Energy</a>
                <a href="get_involved.php">Get_Involved</a>
                <a href="contact.php">Contact Us</a>
                <a href="news.php">Latest News</a>
                <a href="policy.php">Policy Advocacy</a>
                <a href="resources.php">Resources</a>
<?php if ($loggedIn): ?>

    <a href="account.php">My Account</a>

<?php else: ?>

    <a href="login.html">Log In</a>

<?php endif; ?>  </div>
</div>
<?php if (!$loggedIn): ?>

    <button class="join-btn" onclick="openJoinForm()">
        Join Us
    </button>

<?php endif; ?>

        </nav>
    </header>


    <!-- Introduction -->
    <section class="intro">

        <div class="section-title">
            <h2>Building a Sustainable Future</h2>
            <p>
                Renewable energy can help reduce pollution, protect natural
                resources and address the effects of climate change.
            </p>
        </div>

        <div class="intro-cards">

            <div class="info-card">
         <img src="solar.png" alt="" width="">

                <h3>Solar Power</h3>
                <p>
                   Solar panels capture sunlight and convert it into electricity, 
                   providing clean energy and reducing the need for fossil fuels.
                </p>
            </div>

            <div class="info-card">
                <img src="wind.jpg" alt="" width="">

                <h3>Wind Power</h3>
                <p>
                    Wind turbines use moving air to generate electricity, 
                    offering a clean alternative to traditional energy sources.
                </p>
            </div>

            <div class="info-card">
                     <img src="hydro.jpeg" alt="" width="">

                <h3>Hydroelectric Power</h3>
                <p>
                    Hydropower uses flowing water to turn turbines and generate electricity, 
                    helping reduce dependence on coal and oil.
                </p>
            </div>

        </div>

    </section>


    <!-- Footer -->
    <footer>

        <div class="footer-content">

            <div>
                <h3>GreenFutures</h3>
                <p>
                    Supporting renewable energy and a sustainable future.
                </p>
            </div>

            <div>
                <h3>Follow Us</h3>

                <div class="social-links">
                    <a href="#">Facebook</a>
                    <a href="#">Instagram</a>
                    <a href="#">X</a>
                </div>
            </div>

            <div>
                <h3>Legal</h3>
                <a href="#">Privacy Policy</a>
            </div>

        </div>

        <p class="copyright">
            &copy; 2026 GreenFutures. All rights reserved.
        </p>

    </footer>

    <script src="script.js"></script>

</body>
</html>
