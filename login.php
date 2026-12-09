<?php
include "connection.php";

if (isset($_SESSION['user'])) {
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
</head>

<body class="bg-primary-subtle">
    <div class="container mt-5 pt 5">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-5 m-auto">
                <div class="card border-0 shadow rounded-5">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle h1 display-4"></i>
                            <p>My Daily Journal</p>
                            <hr />
                        </div>
                        <form action="" method="post" id="loginForm">
                            <input
                                type="text"
                                id="user"
                                name="user"
                                class="form-control my-4 py-2 rounded-4"
                                placeholder="Username" />

                            <input
                                type="text"
                                id="pass"
                                name="pass"
                                class="form-control my-4 py-2 rounded-4"
                                placeholder="Password" />

                            <div class="text-center my-3 d-grid">
                                <button class="btn btn-danger rounded-4">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script>
        document.getElementById("loginForm").addEventListener("submit", function(event) {
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();

            // Cek username kosong
            if (user === "") {
                alert("Username tidak boleh kosong!");
                event.preventDefault(); // stop submit (stop kirim data dari form ke server)
                return;
            }

            // Cek password kosong
            if (pass === "") {
                alert("Password tidak boleh kosong!");
                event.preventDefault(); // stop submit (stop kirim data dari form ke server)
                return;
            }

            // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
        });
    </script>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $user = $_POST['user'] ?? "";
        $pass = $_POST['pass'] ?? "";

        if ($user === "" || $pass === "") {
            header("Location: login.php?error=empty");
            exit;
        }

        $stmt = $connection->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $user, $pass);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();
        $connection->close();

        if (!empty($row)) {
            $_SESSION['user'] = $row['username'];
            header("Location: admin.php");
            exit;
        }

        header("Location: login.php?error=1");
        exit;
    }
    ?>
</body>

</html>