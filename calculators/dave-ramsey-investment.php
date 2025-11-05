<?php
$pageTitle = 'Dave Ramsey Investment Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $initial_investment = floatval($_POST['initial_investment'] ?? 0);
    $monthly_contribution = floatval($_POST['monthly_contribution'] ?? 0);
    $years = floatval($_POST['years'] ?? 0);
    $annual_return = floatval($_POST['annual_return'] ?? 0);
    
    if ($err = validate_positive_number($initial_investment, 'Initial investment')) $errors[] = $err;
    if ($err = validate_positive_number($monthly_contribution, 'Monthly contribution')) $errors[] = $err;
    if ($err = validate_positive_number($years, 'Years')) $errors[] = $err;
    if ($err = validate_number_range($annual_return, 'Annual return', 0, 100)) $errors[] = $err;
    
    if (empty($errors)) {
        $months = $years * 12;
        $total_contributions = $initial_investment + ($monthly_contribution * $months);
        
        if ($annual_return == 0) {
            // Special case: 0% return means no growth, so future value equals total contributions
            $future_value = $total_contributions;
        } else {
            $monthly_rate = $annual_return / 100 / 12;
            $future_value = $initial_investment * pow(1 + $monthly_rate, $months);
            
            if ($monthly_contribution > 0) {
                $future_value += $monthly_contribution * ((pow(1 + $monthly_rate, $months) - 1) / $monthly_rate);
            }
        }
        
        $total_earnings = $future_value - $total_contributions;
        
        $result = [
            'future_value' => number_format($future_value, 2),
            'total_contributions' => number_format($total_contributions, 2),
            'total_earnings' => number_format($total_earnings, 2),
            'years' => $years
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Dave Ramsey Investment Calculator</h1>
    <p class="description">Calculate long-term investment growth using compound interest (Dave Ramsey's 12% average annual return assumption).</p>
    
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
            <label for="initial_investment">Initial Investment ($):</label>
            <input type="number" step="any" id="initial_investment" name="initial_investment" required value="<?php echo sanitize_output($_POST['initial_investment'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="monthly_contribution">Monthly Contribution ($):</label>
            <input type="number" step="any" id="monthly_contribution" name="monthly_contribution" required value="<?php echo sanitize_output($_POST['monthly_contribution'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="years">Time Period (years):</label>
            <input type="number" step="any" id="years" name="years" required value="<?php echo sanitize_output($_POST['years'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="annual_return">Expected Annual Return (%):</label>
            <input type="number" step="any" id="annual_return" name="annual_return" required value="<?php echo sanitize_output($_POST['annual_return'] ?? '12'); ?>">
            <small>Dave Ramsey recommends 12% for stock market mutual funds</small>
        </div>
        
        <button type="submit" class="btn">Calculate Investment Growth</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Investment Projection (<?php echo $result['years']; ?> years)</h2>
        <div class="result-item">
            <strong>Total Contributions:</strong> $<?php echo $result['total_contributions']; ?>
        </div>
        <div class="result-item">
            <strong>Investment Earnings:</strong> $<?php echo $result['total_earnings']; ?>
        </div>
        <div class="result-item">
            <strong>Future Value:</strong> $<?php echo $result['future_value']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
