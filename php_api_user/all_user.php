<?php
session_start();
if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .card h2 {
            font-weight: 700;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        thead {
            background: #212529;
            color: white;
        }
        tbody tr:hover {
            background-color: rgba(0,0,0,0.05);
            transition: 0.2s;
        }
        .btn-primary, .btn-success {
            border-radius: 10px;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-primary:hover, .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        #search {
            border-radius: 10px;
            border: 1px solid #ced4da;
            padding: 0.6rem 1rem;
        }
        .modal-content {
            border-radius: 15px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand fw-bold fs-3" href="index.php">User Management</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-3">
                <li class="nav-item">
                    <a class="nav-link text-light" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="acc/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5">👥 Manage All Users</h2>
            <p class="text-secondary">View, search, and add users to your system.</p>
        </div>

        <div class="card shadow-lg p-4 mx-auto" style="max-width: 1100px;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                <button class="btn btn-success px-4 py-2" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus"></i> Add User
                </button>
                <input id="search" class="form-control w-100 w-md-50" placeholder="🔍 Search users...">
            </div>

            <div class="table-responsive">
                <table class="table align-middle text-center shadow-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Is Admin</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody id="userTable"></tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold">Add New User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="addUserForm">
                        <input type="hidden" name="action" value="register">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Username</label>
                                <input class="form-control" name="username" placeholder="e.g. jdoe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">First Name</label>
                                <input class="form-control" name="firstname" placeholder="e.g. John" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Last Name</label>
                                <input class="form-control" name="lastname" placeholder="e.g. Doe" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm" required>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_admin" id="modalAdminCheck">
                                <label class="form-check-label fw-semibold" for="modalAdminCheck">
                                    Register as Admin
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success" id="saveUserBtn">Save User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            loadUsers();
            document.getElementById('search').addEventListener('input', filterUsers);
            document.getElementById('saveUserBtn').addEventListener('click', addUser);
        });

        async function loadUsers() {
            const formData = new FormData();
            formData.append('action', 'get_users');
            const response = await fetch('api/api.php', { method: 'POST', body: formData });
            const data = await response.json();

            if (data.status === 'success') {
                const tbody = document.getElementById('userTable');
                tbody.innerHTML = data.data.map(user => `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.username}</td>
                        <td>${user.firstname}</td>
                        <td>${user.lastname}</td>
                        <td>
                            <span class="badge ${user.is_admin ? 'bg-success' : 'bg-secondary'}">
                                ${user.is_admin ? 'Admin' : 'User'}
                            </span>
                        </td>
                        <td>${user.date_added}</td>
                    </tr>
                `).join('');
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        }

        function filterUsers(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('#userTable tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        }

        async function addUser() {
            const form = document.getElementById('addUserForm');
            const formData = new FormData(form);
            const response = await fetch('api/api.php', { method: 'POST', body: formData });
            const data = await response.json();

            if (data.status === 'success') {
                await Swal.fire({
                    icon: 'success',
                    title: 'User Added Successfully!',
                    confirmButtonColor: '#198754'
                });
                form.reset();
                loadUsers();
                bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonColor: '#d33'
                });
            }
        }
    </script>
</body>
</html>
