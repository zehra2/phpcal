const calculators = [
    {id: 'map', name: 'Map Calculator', category: 'Other', description: 'Calculate distances and areas on maps'},
    {id: 'bottleneck', name: 'Bottleneck Calculator', category: 'Technology', description: 'Calculate PC bottleneck percentage'},
    {id: 'concrete', name: 'Concrete Calculator', category: 'Construction', description: 'Calculate concrete volume needed'},
    {id: 'palworld-breeding', name: 'Palworld Breeding Calculator', category: 'Gaming', description: 'Calculate Palworld breeding combinations'},
    {id: 'cubic-yard', name: 'Cubic Yard Calculator', category: 'Construction', description: 'Convert measurements to cubic yards'},
    {id: 'board-foot', name: 'Board Foot Calculator', category: 'Construction', description: 'Calculate board feet of lumber'},
    {id: 'cd-interest', name: 'CD Interest Calculator', category: 'Financial', description: 'Calculate Certificate of Deposit returns'},
    {id: 'rv-loan', name: 'RV Loan Calculator', category: 'Financial', description: 'Calculate RV loan payments and total cost'},
    {id: 'stair', name: 'Stair Calculator', category: 'Construction', description: 'Calculate stair dimensions and rise/run'},
    {id: 'freelance-rate', name: 'Freelance Rate Calculator', category: 'Business', description: 'Calculate freelance hourly rates'},
    {id: 'land-loan', name: 'Land Loan Calculator', category: 'Financial', description: 'Calculate land purchase loan payments'},
    {id: 'interest-only-loan', name: 'Interest Only Loan Calculator', category: 'Financial', description: 'Calculate interest-only loan payments'},
    {id: 'sba-loan', name: 'SBA Loan Calculator', category: 'Financial', description: 'Calculate Small Business Administration loan details'},
    {id: '529', name: '529 Calculator', category: 'Financial', description: 'Calculate 529 college savings plan'},
    {id: 'dave-ramsey-investment', name: 'Dave Ramsey Investment Calculator', category: 'Financial', description: 'Investment growth calculator'},
    {id: 'dave-ramsey-retirement', name: 'Dave Ramsey Retirement Calculator', category: 'Financial', description: 'Retirement planning calculator'},
    {id: 'markup', name: 'Markup Calculator', category: 'Financial', description: 'Calculate markup and profit margins'},
    {id: 'cap-rate', name: 'Cap Rate Calculator', category: 'Financial', description: 'Calculate capitalization rate for real estate'},
    {id: 'asphalt', name: 'Asphalt Calculator', category: 'Construction', description: 'Calculate asphalt needed for paving'},
    {id: 'home-addition-cost', name: 'Home Addition Cost Calculator', category: 'Construction', description: 'Estimate home addition costs'},
    {id: 'voltage-drop', name: 'Voltage Drop Calculator', category: 'Technology', description: 'Calculate electrical voltage drop'},
    {id: 'calculator-bacalaureat', name: 'Calculator Bacalaureat', category: 'Academic', description: 'Calculate Baccalauréat grades'},
    {id: 'cumulative-gpa', name: 'Cumulative GPA Calculator', category: 'Academic', description: 'Calculate cumulative grade point average'},
    {id: 'act-score', name: 'ACT Score Calculator', category: 'Academic', description: 'Calculate ACT composite score'},
    {id: 'ap-lang-score', name: 'AP Lang Score Calculator', category: 'Academic', description: 'Calculate AP Language exam score'},
    {id: 'determinant', name: 'Determinant Calculator', category: 'Math', description: 'Calculate matrix determinant'},
    {id: 'inverse-matrix', name: 'Inverse Matrix Calculator', category: 'Math', description: 'Calculate inverse of a matrix'},
    {id: 'rref', name: 'RREF Calculator', category: 'Math', description: 'Reduced Row Echelon Form calculator'},
    {id: 'partial-derivative', name: 'Partial Derivative Calculator', category: 'Math', description: 'Calculate partial derivatives'},
    {id: 'differential-equation', name: 'Differential Equation Calculator', category: 'Math', description: 'Solve differential equations'},
    {id: 'mixed-fraction', name: 'Mixed Fraction Calculator', category: 'Math', description: 'Calculate with mixed fractions'},
    {id: 'racine-carree', name: 'Racine Carree Calculator', category: 'Math', description: 'Square root calculator'},
    {id: 'overtime', name: 'Overtime Calculator', category: 'Business', description: 'Calculate overtime pay'},
    {id: 'ohio-paycheck', name: 'Ohio Paycheck Calculator', category: 'Business', description: 'Calculate Ohio state paycheck'},
    {id: 'calculadora-de-horas', name: 'Calculadora de Horas', category: 'Business', description: 'Calculate work hours (Spanish)'},
    {id: 'calculo-da-hora', name: 'Calculo da Hora', category: 'Business', description: 'Calculate hourly rates (Portuguese)'},
    {id: 'time-and-half', name: 'Time and a Half Calculator', category: 'Business', description: 'Calculate time-and-a-half pay'},
    {id: 'corrected-calcium', name: 'Corrected Calcium Calculator', category: 'Health', description: 'Calculate corrected calcium levels'},
    {id: 'asq', name: 'ASQ Calculator', category: 'Health', description: 'Ages and Stages Questionnaire calculator'},
    {id: 'ffmi', name: 'FFMI Calculator', category: 'Health', description: 'Fat-Free Mass Index calculator'},
    {id: 'rvu', name: 'RVU Calculator', category: 'Health', description: 'Relative Value Unit calculator'},
    {id: 'blox-fruits', name: 'Blox Fruits Calculator', category: 'Gaming', description: 'Blox Fruits stats calculator'},
    {id: 'terminus', name: 'Terminus Calculator', category: 'Gaming', description: 'Call of Duty Terminus calculator'},
    {id: 'freight-class', name: 'Freight Class Calculator', category: 'Other', description: 'Determine freight classification'},
    {id: 'saturn-return', name: 'Saturn Return Calculator', category: 'Other', description: 'Calculate Saturn return dates'},
    {id: 'grow-garden', name: 'Grow a Garden Calculator', category: 'Other', description: 'Plan your garden layout'},
    {id: 'random-country', name: 'Random Country Generator', category: 'Other', description: 'Generate random countries'}
];

const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');

let searchTimeout;

searchInput.addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const query = e.target.value.trim().toLowerCase();
    
    if (query.length < 2) {
        searchResults.classList.remove('active');
        return;
    }
    
    searchTimeout = setTimeout(() => {
        const filtered = calculators.filter(calc => 
            calc.name.toLowerCase().includes(query) || 
            calc.description.toLowerCase().includes(query) ||
            calc.category.toLowerCase().includes(query)
        );
        
        displaySearchResults(filtered);
    }, 300);
});

function displaySearchResults(results) {
    if (results.length === 0) {
        searchResults.innerHTML = '<div style="padding: 20px; text-align: center; color: #666;">No calculators found</div>';
        searchResults.classList.add('active');
        return;
    }
    
    const html = results.slice(0, 8).map(calc => `
        <a href="/calculators/${calc.id}.php" class="search-result-item">
            <span class="search-result-name">${calc.name}</span>
            <span class="search-result-desc">${calc.description}</span>
        </a>
    `).join('');
    
    searchResults.innerHTML = html;
    searchResults.classList.add('active');
}

document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.classList.remove('active');
    }
});

searchInput.addEventListener('focus', function() {
    if (searchResults.innerHTML && searchInput.value.trim().length >= 2) {
        searchResults.classList.add('active');
    }
});
