<?php include 'koneksi.php'; ?>

<?php
$user = mysqli_query($koneksi, "SELECT * FROM users LIMIT 1");
$dataUser = mysqli_fetch_assoc($user);

$skills = mysqli_query($koneksi, "SELECT * FROM skills");

$projects = mysqli_query($koneksi, "SELECT * FROM projects");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Paros</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<input type="checkbox" id="dark-toggle">
<label for="dark-toggle" class="toggle-btn">🌙</label>

<nav class="navbar navbar-expand-lg fixed-top navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold">Paros.dev</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero d-flex align-items-center text-center">
    <div class="container">
        <img src="asset/<?php echo $dataUser['foto']; ?>" class="profile-img mb-3">
        <h1 class="fw-bold gradient-text"><?php echo $dataUser['nama']; ?></h1>
        <h4 class="typing"><?php echo $dataUser['role']; ?></h4>
        <p><?php echo $dataUser['deskripsi']; ?></p>
        <a href="#projects" class="btn btn-light mt-3">View Project</a>
    </div>
</section>

<section id="about" class="py-5">
    <div class="container">
        <h2 class="text-center">About Me</h2>

        <div class="row mt-4">
            
           
            <div class="col-md-6 mb-3">
                <div class="card about-card p-4 h-100">
                    <p>
                        I am a student who focuses on modern web development and UI/UX design.
                    </p>

                    <h5>Experience</h5>
                    <ul>
                        <li>Website Company Profile</li>
                        <li>CRUD PHP System</li>
                        <li>Data Visualization</li>
                    </ul>
                </div>
            </div>

            
            <div class="col-md-6 mb-3">
                <div class="card about-card p-4 h-100">
                    <h5>Skills</h5>

                    <div class="mb-3">
                        <p>HTML</p>
                        <div class="progress">
                            <div class="progress-bar" style="width:90%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p>CSS</p>
                        <div class="progress">
                            <div class="progress-bar" style="width:85%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p>JavaScript</p>
                        <div class="progress">
                            <div class="progress-bar" style="width:75%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p>PHP</p>
                        <div class="progress">
                            <div class="progress-bar" style="width:80%"></div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<section id="projects" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center">Projects</h2>

        <div class="row mt-4 align-items-stretch">

            <?php while($row = mysqli_fetch_assoc($projects)) { ?>
            
            <div class="col-md-4 mb-4">
                <div class="card modern-card h-100">

                    <div class="img-wrapper">
                        <img src="asset/<?php echo $row['gambar']; ?>">
                    </div>

                    <div class="card-body">
                        <h5><?php echo $row['judul']; ?></h5>
                        <p class="desc"><?php echo $row['deskripsi']; ?></p>
                    </div>

                </div>
            </div>

            <?php } ?>

        </div>

    </div>
</section>

<section id="contact" class="py-5 text-center contact-hero">
    <div class="container">
        <h2>Contact Me</h2>
        <p>Email: <?php echo $dataUser['email']; ?></p>
        <a href="https://wa.me/<?php echo $dataUser['wa']; ?>" class="btn btn-success">WhatsApp</a>
    </div>
</section>

</body>
</html>