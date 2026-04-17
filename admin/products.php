<?php include 'admin_header.php'; ?>
<?php include 'config.php'; ?>

<section class="view" id="view-products" style="width: 80vw;margin-left: auto;">
  <!-- Stats Cards -->
  <div class="grid-3">
    <?php
    $totalProducts = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
    $lowStock = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 10")->fetch_assoc()['count'];
    $totalValue = $conn->query("SELECT SUM(price * stock) as value FROM products")->fetch_assoc()['value'];
    ?>
    <div class="card kpi">
      <div class="kpi-label">Total Products</div>
      <div class="kpi-value"><?php echo $totalProducts; ?></div>
      <div class="kpi-sub">🕰️ Active watches</div>
    </div>
    <div class="card kpi">
      <div class="kpi-label">Low Stock Items</div>
      <div class="kpi-value"><?php echo $lowStock; ?></div>
      <div class="kpi-sub">⚠️ Need restocking</div>
    </div>
    <div class="card kpi">
      <div class="kpi-label">Total Inventory Value</div>
      <div class="kpi-value">$<?php echo number_format($totalValue, 0); ?></div>
      <div class="kpi-sub">💰 Current worth</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header between">
      <h3 style="display: flex; align-items: center; gap: 10px;">
        <span style="font-size: 24px;">🕰️</span> Product Manager
      </h3>
      <div class="row">
        <input id="productSearch" class="input" placeholder="🔍 Search products..." style="border-radius: 20px; padding: 8px 12px;"/>
        <button id="addProductBtn" class="btn btn-primary" style="border-radius: 20px; padding: 8px 16px; display: flex; align-items: center; gap: 8px;">
          <span>+</span> Add Product
        </button>
      </div>
    </div>
    <div class="table-wrap">
      <table class="table" id="productsTable">
        <thead>
          <tr style="background: linear-gradient(90deg, var(--panel), var(--panel-2));">
            <th>ID</th>
            <th>Name</th>
            <th>Collection</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = "SELECT p.*, c.name AS collection_name 
                    FROM products p 
                    JOIN collecations c ON p.C_id = c.C_id
                    ORDER BY P_id DESC";
          $result = $conn->query($query);
          if($result->num_rows > 0){
              while($row = $result->fetch_assoc()){
                  $stockBadge = $row['stock'] < 10 ? 'danger' : ($row['stock'] < 50 ? 'warn' : 'success');
                  echo "<tr>
                          <td>{$row['P_id']}</td>
                          <td style='font-weight: 500;'>{$row['name']}</td>
                          <td>{$row['collection_name']}</td>
                          <td style='color: var(--primary); font-weight: 600;'>\${$row['price']}</td>
                          <td><span class='badge {$stockBadge}'>{$row['stock']}</span></td>
                          <td>
                            <button class='btn btn-sm btn-warning editBtn' data-id='{$row['P_id']}' style='border-radius: 6px; margin-right: 4px;'>✏️ Edit</button>
                            <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['P_id']}' style='border-radius: 6px;'>🗑️ Delete</button>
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
<div id="productModal" class="modal">
  <div class="modal-card" style="max-width: 600px;">
    <div class="modal-header">
      <h3 id="modalTitle" style="margin: 0; display: flex; align-items: center; gap: 10px;">
        <span style="font-size: 24px;">🕰️</span> Add Product
      </h3>
      <span class="close" style="cursor: pointer; font-size: 24px; color: var(--muted);">&times;</span>
    </div>
    <form id="productForm" enctype="multipart/form-data" style="display: grid; gap: 16px;">
      <input type="hidden" name="P_id" id="P_id">

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Product Name</label>
        <input type="text" name="name" id="name" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
      </div>

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Collection</label>
        <select name="C_id" id="C_id" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
          <option value="">Select Collection</option>
          <?php
          $collections = $conn->query("SELECT * FROM collecations");
          while($col = $collections->fetch_assoc()){
              echo "<option value='{$col['C_id']}'>{$col['name']}</option>";
          }
          ?>
        </select>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div style="display: grid; gap: 8px;">
          <label style="font-weight: 500; color: var(--text);">Price ($)</label>
          <input type="number" step="0.01" name="price" id="price" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
        </div>
        <div style="display: grid; gap: 8px;">
          <label style="font-weight: 500; color: var(--text);">Stock Quantity</label>
          <input type="number" name="stock" id="stock" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
        </div>
      </div>

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Product Image</label>
        <input type="file" name="image" id="image" accept="image/*" required style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text);">
        <input type="hidden" name="existing_image" id="existing_image">
      </div>

      <div style="display: grid; gap: 8px;">
        <label style="font-weight: 500; color: var(--text);">Description</label>
        <textarea name="description" id="description" rows="4" style="padding: 12px; border-radius: 8px; border: 1px solid #2a2f45; background: #10131b; color: var(--text); resize: vertical;"></textarea>
      </div>

      <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px;">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('productModal').style.display='none';" style="padding: 10px 20px;">Cancel</button>
        <button type="submit" class="btn btn-primary" id="saveBtn" style="padding: 10px 20px; display: flex; align-items: center; gap: 8px;">
          <span>💾</span> Save Product
        </button>
      </div>
    </form>
  </div>
</div>

<script src="assets/app.js"></script>
<script>
setActiveMenu('menu-products');

const modal = document.getElementById("productModal");
const addBtn = document.getElementById("addProductBtn");
const closeBtn = document.getElementsByClassName("close")[0];

addBtn.onclick = () => {
  document.getElementById('productForm').reset();
  document.getElementById('modalTitle').innerText = "Add Product";
  modal.style.display = "block";
};

closeBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if(e.target == modal) modal.style.display = "none"; };

// Edit
document.querySelectorAll('.editBtn').forEach(btn=>{
  btn.addEventListener('click', function(){
    const id = this.dataset.id;
    fetch(`product_action.php?action=get&id=${id}`)
      .then(res => res.json())
      .then(data => {
        document.getElementById('P_id').value = data.P_id;
        document.getElementById('name').value = data.name;
        document.getElementById('C_id').value = data.C_id;
        document.getElementById('price').value = data.price;
        document.getElementById('stock').value = data.stock;
        document.getElementById('description').value = data.description;
        document.getElementById('existing_image').value = data.image;
        document.getElementById('modalTitle').innerText = "Edit Product";
        modal.style.display = "block";
      });
  });
});

// Delete
document.querySelectorAll('.deleteBtn').forEach(btn=>{
  btn.addEventListener('click', function(){
    if(confirm("Are you sure to delete this product?")){
      const id = this.dataset.id;
      fetch(`product_action.php?action=delete&id=${id}`)
        .then(()=> location.reload());
    }
  });
});

// Form submit
document.getElementById('productForm').addEventListener('submit', function(e){
  e.preventDefault();
  const formData = new FormData(this);
  fetch('product_action.php', {method:'POST', body: formData})
    .then(()=> location.reload());
});

// Search
document.getElementById('productSearch').addEventListener('input', function(){
  const filter = this.value.toLowerCase();
  document.querySelectorAll('#productsTable tbody tr').forEach(row=>{
    row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
  });
});
</script>
