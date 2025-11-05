<?php
require_once __DIR__ . '/calculators_data.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Calculator Portal</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="/index.php">
                        <h1>Calculator Portal</h1>
                    </a>
                </div>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search calculators..." autocomplete="off">
                    <div id="searchResults" class="search-results"></div>
                </div>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="/index.php" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">Home</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Financial</a>
                    <ul class="dropdown-menu">
                        <li><a href="/calculators/cd-interest.php">CD Interest</a></li>
                        <li><a href="/calculators/rv-loan.php">RV Loan</a></li>
                        <li><a href="/calculators/land-loan.php">Land Loan</a></li>
                        <li><a href="/calculators/sba-loan.php">SBA Loan</a></li>
                        <li><a href="/calculators/markup.php">Markup</a></li>
                        <li><a href="/calculators/cap-rate.php">Cap Rate</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Construction</a>
                    <ul class="dropdown-menu">
                        <li><a href="/calculators/concrete.php">Concrete</a></li>
                        <li><a href="/calculators/cubic-yard.php">Cubic Yard</a></li>
                        <li><a href="/calculators/board-foot.php">Board Foot</a></li>
                        <li><a href="/calculators/stair.php">Stair</a></li>
                        <li><a href="/calculators/asphalt.php">Asphalt</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Technology</a>
                    <ul class="dropdown-menu">
                        <li><a href="/calculators/bottleneck.php">Bottleneck</a></li>
                        <li><a href="/calculators/voltage-drop.php">Voltage Drop</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Business</a>
                    <ul class="dropdown-menu">
                        <li><a href="/calculators/freelance-rate.php">Freelance Rate</a></li>
                        <li><a href="/calculators/overtime.php">Overtime</a></li>
                        <li><a href="/calculators/ohio-paycheck.php">Ohio Paycheck</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">More</a>
                    <ul class="dropdown-menu">
                        <li><a href="/calculators/palworld-breeding.php">Gaming</a></li>
                        <li><a href="/calculators/cumulative-gpa.php">Academic</a></li>
                        <li><a href="/calculators/determinant.php">Math</a></li>
                        <li><a href="/calculators/ffmi.php">Health</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
