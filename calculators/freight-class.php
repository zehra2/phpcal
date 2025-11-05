<?php
$pageTitle = 'Freight Class Calculator';
$metaDescription = 'Calculate freight shipping class based on density for LTL shipments. Free freight class calculator for shipping.';
$metaKeywords = 'freight class calculator, shipping calculator, ltl freight, freight density';
$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'Freight Class Calculator',
    'description' => 'Determine freight shipping class',
    'applicationCategory' => 'BusinessApplication'
];
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weight = floatval($_POST['weight']);
    $length = floatval($_POST['length']);
    $width = floatval($_POST['width']);
    $height = floatval($_POST['height']);
    
    $volume_cubic_feet = ($length * $width * $height) / 1728;
    $density = $weight / $volume_cubic_feet;
    
    if ($density < 1) {
        $class = 500;
    } elseif ($density < 2) {
        $class = 400;
    } elseif ($density < 4) {
        $class = 300;
    } elseif ($density < 6) {
        $class = 250;
    } elseif ($density < 8) {
        $class = 175;
    } elseif ($density < 10) {
        $class = 125;
    } elseif ($density < 12) {
        $class = 100;
    } elseif ($density < 15) {
        $class = 92.5;
    } elseif ($density < 22.5) {
        $class = 85;
    } elseif ($density < 30) {
        $class = 70;
    } else {
        $class = 50;
    }
    
    $result = [
        'freight_class' => $class,
        'density' => round($density, 2),
        'volume' => round($volume_cubic_feet, 2)
    ];
}
?>

<div class="calculator-page">
    <h1>Freight Class Calculator</h1>
    <p class="description">Calculate NMFC freight class based on shipment density.</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="weight">Weight (lbs):</label>
            <input type="number" step="any" id="weight" name="weight" required value="<?php echo sanitize_output($_POST['weight'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="length">Length (inches):</label>
            <input type="number" step="any" id="length" name="length" required value="<?php echo sanitize_output($_POST['length'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="width">Width (inches):</label>
            <input type="number" step="any" id="width" name="width" required value="<?php echo sanitize_output($_POST['width'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="height">Height (inches):</label>
            <input type="number" step="any" id="height" name="height" required value="<?php echo sanitize_output($_POST['height'] ?? ''); ?>">
        </div>
        
        <button type="submit" class="btn">Calculate Freight Class</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Freight Class Results</h2>
        <div class="result-item highlight">
            <strong>Freight Class:</strong> <?php echo $result['freight_class']; ?>
        </div>
        <div class="result-item">
            <strong>Density:</strong> <?php echo $result['density']; ?> lbs/cu ft
        </div>
        <div class="result-item">
            <strong>Volume:</strong> <?php echo $result['volume']; ?> cu ft
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
