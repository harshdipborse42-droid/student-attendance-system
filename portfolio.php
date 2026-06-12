<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - App Info</title>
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

    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="display-5 mb-4">About the Application</h2>
                <p class="lead">The Student Attendance Management System is a comprehensive solution for educational
                    institutions to digitize their attendance records.</p>
                <div class="mt-4">
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">1</div>
                        <div>
                            <h5>Admin Control</h5>
                            <p>Centralized management of users, subjects, and system security.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">2</div>
                        <div>
                            <h5>Staff Portal</h5>
                            <p>Intuitive interface for staff to mark attendance and manage their allocated subjects.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">3</div>
                        <div>
                            <h5>Student Dashboard</h5>
                            <p>Personalized progress tracking and attendance history for every student.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid rounded shadow" alt="App Info">
            </div>
        </div>
    </div>
</body>

</html>