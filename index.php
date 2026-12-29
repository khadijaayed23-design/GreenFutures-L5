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
 
<header class="main-header">

    <a href="index.php" class="logo">
        GreenFutures
    </a>

    <button class="menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Open navigation menu"
            aria-controls="mainNav"
            aria-expanded="false">
        ☰
    </button>



    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">
            <h1>Powering a <span>Greener Future</span></h1>

            <p>
                GreenFutures promotes renewable energy and encourages
                communities to take action towards a cleaner and more
                sustainable future.
            </p>

            <div class="hero-buttons">
                <a href="about.php" class="primary-btn">Learn More</a>
               <?php if (!$loggedIn): ?>

    <button class="secondary-btn" onclick="openJoinForm()">
        Join Us
    </button>

<?php else: ?>

    <a href="account.php" class="secondary-btn">
        View My Account
    </a>

<?php endif; ?>
            </div>
        </div>

        <div class="hero-img">
            <img src="image copy 2.png" alt="">
        </div>

    </section>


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
                <img src="image.png" alt="" width="">
                <h3>Clean Energy</h3>
                <p>
                    Renewable energy sources produce cleaner energy and can
                    reduce dependence on fossil fuels.
                </p>
            </div>

            <div class="info-card">
         <img src="image copy.png" alt="" width="">

                <h3>Protect Our Planet</h3>
                <p>
                    Sustainable energy solutions can help reduce environmental
                    damage and support a healthier planet.
                </p>
            </div>

            <div class="info-card">
               <img src="image copy 2.png" alt="" width="">

                <h3>Take Action</h3>
                <p>
                    Everyone can contribute to a greener future by learning
                    about renewable energy and supporting sustainable solutions.
                </p>
            </div>

        </div>

    </section>


    <!-- Renewable Energy Projects Carousel -->
    <section class="projects">

        <div class="section-title">
            <h2>Renewable Energy Projects</h2>
            <p>Explore examples of renewable energy projects around the world.</p>
        </div>

        <div class="carousel">

            <div class="slide active">
                <img src="image copy 3.png" alt="" width="">

                <div class="slide-text">
                    <h3>Solar Energy</h3>
                    <p>
                        Solar panels use sunlight to generate clean electricity.
                    </p>
                </div>
            </div>

            <div class="slide">
                <img src="image copy 4.png" alt="" width="">

                <div class="slide-text">
                    <h3>Wind Energy</h3>
                    <p>
                        Wind turbines convert wind into renewable electricity.
                    </p>
                </div>
            </div>

            <div class="slide">
                <img src="image copy 5.png" alt="" width="">

                <div class="slide-text">
                    <h3>Hydropower</h3>
                    <p>
                        Hydropower uses moving water to produce renewable energy.
                    </p>
                </div>
            </div>

            <button class="carousel-btn prev" onclick="changeSlide(-1)">
                &#10094;
            </button>

            <button class="carousel-btn next" onclick="changeSlide(1)">
                &#10095;
            </button>

        </div>

    </section>


    <!-- Join Us Pop-up -->
    <div id="joinModal" class="modal">

        <div class="modal-content">

            <button class="close-btn" onclick="closeJoinForm()">
                &times;
            </button>

            <h2>Join GreenFutures</h2>

            <p>Join our community and support a greener future.</p>

            <form action= "register.php" method="post">

                <label for="firstName">First Name</label>
                <input type="text" id="firstName" name="firstName" required>

                <label for="lastName">Last Name</label>
                <input type="text" id="lastName" name="lastName" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" class="submit-btn">
                    Join Us
                </button>

            </form>

        </div>

    </div>


    <!-- Cookie Notification -->
    <div id="cookieBox" class="cookie-box">

        <p>
            We use cookies to improve your experience on our website.
        </p>

        <button onclick="acceptCookies()">Accept</button>
        

 
<div id="cookieBox" class="cookie-box" role="dialog"
     aria-label="Cookie notification">

    <p>
        We use cookies and browser storage to support
        website functionality and remember your preferences.
    </p>

    <a href="legal.php#cookies">
        Read our Cookie Policy
    </a>

    <button type="button" id="acceptCookies">
        Accept
    </button>

</div>


    </div>
  
<section class="contact" id="contact">
  <h2>Contact Us</h2>
  <p>Have questions or suggestions? We'd love to hear from you!</p>

  <form method="post">

    <label for="contact-name">Name</label>
    <input
      type="text"
      id="contact-name"
      name="name"
      placeholder="Your Name"
      required
    >

    <label for="contact-email">Email</label>
    <input
      type="email"
      id="contact-email"
      name="email"
      placeholder="Your Email"
      required
    >

    <label for="contact-message">Message</label>
    <textarea
      id="contact-message"
      name="message"
      placeholder="Your Message"
      rows="5"
      required
    ></textarea>

    <button type="submit">Send Message</button>

  </form>
</section>

</section>

<section class="contact" id="contact">
<style>

    html {
  scroll-behavior: smooth;
}
.contact {
  background-color: #f0f7ff;
  padding: 40px;
  text-align: center;
  font-family: Arial, sans-serif;
}

