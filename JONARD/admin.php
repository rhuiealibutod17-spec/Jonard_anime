<?php
session_start();
require_once 'db_connect.php';

$add_success = $add_error = $edit_success = $edit_error = $delete_success = $delete_error = "";

// Handle add user submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_user'])) {
    $new_username = trim($_POST['new_username'] ?? "");
    $new_email = trim($_POST['new_email'] ?? "");
    $new_password = $_POST['new_password'] ?? "";
    if ($new_username && $new_email && $new_password) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$new_username, $new_email]);
        if ($stmt->fetch()) {
            $add_error = "Username or Email already exists.";
        } else {
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            if ($stmt->execute([$new_username, $new_email, $password_hash])) {
                $add_success = "User added successfully!";
            } else {
                $add_error = "Failed to add user. Please try again.";
            }
        }
    } else {
        $add_error = "Please fill out all fields.";
    }
}

// Handle edit user submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_user'])) {
    $edit_id = $_POST['edit_id'] ?? "";
    $edit_username = trim($_POST['edit_username'] ?? "");
    $edit_email = trim($_POST['edit_email'] ?? "");
    $edit_password = $_POST['edit_password'] ?? "";

    if ($edit_id && $edit_username && $edit_email) {
        // Check for duplicate (exclude self)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([$edit_username, $edit_email, $edit_id]);
        if ($stmt->fetch()) {
            $edit_error = "Username or Email already exists for another user.";
        } else {
            if ($edit_password) {
                $password_hash = password_hash($edit_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password_hash=? WHERE id=?");
                $result = $stmt->execute([$edit_username, $edit_email, $password_hash, $edit_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username=?, email=? WHERE id=?");
                $result = $stmt->execute([$edit_username, $edit_email, $edit_id]);
            }
            if ($result) {
                $edit_success = "User updated successfully!";
            } else {
                $edit_error = "Failed to update user.";
            }
        }
    } else {
        $edit_error = "Please fill out all fields.";
    }
}

// Handle delete user submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_user'])) {
    $delete_id = $_POST['delete_id'] ?? "";
    if ($delete_id) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        if ($stmt->execute([$delete_id])) {
            $delete_success = "User deleted successfully!";
        } else {
            $delete_error = "Failed to delete user.";
        }
    } else {
        $delete_error = "No user selected for deletion.";
    }
}

