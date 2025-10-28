<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: acc/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management - Homepage</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #007bff, #6610f2);
      min-height: 100vh;
      margin: 0;
      color: #fff;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background: rgba(0, 0, 0, 0.4) !important;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 2rem;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .welcome-text h2 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
    }

    .welcome-text p {
      color: rgba(255, 255, 255, 0.85);
      font-size: 1.1rem;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
      padding: 2rem;
      margin-top: 2rem;
      max-width: 520px;
      width: 100%;
      transition: transform 0.3s ease;
    }

    .glass-card:hover {
      transform: scale(1.02);
    }

    .btn-modern {
      background: #fff;
      color: #007bff;
      font-weight: 600;
      border-radius: 12px;
      padding: 0.75rem 1.5rem;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
    }

    .btn-modern:hover {
      background: #6610f2;
      color: #fff;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      color: rgba(255, 255, 255, 0.75);
      font-size: 0.9rem;
      padding: 1rem;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fs-3" href="index.php">User Management</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-3">
          <li class="nav-item">
            <a class="nav-link text-light" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light" href="acc/logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main>
    <div class="welcome-text">
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>!</h2>
      <p>
        You are logged in as 
        <strong>
          <u><?php echo $_SESSION['user']['is_admin'] ? 'Administrator' : 'Regular User'; ?></u>
        </strong>.
      </p>
    </div>

    <div class="glass-card shadow">
      <h5 class="mb-3 fw-semibold">Want to check out all the users?</h5>
      <button id="viewUsersBtn" class="btn btn-modern">View All Users</button>
    </div>
  </main>

  <footer>
    &copy; <?php echo date("Y"); ?> User Management System — Built with ❤️ using PHP & Bootstrap
  </footer>

  <script>
    document.getElementById('viewUsersBtn').addEventListener('click', async () => {
      const isAdmin = <?php echo json_encode($_SESSION['user']['is_admin']); ?>;
      if (isAdmin) {
        await Swal.fire({
          icon: 'success',
          title: 'Access Granted',
          text: 'The system verified your admin access.',
          confirmButtonColor: '#3085d6'
        });
        window.location.href = 'all_user.php';
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Access Denied',
          text: 'You are not authorized to view all users.',
          confirmButtonColor: '#d33'
        });
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
