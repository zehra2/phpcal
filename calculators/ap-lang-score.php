<?php
$pageTitle = 'AP Lang Score Calculator';
$metaDescription = 'Calculate your AP Language and Composition exam score. Free AP Lang score calculator for students.';
$metaKeywords = 'ap lang score calculator, ap english, ap language and composition, ap exam';
$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'AP Lang Score Calculator',
    'description' => 'Calculate AP Language and Composition scores',
    'applicationCategory' => 'EducationalApplication'
];
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mcq_correct = intval($_POST['mcq_correct']);
    $essay1 = intval($_POST['essay1']);
    $essay2 = intval($_POST['essay2']);
    $essay3 = intval($_POST['essay3']);
    
    $mcq_score = $mcq_correct * 1.23;
    $frq_score = ($essay1 + $essay2 + $essay3) * 3.055;
    
    $composite = $mcq_score + $frq_score;
    
    if ($composite >= 104) $ap_score = 5;
    elseif ($composite >= 92) $ap_score = 4;
    elseif ($composite >= 74) $ap_score = 3;
    elseif ($composite >= 50) $ap_score = 2;
    else $ap_score = 1;
    
    $result = [
        'ap_score' => $ap_score,
        'composite' => round($composite, 1),
        'mcq_score' => round($mcq_score, 1),
        'frq_score' => round($frq_score, 1)
    ];
}
?>

<div class="calculator-page">
    <h1>AP Lang Score Calculator</h1>
    <p class="description">Calculate your AP Language and Composition exam score (1-5).</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="mcq_correct">Multiple Choice Correct (out of 45):</label>
            <input type="number" min="0" max="45" id="mcq_correct" name="mcq_correct" required value="<?php echo sanitize_output($_POST['mcq_correct'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="essay1">Essay 1 Score (0-9):</label>
            <input type="number" min="0" max="9" id="essay1" name="essay1" required value="<?php echo sanitize_output($_POST['essay1'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="essay2">Essay 2 Score (0-9):</label>
            <input type="number" min="0" max="9" id="essay2" name="essay2" required value="<?php echo sanitize_output($_POST['essay2'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="essay3">Essay 3 Score (0-9):</label>
            <input type="number" min="0" max="9" id="essay3" name="essay3" required value="<?php echo sanitize_output($_POST['essay3'] ?? ''); ?>">
        </div>
        
        <button type="submit" class="btn">Calculate AP Score</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Your AP Lang Score</h2>
        <div class="result-item highlight">
            <strong>AP Score:</strong> <?php echo $result['ap_score']; ?> / 5
        </div>
        <div class="result-item">
            <strong>Composite Score:</strong> <?php echo $result['composite']; ?> / 150
        </div>
        <div class="result-item">
            <strong>MCQ Score:</strong> <?php echo $result['mcq_score']; ?>
        </div>
        <div class="result-item">
            <strong>FRQ Score:</strong> <?php echo $result['frq_score']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
