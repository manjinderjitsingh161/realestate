<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premier Real Estate</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0d6efd;
            --accent: #f8c146;
            --dark-bg: #111;
            --light-bg: #ffffff;
            --text-dark: #1a1a1a;
            --text-light: #eaeaea;
        }

        body {
            background: var(--light-bg);
            color: var(--text-dark);
            transition: .4s;
        }

        body.dark {
            background: var(--dark-bg);
            color: var(--text-light);
        }

        /* NAVBAR */
        .navbar {
            backdrop-filter: blur(10px);
        }

        .hero-section {
            position: relative;
            height: 90vh;
            overflow: hidden;
        }

        .hero-section video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            text-shadow: 0 0 12px black;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            text-align: center;
            color: var(--primary);
            font-weight: bold;
            margin-bottom: 20px;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: .3s;
            border: 2px solid transparent;
        }

        body.dark .service-card {
            background: #1f1f1f;
            color: white;
        }

        .service-card:hover {
            border-color: var(--primary);
            transform: translateY(-7px);
        }

        /* PROPERTY CARD */
        .property-card:hover {
            transform: translateY(-5px);
            transition: .3s;
        }

        /* COUNTERS */
        .counter {
            font-size: 3rem;
            font-weight: bold;
            color: var(--accent);
        }

        /* DARK MODE BUTTON */
        #themeToggle {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            border: none;
            font-size: 20px;
            box-shadow: 0 0 10px black;
            z-index: 999;
        }

        /* BACK TO TOP */
        #backTop {
            position: fixed;
            bottom: 25px;
            left: 25px;
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            z-index: 999;
        }

        /* Fade-in Animation */
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: .8s;
        }

        .fade-up.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-3">PremierEstate</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto fs-5">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#properties">Properties</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO VIDEO -->
    <header id="home" class="hero-section">
        <video autoplay muted loop>
            <source
                src="https://video-previews.elements.envatousercontent.com/h264-video-previews/e7f3c42e-6beb-45eb-a797-ae3770575b41/57450612.mp4">
        </video>

        <div class="hero-content">
            <h1 class="display-2 fw-bold">Find Your Perfect Home</h1>
            <p class="lead fs-3">Luxury • Comfort • Prime Locations</p>
            <a href="#properties" class="btn btn-warning btn-lg mt-3">Browse Properties</a>
        </div>
    </header>

    <!-- SERVICES -->
    <section id="services" class="container py-5 fade-up">
        <div class="section-title">Our Services</div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card shadow-sm">
                    <i class="bi bi-building fs-1 text-primary"></i>
                    <h3 class="mt-3">Property Buying</h3>
                    <p>Find your dream home with expert guidance and premium listings.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card shadow-sm">
                    <i class="bi bi-cash-stack fs-1 text-primary"></i>
                    <h3 class="mt-3">Property Selling</h3>
                    <p>Sell your property fast at the best market rates.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card shadow-sm">
                    <i class="bi bi-person-workspace fs-1 text-primary"></i>
                    <h3 class="mt-3">Management</h3>
                    <p>We take care of your rental management, paperwork, and tenants.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- COUNTERS -->
    <section class="container py-5 text-center fade-up">
        <div class="section-title">Our Achievements</div>

        <div class="row">
            <div class="col-md-4">
                <div class="counter" data-target="500">0</div>
                <p>Properties Sold</p>
            </div>

            <div class="col-md-4">
                <div class="counter" data-target="1200">0</div>
                <p>Happy Clients</p>
            </div>

            <div class="col-md-4">
                <div class="counter" data-target="15">0</div>
                <p>Years Experience</p>
            </div>
        </div>
    </section>

    <!-- PROPERTY FILTER -->
    <section id="properties" class="container py-5 fade-up">

        <div class="section-title">Featured Properties</div>

        <!-- Buttons -->
        <div class="text-center mb-4">
            <button class="btn btn-primary filter-btn" data-filter="all">All</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="villa">Villas</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="apartment">Apartments</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="office">Offices</button>
        </div>

        <!-- CARDS -->
        <div class="row g-4" id="propertyList">

            <div class="col-md-4 property-card apartment">
                <div class="card shadow-sm">
                   <img src="https://source.unsplash.com/random" alt="Test random" />


                    <div class="card-body">
                        <h4>Modern Apartment</h4>
                        <p>2 Bed • 1 Bath</p>
                        <p class="text-primary fw-bold">$320,000</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 property-card villa">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/600x400">
                    <div class="card-body">
                        <h4>Luxury Villa</h4>
                        <p>5 Bed • 4 Bath</p>
                        <p class="text-primary fw-bold">$1,250,000</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 property-card office">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/600x400">
                    <div class="card-body">
                        <h4>Corporate Office</h4>
                        <p>6000 sq.ft</p>
                        <p class="text-primary fw-bold">$860,000</p>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- ABOUT -->
    <section id="about" class="container py-5 fade-up">
        <div class="section-title">Who We Are</div>

        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="https://via.placeholder.com/600x400" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
                <h3 class="fw-bold">We build trust, not just deals.</h3>
                <p>
                    With over 15 years of real estate expertise, we provide premium property solutions
                    with transparency, commitment, and excellence.
                </p>
                <a href="#contact" class="btn btn-primary mt-3">Get in Touch</a>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="container py-5 fade-up">
        <div class="section-title">Contact Us</div>

        <div class="row g-4">
            <div class="col-md-6">
                <form action="contact_submit.php" method="POST" class="p-3 bg-secondary shadow">
                    <input type="text" name="full_name" class="form-control mb-3" placeholder="Full Name" required>

                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                    <textarea name="message" class="form-control mb-3" placeholder="Message"></textarea>

                    <button class="btn btn-dark text-light">Submit</button>
                </form>

            </div>

            <div class="col-md-6">
                <h4>Visit Us</h4>
                <p>123 Premier Street, Business City</p>
                <p><i class="bi bi-telephone"></i> +123 456 7890</p>
                <p><i class="bi bi-envelope"></i> info@premierestate.com</p>

                <iframe src="https://maps.google.com/maps?q=new%20york&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%"
                    height="250" class="rounded shadow"></iframe>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center py-3 bg-dark text-light mt-5">
        <p id="footerYear"></p>
    </footer>

    <!-- DARK MODE & JS -->
    <button id="themeToggle">🌙</button>
    <div id="backTop"><i class="bi bi-arrow-up"></i></div>

    <script>
        /* DARK MODE */
        const btn = document.getElementById("themeToggle");
        btn.onclick = () => {
            document.body.classList.toggle("dark");
            btn.textContent = document.body.classList.contains("dark") ? "☀️" : "🌙";
            localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
        };

        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark");
            btn.textContent = "☀️";
        }

        /* BACK TO TOP */
        const backTop = document.getElementById("backTop");
        window.onscroll = () => backTop.style.display = window.scrollY > 300 ? "flex" : "none";
        backTop.onclick = () => window.scrollTo({ top: 0, behavior: "smooth" });

        /* COUNTERS */
        const counters = document.querySelectorAll(".counter");
        counters.forEach(counter => {
            let update = () => {
                let target = +counter.getAttribute("data-target");
                let count = +counter.innerText;
                let increment = target / 60;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(update, 30);
                } else {
                    counter.innerText = target;
                }
            };
            update();
        });

        /* SCROLL ANIMATIONS */
        const faders = document.querySelectorAll(".fade-up");
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add("show");
            });
        }, { threshold: .3 });

        faders.forEach(sec => observer.observe(sec));

        /* PROPERTY FILTER */
        const filterBtns = document.querySelectorAll(".filter-btn");
        const cards = document.querySelectorAll(".property-card");

        filterBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                const filter = btn.getAttribute("data-filter");

                filterBtns.forEach(b => b.classList.remove("btn-primary"));
                btn.classList.add("btn-primary");

                cards.forEach(card => {
                    card.style.display = filter === "all" || card.classList.contains(filter) ? "block" : "none";
                });
            });
        });

        /* FOOTER YEAR */
        document.getElementById("footerYear").textContent =
            `© ${new Date().getFullYear()} PremierEstate — All Rights Reserved`;
    </script>

</body>

</html>