<?php include 'admin_header.php'; ?>
<?php include 'config.php'; ?>

<section class="view" id="view-users" style="width: 80vw;margin-left: auto;">
  <!-- Stats Cards -->
  <div class="grid-3">
    <?php
    $totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
    $activeUsers = $conn->query("SELECT COUNT(*) as count FROM users WHERE id IN (SELECT DISTINCT user_id FROM orders)")->fetch_assoc()['count'];
    $newUsers = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetch_assoc()['count'];
    ?>
    <div class="card kpi">
      <div class="kpi-label">Total Users</div>
      <div class="kpi-value"><?php echo $totalUsers; ?></div>
      <div class="kpi-sub">👥 Registered accounts</div>
    </div>
    <div class="card kpi">
      <div class="kpi-label">Active Buyers</div>
      <div class="kpi-value"><?php echo $activeUsers; ?></div>
      <div class="kpi-sub">🛒 Made purchases</div>
    </div>
    <div class="card kpi">
      <div class="kpi-label">New Users (30d)</div>
      <div class="kpi-value"><?php echo $newUsers; ?></div>
      <div class="kpi-sub">📈 Recent signups</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header between">
      <h3 style="display: flex; align-items: center; gap: 10px;">
        <span style="font-size: 24px;">👤</span> User Manager
      </h3>
      <div class="row">
        <input id="userSearch" class="input" placeholder="🔍 Search users..." style="border-radius: 20px; padding: 8px 12px;"/>
        <button id="addUserBtn" class="btn btn-primary" style="border-radius: 20px; padding: 8px 16px; display: flex; align-items: center; gap: 8px;">
          <span>+</span> Add User
        </button>
      </div>
    </div>
    <div class="table-wrap">
      <table class="table" id="usersTable">
        <thead>
          <tr style="background: linear-gradient(90deg, var(--panel), var(--panel-2));">
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = "SELECT * FROM users ORDER BY id DESC";
          $result = $conn->query($query);
          if($result->num_rows > 0){
              while($row = $result->fetch_assoc()){
                  $roleBadge =  'warn';
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td style='font-weight: 500;'>{$row['name']}</td>
                          <td>{$row['email']}</td>
                          <td><span class='badge {$roleBadge}'>customer</span></td>
                          <td>" . date('M d, Y', strtotime($row['created_at'])) . "</td>
                          <td>
                            <button class='btn btn-sm btn-warning editBtn' data-id='{$row['id']}' style='border-radius: 6px; margin-right: 4px;'>✏️ Edit</button>
                            <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['id']}' style='border-radius: 6px;'>🗑️ Delete</button>
                          </td>
                        </tr>";
              }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Modal for Add/Edit -->
<div id="userModal" class="modal">
  <div class="modal-card" style="max-width: 500px;">
    <div class="modal-header">
      <h3 id="modalTitle" style="margin: 0; display: flex; align-items: center; gap: 10px;">
        <span style="font-size: 24px;">👤</span> Add User
      </h3>
      <span class="close" style="cursor: pointer; font-size: 24px; color: var(--muted);">&times;</span>
    </div>
    <form id="userForm" style="display: grid; gap: 16px;">
      <input type="hidden" name="id" id="id">

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Full Name</label>
        <input type="text" name="name" id="name" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
      </div>

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Email Address</label>
        <input type="email" name="email" id="email" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
      </div>

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Password</label>
        <input type="password" name="password" id="password" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
      </div>

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Role</label>
        <select name="role" id="role" style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px;">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('userModal').style.display='none';" style="padding: 10px 20px;">Cancel</button>
        <button type="submit" class="btn btn-primary" id="saveBtn" style="padding: 10px 20px; display: flex; align-items: center; gap: 8px;">
          <span>💾</span> Save User
        </button>
      </div>
    </form>
  </div>
</div>

<script src="assets/app.js"></script>
<script>
setActiveMenu('menu-users');

const modal = document.getElementById("userModal");
const addBtn = document.getElementById("addUserBtn");
const closeBtn = document.getElementsByClassName("close")[0];

addBtn.onclick = () => {
  document.getElementById('userForm').reset();
  document.getElementById('modalTitle').innerText = "Add User";
  modal.style.display = "block";
};

closeBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if(e.target == modal) modal.style.display = "none"; };

// Edit
document.querySelectorAll('.editBtn').forEach(btn=>{
  btn.addEventListener('click', function(){
    const id = this.dataset.id;
    fetch(`user_action.php?action=get&id=${id}`)
      .then(res => res.json())
      .then(data => {
        document.getElementById('id').value = data.id;
        document.getElementById('name').value = data.name;
        document.getElementById('email').value = data.email;
        document.getElementById('password').value = data.password;
        document.getElementById('modalTitle').innerText = "Edit User";
        modal.style.display = "block";
      });
  });
});

// Delete
document.querySelectorAll('.deleteBtn').forEach(btn=>{
  btn.addEventListener('click', function(){
    if(confirm("Are you sure to delete this user?")){
      const id = this.dataset.id;
      fetch(`user_action.php?action=delete&id=${id}`)
        .then(()=> location.reload());
    }
  });
});

// Form submit
document.getElementById('userForm').addEventListener('submit', function(e){
  e.preventDefault();
  const formData = new FormData(this);
  fetch('user_action.php', {method:'POST', body: formData})
    .then(()=> location.reload());
});

// Search
document.getElementById('userSearch').addEventListener('input', function(){
  const filter = this.value.toLowerCase();
  document.querySelectorAll('#usersTable tbody tr').forEach(row=>{
    row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
  });
});
</script>
