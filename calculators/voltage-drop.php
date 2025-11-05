<?php
$pageTitle = 'Voltage Drop Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $voltage = floatval($_POST['voltage'] ?? 0);
    $current = floatval($_POST['current'] ?? 0);
    $length = floatval($_POST['length'] ?? 0);
    $wire_gauge = intval($_POST['wire_gauge'] ?? 12);
    
    $resistance_per_1000ft = [
        14 => 2.525,
        12 => 1.588,
        10 => 0.999,
        8 => 0.628,
        6 => 0.395,
        4 => 0.249,
        2 => 0.156
    ];
    
    if ($err = validate_positive_number($voltage, 'Voltage')) $errors[] = $err;
    if ($err = validate_positive_number($current, 'Current')) $errors[] = $err;
    if ($err = validate_positive_number($length, 'Wire length')) $errors[] = $err;
    
    if (empty($errors)) {
        $resistance = ($resistance_per_1000ft[$wire_gauge] / 1000) * $length * 2;
        $voltage_drop = $current * $resistance;
        $voltage_drop_percent = ($voltage_drop / $voltage) * 100;
        $voltage_at_load = $voltage - $voltage_drop;
        
        $result = [
            'voltage_drop' => round($voltage_drop, 2),
            'voltage_drop_percent' => round($voltage_drop_percent, 2),
            'voltage_at_load' => round($voltage_at_load, 2),
            'wire_gauge' => $wire_gauge
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Voltage Drop Calculator</h1>
    <p class="description">Calculate voltage drop in electrical circuits based on wire gauge and distance.</p>
    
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
            <label for="voltage">Source Voltage (V):</label>
            <input type="number" step="any" id="voltage" name="voltage" required value="<?php echo sanitize_output($_POST['voltage'] ?? ''); ?>">
            <small>e.g., 120V or 240V</small>
        </div>
        
        <div class="form-group">
            <label for="current">Current (Amps):</label>
            <input type="number" step="any" id="current" name="current" required value="<?php echo sanitize_output($_POST['current'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="length">One-Way Wire Length (feet):</label>
            <input type="number" step="any" id="length" name="length" required value="<?php echo sanitize_output($_POST['length'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="wire_gauge">Wire Gauge (AWG):</label>
            <select id="wire_gauge" name="wire_gauge">
                <option value="14" <?php echo ($_POST['wire_gauge'] ?? '12') == '14' ? 'selected' : ''; ?>>14 AWG</option>
                <option value="12" <?php echo ($_POST['wire_gauge'] ?? '12') == '12' ? 'selected' : ''; ?>>12 AWG</option>
                <option value="10" <?php echo ($_POST['wire_gauge'] ?? '') == '10' ? 'selected' : ''; ?>>10 AWG</option>
                <option value="8" <?php echo ($_POST['wire_gauge'] ?? '') == '8' ? 'selected' : ''; ?>>8 AWG</option>
                <option value="6" <?php echo ($_POST['wire_gauge'] ?? '') == '6' ? 'selected' : ''; ?>>6 AWG</option>
                <option value="4" <?php echo ($_POST['wire_gauge'] ?? '') == '4' ? 'selected' : ''; ?>>4 AWG</option>
                <option value="2" <?php echo ($_POST['wire_gauge'] ?? '') == '2' ? 'selected' : ''; ?>>2 AWG</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Calculate Voltage Drop</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Voltage Drop Results</h2>
        <div class="result-item">
            <strong>Wire Gauge:</strong> <?php echo $result['wire_gauge']; ?> AWG
        </div>
        <div class="result-item">
            <strong>Voltage Drop:</strong> <?php echo $result['voltage_drop']; ?> V
        </div>
        <div class="result-item">
            <strong>Voltage Drop Percentage:</strong> <?php echo $result['voltage_drop_percent']; ?>%
        </div>
        <div class="result-item">
            <strong>Voltage at Load:</strong> <?php echo $result['voltage_at_load']; ?> V
        </div>
        <?php if ($result['voltage_drop_percent'] > 3): ?>
        <div class="result-item" style="color: #e74c3c;">
            <strong>Warning:</strong> Voltage drop exceeds recommended 3%. Consider larger wire gauge.
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
