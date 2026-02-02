from flask import Flask, jsonify, request
from flask_sqlalchemy import SQLAlchemy
from flask_cors import CORS
from datetime import datetime
from models import db, User, Room, Device, Sensor, Consumption, Alert, ElectricityBill, AutomationRule

app = Flask(__name__)

# ---------- Database Config ----------
app.config['SQLALCHEMY_DATABASE_URI'] = 'mysql+pymysql://root:root@127.0.0.1/electricity_db'
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
app.config['SECRET_KEY'] = 'my_flask_secret_key'

# ---------- Init ----------
CORS(app)
db.init_app(app)

with app.app_context():
    db.create_all()


# ---------- Routes ----------

@app.route('/')
def home():
    return jsonify({"message": "Electricity Monitoring Flask backend running successfully"})


# ✅ USER ROUTES
@app.route('/api/users', methods=['POST'])
def create_user():
    data = request.get_json()
    new_user = User(
        username=data['username'],
        email=data['email'],
        password_hash=data['password_hash'],
        first_name=data.get('first_name', ''),
        last_name=data.get('last_name', ''),
        role=data.get('role', 'user')
    )
    db.session.add(new_user)
    db.session.commit()
    return jsonify({"success": True, "message": "User created successfully"})


@app.route('/api/users', methods=['GET'])
def get_users():
    users = User.query.all()
    data = [{
        "user_id": u.user_id,
        "username": u.username,
        "email": u.email,
        "role": u.role,
        "created_at": u.created_at
    } for u in users]
    return jsonify(data)


# ✅ ROOM ROUTES
@app.route('/api/rooms', methods=['POST'])
def create_room():
    data = request.get_json()
    new_room = Room(
        user_id=data['user_id'],
        room_name=data['room_name'],
        room_type=data.get('room_type', 'other'),
        length=data.get('length', 0),
        width=data.get('width', 0)
    )
    db.session.add(new_room)
    db.session.commit()
    return jsonify({"success": True, "message": "Room added successfully"})


@app.route('/api/rooms', methods=['GET'])
def get_rooms():
    rooms = Room.query.all()
    data = [{
        "room_id": r.room_id,
        "user_id": r.user_id,
        "room_name": r.room_name,
        "room_type": r.room_type,
        "length": r.length,
        "width": r.width,
        "area": r.area,
        "created_at": r.created_at
    } for r in rooms]
    return jsonify(data)


# ✅ DEVICE ROUTES
@app.route('/api/devices', methods=['POST'])
def create_device():
    data = request.get_json()
    new_device = Device(
        room_id=data.get('room_id'),
        user_id=data['user_id'],
        device_name=data['device_name'],
        device_type=data.get('device_type', 'other'),
        power_rating=data.get('power_rating', 0),
        voltage=data.get('voltage', 220),
        is_automated=data.get('is_automated', False),
        status=data.get('status', 'OFF')
    )
    db.session.add(new_device)
    db.session.commit()
    return jsonify({"success": True, "message": "Device added successfully"})


@app.route('/api/devices', methods=['GET'])
def get_devices():
    devices = Device.query.all()
    data = [{
        "device_id": d.device_id,
        "device_name": d.device_name,
        "device_type": d.device_type,
        "room_id": d.room_id,
        "user_id": d.user_id,
        "status": d.status,
        "power_rating": d.power_rating,
        "is_automated": d.is_automated,
        "created_at": d.created_at
    } for d in devices]
    return jsonify(data)


# ---------- Run Server ----------
if __name__ == '__main__':
    app.run(debug=True)
