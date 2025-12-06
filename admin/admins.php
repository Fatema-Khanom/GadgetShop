<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';
requireSuper(); // Only super admin can manage admin users

$success = '';
$error = '';

// Handle delete
if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  if($id != $_SESSION['admin_id']){
    $conn->query("DELETE FROM admin_users WHERE id=$id");
    $success = 'Admin user deleted successfully!';
  } else {
    $error = "You cannot delete your own account!";
  }
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $username = trim($_POST['username']);
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $role = $_POST['role'];
  $password = $_POST['password'];
  
  if(isset($_POST['id']) && $_POST['id']){
    // Update
    $id = intval($_POST['id']);
    if($password){
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("UPDATE admin_users SET username=?, name=?, email=?, role=?, password=? WHERE id=?");
      $stmt->bind_param('sssssi', $username, $name, $email, $role, $hashed, $id);
    } else {
      $stmt = $conn->prepare("UPDATE admin_users SET username=?, name=?, email=?, role=? WHERE id=?");
      $stmt->bind_param('ssssi', $username, $name, $email, $role, $id);
    }
    
    if($stmt->execute()){
      $success = 'Admin user updated successfully!';
    } else {
      $error = 'Failed to update admin user';
    }
  } else {
    // Insert
    if($password){
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO admin_users (username, name, email, role, password) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param('sssss', $username, $name, $email, $role, $hashed);
      if($stmt->execute()){
        $success = 'Admin user added successfully!';
      } else {
        $error = 'Failed to add admin user. Username or email may already exist.';
      }
    } else {
      $error = 'Password is required for new admin users';
    }
  }
}

// Get edit data
$edit_admin = null;
if(isset($_GET['edit'])){
  $id = intval($_GET['edit']);
  $res = $conn->query("SELECT * FROM admin_users WHERE id=$id");
  $edit_admin = $res->fetch_assoc();
}

$pageTitle = 'Manage Admin Users - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-user-shield me-2"></i>Manage Admin Users</h4>
      <small class="text-muted">Add and manage administrator accounts</small>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <div class="dropdown">
        <div class="admin-navbar-profile" data-mdb-toggle="dropdown" aria-expanded="false">
          <div class="admin-avatar-sm">
            <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
          </div>
          <div class="admin-info">
            <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>
            <small><?php echo ucfirst($_SESSION['admin_role']); ?></small>
          </div>
          <i class="fas fa-chevron-down"></i>
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="/gadgetshop/admin/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="/gadgetshop/admin/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </div>

  <?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?><button type="button" class="btn-close" data-mdb-dismiss="alert"></button></div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?><button type="button" class="btn-close" data-mdb-dismiss="alert"></button></div><?php endif; ?>

  <div class="row g-3">
    <!-- Add/Edit Form -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-danger text-white">
          <h5 class="mb-0"><i class="fas fa-<?php echo $edit_admin ? 'edit' : 'user-plus'; ?> me-2"></i><?php echo $edit_admin ? 'Edit Admin User' : 'Add New Admin'; ?></h5>
        </div>
        <div class="card-body">
          <form method="post">
            <?php if($edit_admin): ?>
              <input type="hidden" name="id" value="<?php echo $edit_admin['id']; ?>">
            <?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label">Username *</label>
              <input type="text" name="username" class="form-control" value="<?php echo $edit_admin ? htmlspecialchars($edit_admin['username']) : ''; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" value="<?php echo $edit_admin ? htmlspecialchars($edit_admin['name']) : ''; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email *</label>
              <input type="email" name="email" class="form-control" value="<?php echo $edit_admin ? htmlspecialchars($edit_admin['email']) : ''; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Role *</label>
              <select name="role" class="form-select" required>
                <option value="superadmin" <?php echo ($edit_admin && $edit_admin['role']=='superadmin') ? 'selected' : ''; ?>>Super Admin</option>
                <option value="editor" <?php echo ($edit_admin && $edit_admin['role']=='editor') ? 'selected' : ''; ?>>Editor</option>
              </select>
              <small class="text-muted">Super Admin has full access. Editor can manage products & orders.</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Password <?php echo $edit_admin ? '(leave blank to keep current)' : '*'; ?></label>
              <input type="password" name="password" class="form-control" <?php echo !$edit_admin ? 'required' : ''; ?>>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-danger">
                <i class="fas fa-save me-1"></i><?php echo $edit_admin ? 'Update Admin' : 'Add Admin'; ?>
              </button>
              <?php if($edit_admin): ?>
                <a href="admins.php" class="btn btn-outline-secondary">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Admin Users List -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
          <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Admin Users</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Username</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $res = $conn->query("SELECT * FROM admin_users ORDER BY id ASC");
                if($res->num_rows > 0):
                  while($admin = $res->fetch_assoc()):
                ?>
                <tr>
                  <td><strong>#<?php echo $admin['id']; ?></strong></td>
                  <td>
                    <strong><?php echo htmlspecialchars($admin['username']); ?></strong>
                    <?php if($admin['id'] == $_SESSION['admin_id']): ?>
                      <span class="badge bg-info badge-sm ms-1">You</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars($admin['name']); ?></td>
                  <td><?php echo htmlspecialchars($admin['email']); ?></td>
                  <td>
                    <?php if($admin['role'] == 'superadmin'): ?>
                      <span class="badge bg-danger">Super Admin</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">Editor</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="admins.php?edit=<?php echo $admin['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <?php if($admin['id'] != $_SESSION['admin_id']): ?>
                      <a href="admins.php?delete=<?php echo $admin['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this admin user?')" title="Delete">
                        <i class="fas fa-trash"></i>
                      </a>
                    <?php else: ?>
                      <button class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete yourself">
                        <i class="fas fa-ban"></i>
                      </button>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php 
                  endwhile;
                else:
                ?>
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">
                    <i class="fas fa-user-shield fa-2x mb-2 d-block"></i>
                    No admin users found
                  </td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
