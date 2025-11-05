<?php
// All implemented calculators data and metadata
$calculators = [
    // Financial Calculators
    ['id' => 'cd-interest', 'name' => 'CD Interest Calculator', 'category' => 'Financial', 'description' => 'Calculate Certificate of Deposit returns'],
    ['id' => 'rv-loan', 'name' => 'RV Loan Calculator', 'category' => 'Financial', 'description' => 'Calculate RV loan payments and total cost'],
    ['id' => 'dave-ramsey-investment', 'name' => 'Dave Ramsey Retirement Calculator', 'category' => 'Financial', 'description' => 'Plan your retirement with Dave Ramsey principles'],
    ['id' => 'markup', 'name' => 'Markup Calculator', 'category' => 'Financial', 'description' => 'Calculate markup and profit margins'],
    ['id' => 'land-loan', 'name' => 'Land Loan Calculator', 'category' => 'Financial', 'description' => 'Calculate land loan payments and total interest'],
    ['id' => 'interest-only-loan', 'name' => 'Interest Only Loan Calculator', 'category' => 'Financial', 'description' => 'Calculate interest-only loan payments'],
    ['id' => 'sba-loan', 'name' => 'SBA Loan Calculator', 'category' => 'Financial', 'description' => 'Calculate Small Business Administration loan terms'],
    ['id' => 'cap-rate', 'name' => 'Cap Rate Calculator', 'category' => 'Financial', 'description' => 'Calculate capitalization rate for real estate'],
    
    // Construction Calculators
    ['id' => 'concrete', 'name' => 'Concrete Calculator', 'category' => 'Construction', 'description' => 'Calculate concrete volume needed'],
    ['id' => 'cubic-yard', 'name' => 'Cubic Yard Calculator', 'category' => 'Construction', 'description' => 'Convert measurements to cubic yards'],
    ['id' => 'board-foot', 'name' => 'Board Foot Calculator', 'category' => 'Construction', 'description' => 'Calculate board feet of lumber'],
    ['id' => 'stair', 'name' => 'Stair Calculator', 'category' => 'Construction', 'description' => 'Calculate stair dimensions and rise/run'],
    ['id' => 'asphalt', 'name' => 'Asphalt Calculator', 'category' => 'Construction', 'description' => 'Calculate asphalt needed for paving'],
    ['id' => 'home-addition-cost', 'name' => 'Home Addition Cost Calculator', 'category' => 'Construction', 'description' => 'Estimate home addition and renovation costs'],
    
    // Technology Calculators
    ['id' => 'bottleneck', 'name' => 'Bottleneck Calculator', 'category' => 'Technology', 'description' => 'Calculate PC bottleneck percentage'],
    ['id' => 'voltage-drop', 'name' => 'Voltage Drop Calculator', 'category' => 'Technology', 'description' => 'Calculate electrical voltage drop'],
    
    // Business Calculators
    ['id' => 'freelance-rate', 'name' => 'Freelance Rate Calculator', 'category' => 'Business', 'description' => 'Calculate freelance hourly rates'],
    ['id' => 'overtime', 'name' => 'Overtime Calculator', 'category' => 'Business', 'description' => 'Calculate overtime pay'],
    ['id' => 'calculadora-de-horas', 'name' => 'Calculadora de Horas', 'category' => 'Business', 'description' => 'Calculate work hours (Spanish)'],
    ['id' => 'calculo-da-hora', 'name' => 'Cálculo da Hora', 'category' => 'Business', 'description' => 'Calculate hourly rates (Portuguese)'],
    ['id' => 'ohio-paycheck', 'name' => 'Ohio Paycheck Calculator', 'category' => 'Business', 'description' => 'Calculate Ohio paycheck and tax deductions'],
    ['id' => 'freight-class', 'name' => 'Freight Class Calculator', 'category' => 'Business', 'description' => 'Determine freight shipping class'],
    
    // Academic Calculators
    ['id' => 'calculator-bacalaureat', 'name' => 'Calculator Bacalaureat', 'category' => 'Academic', 'description' => 'Calculate Baccalauréat grades'],
    ['id' => 'cumulative-gpa', 'name' => 'Cumulative GPA Calculator', 'category' => 'Academic', 'description' => 'Calculate cumulative grade point average'],
    ['id' => 'act-score', 'name' => 'ACT Score Calculator', 'category' => 'Academic', 'description' => 'Calculate ACT composite and section scores'],
    ['id' => 'ap-lang-score', 'name' => 'AP Lang Score Calculator', 'category' => 'Academic', 'description' => 'Calculate AP Language and Composition scores'],
    
    // Math Calculators
    ['id' => 'rref', 'name' => 'RREF Calculator', 'category' => 'Math', 'description' => 'Reduced Row Echelon Form calculator'],
    ['id' => 'determinant', 'name' => 'Determinant Calculator', 'category' => 'Math', 'description' => 'Calculate matrix determinant'],
    ['id' => 'inverse-matrix', 'name' => 'Inverse Matrix Calculator', 'category' => 'Math', 'description' => 'Calculate inverse of a matrix'],
    ['id' => 'mixed-fraction', 'name' => 'Mixed Fraction Calculator', 'category' => 'Math', 'description' => 'Add, subtract, multiply and divide mixed fractions'],
    ['id' => 'partial-derivative', 'name' => 'Partial Derivative Calculator', 'category' => 'Math', 'description' => 'Calculate partial derivatives of multivariable functions'],
    ['id' => 'differential-equation', 'name' => 'Differential Equation Calculator', 'category' => 'Math', 'description' => 'Solve differential equations step by step'],
    ['id' => 'racine-carree', 'name' => 'Racine Carrée Calculator', 'category' => 'Math', 'description' => 'Calculer la racine carrée (Square root in French)'],
    
    // Gaming Calculators
    ['id' => 'palworld-breeding', 'name' => 'Palworld Breeding Calculator', 'category' => 'Gaming', 'description' => 'Calculate Palworld breeding combinations'],
    ['id' => 'blox-fruits', 'name' => 'Blox Fruits Calculator', 'category' => 'Gaming', 'description' => 'Blox Fruits stats calculator'],
    ['id' => 'terminus', 'name' => 'Terminus Calculator', 'category' => 'Gaming', 'description' => 'Call of Duty Terminus calculator'],
    
    // Health & Fitness Calculators
    ['id' => 'ffmi', 'name' => 'FFMI Calculator', 'category' => 'Health', 'description' => 'Calculate Fat-Free Mass Index for bodybuilding'],
    ['id' => 'corrected-calcium', 'name' => 'Corrected Calcium Calculator', 'category' => 'Health', 'description' => 'Calculate corrected calcium levels'],
    ['id' => 'rvu', 'name' => 'RVU Calculator', 'category' => 'Health', 'description' => 'Calculate Relative Value Units for medical billing'],
    ['id' => 'asq', 'name' => 'ASQ Calculator', 'category' => 'Health', 'description' => 'Ages and Stages Questionnaire scoring'],
    
    // Other Calculators
    ['id' => 'map', 'name' => 'Map Calculator', 'category' => 'Other', 'description' => 'Calculate distances and areas on maps'],
    ['id' => 'grow-a-garden', 'name' => 'Grow a Garden Calculator', 'category' => 'Other', 'description' => 'Calculate garden spacing and plant quantities'],
    ['id' => 'saturn-return', 'name' => 'Saturn Return Calculator', 'category' => 'Other', 'description' => 'Calculate your Saturn return astrological period'],
    ['id' => 'random-country', 'name' => 'Random Country Generator', 'category' => 'Other', 'description' => 'Generate random countries for fun and learning'],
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
