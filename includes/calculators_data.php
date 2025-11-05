<?php
// All implemented calculators data and metadata
$calculators = [
    // Financial Calculators
    ['id' => 'cd-interest', 'name' => 'CD Interest Calculator', 'category' => 'Financial', 'description' => 'Calculate Certificate of Deposit returns'],
    ['id' => 'rv-loan', 'name' => 'RV Loan Calculator', 'category' => 'Financial', 'description' => 'Calculate RV loan payments and total cost'],
    ['id' => 'dave-ramsey-investment', 'name' => 'Dave Ramsey Investment Calculator', 'category' => 'Financial', 'description' => 'Investment growth calculator'],
    ['id' => 'markup', 'name' => 'Markup Calculator', 'category' => 'Financial', 'description' => 'Calculate markup and profit margins'],
    
    // Construction Calculators
    ['id' => 'concrete', 'name' => 'Concrete Calculator', 'category' => 'Construction', 'description' => 'Calculate concrete volume needed'],
    ['id' => 'cubic-yard', 'name' => 'Cubic Yard Calculator', 'category' => 'Construction', 'description' => 'Convert measurements to cubic yards'],
    ['id' => 'board-foot', 'name' => 'Board Foot Calculator', 'category' => 'Construction', 'description' => 'Calculate board feet of lumber'],
    ['id' => 'stair', 'name' => 'Stair Calculator', 'category' => 'Construction', 'description' => 'Calculate stair dimensions and rise/run'],
    ['id' => 'asphalt', 'name' => 'Asphalt Calculator', 'category' => 'Construction', 'description' => 'Calculate asphalt needed for paving'],
    
    // Technology Calculators
    ['id' => 'bottleneck', 'name' => 'Bottleneck Calculator', 'category' => 'Technology', 'description' => 'Calculate PC bottleneck percentage'],
    ['id' => 'voltage-drop', 'name' => 'Voltage Drop Calculator', 'category' => 'Technology', 'description' => 'Calculate electrical voltage drop'],
    
    // Business Calculators
    ['id' => 'freelance-rate', 'name' => 'Freelance Rate Calculator', 'category' => 'Business', 'description' => 'Calculate freelance hourly rates'],
    ['id' => 'overtime', 'name' => 'Overtime Calculator', 'category' => 'Business', 'description' => 'Calculate overtime pay'],
    ['id' => 'calculadora-de-horas', 'name' => 'Calculadora de Horas', 'category' => 'Business', 'description' => 'Calculate work hours (Spanish)'],
    ['id' => 'calculo-da-hora', 'name' => 'Cálculo da Hora', 'category' => 'Business', 'description' => 'Calculate hourly rates (Portuguese)'],
    
    // Academic Calculators
    ['id' => 'calculator-bacalaureat', 'name' => 'Calculator Bacalaureat', 'category' => 'Academic', 'description' => 'Calculate Baccalauréat grades'],
    
    // Math Calculators
    ['id' => 'rref', 'name' => 'RREF Calculator', 'category' => 'Math', 'description' => 'Reduced Row Echelon Form calculator'],
    
    // Gaming Calculators
    ['id' => 'palworld-breeding', 'name' => 'Palworld Breeding Calculator', 'category' => 'Gaming', 'description' => 'Calculate Palworld breeding combinations'],
    ['id' => 'blox-fruits', 'name' => 'Blox Fruits Calculator', 'category' => 'Gaming', 'description' => 'Blox Fruits stats calculator'],
    ['id' => 'terminus', 'name' => 'Terminus Calculator', 'category' => 'Gaming', 'description' => 'Call of Duty Terminus calculator'],
    
    // Other Calculators
    ['id' => 'map', 'name' => 'Map Calculator', 'category' => 'Other', 'description' => 'Calculate distances and areas on maps'],
];

// Group calculators by category
function getCalculatorsByCategory() {
    global $calculators;
    $grouped = [];
    foreach ($calculators as $calc) {
        $grouped[$calc['category']][] = $calc;
    }
    return $grouped;
}

// Get calculator by ID
function getCalculatorById($id) {
    global $calculators;
    foreach ($calculators as $calc) {
        if ($calc['id'] === $id) {
            return $calc;
        }
    }
    return null;
}
?>
