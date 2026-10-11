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
                <li><a href="involved.php">Get Involved</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="news.php">Latest News</a></li>
                <li><a href="policy.php">Policy Advocacy</a></li>
                <li><a href="resources.php">Resources</a></li>
            </ul>

            <button class="join-btn" onclick="openJoinForm()">Join Us</button>
        </nav>
    </header>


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
                <a href="about.html" class="primary-btn">Learn More</a>
                <button class="secondary-btn" onclick="openJoinForm()">
                    Join Us
                </button>
            </div>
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
                <h3>Clean Energy</h3>
                <p>
                    Renewable energy sources produce cleaner energy and can
                    reduce dependence on fossil fuels.
                </p>
            </div>

            <div class="info-card">
                <h3>Protect Our Planet</h3>
                <p>
                    Sustainable energy solutions can help reduce environmental
                    damage and support a healthier planet.
                </p>
            </div>

            <div class="info-card">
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
                <img src="images/solar.jpg" alt="Solar energy project">

                <div class="slide-text">
                    <h3>Solar Energy</h3>
                    <p>
                        Solar panels use sunlight to generate clean electricity.
                    </p>
                </div>
            </div>

            <div class="slide">
                <img src="images/wind.jpg" alt="Wind energy project">

                <div class="slide-text">
                    <h3>Wind Energy</h3>
                    <p>
                        Wind turbines convert wind into renewable electricity.
                    </p>
                </div>
            </div>

            <div class="slide">
                <img src="images/hydro.jpg" alt="Hydropower project">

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

            <form>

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
        

    </div>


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

    <script src="js/script.js"></script>

<?php
$a=15;
$b=30;
$total= $a+$b; 
Print "<h1>$total</h1>";
?>
<?php
$heading ="\"computer science\"";
echo $heading;
?>

<?php
echo "1" + "2";
?>

<?php

$foo =4;
// if(($foo > 0) && ($foo <=5)){echo "foo is grater than 0 and less than 5"}

if ($foo > 0){
    echo "foo is greater then zero";
}



?>


<?php

$count=0;  

while ($count<3)
{
Print  " hello PHP. ";
$count += 1 ;

}

?>

<?php
for ($i=1;   $i <=5; $i++ )
{

echo " Hello world ! <br />";

}

?>

<?php
// same code but diff languages 
for ($i=5;   $i >0; $i-- )

{
echo " Hello ! <br />";

}


?>

<?php
$khadija_array =array ("my first item","my second item", "my third item");
echo $khadija_array [2];

?>

<?php

$khadija_array =array (1,2,3,);
foreach ($khadija_array as $value){
    $value =$value *2;
    echo" $value <br/>";
}


?>


</body>
</html>
