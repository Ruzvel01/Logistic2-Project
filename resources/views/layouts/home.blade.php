<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMARKET LOGISTIC 2</title>
     <link rel="icon" type="image/png" href="{{ asset('image/imarket1.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        :root {
            --custom-blue: #7494ec;
            --custom-blue-hover: #5a7bd6;
        }

        /* Slide Up Animation */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reveal {
            animation: slideUp 0.8s ease-out forwards;
        }

        /* Delay para sa bawat section para hindi sabay-sabay */
        .delay-1 { animation-delay: 0.2s; opacity: 0; }
        .delay-2 { animation-delay: 0.4s; opacity: 0; }
        .delay-3 { animation-delay: 0.6s; opacity: 0; }
        .delay-4 { animation-delay: 0.8s; opacity: 0; }
        .delay-5 { animation-delay: 1.0s; opacity: 0; }

        .bg-primary {
            background-color: var(--custom-blue) !important;
        }

        .btn-primary {
            background-color: var(--custom-blue);
            border-color: var(--custom-blue);
        }

        .btn-primary:hover {
            background-color: var(--custom-blue-hover) !important;
            border-color: var(--custom-blue-hover) !important;
        }

        .text-primary {
            color: var(--custom-blue) !important;
        }

        .bg-primary.bg-opacity-10 {
            background-color: rgba(116, 148, 236, 0.1) !important;
        }

        .navbar-dark .navbar-nav .nav-link.active {
            color: #ffffff;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-rocket-takeoff"></i> IMARKET LOGISTIC 2</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        Login
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        <!-- ADMIN LOGIN -->
        <li>
            <a class="dropdown-item" href="{{ route('login') }}">
                <i class="bi bi-person-badge me-2"></i> Admin / Employee
            </a>
        </li>

        <!-- DRIVER LOGIN -->
        <li>
          <a class="dropdown-item" href="http://127.0.0.1:8001/driver/login">
    <i class="bi bi-truck me-2"></i> Driver
</a>
        </li>
    </ul>
</li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="bg-light py-5 reveal delay-1">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4">Welcome to Our Amazing Platform</h1>
                    <p class="lead mb-4">Transform your ideas into reality with our innovative solutions.</p>
                   
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <div class="bg-primary bg-gradient rounded-3 p-5 text-white">
                        <i class="bi bi-graph-up-arrow display-1"></i>
                        <p class="mt-3 fs-5">Innovation Meets Excellence</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5 reveal delay-2">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Our Features</h2>
                <p class="lead text-muted">Discover what makes us different</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                                <i class="bi bi-lightning-charge-fill text-primary fs-1"></i>
                            </div>
                            <h5 class="card-title">Fast & Efficient</h5>
                            <p class="card-text">Lightning-fast performance for your business.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                                <i class="bi bi-shield-check text-success fs-1"></i>
                            </div>
                            <h5 class="card-title">Secure & Reliable</h5>
                            <p class="card-text">Bank-level security for your data.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                                <i class="bi bi-people-fill text-info fs-1"></i>
                            </div>
                            <h5 class="card-title">24/7 Support</h5>
                            <p class="card-text">Our team is always here to help.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-light reveal delay-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="bg-primary bg-gradient rounded-3 p-5 text-white text-center">
                        <i class="bi bi-award-fill display-1 mb-3"></i>
                        <h3>Award-Winning Service</h3>
                        <p>Trusted by over 10,000+ companies worldwide</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">About Us</h2>
                    <p class="lead mb-3">We are passionate about delivering excellence in everything we do.</p>
                    <p>With years of experience and a commitment to innovation, we've helped countless businesses achieve their goals. Our team of experts is dedicated to providing you with the best solutions tailored to your needs.</p>
                    <ul class="list-unstyled mt-4">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Industry-leading expertise</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Proven track record</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Customer-first approach</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

 <section id="contact" class="py-5 reveal delay-4">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Get In Touch</h2>
                <p class="lead text-muted">We'd love to hear from you</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" placeholder="Your name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="your.email@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" placeholder="Your message"></textarea>
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg">Send Message</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="bg-dark text-white py-4 reveal delay-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 IMARKET LOGISTIC 2. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>