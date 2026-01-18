<?php
session_start();

/* Protect page: only logged-in users can access */
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixeo</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Local CSS & JS -->
    <link rel="stylesheet" href="./css/pixeo.css">
    <script src="./js/pixeo.js" defer></script>
</head>

<body>

    <h1 class="h1" style="text-align: center;">ᑭƖ᙭ƐO</h1>

    <nav>
        <ul>
            <li><a href="#about">🏠</a></li>
            <li><a href="#tech">👷</a></li>
            <li><a href="#login">☢️</a></li>
        </ul>
    </nav>

    <main>

        <!-- ABOUT -->
        <section id="about" style="color: blue;">
            <h2>Welcome</h2>
            <p class="hello">
                Welcome to ᑭƖ᙭ƐO, the social platform connecting the world with cutting-edge technological graphics
            </p>
        </section>

        <!-- TECHNOLOGY -->
        <section id="tech">
            <h2>Our Technology 🚉</h2>

            <div class="tech-container">
                <div class="tech-item">
                    <img src="./images/h.jpg" alt="AI">
                    <h3>Artificial Intelligence 📇</h3>
                </div>

                <div class="tech-item">
                    <img src="./images/g.jpg" alt="Blockchain">
                    <h3>Blockchain Technology 🔗</h3>
                </div>

                <div class="tech-item">
                    <img src="./images/i.jpg" alt="Cloud">
                    <h3>Cloud Computing 👨‍💻</h3>
                </div>

                <div class="tech-item">
                    <img src="./images/f.jpg" alt="Machine Learning">
                    <h3>Machine Learning 🏭</h3>
                </div>
            </div>
        </section>

        <!-- SERVICES -->
        <section id="services" class="services">
            <h2 class="section-title" style="color:red;">Our Services 🧑‍🔧</h2>

            <div class="services-container">
                <div class="service">
                    <i class="fas fa-rocket"></i>
                    <h3 style="color:red;">Rocket Design 🚀</h3>
                    <p>High-performance rocket engineering.</p>
                </div>

                <div class="service">
                    <i class="fas fa-drafting-compass"></i>
                    <h3 style="color:blue;">Aerodynamics 🚠</h3>
                    <p>Advanced aerodynamic testing.</p>
                </div>

                <div class="service">
                    <i class="fas fa-cogs"></i>
                    <h3 style="color:green;">Systems Engineering 🖥️</h3>
                    <p>Reliable aerospace systems.</p>
                </div>
            </div>
        </section>

        <!-- LOGIN INFO -->
        <section id="login">
            <h2 style="color: blue; font-family: Courier New;">You are logged in ✅</h2>
            <p>Welcome, <b><?php echo $_SESSION["user"]; ?></b></p>

            <a href="logout.php" style="
                display:inline-block;
                background-color:red;
                color:white;
                padding:10px 20px;
                border-radius:10px;
                text-decoration:none;
            ">
                Logout 🚪
            </a>
        </section>

        <!-- TEAM -->
        <section id="team">
            <h2 class="section-title">Meet Our Team 🧑‍🤝‍🧑</h2>

            <div class="team-container">
                <div class="team-member">
                    <img src="./images/b.jpg">
                    <h3>Dr. John Doe 🧑‍🚀</h3>
                    <p>Aerospace Engineer</p>
                </div>

                <div class="team-member">
                    <img src="./images/a.jpg">
                    <h3>Jane Smith 🧑‍🔧</h3>
                    <p>Flight Systems Expert</p>
                </div>

                <div class="team-member">
                    <img src="./images/k.jpg">
                    <h3>Emily Clarke 🧑‍🏭</h3>
                    <p>Spacecraft Designer</p>
                </div>
            </div>
        </section>

        <!-- CONTACT -->
        <section id="contact">
            <h2 class="section-title">Get in Touch 🖲️</h2>

            <form>
                <input type="text" placeholder="Your Name" required>
                <input type="email" placeholder="Your Email" required>
                <textarea placeholder="Message" required></textarea>
                <button type="submit">Send Message 📩</button>
            </form>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p style="color: blue;">&copy; 2025 Pixeo 📸 All rights reserved.</p>

        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#about"><i class="fas fa-home"></i></a>
        </div>
    </footer>

</body>
</html>