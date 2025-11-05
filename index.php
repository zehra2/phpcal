<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

$featuredCalculators = [
    ['id' => 'map', 'name' => 'Map Calculator', 'icon' => '🗺️'],
    ['id' => 'bottleneck', 'name' => 'Bottleneck Calculator', 'icon' => '💻'],
    ['id' => 'concrete', 'name' => 'Concrete Calculator', 'icon' => '🏗️'],
    ['id' => 'palworld-breeding', 'name' => 'Palworld Breeding', 'icon' => '🎮'],
    ['id' => 'cubic-yard', 'name' => 'Cubic Yard Calculator', 'icon' => '📐'],
    ['id' => 'board-foot', 'name' => 'Board Foot Calculator', 'icon' => '🪵'],
    ['id' => 'cd-interest', 'name' => 'CD Interest Calculator', 'icon' => '💰'],
    ['id' => 'rv-loan', 'name' => 'RV Loan Calculator', 'icon' => '🚐'],
    ['id' => 'stair', 'name' => 'Stair Calculator', 'icon' => '📏'],
    ['id' => 'freelance-rate', 'name' => 'Freelance Rate Calculator', 'icon' => '💼'],
];
?>

<div class="hero-section">
    <h1>Welcome to Calculator Portal</h1>
    <p>Your comprehensive collection of 40+ specialized calculators for all your needs</p>
</div>

<div class="featured-calculators">
    <h2>Featured Calculators</h2>
    <div class="calculator-grid">
        <?php foreach ($featuredCalculators as $calc): ?>
            <a href="/calculators/<?php echo $calc['id']; ?>.php" class="calculator-card">
                <div class="calculator-icon"><?php echo $calc['icon']; ?></div>
                <h3><?php echo $calc['name']; ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="categories-section">
    <h2>Calculator Categories</h2>
    <div class="categories-grid">
        <?php
        $categories = [
            ['name' => 'Financial', 'icon' => '💵', 'count' => 10],
            ['name' => 'Construction', 'icon' => '🔨', 'count' => 6],
            ['name' => 'Technology', 'icon' => '⚡', 'count' => 2],
            ['name' => 'Business', 'icon' => '📊', 'count' => 6],
            ['name' => 'Academic', 'icon' => '🎓', 'count' => 4],
            ['name' => 'Math', 'icon' => '🔢', 'count' => 7],
            ['name' => 'Gaming', 'icon' => '🎮', 'count' => 3],
            ['name' => 'Health', 'icon' => '⚕️', 'count' => 4],
        ];
        
        foreach ($categories as $cat):
        ?>
            <div class="category-card">
                <div class="category-icon"><?php echo $cat['icon']; ?></div>
                <h3><?php echo $cat['name']; ?></h3>
                <p><?php echo $cat['count']; ?> Calculators</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="all-calculators-section">
    <h2>All Calculators</h2>
    <div class="calculators-list">
        <?php
        $grouped = getCalculatorsByCategory();
        foreach ($grouped as $category => $calcs):
        ?>
            <div class="calculator-category">
                <h3><?php echo $category; ?></h3>
                <ul>
                    <?php foreach ($calcs as $calc): ?>
                        <li>
                            <a href="/calculators/<?php echo $calc['id']; ?>.php">
                                <?php echo $calc['name']; ?>
                                <span class="calc-desc"><?php echo $calc['description']; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
