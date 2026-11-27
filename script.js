// Auto-refresh results every 60 seconds
let autoRefreshInterval;
let selectedCityId = null;
let selectedCityName = null;

function refreshResults() {
    location.reload();
}

// Start auto-refresh
function startAutoRefresh() {
    autoRefreshInterval = setInterval(refreshResults, 60000); // 60 seconds
}

// Update last update time
function updateLastUpdateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    document.getElementById('lastUpdate').textContent = timeString;
}

// Get month name from number
function getMonthName(monthNum) {
    const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                    'July', 'August', 'September', 'October', 'November', 'December'];
    return months[parseInt(monthNum) - 1];
}

// Get 3-letter month abbreviation
function getMonthShort(monthNum) {
    return getMonthName(monthNum).substring(0, 3);
}

// Load all cities chart for selected month/year
async function loadAllCitiesChart(year, month) {
    try {
        const response = await fetch(`get_all_cities_history.php?year=${year}&month=${month}`);
        const data = await response.json();
        
        if (data.success && data.cities.length > 0) {
            displayAllCitiesChart(data);
        } else {
            document.getElementById('chartContainer').innerHTML = 
                `<p style="text-align: center; color: #999; padding: 40px;">
                    No results available for the selected period
                </p>`;
        }
    } catch (error) {
        console.error('Error loading chart:', error);
        document.getElementById('chartContainer').innerHTML = 
            '<p style="text-align: center; color: #dc3545; padding: 40px;">Error loading chart. Please try again.</p>';
    }
}

// Display all cities chart in calendar format
function displayAllCitiesChart(data) {
    const monthName = getMonthName(data.month);
    const monthShort = getMonthShort(data.month);
    const year = data.year;
    const cities = data.cities;
    const results = data.results;
    const daysInMonth = data.days_in_month;
    
    let html = `
        <div class="satta-chart-header">
            <h2>SATTA KING CHART</h2>
            <h3>${monthName} ${year}</h3>
        </div>
        <div class="calendar-chart-wrapper">
            <table class="calendar-chart-table">
                <thead>
                    <tr>
                        <th class="date-header">Date</th>
    `;
    
    // Add city headers
    cities.forEach(city => {
        html += `<th class="city-header">${city.city_name}</th>`;
    });
    
    html += `
                    </tr>
                </thead>
                <tbody>
    `;
    
    // Add rows for each day
    for (let day = 1; day <= daysInMonth; day++) {
        html += `<tr>`;
        
        // Date column
        html += `<td class="date-cell">${monthShort} ${day}</td>`;
        
        // Result columns for each city
        cities.forEach(city => {
            const result = results[day] && results[day][city.id] ? results[day][city.id] : '--';
            html += `<td class="result-cell">${result}</td>`;
        });
        
        html += `</tr>`;
    }
    
    html += `
                </tbody>
            </table>
        </div>
        <div class="chart-footer">
            <p><strong>Satta King 555</strong> - Complete Monthly Chart</p>
            <p style="margin-top: 5px; color: #666; font-size: 14px;">
                All cities results for ${monthName} ${year}
            </p>
        </div>
    `;
    
    document.getElementById('chartContainer').innerHTML = html;
}

// Set current month and year in filters
function setCurrentMonthYear() {
    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = String(now.getMonth() + 1).padStart(2, '0');
    
    document.getElementById('yearFilter').value = currentYear;
    document.getElementById('monthFilter').value = currentMonth;
}

// Add click event listeners
document.addEventListener('DOMContentLoaded', function() {
    const resultCards = document.querySelectorAll('.result-card');
    
    resultCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove previous selection
            document.querySelectorAll('.result-card').forEach(c => {
                c.style.border = 'none';
            });
            
            // Highlight selected card
            this.style.border = '3px solid #667eea';
            
            selectedCityId = this.getAttribute('data-city-id');
            selectedCityName = this.querySelector('.city-name').textContent;
        });
    });
    
    // Load all cities chart button
    document.getElementById('loadAllCitiesBtn').addEventListener('click', function() {
        const year = document.getElementById('yearFilter').value;
        const month = document.getElementById('monthFilter').value;
        loadAllCitiesChart(year, month);
        
        // Scroll to chart
        document.querySelector('.chart-section').scrollIntoView({ 
            behavior: 'smooth' 
        });
    });
    
    // Set current month and year
    setCurrentMonthYear();
    
    // Load current month chart on page load
    const currentYear = document.getElementById('yearFilter').value;
    const currentMonth = document.getElementById('monthFilter').value;
    loadAllCitiesChart(currentYear, currentMonth);
    
    // Start auto-refresh
    startAutoRefresh();
    
    // Update time every second
    setInterval(updateLastUpdateTime, 1000);
});