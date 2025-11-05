<?php
$pageTitle = 'Asphalt Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = floatval($_POST['length'] ?? 0);
    $width = floatval($_POST['width'] ?? 0);
    $depth = floatval($_POST['depth'] ?? 0);
    
    if ($err = validate_positive_number($length, 'Length')) $errors[] = $err;
    if ($err = validate_positive_number($width, 'Width')) $errors[] = $err;
    if ($err = validate_positive_number($depth, 'Depth')) $errors[] = $err;
    
    if (empty($errors)) {
        $depth_feet = $depth / 12;
        $cubic_feet = $length * $width * $depth_feet;
        $cubic_yards = $cubic_feet / 27;
        
        $tons_needed = $cubic_yards * 2.025;
        $cost_estimate = $tons_needed * 100;
        
        $result = [
            'cubic_feet' => round($cubic_feet, 2),
            'cubic_yards' => round($cubic_yards, 2),
            'tons' => round($tons_needed, 2),
            'cost' => number_format($cost_estimate, 2)
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Asphalt Calculator</h1>
    <p class="description">Calculate the amount of asphalt needed for paving projects in tons and cubic yards.</p>
    
    <?php if (!empty($errors)): ?>
    <div class="result-section" style="border-left-color: #e74c3c; background: #fee;">
        <h2>Validation Errors</h2>
        <?php foreach ($errors as $error): ?>
            <div style="color: #e74c3c; margin-bottom: 10px;"><?php echo sanitize_output($error); ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="length">Length (feet):</label>
            <input type="number" step="any" id="length" name="length" required value="<?php echo sanitize_output($_POST['length'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="width">Width (feet):</label>
            <input type="number" step="any" id="width" name="width" required value="<?php echo sanitize_output($_POST['width'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="depth">Depth (inches):</label>
            <input type="number" step="any" id="depth" name="depth" required value="<?php echo sanitize_output($_POST['depth'] ?? ''); ?>">
            <small>Standard driveway depth is 2-3 inches</small>
        </div>
        
        <button type="submit" class="btn">Calculate Asphalt</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Asphalt Needed</h2>
        <div class="result-item">
            <strong>Volume (Cubic Feet):</strong> <?php echo $result['cubic_feet']; ?> ft³
        </div>
        <div class="result-item">
            <strong>Volume (Cubic Yards):</strong> <?php echo $result['cubic_yards']; ?> yd³
        </div>
        <div class="result-item">
            <strong>Asphalt Needed:</strong> <?php echo $result['tons']; ?> tons
        </div>
        <div class="result-item">
            <strong>Estimated Cost:</strong> $<?php echo $result['cost']; ?> (at $100/ton)
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
