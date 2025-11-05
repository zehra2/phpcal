<?php
$pageTitle = 'Board Foot Calculator';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thickness = floatval($_POST['thickness']);
    $width = floatval($_POST['width']);
    $length = floatval($_POST['length']);
    $quantity = intval($_POST['quantity']);
    
    $board_feet = ($thickness * $width * $length) / 12;
    $total_board_feet = $board_feet * $quantity;
    
    $price_per_bf = 4.50;
    $total_cost = $total_board_feet * $price_per_bf;
    
    $result = [
        'board_feet_per_piece' => round($board_feet, 2),
        'total_board_feet' => round($total_board_feet, 2),
        'total_cost' => round($total_cost, 2),
        'quantity' => $quantity
    ];
}
?>

<div class="calculator-page">
    <h1>Board Foot Calculator</h1>
    <p class="description">Calculate board feet of lumber for your woodworking projects.</p>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="thickness">Thickness (inches):</label>
            <input type="number" step="any" id="thickness" name="thickness" required value="<?php echo sanitize_output($_POST['thickness'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="width">Width (inches):</label>
            <input type="number" step="any" id="width" name="width" required value="<?php echo sanitize_output($_POST['width'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="length">Length (feet):</label>
            <input type="number" step="any" id="length" name="length" required value="<?php echo sanitize_output($_POST['length'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="quantity">Quantity (pieces):</label>
            <input type="number" id="quantity" name="quantity" required value="<?php echo sanitize_output($_POST['quantity'] ?? '1'); ?>">
        </div>
        
        <button type="submit" class="btn">Calculate Board Feet</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Board Feet Results</h2>
        <div class="result-item">
            <strong>Board Feet per Piece:</strong> <?php echo $result['board_feet_per_piece']; ?> BF
        </div>
        <div class="result-item">
            <strong>Total Quantity:</strong> <?php echo $result['quantity']; ?> pieces
        </div>
        <div class="result-item">
            <strong>Total Board Feet:</strong> <?php echo $result['total_board_feet']; ?> BF
        </div>
        <div class="result-item">
            <strong>Estimated Cost:</strong> $<?php echo $result['total_cost']; ?> (at $4.50/BF)
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
