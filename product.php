<?php
session_start();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="css/styles.css" rel="stylesheet" />
</head>

<body>
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNav1">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="#!"><img src="IMG/LOGO.png" width="200px" height="46" style="object-fit: cover;" alt=""></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/project/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" g href="/PROJECT/signin.php">Login</a>
                    </li>
                </ul>
                <?php
                if (isset($_SESSION['user_login'])) {
                    $user_id = $_SESSION['user_login'];
                    $stmt = $conn->query("SELECT * FROM users WHERE id = $user_id");
                    $stmt->execute();
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                ?>
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item text-white">User : <?php echo $row['firstname'] . ' ' . $row['lastname'] ?></li>
                    </ul>
                    <div class="vr m-3"></div>
                    <a href=" logout.php" class="btn btn-danger">Logout</a>
                <?php } ?>
            </div>
        </div>
    </nav>
    <!-- Header-->
    <header class="bg-dark py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bolder">Shop in style</h1>
                <p class="lead fw-normal text-white-50 mb-0">
                    With this shop hompeage
                </p>
            </div>
        </div>
    </header>
    <!-- Section-->
    <section class="py-5 bg-c1">
        <div class="container px-4 px-lg-5 mt-5">
            <?php if (isset($_SESSION['user_login'])) { ?>
                <a class="btn btn-dark mb-3" href="/project/new_post.php">Create post</a>
            <?php } ?>
            <div class="d-flex justify-content-center align-items-center flex-wrap gap-2">
                <?php if (isset($_SESSION['error'])) {   ?>
                    <div class="alert alert-danger" role="alert">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php } ?>
                <?php
                $stmt = $conn->query("SELECT * FROM post");
                $stmt->execute();
                $data = $stmt->fetchAll();
                foreach ($data as $row) {
                ?>
                    <div class="card col-lg-3 col-12 h-100 border border-5 rounded-3 overflow-hidden">
                        <!-- Product image-->
                        <img class="card-img-top" style="height: 150px;" src="IMG/<?php echo $row['image']; ?>" alt="..." />
                        <!-- Product details-->
                        <div class="card-body p-4">
                            <div class="text-center">
                                <!-- Product name-->
                                <h5 class="fw-bolder"><?php echo $row['name']; ?></h5>
                            </div>
                        </div>
                        <!-- Product actions-->
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <button type="button" class="btn btn-outline-dark mt-auto" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $row['id'] ?>">
                                    View options
                                </button>
                            </div>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel<?php echo $row['id'] ?>" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel<?php echo $row['id'] ?>"><?php echo $row['name']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img class='w-100 rounded' src='IMG/<?php echo $row['image'] ?>' alt=''>
                                        <p>Contact : <?php echo $row['contact'] ?></p>
                                        <p>Detail : <?php echo $row['detail'] ?></p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <!-- Footer-->
    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">
                Copyright &copy; Your Website 2022
            </p>
        </div>
    </footer>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>

</html>