<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">HA Webers</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="portfolio.php">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="btn btn-outline-light ms-lg-3" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold">Smart Attendance Management</h1>
            <p class="lead">Efficient, Transparent, and Digital tracking for modern institutions.</p>
        </div>
    </div>

    <style>
        .feature-card {
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 1rem;
        }
    </style>

    <div class="container my-5 py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Why Choose AMS Pro?</h2>
            <p class="text-muted">Experience the best features for attendance management.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=500&q=60"
                        class="card-img-top" alt="Reports" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4 text-center">
                        <h5 class="card-title text-primary fw-bold">Excel Reports</h5>
                        <p class="card-text text-muted">Generate detailed attendance reports and export them to Excel
                            with a single click.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=500&q=60"
                        class="card-img-top" alt="Tracking" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4 text-center">
                        <h5 class="card-title text-primary fw-bold">Real-time Tracking</h5>
                        <p class="card-text text-muted">Staff can mark attendance instantly, and students can monitor
                            their progress in real-time.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=500&q=60"
                        class="card-img-top" alt="Admin" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4 text-center">
                        <h5 class="card-title text-primary fw-bold">Admin Control</h5>
                        <p class="card-text text-muted">Complete control over user management, subject allocation, and
                            system settings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2026 Attendance Management System. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>