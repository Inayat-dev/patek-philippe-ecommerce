<?php 
include 'admin_header.php'; 
include 'config.php'; // DB connection
?>

<section class="view" id="view-collection" style="width: 80vw; margin-left: auto;">
  <div class="card">
    <div class="card-header between">
      <h3>Collection</h3>
      <div class="row">
        <input id="collectionSearch" class="input" placeholder="Search collection..."/>
        <button id="addCollectionBtn" class="btn btn-primary">+ Add Item</button>
      </div>
    </div>
    <div class="table-wrap">
      <table class="table" id="collectionTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Image</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $query = "SELECT * FROM collecations ORDER BY C_id DESC";
            $result = $conn->query($query);
            if($result->num_rows > 0){
              while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['C_id']}</td>
                        <td>{$row['name']}</td>
                        <td><img src='{$row['image']}' width='50' height='50'></td>
                        <td>{$row['description']}</td>
                        <td>
                          <button class='btn btn-sm btn-warning editBtn' data-id='{$row['C_id']}'>Edit</button>
                          <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['C_id']}'>Delete</button>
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
<div id="collectionModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3 id="modalTitle">Add Collection</h3>
    <form id="collectionForm" enctype="multipart/form-data">
      <input type="hidden" name="C_id" id="C_id">
      <label>Name</label>
      <input type="text" name="name" id="name" required>
        <label>Image</label>
        <input type="file" name="image" id="image" accept="image/*" required>
        <input type="hidden" name="existing_image" id="existing_image">
      <label>Description</label>
      <textarea name="description" id="description" required></textarea>
      <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
    </form>
  </div>
</div>

<script src="assets/app.js"></script>
<script>
setActiveMenu('menu-collection');

// Modal logic
const modal = document.getElementById("collectionModal");
const addBtn = document.getElementById("addCollectionBtn");
const closeBtn = document.getElementsByClassName("close")[0];

addBtn.onclick = () => {
  document.getElementById('collectionForm').reset();
  document.getElementById('modalTitle').innerText = "Add Collection";
  modal.style.display = "block";
};

closeBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if(e.target == modal) modal.style.display = "none"; };

// Edit button click
document.querySelectorAll('.editBtn').forEach(btn=>{
  btn.addEventListener('click', function(){
    const id = this.dataset.id;
    fetch(`collection_action.php?action=get&id=${id}`)
      .then(res => res.json())
      .then(data => {
        document.getElementById('C_id').value = data.C_id;
        document.getElementById('name').value = data.name;
        document.getElementById('existing_image').value = data.image;
        document.getElementById('description').value = data.description;
        document.getElementById('modalTitle').innerText = "Edit Collection";
        modal.style.display = "block";
      });
  });
});

// Delete button click
document.querySelectorAll('.deleteBtn').forEach(btn=>{
  btn.addEventListener('click', function(){
    if(confirm("Are you sure to delete this collection?")){
      const id = this.dataset.id;
      fetch(`collection_action.php?action=delete&id=${id}`)
        .then(()=> location.reload());
    }
  });
});

// Form submit
document.getElementById('collectionForm').addEventListener('submit', function(e){
  e.preventDefault();
  const formData = new FormData(this);
  fetch('collection_action.php', {method:'POST', body: formData})
    .then(()=> location.reload());
});

// Search filter
document.getElementById('collectionSearch').addEventListener('input', function(){
  const filter = this.value.toLowerCase();
  document.querySelectorAll('#collectionTable tbody tr').forEach(row=>{
    row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
  });
});
</script>
