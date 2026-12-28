<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

if ($loggedIn) {

    $_SESSION['donation_token'] ??=
        bin2hex(random_bytes(32));

    $requestId = bin2hex(random_bytes(16));

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GreenFutures | Get Involved</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="get_involved.css">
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


    <!-- Hero Section -->
    <section class="involved-hero">

        <div class="hero-content">

            <span class="hero-label">BE PART OF THE CHANGE</span>

            <h1>Together, We Can Build a <span>Greener Future.</span></h1>

            <p>
                Real change starts with people like you. Support clean
                energy, volunteer in environmental initiatives and help
                create a sustainable future for the next generation.
            </p>

            <div class="hero-buttons">
                <a href="#donations" class="primary-btn">Make a Donation</a>
                <a href="#volunteer" class="secondary-btn">Become a Volunteer</a>
            </div>

        </div>

    </section>


    <!-- Ways to Get Involved -->
    <section class="ways-section">

        <div class="involved-heading">
            <span>MAKE AN IMPACT</span>
            <h2>There Are Many Ways to Get Involved</h2>

            <p>
                Every action matters. Choose how you would like to
                contribute to the renewable energy movement.
            </p>
        </div>

        <div class="ways-grid">

            <div class="way-card">
                <div class="way-icon">🌱</div>

                <h3>Support Green Projects</h3>

                <p>
                    Help fund initiatives that promote solar energy,
                    wind power and other sustainable energy solutions.
                </p>

                <a href="#donations">Support a Project →</a>
            </div>


            <div class="way-card">
                <div class="way-icon">🤝</div>

                <h3>Volunteer Your Time</h3>

                <p>
                    Participate in environmental campaigns, educational
                    events and community renewable energy projects.
                </p>

                <a href="#volunteer">Join Our Team →</a>
            </div>


            <div class="way-card">
                <div class="way-icon">📢</div>

                <h3>Spread the Message</h3>

                <p>
                    Raise awareness about clean energy and encourage
                    friends and communities to adopt sustainable habits.
                </p>

                <a href="resources.php">Explore Resources →</a>
            </div>

        </div>

    </section>


    <!-- Donation Section -->
    <section class="donation-section" id="donations">

        <div class="donation-content">

            <div class="donation-info">

                <span class="section-label">YOUR SUPPORT MATTERS</span>

                <h2>Invest in a Cleaner Tomorrow.</h2>

                <p>
                    Your contribution helps GreenFutures promote renewable
                    energy education, support community projects and
                    encourage the transition away from fossil fuels.
                </p>

                <ul>
                    <li>✓ Support renewable energy awareness</li>
                    <li>✓ Help organise community campaigns</li>
                    <li>✓ Promote sustainable energy education</li>
                    <li>✓ Encourage clean energy adoption</li>
                </ul>

            </div>


            <!-- <div class="donation-box">

                <h3>Make Your Contribution</h3>

                <p>Choose a donation amount to support our initiatives.</p>

                <form action="donate.php" method="POST">

                    <div class="amount-options">

                        <label>
                            <input type="radio" name="amount" value="100" required>
                            <span>100 EGP</span>
                        </label>

                        <label>
                            <input type="radio" name="amount" value="250">
                            <span>250 EGP</span>
                        </label>

                        <label>
                            <input type="radio" name="amount" value="500">
                            <span>500 EGP</span>
                        </label>

                        <label>
                            <input type="radio" name="amount" value="1000">
                            <span>1000 EGP</span>
                        </label>

                    </div>

                    <label for="custom-amount">Or enter another amount</label>

                    <input
                        type="number"
                        id="custom-amount"
                        name="custom_amount"
                        placeholder="Enter amount in EGP"
                        min="1"
                    >

                    <button type="submit" class="donate-btn">
                        Continue to Donate →
                    </button>

                    <small>Your support helps build a sustainable future.</small>

                </form>

            </div> -->


           <?php if ($loggedIn): ?>

    <form
        id="donationForm"
        action="donate.php"
        method="post"
        data-donation
    >

        <h2>Make a Donation</h2>

        <input
            type="hidden"
            name="donation_token"
            value="<?= $_SESSION['donation_token'] ?>"
        >

        <input
            type="hidden"
            name="request_id"
            value="<?= $requestId ?>"
        >

        <p>Choose your donation amount:</p>

        <div class="donation-options">

            <label>
                <input
                    type="radio"
                    name="donation_amount"
                    value="100"
                >
                100 EGP
            </label>

            <label>
                <input
                    type="radio"
                    name="donation_amount"
                    value="250"
                >
                250 EGP
            </label>

            <label>
                <input
                    type="radio"
                    name="donation_amount"
                    value="500"
                >
                500 EGP
            </label>

        </div>

        <label for="customAmount">
            Or enter a custom amount
        </label>

        <input
            type="number"
            id="customAmount"
            name="custom_amount"
            placeholder="Enter amount in EGP"
            min="1"
            max="99999999"
            step="1"
        >

        <button type="submit">
            Donate Now
        </button>

        <p
            id="donation-feedback"
            class="form-feedback"
            aria-live="polite"
        ></p>

        <small>
            This demonstration records sample donations
            without processing payments.
        </small>

    </form>

<?php else: ?>

    <p>Please log in to make a donation.</p>

    <a href="login.html" class="primary-btn">
        Log In
    </a>

<?php endif; ?>

        </div>

    </section>


    <!-- Volunteer Section -->
    <section class="volunteer-section" id="volunteer">

        <div class="volunteer-heading">

            <span class="section-label">JOIN OUR COMMUNITY</span>

            <h2>Become a GreenFutures Volunteer</h2>

            <p>
                We believe everyone can make a difference.
                Register below to become part of our community
                and participate in environmental initiatives.
            </p>

        </div>


        <div class="volunteer-container">

            <div class="volunteer-message">

                <h3>Be Part of Something Bigger.</h3>

                <p>
                    Join people who share your passion for protecting
                    the environment and promoting renewable energy.
                </p>

                <div class="volunteer-benefit">
                    <span>01</span>
                    <p>Participate in environmental campaigns.</p>
                </div>

                <div class="volunteer-benefit">
                    <span>02</span>
                    <p>Learn more about renewable energy solutions.</p>
                </div>

                <div class="volunteer-benefit">
                    <span>03</span>
                    <p>Make a positive difference in your community.</p>
                </div>

            </div>


            <div class="volunteer-form-box">

                <h3>Volunteer Sign-Up</h3>

                <p>Complete the form to express your interest.</p>

                <form action="volunteer.php" method="POST">

                    <label for="vol-name">Full Name</label>

                    <input
                        type="text"
                        id="vol-name"
                        name="full_name"
                        placeholder="Enter your full name"
                        required
                    >

                    <label for="vol-email">Email Address</label>

                    <input
                        type="email"
                        id="vol-email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                    <label for="vol-interest">Area of Interest</label>

                    <select id="vol-interest" name="interest" required>

                        <option value="">Select an activity</option>

                        <option value="Solar Energy">
                            Solar Energy Projects
                        </option>

                        <option value="Wind Energy">
                            Wind Energy Initiatives
                        </option>

                        <option value="Environmental Campaigns">
                            Environmental Campaigns
                        </option>

                        <option value="Community Events">
                            Community Events
                        </option>

                        <option value="Education">
                            Renewable Energy Education
                        </option>

                    </select>


                    <label for="vol-message">Why would you like to join us?</label>

                    <textarea
                        id="vol-message"
                        name="message"
                        placeholder="Tell us about your interest..."
                        rows="4"
                    ></textarea>


                    <button type="submit" class="volunteer-btn">
                        Submit Application →
                    </button>

                </form>

            </div>

        </div>

    </section>


    <!-- Final Call to Action -->
    <section class="final-cta">

        <h2>The Future Is Renewable. Be Part of It.</h2>

        <p>
            Every donation, every volunteer and every action
            brings us one step closer to a sustainable planet.
        </p>

        <a href="#donations" class="primary-btn">Take Action Today</a>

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
                <a href="legal.php#privacy">Privacy Policy</a>
            </div>

        </div>

        <p class="copyright">
            &copy; 2026 GreenFutures. All rights reserved.
        </p>

    </footer>


    <script src="script.js"></script>
    <script src="donation.js"></script>
</body>
</html>

