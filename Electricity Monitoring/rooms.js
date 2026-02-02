const rooms = []; // temporary in-memory list (will come from backend later)

document.getElementById('roomForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const name = document.getElementById('roomName').value;
    const type = document.getElementById('roomType').value;
    const length = parseFloat(document.getElementById('roomLength').value);
    const width = parseFloat(document.getElementById('roomWidth').value);
    const area = (length * width).toFixed(2);

    // push to list
    rooms.push({ name, type, length, width, area });

    // reset form
    e.target.reset();

    // re-render table
    renderRooms();
});

function renderRooms() {
    const tbody = document.getElementById('roomsTableBody');
    tbody.innerHTML = '';

    rooms.forEach((room, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
      <td>${room.name}</td>
      <td>${room.type}</td>
      <td>${room.length}</td>
      <td>${room.width}</td>
      <td>${room.area}</td>
      <td>
        <button onclick="deleteRoom(${index})">Delete</button>
      </td>
    `;
        tbody.appendChild(row);
    });
}

function deleteRoom(index) {
    rooms.splice(index, 1);
    renderRooms();
}
