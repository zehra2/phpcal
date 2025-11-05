<?php
$pageTitle = 'Home';
$metaDescription = 'America Calculator - Free online calculators for finance, construction, math, business, and more. 40+ calculators including GPA, matrix, loan, and fraction calculators.';
$metaKeywords = 'calculator, online calculator, simple calculator, scientific calculator, gpa calculator, loan calculator, matrix calculator';
$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'America Calculator',
    'url' => 'https://' . $_SERVER['HTTP_HOST'],
    'description' => 'Free online calculators for all your calculation needs',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => 'https://' . $_SERVER['HTTP_HOST'] . '/?s={search_term_string}',
        'query-input' => 'required name=search_term_string'
    ]
];
require_once 'includes/header.php';

$featuredCalculators = [
    ['id' => 'cumulative-gpa', 'name' => 'Cumulative GPA Calculator', 'icon' => '🎓'],
    ['id' => 'determinant', 'name' => 'Determinant Calculator', 'icon' => '🔢'],
    ['id' => 'inverse-matrix', 'name' => 'Inverse Matrix Calculator', 'icon' => '📐'],
    ['id' => 'land-loan', 'name' => 'Land Loan Calculator', 'icon' => '🏞️'],
    ['id' => 'mixed-fraction', 'name' => 'Mixed Fraction Calculator', 'icon' => '➗'],
    ['id' => 'partial-derivative', 'name' => 'Partial Derivative Calculator', 'icon' => '∂'],
    ['id' => 'concrete', 'name' => 'Concrete Calculator', 'icon' => '🏗️'],
    ['id' => 'freelance-rate', 'name' => 'Freelance Rate Calculator', 'icon' => '💼'],
];
?>

<div class="hero-calculator-wrapper">
    <div class="hero-section">
        <h1>Welcome to America Calculator</h1>
        <p>Your comprehensive collection of 40+ specialized calculators for all your needs</p>
    </div>

    <div class="simple-calculator">
        <h2>Simple Calculator</h2>
        <div class="calc-container">
            <input type="text" id="calcDisplay" class="calc-display" value="0" readonly>
            <div class="calc-buttons">
                <button onclick="clearDisplay()" class="btn-operator">C</button>
                <button onclick="deleteLast()" class="btn-operator">⌫</button>
                <button onclick="appendToDisplay('/')" class="btn-operator">÷</button>
                <button onclick="appendToDisplay('*')" class="btn-operator">×</button>
                
                <button onclick="appendToDisplay('7')" class="btn-number">7</button>
                <button onclick="appendToDisplay('8')" class="btn-number">8</button>
                <button onclick="appendToDisplay('9')" class="btn-number">9</button>
                <button onclick="appendToDisplay('-')" class="btn-operator">-</button>
                
                <button onclick="appendToDisplay('4')" class="btn-number">4</button>
                <button onclick="appendToDisplay('5')" class="btn-number">5</button>
                <button onclick="appendToDisplay('6')" class="btn-number">6</button>
                <button onclick="appendToDisplay('+')" class="btn-operator">+</button>
                
                <button onclick="appendToDisplay('1')" class="btn-number">1</button>
                <button onclick="appendToDisplay('2')" class="btn-number">2</button>
                <button onclick="appendToDisplay('3')" class="btn-number">3</button>
                <button onclick="calculate()" class="btn-equals" style="grid-row: span 2;">=</button>
                
                <button onclick="appendToDisplay('0')" class="btn-number" style="grid-column: span 2;">0</button>
                <button onclick="appendToDisplay('.')" class="btn-number">.</button>
            </div>
        </div>
    </div>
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
            ['name' => 'Financial', 'icon' => '💵', 'count' => 4],
            ['name' => 'Construction', 'icon' => '🔨', 'count' => 5],
            ['name' => 'Technology', 'icon' => '⚡', 'count' => 2],
            ['name' => 'Business', 'icon' => '📊', 'count' => 4],
            ['name' => 'Gaming', 'icon' => '🎮', 'count' => 3],
            ['name' => 'Academic', 'icon' => '🎓', 'count' => 1],
            ['name' => 'Math', 'icon' => '🔢', 'count' => 1],
            ['name' => 'Other', 'icon' => '🗺️', 'count' => 1],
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
