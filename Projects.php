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

/* Bell container (better navbar alignment) */
.notification-bell {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;

  width: 38px;
  height: 38px;

  border-radius: 50%;
  background-color: #f8f9fa;

  cursor: pointer;
  transition: all 0.25s ease;
}

/* Hover */
.notification-bell:hover {
  background-color: #e9f2ff;
  transform: scale(1.08);
}

/* Bell icon */
.notification-bell i {
  font-size: 17px;
  color: #495057;
}

/* Badge (fixed position) */
.notification-bell .badge {
  position: absolute;
  top: -2px;
  right: -2px;

  font-size: 9px;
  padding: 3px 5px;
  line-height: 1;
}

img.rounded-circle {
  object-fit: cover;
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

    <!-- Main Content -->
    <div class="main-content">
      <!-- Top Navbar -->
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
            <div class="d-flex align-items-center gap-3">
              <!-- 🔔 Notification -->
              <!-- <div class="notification-bell">
                <i class="bi bi-bell"></i>
                <span class="badge bg-danger rounded-pill">3</span>
              </div> -->
              <!-- 👤 Admin Profile -->
              <!-- <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                  <img src="https://i.pravatar.cc/40" class="rounded-circle" width="32" height="32">
                  <span class="fw-semibold">Admin</span>
                  <i class="bi bi-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="#">
                      <i class="bi bi-person"></i> Profile
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="#">
                      <i class="bi bi-gear"></i> Settings
                    </a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <a class="dropdown-item text-danger" href="#">
                      <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                  </li>
                </ul>
              </div> -->
            </div>
          </div>
        </div>
      </nav>

      <!-- Page Content -->
      <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2>Projects Overview</h2>
          <button class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Project
          </button>
        </div>

        <!-- Projects Grid -->
        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Web Development</h5>
                <p class="card-text">Building responsive web applications</p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge bg-success">Completed</span>
                  <small class="text-muted">5 members</small>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Mobile App</h5>
                <p class="card-text">Cross-platform mobile application</p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge bg-warning">Pending</span>
                  <small class="text-muted">3 members</small>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Data Analysis</h5>
                <p class="card-text">Business intelligence dashboard</p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge bg-secondary">Planning</span>
                  <small class="text-muted">2 members</small>
                </div>
              </div>
            </div>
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

