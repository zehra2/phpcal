<?php
// All implemented calculators data and metadata
$calculators = [
    // Financial Calculators
    ['id' => 'cd-interest', 'name' => 'CD Interest Calculator', 'category' => 'Financial', 'description' => 'Calculate Certificate of Deposit returns'],
    ['id' => 'rv-loan', 'name' => 'RV Loan Calculator', 'category' => 'Financial', 'description' => 'Calculate RV loan payments and total cost'],
    
    // Construction Calculators
    ['id' => 'concrete', 'name' => 'Concrete Calculator', 'category' => 'Construction', 'description' => 'Calculate concrete volume needed'],
    ['id' => 'cubic-yard', 'name' => 'Cubic Yard Calculator', 'category' => 'Construction', 'description' => 'Convert measurements to cubic yards'],
    ['id' => 'board-foot', 'name' => 'Board Foot Calculator', 'category' => 'Construction', 'description' => 'Calculate board feet of lumber'],
    ['id' => 'stair', 'name' => 'Stair Calculator', 'category' => 'Construction', 'description' => 'Calculate stair dimensions and rise/run'],
    
    // Technology Calculators
    ['id' => 'bottleneck', 'name' => 'Bottleneck Calculator', 'category' => 'Technology', 'description' => 'Calculate PC bottleneck percentage'],
    
    // Business Calculators
    ['id' => 'freelance-rate', 'name' => 'Freelance Rate Calculator', 'category' => 'Business', 'description' => 'Calculate freelance hourly rates'],
    
    // Gaming Calculators
    ['id' => 'palworld-breeding', 'name' => 'Palworld Breeding Calculator', 'category' => 'Gaming', 'description' => 'Calculate Palworld breeding combinations'],
    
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
