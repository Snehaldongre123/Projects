const devices = []; // in-memory list (later will connect to backend)

document.getElementById('deviceForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const name = document.getElementById('deviceName').value;
  const type = document.getElementById('deviceType').value;
  const power = parseFloat(document.getElementById('powerRating').value);
  const isAutomated = document.getElementById('isAutomated').value === "true";

  // default status is OFF
  devices.push({ name, type, power, isAutomated, status: "OFF" });

  // reset form
  e.target.reset();

  // re-render table
  renderDevices();
});

function renderDevices() {
  const tbody = document.getElementById('devicesTableBody');
  tbody.innerHTML = '';

  devices.forEach((device, index) => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${device.name}</td>
      <td>${device.type}</td>
      <td>${device.power}</td>
      <td>${device.isAutomated ? "Yes" : "No"}</td>
      <td>
        <select onchange="changeStatus(${index}, this.value)">
          <option value="OFF" ${device.status === "OFF" ? "selected" : ""}>OFF</option>
          <option value="ON" ${device.status === "ON" ? "selected" : ""}>ON</option>
          <option value="AUTO" ${device.status === "AUTO" ? "selected" : ""}>AUTO</option>
        </select>
      </td>
      <td>
        <button onclick="deleteDevice(${index})">Delete</button>
      </td>
    `;
    tbody.appendChild(row);
  });
}

function changeStatus(index, newStatus) {
  devices[index].status = newStatus;
  renderDevices();
}

function deleteDevice(index) {
  devices.splice(index, 1);
  renderDevices();
}
