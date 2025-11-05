<?php
$pageTitle = 'CD Interest Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $principal = floatval($_POST['principal']);
    $rate = floatval($_POST['rate']) / 100;
    $years = floatval($_POST['years']);
    $compound_frequency = intval($_POST['compound_frequency']);
    
    $amount = $principal * pow((1 + $rate / $compound_frequency), $compound_frequency * $years);
    $interest = $amount - $principal;
    $apy = (pow((1 + $rate / $compound_frequency), $compound_frequency) - 1) * 100;
    
    $result = [
        'principal' => number_format($principal, 2),
        'total_amount' => number_format($amount, 2),
        'total_interest' => number_format($interest, 2),
        'apy' => round($apy, 2),
        'years' => $years
    ];
}
?>

<div class="calculator-page">
    <h1>CD Interest Calculator</h1>
    <p class="description">Calculate Certificate of Deposit returns with compound interest.</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="principal">Initial Deposit ($):</label>
            <input type="number" step="any" id="principal" name="principal" required value="<?php echo sanitize_output($_POST['principal'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="rate">Annual Interest Rate (%):</label>
            <input type="number" step="any" id="rate" name="rate" required value="<?php echo sanitize_output($_POST['rate'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="years">Term (years):</label>
            <input type="number" step="any" id="years" name="years" required value="<?php echo sanitize_output($_POST['years'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="compound_frequency">Compound Frequency:</label>
            <select id="compound_frequency" name="compound_frequency">
                <option value="365" <?php echo ($_POST['compound_frequency'] ?? '') == '365' ? 'selected' : ''; ?>>Daily</option>
                <option value="12" <?php echo ($_POST['compound_frequency'] ?? '12') == '12' ? 'selected' : ''; ?>>Monthly</option>
                <option value="4" <?php echo ($_POST['compound_frequency'] ?? '') == '4' ? 'selected' : ''; ?>>Quarterly</option>
                <option value="1" <?php echo ($_POST['compound_frequency'] ?? '') == '1' ? 'selected' : ''; ?>>Annually</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Calculate Returns</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>CD Investment Results</h2>
        <div class="result-item">
            <strong>Initial Deposit:</strong> $<?php echo $result['principal']; ?>
        </div>
        <div class="result-item">
            <strong>Term Length:</strong> <?php echo $result['years']; ?> years
        </div>
        <div class="result-item">
            <strong>Total Interest Earned:</strong> $<?php echo $result['total_interest']; ?>
        </div>
        <div class="result-item">
            <strong>Final Amount:</strong> $<?php echo $result['total_amount']; ?>
        </div>
        <div class="result-item">
            <strong>Annual Percentage Yield (APY):</strong> <?php echo $result['apy']; ?>%
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
