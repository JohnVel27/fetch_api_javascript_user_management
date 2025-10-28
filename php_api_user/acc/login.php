<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      padding: 2rem;
      width: 100%;
      max-width: 420px;
      color: #fff;
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-card h3 {
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-align: center;
      letter-spacing: 0.5px;
    }

    label {
      font-weight: 500;
    }

    .form-control {
      border: none;
      border-radius: 12px;
      padding: 0.75rem;
    }

    .form-control:focus {
      box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25);
    }

    .btn-login {
      border-radius: 12px;
      padding: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: #fff;
      color: #007bff;
      transform: scale(1.02);
    }

    .register-text {
      margin-top: 1rem;
      text-align: center;
    }

    .register-text a {
      color: #ffe082;
      text-decoration: none;
      font-weight: 500;
    }

    .register-text a:hover {
      text-decoration: underline;
    }

    .navbar {
      position: absolute;
      top: 0;
      width: 100%;
      background: transparent;
      color: white;
      padding: 1rem;
      text-align: center;
      font-weight: 600;
      font-size: 1.5rem;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body>
  <nav class="navbar">
    User Management
  </nav>

  <main>
    <div class="login-card">
      <h3>User Login</h3>

      <form id="loginForm">
        <input type="hidden" name="action" value="login">

        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input class="form-control" name="username" placeholder="xXJohnVelXx" required />
        </div>

        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input class="form-control" type="password" name="password" placeholder="Enter password" required />
        </div>

        <button class="btn btn-light w-100 btn-login">Login</button>
      </form>

      <div class="register-text">
        <small>Don’t have an account yet? <a href="register.php">Register here</a></small>
      </div>
    </div>
  </main>

  <script>
    const loginForm = document.getElementById('loginForm');

    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      await loginUser();
    });

    async function loginUser() {
      const formData = new FormData(loginForm);
      const response = await fetch('../api/api.php', {
        method: 'POST',
        body: formData
      });
      const result = await response.json();

      if (result.status === 'success') {
        await Swal.fire({
          icon: 'success',
          title: 'Login Successful',
          text: result.message,
          confirmButtonColor: '#3085d6'
        });
        location.href = '../index.php';
      } else {
        Swal.fire('Error', result.message, 'error');
      }
    }
  </script>
</body>
</html>
