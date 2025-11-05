<?php
$pageTitle = 'Cálculo da Hora';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hora_inicio = $_POST['hora_inicio'] ?? '';
    $hora_fim = $_POST['hora_fim'] ?? '';
    $taxa_horaria = floatval($_POST['taxa_horaria'] ?? 0);
    
    if (empty($hora_inicio) || empty($hora_fim)) {
        $errors[] = 'Por favor insira ambos os horários (início e fim).';
    }
    
    if ($err = validate_positive_number($taxa_horaria, 'Taxa horária')) $errors[] = $err;
    
    if (empty($errors)) {
        $inicio = strtotime($hora_inicio);
        $fim = strtotime($hora_fim);
        
        if ($fim < $inicio) {
            $fim += 86400;
        }
        
        $segundos = $fim - $inicio;
        $horas = $segundos / 3600;
        $minutos = ($segundos % 3600) / 60;
        
        $pagamento_total = $horas * $taxa_horaria;
        
        $result = [
            'horas_totais' => floor($horas),
            'minutos' => round($minutos),
            'horas_decimais' => round($horas, 2),
            'pagamento_total' => number_format($pagamento_total, 2)
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Cálculo da Hora</h1>
    <p class="description">Calcule as horas trabalhadas e o pagamento total com base no horário de início e término.</p>
    
    <?php if (!empty($errors)): ?>
    <div class="result-section" style="border-left-color: #e74c3c; background: #fee;">
        <h2>Erros de Validação</h2>
        <?php foreach ($errors as $error): ?>
            <div style="color: #e74c3c; margin-bottom: 10px;"><?php echo sanitize_output($error); ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="hora_inicio">Horário de Início:</label>
            <input type="time" id="hora_inicio" name="hora_inicio" required value="<?php echo sanitize_output($_POST['hora_inicio'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="hora_fim">Horário de Término:</label>
            <input type="time" id="hora_fim" name="hora_fim" required value="<?php echo sanitize_output($_POST['hora_fim'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="taxa_horaria">Taxa Horária (R$):</label>
            <input type="number" step="any" id="taxa_horaria" name="taxa_horaria" required value="<?php echo sanitize_output($_POST['taxa_horaria'] ?? ''); ?>">
            <small>Pagamento por hora</small>
        </div>
        
        <button type="submit" class="btn">Calcular Horas</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Resultados</h2>
        <div class="result-item">
            <strong>Tempo Trabalhado:</strong> <?php echo $result['horas_totais']; ?> horas <?php echo $result['minutos']; ?> minutos
        </div>
        <div class="result-item">
            <strong>Horas Decimais:</strong> <?php echo $result['horas_decimais']; ?> horas
        </div>
        <div class="result-item">
            <strong>Pagamento Total:</strong> R$<?php echo $result['pagamento_total']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
