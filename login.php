<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-lg p-4 rounded-3">
        <h3 class="text-center mb-4">Login</h3>

        <form action="" method="POST">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" name="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="mt-3">
          <?php
          if (isset($_POST['submit'])) {
              $username = $_POST['username'];
              $password = $_POST['password'];

              // ✅ Correct port handling: 1998 is passed as 5th argument
              $con = mysqli_connect("localhost", "root", "", "student", 1998);

              if (!$con) {
                  echo "<div class='alert alert-danger mt-3'>Database connection failed!</div>";
                  exit();
              }

              $sql = "SELECT * FROM school WHERE username='$username' AND password='$password'";
              $result = mysqli_query($con, $sql);
              $resultcheck = mysqli_num_rows($result);

              if ($resultcheck > 0) {
                  echo "<div class='alert alert-success mt-3'>Welcome, <b>$username</b>! Login Successful.</div>";
              } else {
                  echo "<div class='alert alert-danger mt-3'>Invalid username or password.</div>";
              }
          }
          ?>
        </div>

      </div>
    </div>
  </div>
</div>

</body>
</html>
