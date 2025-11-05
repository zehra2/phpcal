<?php
$pageTitle = 'Ohio Paycheck Calculator';
$metaDescription = 'Calculate Ohio paycheck after taxes and deductions. Free Ohio salary and hourly paycheck calculator.';
$metaKeywords = 'ohio paycheck calculator, ohio tax calculator, paycheck calculator, ohio salary';
$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'Ohio Paycheck Calculator',
    'description' => 'Calculate Ohio paycheck and tax deductions',
    'applicationCategory' => 'FinanceApplication'
];
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gross_pay = floatval($_POST['gross_pay']);
    $pay_frequency = $_POST['pay_frequency'];
    $filing_status = $_POST['filing_status'];
    
    $annual_gross = $gross_pay;
    if ($pay_frequency == 'weekly') $annual_gross = $gross_pay * 52;
    elseif ($pay_frequency == 'biweekly') $annual_gross = $gross_pay * 26;
    elseif ($pay_frequency == 'semimonthly') $annual_gross = $gross_pay * 24;
    elseif ($pay_frequency == 'monthly') $annual_gross = $gross_pay * 12;
    
    $federal_tax = $annual_gross * 0.12;
    $ohio_tax = $annual_gross * 0.0399;
    $social_security = $annual_gross * 0.062;
    $medicare = $annual_gross * 0.0145;
    
    $total_deductions = $federal_tax + $ohio_tax + $social_security + $medicare;
    $annual_net = $annual_gross - $total_deductions;
    
    if ($pay_frequency == 'weekly') $net_pay = $annual_net / 52;
    elseif ($pay_frequency == 'biweekly') $net_pay = $annual_net / 26;
    elseif ($pay_frequency == 'semimonthly') $net_pay = $annual_net / 24;
    elseif ($pay_frequency == 'monthly') $net_pay = $annual_net / 12;
    else $net_pay = $annual_net;
    
    $result = [
        'gross_pay' => number_format($gross_pay, 2),
        'net_pay' => number_format($net_pay, 2),
        'federal_tax' => number_format($federal_tax / ($pay_frequency == 'weekly' ? 52 : ($pay_frequency == 'biweekly' ? 26 : ($pay_frequency == 'semimonthly' ? 24 : 12))), 2),
        'ohio_tax' => number_format($ohio_tax / ($pay_frequency == 'weekly' ? 52 : ($pay_frequency == 'biweekly' ? 26 : ($pay_frequency == 'semimonthly' ? 24 : 12))), 2),
        'social_security' => number_format($social_security / ($pay_frequency == 'weekly' ? 52 : ($pay_frequency == 'biweekly' ? 26 : ($pay_frequency == 'semimonthly' ? 24 : 12))), 2),
        'medicare' => number_format($medicare / ($pay_frequency == 'weekly' ? 52 : ($pay_frequency == 'biweekly' ? 26 : ($pay_frequency == 'semimonthly' ? 24 : 12))), 2)
    ];
}
?>

<div class="calculator-page">
    <h1>Ohio Paycheck Calculator</h1>
    <p class="description">Calculate your Ohio paycheck after federal and state taxes.</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="gross_pay">Gross Pay ($):</label>
            <input type="number" step="any" id="gross_pay" name="gross_pay" required value="<?php echo sanitize_output($_POST['gross_pay'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="pay_frequency">Pay Frequency:</label>
            <select id="pay_frequency" name="pay_frequency">
                <option value="weekly" <?php echo ($_POST['pay_frequency'] ?? '') == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                <option value="biweekly" <?php echo ($_POST['pay_frequency'] ?? 'biweekly') == 'biweekly' ? 'selected' : ''; ?>>Bi-weekly</option>
                <option value="semimonthly" <?php echo ($_POST['pay_frequency'] ?? '') == 'semimonthly' ? 'selected' : ''; ?>>Semi-monthly</option>
                <option value="monthly" <?php echo ($_POST['pay_frequency'] ?? '') == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="filing_status">Filing Status:</label>
            <select id="filing_status" name="filing_status">
                <option value="single" <?php echo ($_POST['filing_status'] ?? 'single') == 'single' ? 'selected' : ''; ?>>Single</option>
                <option value="married" <?php echo ($_POST['filing_status'] ?? '') == 'married' ? 'selected' : ''; ?>>Married</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Calculate Paycheck</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Ohio Paycheck Results</h2>
        <div class="result-item">
            <strong>Gross Pay:</strong> $<?php echo $result['gross_pay']; ?>
        </div>
        <div class="result-item highlight">
            <strong>Net Pay:</strong> $<?php echo $result['net_pay']; ?>
        </div>
        <div class="result-item">
            <strong>Federal Tax:</strong> $<?php echo $result['federal_tax']; ?>
        </div>
        <div class="result-item">
            <strong>Ohio State Tax:</strong> $<?php echo $result['ohio_tax']; ?>
        </div>
        <div class="result-item">
            <strong>Social Security:</strong> $<?php echo $result['social_security']; ?>
        </div>
        <div class="result-item">
            <strong>Medicare:</strong> $<?php echo $result['medicare']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
