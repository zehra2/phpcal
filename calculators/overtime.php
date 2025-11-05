<?php
$pageTitle = 'Overtime Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hourly_rate = floatval($_POST['hourly_rate'] ?? 0);
    $regular_hours = floatval($_POST['regular_hours'] ?? 0);
    $overtime_hours = floatval($_POST['overtime_hours'] ?? 0);
    $overtime_multiplier = floatval($_POST['overtime_multiplier'] ?? 1.5);
    
    if ($err = validate_positive_number($hourly_rate, 'Hourly rate')) $errors[] = $err;
    if ($err = validate_number_range($regular_hours, 'Regular hours', 0, 168)) $errors[] = $err;
    if ($err = validate_number_range($overtime_hours, 'Overtime hours', 0, 168)) $errors[] = $err;
    
    if (empty($errors)) {
        $regular_pay = $hourly_rate * $regular_hours;
        $overtime_rate = $hourly_rate * $overtime_multiplier;
        $overtime_pay = $overtime_rate * $overtime_hours;
        $total_pay = $regular_pay + $overtime_pay;
        
        $result = [
            'regular_pay' => number_format($regular_pay, 2),
            'overtime_rate' => number_format($overtime_rate, 2),
            'overtime_pay' => number_format($overtime_pay, 2),
            'total_pay' => number_format($total_pay, 2),
            'total_hours' => $regular_hours + $overtime_hours
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Overtime Calculator</h1>
    <p class="description">Calculate overtime pay based on regular hours, overtime hours, and hourly rate.</p>
    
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
            <label for="hourly_rate">Hourly Rate ($):</label>
            <input type="number" step="any" id="hourly_rate" name="hourly_rate" required value="<?php echo sanitize_output($_POST['hourly_rate'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="regular_hours">Regular Hours:</label>
            <input type="number" step="any" id="regular_hours" name="regular_hours" required value="<?php echo sanitize_output($_POST['regular_hours'] ?? ''); ?>">
            <small>Standard hours (typically up to 40 per week)</small>
        </div>
        
        <div class="form-group">
            <label for="overtime_hours">Overtime Hours:</label>
            <input type="number" step="any" id="overtime_hours" name="overtime_hours" required value="<?php echo sanitize_output($_POST['overtime_hours'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="overtime_multiplier">Overtime Multiplier:</label>
            <select id="overtime_multiplier" name="overtime_multiplier">
                <option value="1.5" <?php echo ($_POST['overtime_multiplier'] ?? '1.5') == '1.5' ? 'selected' : ''; ?>>Time and a Half (1.5x)</option>
                <option value="2" <?php echo ($_POST['overtime_multiplier'] ?? '') == '2' ? 'selected' : ''; ?>>Double Time (2x)</option>
                <option value="2.5" <?php echo ($_POST['overtime_multiplier'] ?? '') == '2.5' ? 'selected' : ''; ?>>2.5x</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Calculate Pay</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Pay Breakdown</h2>
        <div class="result-item">
            <strong>Total Hours:</strong> <?php echo $result['total_hours']; ?> hours
        </div>
        <div class="result-item">
            <strong>Regular Pay:</strong> $<?php echo $result['regular_pay']; ?>
        </div>
        <div class="result-item">
            <strong>Overtime Rate:</strong> $<?php echo $result['overtime_rate']; ?>/hour
        </div>
        <div class="result-item">
            <strong>Overtime Pay:</strong> $<?php echo $result['overtime_pay']; ?>
        </div>
        <div class="result-item">
            <strong>Total Pay:</strong> $<?php echo $result['total_pay']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
