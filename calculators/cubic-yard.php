<?php
$pageTitle = 'Cubic Yard Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = floatval($_POST['length']);
    $width = floatval($_POST['width']);
    $depth = floatval($_POST['depth']);
    $shape = $_POST['shape'];
    
    if ($shape === 'rectangular') {
        $cubic_feet = $length * $width * $depth;
    } else {
        $radius = $length / 2;
        $cubic_feet = 3.14159 * $radius * $radius * $depth;
    }
    
    $cubic_yards = $cubic_feet / 27;
    $cubic_meters = $cubic_yards * 0.764555;
    
    $result = [
        'cubic_feet' => round($cubic_feet, 2),
        'cubic_yards' => round($cubic_yards, 2),
        'cubic_meters' => round($cubic_meters, 2),
        'shape' => $shape
    ];
}
?>

<div class="calculator-page">
    <h1>Cubic Yard Calculator</h1>
    <p class="description">Convert area measurements to cubic yards for material ordering and landscaping projects.</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="shape">Shape:</label>
            <select id="shape" name="shape" required>
                <option value="rectangular" <?php echo ($_POST['shape'] ?? '') === 'rectangular' ? 'selected' : ''; ?>>Rectangular</option>
                <option value="circular" <?php echo ($_POST['shape'] ?? '') === 'circular' ? 'selected' : ''; ?>>Circular</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="length">Length/Diameter (feet):</label>
            <input type="number" step="any" id="length" name="length" required value="<?php echo sanitize_output($_POST['length'] ?? ''); ?>">
            <small>For circular, enter diameter</small>
        </div>
        
        <div class="form-group" id="widthGroup">
            <label for="width">Width (feet):</label>
            <input type="number" step="any" id="width" name="width" value="<?php echo sanitize_output($_POST['width'] ?? ''); ?>">
            <small>Only for rectangular shape</small>
        </div>
        
        <div class="form-group">
            <label for="depth">Depth/Height (feet):</label>
            <input type="number" step="any" id="depth" name="depth" required value="<?php echo sanitize_output($_POST['depth'] ?? ''); ?>">
        </div>
        
        <button type="submit" class="btn">Calculate Volume</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Volume Results (<?php echo ucfirst($result['shape']); ?> Shape)</h2>
        <div class="result-item">
            <strong>Cubic Feet:</strong> <?php echo $result['cubic_feet']; ?> ft³
        </div>
        <div class="result-item">
            <strong>Cubic Yards:</strong> <?php echo $result['cubic_yards']; ?> yd³
        </div>
        <div class="result-item">
            <strong>Cubic Meters:</strong> <?php echo $result['cubic_meters']; ?> m³
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
