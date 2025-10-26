<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'main')</title>
    <link rel="stylesheet" href="{{ asset('css/application.css') }}">
    <script src="https://kit.fontawesome.com/aa6d55bc68.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
</head>
<body>
    <header>
        <div class="logo-name">Nexus</div>
    </header>

    <div class="main">
        <div class="side-bar">
            <div class="sidebar-nav">
                <ul>
                    <li><a href="{{ route('dashboard.dashboard') }}"><i class="fa-solid fa-table-columns"></i> Dashboard</a></li>
                    <li><a href="{{ route('applications.index') }}"><i class="fa-solid fa-briefcase"></i> Applications</a></li>
                    <li><a href="#"><i class="fa-solid fa-calendar-days"></i> Interviews</a></li>
                    <li><a href="#"><i class="fa-solid fa-gear"></i> Settings</a></li>
                </ul>
            </div>
            <div class="sidebar-footer">
                <button class="logout">Logout</button>
            </div>
        </div>
        <div class="main-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>