<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Our Team</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .navbar {
            background: #0d6efd;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #0d6efd;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">HA Webers</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="portfolio.php">Portfolio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-lg-3" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">

        <div class="text-center mb-5">
            <h2 class="display-5">Meet Our Team</h2>
            <p class="text-muted">
                The experts behind the Student Attendance Management System
            </p>
        </div>

        <div class="row g-4">

            <?php

            $team = [

                [
                    'name' => 'Aadesh Jadhav',
                    'role' => 'Developer',
                    'img' => 'images/member1.jpeg',
                    'Contact No' => '8999904325',
                    'desc' => 'Oversees the entire development lifecycle.'
                ],

                [
                    'name' => 'Harshal Patil',
                    'role' => 'Lead Developer',
                    'img' => 'images/member3_new.jpeg',
                    'Contact No' => '9112843839',
                    'desc' => 'Responsible for the core PHP logic.'
                ],

                [
                    'name' => 'Rohan Shimpi',
                    'role' => 'Project Manager',
                    'img' => 'images/member2.jpeg',
                    'Contact No' => '9405377201',
                    'desc' => 'Designed the user interface.'
                ]

            ];

            foreach ($team as $member):
                ?>

                <div class="col-md-3">

                    <div class="card text-center p-4 h-100">

                        <img src="<?php echo $member['img']; ?>" class="profile-img mx-auto mb-3"
                            alt="<?php echo $member['name']; ?>">

                        <h5>
                            <?php echo $member['name']; ?>
                        </h5>

                        <p class="text-primary fw-bold">
                            <?php echo $member['role']; ?>
                        </p>

                        <p class="small text-muted">
                            <?php echo $member['desc']; ?>
                        </p>

                        <?php if (isset($member['Contact No'])): ?>
                            <p class="small text-primary fw-bold mt-2 mb-0">
                                📞 <?php echo $member['Contact No']; ?>
                            </p>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</body>

</html>
```