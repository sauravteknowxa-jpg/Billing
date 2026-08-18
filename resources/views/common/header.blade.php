<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS (ONLY ONCE) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>




<!-- ================= HEADER ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-warning px-4">

    <a class="navbar-brand fw-bold text-dark" href="#">
        Billing Software
    </a>

    <div class="ms-auto dropdown">
        <a href="#"
           class="text-dark dropdown-toggle text-decoration-none fw-semibold"
           data-bs-toggle="dropdown"
           role="button">

            <i class="bi bi-person-circle"></i>
            {{ Auth::user()->name ?? 'User' }}
        </a>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="{{ route('profile') }}">
                    <i class="bi bi-person"></i> Profile
                </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-right"></i> 
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
