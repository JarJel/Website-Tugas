<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3 sticky-top" style="width: 250px; height: 100vh;">
    <h4 class="text-center fw-bold mt-2">ADMIN</h4>
    <hr class="text-secondary">

    <ul class="nav nav-pills flex-column">
        <li class="nav-item mb-1">
            <a href="/dosen" 
               class="nav-link text-white {{ Request::is('dosen*') ? 'active bg-primary shadow' : '' }}">
               <i class="bi bi-person-badge me-2"></i> Dosen
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="/mata-kuliah" 
               class="nav-link text-white {{ Request::is('mata-kuliah*') ? 'active bg-primary shadow' : '' }}">
               <i class="bi bi-book me-2"></i> Mata Kuliah
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="/tugas" 
               class="nav-link text-white {{ Request::is('tugas*') ? 'active bg-primary shadow' : '' }}">
               <i class="bi bi-list-check me-2"></i> Tugas
            </a>
        </li>
    </ul>
</div>

    <!-- Content -->
    <div class="p-4 w-100">
        @yield('content')
    </div>

</div>

</body>
</html>