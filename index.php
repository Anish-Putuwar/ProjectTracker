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
   <link rel="stylesheet" href="style.css">
    <title>project tracker</title>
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
      <!-- <i class="bi bi-bell-fill"></i> -->
    </div>
  </div>
</nav>
 <h2 class="fw-semibold text-center mt-4">Dashboard Overview</h2>

<div class="container mt-4">
  <div class="row g-3">

   <div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Recent Projects</h5>

  <div class="d-flex gap-2">
    <button class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg"></i> Add Project
    </button>
    <a href="#" class="btn btn-light btn-sm">View All</a>
  </div>
</div>
<!-- 
    //Card 1
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card p-3 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-folder-fill fs-3 text-primary"></i>
          <div>
            <h5 class="mb-0">12</h5>
            <small>Active Projects</small>
          </div>
        </div>
      </div>
    </div>
  -->

    <!-- Card 2 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card p-3 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-list-task fs-3 text-danger"></i>
          <div>
            <h5 class="mb-0">34</h5>
            <small>Pending Tasks</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card p-3 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-people fs-3 text-success"></i>
          <div>
            <h5 class="mb-0">25</h5>
            <small>Team Members</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card p-3 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-clock-history fs-3 text-warning"></i>
          <div>
            <h5 class="mb-0">5</h5>
            <small>Deadlines</small>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>



<div class="container mt-5">
  <div class="row g-4">

    <!-- LEFT: Recent Projects -->
    <div class="col-lg-8">
      <div class="card p-4 shadow-sm">
        
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Recent Projects</h5>
          <a href="#" class="text-decoration-none">View All</a>
        </div>

        <div class="table-responsive">
          <table class="table align-middle">
            <thead class="text-muted">
              <tr>
                <th>PROJECT NAME</th>
                <th>LEADER ID</th>
                <th>INVITE CODE</th>
                <th>DEADLINE</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <span class="badge bg-primary me-2">&nbsp;</span>
                  UI Redesign
                </td>
                <td>USR-01</td>
                <td><span class="badge bg-light text-dark border">XY98Z</span></td>
                <td>2026-04-15</td>
              </tr>

              <tr>
                <td>
                  <span class="badge bg-danger me-2">&nbsp;</span>
                  Backend API
                </td>
                <td>USR-02</td>
                <td><span class="badge bg-light text-dark border">AP34K</span></td>
                <td>2026-05-10</td>
              </tr>

              <tr>
                <td>
                  <span class="badge bg-info me-2">&nbsp;</span>
                  Mobile App
                </td>
                <td>USR-03</td>
                <td><span class="badge bg-light text-dark border">MB77Q</span></td>
                <td>2026-06-20</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

    <!-- RIGHT: My Tasks -->
    <div class="col-lg-4">
      <div class="card p-4 shadow-sm">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">My Tasks</h5>
          <button class="btn btn-light btn-sm">
            <i class="bi bi-funnel"></i> Filter
          </button>
        </div>

        <!-- Task 1 -->
        <div class="p-3 mb-3 bg-light rounded">
          <div class="d-flex justify-content-between">
            <strong>Design System Setup</strong>
            <span class="badge bg-primary-subtle text-primary">IN PROGRESS</span>
          </div>
          <small class="text-muted d-block mt-1">
            Project: UI Redesign • Deadline: Tomorrow
          </small>
        </div>

        <!-- Task 2 -->
        <div class="p-3 mb-3 bg-light rounded">
          <div class="d-flex justify-content-between">
            <strong>Database Migration</strong>
            <span class="badge bg-warning-subtle text-warning">PENDING</span>
          </div>
          <small class="text-muted d-block mt-1">
            Project: Backend API • Deadline: 2026-04-05
          </small>
        </div>

        <!-- Task 3 -->
        <div class="p-3 bg-light rounded">
          <div class="d-flex justify-content-between">
            <strong>App Store Submission</strong>
            <span class="badge bg-secondary-subtle text-secondary">NOT STARTED</span>
          </div>
          <small class="text-muted d-block mt-1">
            Project: Mobile App • Deadline: 2026-06-25
          </small>
        </div>

      </div>
    </div>

  </div>
</div>


<div class="container mt-5">
  <div class="card p-4 shadow-sm">

    <h5 class="mb-4">Notifications</h5>

    <!-- Notification 1 -->
    <div class="d-flex align-items-center p-3 mb-3 bg-light rounded notification-item">
      <div class="icon-circle bg-primary text-white me-3">
        <i class="bi bi-calendar-plus"></i>
      </div>
      <div>
        <div><strong>Alice</strong> created a new project <strong>Alpha</strong></div>
        <small class="text-muted">10 mins ago</small>
      </div>
    </div>

    <!-- Notification 2 -->
    <div class="d-flex align-items-center p-3 mb-3 bg-light rounded notification-item">
      <div class="icon-circle bg-info text-white me-3">
        <i class="bi bi-person-plus"></i>
      </div>
      <div>
        <div>You were added to <strong>Backend API</strong> by USR-02</div>
        <small class="text-muted">2 hours ago</small>
      </div>
    </div>

    <!-- Notification 3 -->
    <div class="d-flex align-items-center p-3 bg-light rounded notification-item">
      <div class="icon-circle bg-warning text-white me-3">
        <i class="bi bi-exclamation-triangle"></i>
      </div>
      <div>
        <div>Task <strong>Design System Setup</strong> is approaching deadline</div>
        <small class="text-muted">1 day ago</small>
      </div>
    </div>

  </div>
</div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    -->
  </body>
</html>