// Fetch users from the database
$stmt = $pdo->query("SELECT id, username, email, created_at FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Anime Universe</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-bg">
        <div class="admin-container">
            <header>
                <h1>🌌 Admin Dashboard</h1>
                <a href="admin_logout.php" class="logout-btn">Logout</a>
            </header>
            <section class="admin-welcome">
                <h2>Welcome, Admin!</h2>
                <p>Manage users, add new anime, and keep Anime Universe awesome.</p>
                <button class="add-btn" id="openModalBtn">+ Add New Anime/User</button>
                <?php foreach ([
                    'add_success' => $add_success,
                    'add_error' => $add_error,
                    'edit_success' => $edit_success,
                    'edit_error' => $edit_error,
                    'delete_success' => $delete_success,
                    'delete_error' => $delete_error
                ] as $msgType => $msgVal): ?>
                  <?php if ($msgVal): ?>
                    <div class="msg <?= strpos($msgType, 'error') !== false ? 'error' : 'success' ?>">
                      <?= htmlspecialchars($msgVal) ?>
                    </div>
                  <?php endif; ?>
                <?php endforeach; ?>
            </section>
            <section class="user-section">
                <h3>Users</h3>
                <div class="table-responsive">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr data-id="<?= htmlspecialchars($user['id']) ?>"
                                data-username="<?= htmlspecialchars($user['username']) ?>"
                                data-email="<?= htmlspecialchars($user['email']) ?>">
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars(date('Y-m-d', strtotime($user['created_at']))) ?></td>
                                <td>
                                 <div class="action-group">
                                       <button class="action-btn edit"
                                         onclick="openEditModal(this)">Edit</button>
                                       <button class="action-btn delete"
                                         onclick="openDeleteModal(this)">Delete</button>
                                 </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center;color:#ff80b5;">No users found.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Modal for Add New User -->
    <div id="addModal" class="modal-bg">
      <div class="modal-content">
        <button class="close-btn" id="closeModalBtn">&times;</button>
        <h2>Add New User</h2>
        <form method="post" class="add-user-form" autocomplete="off">
          <div class="modal-group">
            <input type="text" name="new_username" id="new_username" required />
            <label for="new_username">Username</label>
          </div>
          <div class="modal-group">
            <input type="email" name="new_email" id="new_email" required />
            <label for="new_email">Email</label>
          </div>
          <div class="modal-group">
            <input type="password" name="new_password" id="new_password" required />
            <label for="new_password">Password</label>
          </div>
          <button type="submit" name="add_user" class="modal-submit-btn">Add User</button>
        </form>
      </div>
    </div>

    <!-- Modal for Edit User -->
    <div id="editModal" class="modal-bg">
      <div class="modal-content">
        <button class="close-btn" id="closeEditModalBtn">&times;</button>
        <h2>Edit User</h2>
        <form method="post" class="add-user-form" autocomplete="off">
          <input type="hidden" name="edit_id" id="edit_id" />
          <div class="modal-group">
            <input type="text" name="edit_username" id="edit_username" required />
            <label for="edit_username">Username</label>
          </div>
          <div class="modal-group">
            <input type="email" name="edit_email" id="edit_email" required />
            <label for="edit_email">Email</label>
          </div>
          <div class="modal-group">
            <input type="password" name="edit_password" id="edit_password" />
            <label for="edit_password">New Password (leave blank to keep current)</label>
          </div>
          <button type="submit" name="edit_user" class="modal-submit-btn">Update User</button>
        </form>
      </div>
    </div>

    <!-- Modal for Delete User -->
    <div id="deleteModal" class="modal-bg">
      <div class="modal-content">
        <button class="close-btn" id="closeDeleteModalBtn">&times;</button>
        <h2>Delete User</h2>
        <form method="post" class="add-user-form" autocomplete="off">
          <input type="hidden" name="delete_id" id="delete_id" />
          <p style="color:#ff4861;padding:1rem 0 0.7rem 0;font-size:1.07rem;">
            Are you sure you want to delete <span id="deleteUserName"></span>?
          </p>
          <button type="submit" name="delete_user" class="modal-submit-btn danger">Delete</button>
        </form>
      </div>
    </div>

    <script>
      // Add Modal
      const openModalBtn = document.getElementById("openModalBtn");
      const closeModalBtn = document.getElementById("closeModalBtn");
      const addModal = document.getElementById("addModal");
      openModalBtn.onclick = () => { addModal.style.display = "flex"; };
      closeModalBtn.onclick = () => { addModal.style.display = "none"; };

      // Edit Modal
      function openEditModal(btn) {
        const tr = btn.closest("tr");
        document.getElementById("edit_id").value = tr.dataset.id;
        document.getElementById("edit_username").value = tr.dataset.username;
        document.getElementById("edit_email").value = tr.dataset.email;
        document.getElementById("edit_password").value = "";
        document.getElementById("editModal").style.display = "flex";
      }
      document.getElementById("closeEditModalBtn").onclick = () => {
        document.getElementById("editModal").style.display = "none";
      };

      // Delete Modal
      function openDeleteModal(btn) {
        const tr = btn.closest("tr");
        document.getElementById("delete_id").value = tr.dataset.id;
        document.getElementById("deleteUserName").textContent = tr.dataset.username;
        document.getElementById("deleteModal").style.display = "flex";
      }
      document.getElementById("closeDeleteModalBtn").onclick = () => {
        document.getElementById("deleteModal").style.display = "none";
      };

      // Close modals on background click
      window.onclick = event => {
        [addModal, editModal, deleteModal].forEach(modal => {
          if (event.target === modal) modal.style.display = "none";
        });
      };
    </script>
</body>
</html>