.contact h2 {
  color: #164b78;
  font-size: 30px;
}

.contact p {
  color: #555;
}

.contact form {
  max-width: 450px;
  margin: auto;
}

.contact input,
.contact textarea {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #b5cde0;
  border-radius: 6px;
  box-sizing: border-box;
}

.contact button {
  background-color: #164b78;
  color: white;
  padding: 12px 25px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.contact button:hover {
  background-color: #267bb5;
}
</style>


<section class="latest-news" id="news">

    <h2>Latest News</h2>

    <p>
        Discover the latest GreenFutures projects and
        renewable energy updates.
    </p>

    <div class="news-container">

        <?php
        require_once __DIR__ . '/includes/news-data.php';

        displayNews(3);
        ?>

    </div>

    <a href="news.php" class="primary-btn">
        View All News
    </a>

</section>


    <div class="news-card">
      <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?w=600" alt="Solar panels">
      <h3>Solar Energy Growth</h3>
      <p>Solar energy continues to grow as more countries invest in clean and sustainable power.</p>
      <a href="https://www.iea.org/energy-system/renewables/solar-pv" target="_blank">Read More</a>
    </div>

    <div class="news-card">
      <img src="https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=600" alt="Wind turbines">
      <h3>Wind Energy Development</h3>
      <p>Wind power is becoming an important source of renewable electricity around the world.</p>
      <a href="https://www.iea.org/energy-system/renewables/wind" target="_blank">Read More</a>
    </div>

    <div class="news-card">
      <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600" alt="Green forest">
      <h3>Protecting Our Planet</h3>
      <p>Environmental protection and sustainable solutions help create a greener future.</p>
      <a href="https://www.unep.org/" target="_blank">Read More</a>
    </div>

  </div>
</section>

<style>
.latest-news {
  padding: 40px 20px;
  text-align: center;
  background: #f0f7ff;
  font-family: Arial, sans-serif;
}

.latest-news h2 {
  color: #164b78;
  font-size: 30px;
}

.latest-news > p {
  color: #555;
  margin-bottom: 30px;
}

.news-container {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 25px;
}

.news-card {
  background: white;
  width: 280px;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  text-align: left;
}

.news-card img {
  width: 100%;
  height: 170px;
  object-fit: cover;
}

.news-card h3 {
  color: #164b78;
  padding: 0 15px;
}

.news-card p {
  color: #555;
  padding: 0 15px;
  line-height: 1.5;
}

.news-card a {
  display: inline-block;
  margin: 10px 15px 20px;
  color: #267bb5;
  text-decoration: none;
  font-weight: bold;
}

.news-card a:hover {
  text-decoration: underline;
}
</style>

<div class="footer-column social-column">

    <h3>Follow GreenFutures</h3>

    <p>Follow environmental organisations and renewable energy updates.</p>

    <div class="social-links">

        <a href="https://www.instagram.com/unep/"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Visit United Nations Environment Programme on Instagram">
            Instagram - UNEP
        </a>

        <a href="https://www.facebook.com/UNEP/"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Visit UNEP on Facebook">
            Facebook - UNEP
        </a>

        <a href="https://x.com/UNEP"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Visit UNEP on X">
            X - UNEP
        </a>

        <a href="https://www.irena.org/"
           target="_blank"
           rel="noopener noreferrer">
            International Renewable Energy Agency
        </a>

    </div>

</div>



<section class="twitter-section" id="twitter-feed">

    <h2>Environmental Updates on X</h2>

    <p>
        Follow environmental news and renewable energy updates.
    </p>

    <div class="twitter-container">

        <a class="twitter-timeline"
           data-height="500"
           data-theme="light"
           href="https://twitter.com/UNEP">
            Posts by United Nations Environment Programme
        </a>

        <script async
            src="https://platform.twitter.com/widgets.js"
            charset="utf-8">
        </script>

    </div>

    <a class="twitter-profile-button"
       href="https://x.com/UNEP"
       target="_blank"
       rel="noopener noreferrer">
        View UNEP on X
    </a>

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
               
<div class="footer-column">
    <h3>Legal Information</h3>

    <a href="legal.php#privacy">Privacy Policy</a>

    <a href="legal.php#copyright">Copyright Policy</a>

    <a href="legal.php#cookies">Cookie Policy</a>
</div>

            </div>

        </div>

        <p class="copyright">
            &copy; 2026 GreenFutures. All rights reserved.
        </p>

    </footer>

    <script src="script.js"></script>

</body>
</html>

<div class="footer-column social-column">

    <h3>Follow GreenFutures</h3>

    <p>Follow environmental organisations and renewable energy updates.</p>

    <div class="social-links">

        <a href="https://www.instagram.com/unep/"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Visit United Nations Environment Programme on Instagram">
            Instagram - UNEP
        </a>

        <a href="https://www.facebook.com/UNEP/"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Visit UNEP on Facebook">
            Facebook - UNEP
        </a>

        <a href="https://x.com/UNEP"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Visit UNEP on X">
            X - UNEP
        </a>

        <a href="https://www.irena.org/"
           target="_blank"
           rel="noopener noreferrer">
            International Renewable Energy Agency
        </a>

    </div>

</div>
