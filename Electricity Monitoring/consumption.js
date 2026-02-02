let consumption = JSON.parse(localStorage.getItem('consumption')) || [];

// Handle form submit
document.getElementById('consumptionForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const date = document.getElementById('consumptionDate').value;
    const units = parseFloat(document.getElementById('unitsUsed').value);

    // Add new record
    consumption.push({ date, units });

    // Save to localStorage
    localStorage.setItem('consumption', JSON.stringify(consumption));

    // Reset form
    e.target.reset();

    // Re-render
    renderConsumption();
});

// Render table + chart
function renderConsumption() {
    const tbody = document.getElementById('consumptionTableBody');
    tbody.innerHTML = '';

    consumption.forEach((c, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td>${c.date}</td>
          <td>${c.units}</td>
          <td>
            <button onclick="deleteConsumption(${index})">Delete</button>
          </td>
        `;
        tbody.appendChild(row);
    });

    renderChart();
}

// Delete a record
function deleteConsumption(index) {
    consumption.splice(index, 1);
    localStorage.setItem('consumption', JSON.stringify(consumption));
    renderConsumption();
}

// Render chart
function renderChart() {
    const ctx = document.getElementById('consumptionChart').getContext('2d');

    // Destroy old chart if exists
    if (window.myChart) {
        window.myChart.destroy();
    }

    window.myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: consumption.map(c => c.date),
            datasets: [{
                label: 'Units (kWh)',
                data: consumption.map(c => c.units),
                borderColor: '#ff0000',
                backgroundColor: 'rgba(255,0,0,0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                x: { title: { display: true, text: 'Date' } },
                y: { title: { display: true, text: 'Units (kWh)' } }
            }
        }
    });
}

// Initial render
renderConsumption();
