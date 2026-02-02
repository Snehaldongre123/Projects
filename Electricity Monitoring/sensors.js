// Load sensors from localStorage or start with empty array
let sensors = JSON.parse(localStorage.getItem('sensors')) || [];

// Render table on page load
renderSensors();

// Form submission
document.getElementById('sensorForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const name = document.getElementById('sensorName').value;
    const type = document.getElementById('sensorType').value;
    const room = document.getElementById('sensorRoom').value;
    const status = 'Active'; // default status

    sensors.push({ name, type, room, status });

    // Save to localStorage
    localStorage.setItem('sensors', JSON.stringify(sensors));

    e.target.reset(); // clear form
    renderSensors();  // update table
});

// Render table
function renderSensors() {
    const tbody = document.getElementById('sensorsTableBody');
    tbody.innerHTML = '';

    sensors.forEach((sensor, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${sensor.name}</td>
            <td>${sensor.type}</td>
            <td>${sensor.room}</td>
            <td>${sensor.status}</td>
            <td>
                <button onclick="deleteSensor(${index})">Delete</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Delete sensor
function deleteSensor(index) {
    sensors.splice(index, 1);
    localStorage.setItem('sensors', JSON.stringify(sensors)); // update storage
    renderSensors();
}
