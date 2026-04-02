<?php


?>



<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" integrity="sha384-CfCrinSRH2IR6a4e6fy2q6ioOX7O6Mtm1L9vRvFZ1trBncWmMePhzvafv7oIcWiW" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
   <link rel="stylesheet" href="members.css">
   <link rel="stylesheet" href="style.css">
    <title>Members</title>
    <style>

.row {
  overflow: visible;
}


.table th {
  font-size: 12px;
  letter-spacing: 1px;
}

.card {
  border-radius: 12px;
}

.badge {
  font-size: 11px;
  padding: 6px 8px;
}


.icon-circle {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.notification-item {
  transition: all 0.3s ease;
  border-left: 4px solid transparent;
}

/* Hover effect */
.notification-item:hover {
  transform: scale(1.02);
  border-left: 4px solid #0d6efd;
  background-color: #f8f9fa;
}

.table {
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
}

.table thead {
  background-color: #0d6efd;
  color: white;
}

.table tbody tr {
  transition: 0.2s;
}

.table tbody tr:hover {
  background-color: #f1f5ff;
}

.action-btn {
  font-size: 12px;
  padding: 4px 8px;
}

.role-badge {
  font-size: 10px;
  padding: 5px 7px;
}
</style>

  </head>
  <body>
     <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <h5>Project Tracker</h5>
      </div>
      <nav class="nav flex-column">
        <a class="nav-link" href="index.html">
          <i class="bi bi-house-door"></i> Dashboard
        </a>
      
        <a class="nav-link" href="Members.html">
          <i class="bi bi-people"></i> Members
        </a>
        <a class="nav-link active" href="Projects.html">
          <i class="bi bi-folder"></i> Projects
        </a>
        <a class="nav-link" href="#">
          <i class="bi bi-bell"></i> Notifications
        </a>
        <a class="nav-link" href="#">
          <i class="bi bi-gear"></i> Settings
        </a>
        <hr class="my-3" style="border-color: #495057;">
        <a class="nav-link text-danger" href="#">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </nav>
    </div>

    <!--Navbar-->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search project, tasks, or members" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
      <button class="btn btn-outline-dark d-lg-none me-2" onclick="toggleSidebar()">
  <i class="bi bi-list"></i>
</button>
      <!-- <i class="bi bi-bell-fill"></i> -->
    </div>
  </div>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Team Members</h3>

  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMemberModal">
    <i class="bi bi-person-plus"></i> Add Member
  </button>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Member</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="memberForm">

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" id="memberName" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Task</label>
            <input type="text" class="form-control" id="memberTask" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            Add Member
          </button>

        </form>
      </div>

    </div>
  </div>
</div>
<table class="table table-hover shadow rounded" id="memberTable">

<thead class="table-primary">
<tr>
<th>SN</th>
<th>Name</th>
<th>Role</th>
<th>Task</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<tr>
<td>1</td>
<td>Anish</td>
<td><span class="badge bg-success role-badge">Leader</span></td>
<td>Webdesign</td>

<td>
<button class="btn btn-danger btn-sm" onclick="kickMember(this)">
<i class="bi bi-person-x"></i> Kick
</button>

<button class="btn btn-warning btn-sm" onclick="transferOwnership(this)">
<i class="bi bi-star"></i> Make Leader
</button>
</td>

</tr>

<tr>
<td>2</td>
<td>Anup</td>
<td><span class="badge bg-secondary role-badge">Member</span></td>
<td>Backend API</td>

<td>
<button class="btn btn-danger btn-sm" onclick="kickMember(this)">Kick</button>
<button class="btn btn-warning btn-sm" onclick="transferOwnership(this)">Make Leader</button>
</td>

</tr>

<tr>
<td>3</td>
<td>Nirmal</td>
<td><span class="badge bg-secondary role-badge">Member</span></td>
<td>Mobile App</td>

<td>
<button class="btn btn-danger btn-sm" onclick="kickMember(this)">Kick</button>
<button class="btn btn-warning btn-sm" onclick="transferOwnership(this)">Make Leader</button>
</td>

</tr>

<tr>
<td>4</td>
<td>Sujal</td>
<td><span class="badge bg-secondary role-badge">Member</span></td>
<td>Data Analysis</td>

<td>
<button class="btn btn-danger btn-sm" onclick="kickMember(this)">Kick</button>
<button class="btn btn-warning btn-sm" onclick="transferOwnership(this)">Make Leader</button>
</td>

</tr>

<tr>
<td>5</td>
<td>Sujan</td>
<td><span class="badge bg-secondary role-badge">Member</span></td>
<td>Design System Setup</td>

<td>
<button class="btn btn-danger btn-sm" onclick="kickMember(this)">Kick</button>
<button class="btn btn-warning btn-sm" onclick="transferOwnership(this)">Make Leader</button>
</td>

</tr>


</tbody>
</table>

</div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    -->
  
  <script>

// Add Member
document.getElementById("memberForm").addEventListener("submit", function(e) {
  e.preventDefault();

  let name = document.getElementById("memberName").value;
  let task = document.getElementById("memberTask").value;

  let table = document.querySelector("#memberTable tbody");
  let rowCount = table.rows.length + 1;

  let newRow = `
    <tr>
      <td>${rowCount}</td>
      <td>${name}</td>
      <td><span class="badge bg-secondary role-badge">Member</span></td>
      <td>${task}</td>
      <td>
        <button class="btn btn-danger btn-sm" onclick="kickMember(this)">Kick</button>
        <button class="btn btn-warning btn-sm" onclick="transferOwnership(this)">Make Leader</button>
      </td>
    </tr>
  `;

  table.innerHTML += newRow;

  // Reset form
  document.getElementById("memberForm").reset();

  // Close modal
  let modal = bootstrap.Modal.getInstance(document.getElementById('addMemberModal'));
  modal.hide();
});





// Remove member (table row)
function kickMember(btn) {

  if (confirm("Are you sure you want to remove this member?")) {
    let row = btn.closest("tr");
    row.remove();

    updateSerialNumbers();
  }

}


// Transfer ownership (table version)
function transferOwnership(btn) {

  let rows = document.querySelectorAll("#memberTable tbody tr");

  // Reset all to Member
  rows.forEach(function(row) {
    let badge = row.querySelector(".role-badge");
    badge.className = "badge bg-secondary role-badge";
    badge.innerText = "Member";
  });

  // Set selected row as Leader
  let row = btn.closest("tr");
  let badge = row.querySelector(".role-badge");

  badge.className = "badge bg-success role-badge";
  badge.innerText = "Leader";

  alert("Leadership transferred!");
}


// Auto update serial numbers after delete
function updateSerialNumbers() {
  let rows = document.querySelectorAll("#memberTable tbody tr");

  rows.forEach((row, index) => {
    row.cells[0].innerText = index + 1;
  });
}



function toggleSidebar() {
  document.querySelector(".sidebar").classList.toggle("active");
}


</script>

</body>
</html>

