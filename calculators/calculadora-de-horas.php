<?php
$pageTitle = 'Calculadora de Horas';
require_once '../includes/header.php';
require_once '../includes/helpers.php';

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hora_inicio = $_POST['hora_inicio'] ?? '';
    $hora_fin = $_POST['hora_fin'] ?? '';
    $tasa_horaria = floatval($_POST['tasa_horaria'] ?? 0);
    
    if (empty($hora_inicio) || empty($hora_fin)) {
        $errors[] = 'Por favor ingrese ambas horas (inicio y fin).';
    }
    
    if ($err = validate_positive_number($tasa_horaria, 'Tasa horaria')) $errors[] = $err;
    
    if (empty($errors)) {
        $inicio = strtotime($hora_inicio);
        $fin = strtotime($hora_fin);
        
        if ($fin < $inicio) {
            $fin += 86400;
        }
        
        $segundos = $fin - $inicio;
        $horas = $segundos / 3600;
        $minutos = ($segundos % 3600) / 60;
        
        $pago_total = $horas * $tasa_horaria;
        
        $result = [
            'horas_totales' => floor($horas),
            'minutos' => round($minutos),
            'horas_decimales' => round($horas, 2),
            'pago_total' => number_format($pago_total, 2)
        ];
    }
}
?>

<div class="calculator-page">
    <h1>Calculadora de Horas</h1>
    <p class="description">Calcule las horas trabajadas y el pago total basado en la hora de inicio y fin.</p>
    
    <?php if (!empty($errors)): ?>
    <div class="result-section" style="border-left-color: #e74c3c; background: #fee;">
        <h2>Errores de Validación</h2>
        <?php foreach ($errors as $error): ?>
            <div style="color: #e74c3c; margin-bottom: 10px;"><?php echo sanitize_output($error); ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" class="calculator-form">
        <div class="form-group">
            <label for="hora_inicio">Hora de Inicio:</label>
            <input type="time" id="hora_inicio" name="hora_inicio" required value="<?php echo sanitize_output($_POST['hora_inicio'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="hora_fin">Hora de Fin:</label>
            <input type="time" id="hora_fin" name="hora_fin" required value="<?php echo sanitize_output($_POST['hora_fin'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="tasa_horaria">Tasa Horaria ($):</label>
            <input type="number" step="any" id="tasa_horaria" name="tasa_horaria" required value="<?php echo sanitize_output($_POST['tasa_horaria'] ?? ''); ?>">
            <small>Pago por hora</small>
        </div>
        
        <button type="submit" class="btn">Calcular Horas</button>
    </form>
    
    <?php if ($result): ?>
    <div class="result-section">
        <h2>Resultados</h2>
        <div class="result-item">
            <strong>Tiempo Trabajado:</strong> <?php echo $result['horas_totales']; ?> horas <?php echo $result['minutos']; ?> minutos
        </div>
        <div class="result-item">
            <strong>Horas Decimales:</strong> <?php echo $result['horas_decimales']; ?> horas
        </div>
        <div class="result-item">
            <strong>Pago Total:</strong> $<?php echo $result['pago_total']; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
