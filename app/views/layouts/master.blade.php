<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory System</title>
    <link rel="stylesheet" href="assets/style.css?v={{ time() }}">

</head>

<body>
    <header class="main-header">
        <div class="header-container">
            <a href="index.php?page=index" class="logo">
                Inventory<span class="logo-accent">System</span>
            </a>
            
            <nav class="nav-menu">
                <a href="index.php?page=index" class="nav-link {{ ($_GET['page'] ?? 'index') == 'index' ? 'active' : '' }}">Home</a>
                
                @if(isset($_SESSION['user_id']))
                    <div class="user-menu">
                        <span class="welcome-text">Hi, {{ $_SESSION['username'] }}</span>
                        <a href="index.php?page=logout" class="nav-link btn-logout">Logout</a>
                    </div>
                @else
                    <div class="auth-links">
                        <a href="index.php?page=login" class="nav-link {{ ($_GET['page'] ?? '') == 'login' ? 'active' : '' }}">Login</a>
                        <a href="index.php?page=register" class="nav-link btn-register">Register</a>
                    </div>
                @endif
            </nav>
        </div>
    </header>

    @yield('content')
    <script src="assets/js/script.js"></script>
</body>
</html>


