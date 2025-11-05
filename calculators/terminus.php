<?php
$pageTitle = 'Terminus Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $x = intval($_POST['x'] ?? 0);
    $y = intval($_POST['y'] ?? 0);
    $z = intval($_POST['z'] ?? 0);
    
    if ($err = validate_number_range($x, 'X value', 0, 99)) $errors[] = $err;
    if ($err = validate_number_range($y, 'Y value', 0, 99)) $errors[] = $err;
    if ($err = validate_number_range($z, 'Z value', 0, 99)) $errors[] = $err;
    
    if (empty($errors)) {
        $formula1 = (2 * $x) + 11;
        $formula2 = (2 * $z) + $y - 5;
        $formula3 = ($y + $z) - $x;
        
        $code = sprintf('%02d%02d%02d', $formula1, $formula2, $formula3);
        
        $result = [
            'x' => $x,
            'y' => $y,
            'z' => $z,
            'code' => $code,
            'step1' => $formula1,
            'step2' => $formula2,
            'step3' => $formula3
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Terminus Calculator</h1>
    <p class="description">Calculate the Terminus Easter Egg code for Call of Duty Black Ops 6 Zombies.</p>
    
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
            <label for="x">X Value:</label>
            <input type="number" id="x" name="x" required value="<?php echo sanitize_output($_POST['x'] ?? ''); ?>">
            <small>First symbol value (0-99)</small>
        </div>
        
        <div class="form-group">
            <label for="y">Y Value:</label>
            <input type="number" id="y" name="y" required value="<?php echo sanitize_output($_POST['y'] ?? ''); ?>">
            <small>Second symbol value (0-99)</small>
        </div>
        
        <div class="form-group">
            <label for="z">Z Value:</label>
            <input type="number" id="z" name="z" required value="<?php echo sanitize_output($_POST['z'] ?? ''); ?>">
            <small>Third symbol value (0-99)</small>
        </div>
        
        <button type="submit" class="btn">Calculate Code</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Terminus Code Result</h2>
        <div class="result-item" style="font-size: 24px; font-weight: bold; color: #667eea;">
            <strong>Code:</strong> <?php echo $result['code']; ?>
        </div>
        <h3 style="margin-top: 20px;">Calculation Breakdown:</h3>
        <div class="result-item">
            <strong>First Digit (2X + 11):</strong> (2 × <?php echo $result['x']; ?>) + 11 = <?php echo $result['step1']; ?>
        </div>
        <div class="result-item">
            <strong>Second Digit (2Z + Y - 5):</strong> (2 × <?php echo $result['z']; ?>) + <?php echo $result['y']; ?> - 5 = <?php echo $result['step2']; ?>
        </div>
        <div class="result-item">
            <strong>Third Digit (Y + Z - X):</strong> <?php echo $result['y']; ?> + <?php echo $result['z']; ?> - <?php echo $result['x']; ?> = <?php echo $result['step3']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
