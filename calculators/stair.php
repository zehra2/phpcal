<?php
$pageTitle = 'Stair Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total_rise = floatval($_POST['total_rise']);
    $ideal_rise = floatval($_POST['ideal_rise'] ?: 7.5);
    $ideal_run = floatval($_POST['ideal_run'] ?: 10);
    
    $num_risers = ceil($total_rise / $ideal_rise);
    $actual_rise = $total_rise / $num_risers;
    $num_treads = $num_risers - 1;
    $total_run = $num_treads * $ideal_run;
    
    $stringer_length = sqrt(pow($total_rise, 2) + pow($total_run, 2));
    
    $angle = atan($total_rise / $total_run) * (180 / pi());
    
    $result = [
        'num_risers' => $num_risers,
        'num_treads' => $num_treads,
        'actual_rise' => round($actual_rise, 2),
        'tread_run' => $ideal_run,
        'total_run' => round($total_run, 2),
        'stringer_length' => round($stringer_length, 2),
        'angle' => round($angle, 1)
    ];
}
?>

<div class="calculator-page">
    <h1>Stair Calculator</h1>
    <p class="description">Calculate stair dimensions including rise, run, and stringer length for safe construction.</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="total_rise">Total Rise (inches):</label>
            <input type="number" step="any" id="total_rise" name="total_rise" required value="<?php echo sanitize_output($_POST['total_rise'] ?? ''); ?>">
            <small>Vertical height from floor to floor</small>
        </div>
        
        <div class="form-group">
            <label for="ideal_rise">Ideal Rise per Step (inches):</label>
            <input type="number" step="any" id="ideal_rise" name="ideal_rise" value="<?php echo sanitize_output($_POST['ideal_rise'] ?? '7.5'); ?>">
            <small>Recommended: 7-7.75 inches</small>
        </div>
        
        <div class="form-group">
            <label for="ideal_run">Ideal Run per Step (inches):</label>
            <input type="number" step="any" id="ideal_run" name="ideal_run" value="<?php echo sanitize_output($_POST['ideal_run'] ?? '10'); ?>">
            <small>Recommended: 10-11 inches</small>
        </div>
        
        <button type="submit" class="btn">Calculate Stairs</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Stair Specifications</h2>
        <div class="result-item">
            <strong>Number of Risers:</strong> <?php echo $result['num_risers']; ?>
        </div>
        <div class="result-item">
            <strong>Number of Treads:</strong> <?php echo $result['num_treads']; ?>
        </div>
        <div class="result-item">
            <strong>Actual Rise per Step:</strong> <?php echo $result['actual_rise']; ?> inches
        </div>
        <div class="result-item">
            <strong>Run per Tread:</strong> <?php echo $result['tread_run']; ?> inches
        </div>
        <div class="result-item">
            <strong>Total Run:</strong> <?php echo $result['total_run']; ?> inches
        </div>
        <div class="result-item">
            <strong>Stringer Length:</strong> <?php echo $result['stringer_length']; ?> inches
        </div>
        <div class="result-item">
            <strong>Stair Angle:</strong> <?php echo $result['angle']; ?>°
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
