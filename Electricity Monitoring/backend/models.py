from flask_sqlalchemy import SQLAlchemy
from datetime import datetime
from sqlalchemy import Computed  # 👈 Import this for MySQL generated columns

db = SQLAlchemy()

class User(db.Model):
    __tablename__ = 'users'
    user_id = db.Column(db.Integer, primary_key=True)
    username = db.Column(db.String(100), nullable=False, unique=True)
    email = db.Column(db.String(100), nullable=False, unique=True)
    password_hash = db.Column(db.String(255), nullable=False)
    first_name = db.Column(db.String(50))
    last_name = db.Column(db.String(50))
    role = db.Column(db.String(50), default='user')
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

class Room(db.Model):
    __tablename__ = 'rooms'
    room_id = db.Column(db.Integer, primary_key=True)
    user_id = db.Column(db.Integer, db.ForeignKey('users.user_id'), nullable=False)
    room_name = db.Column(db.String(100), nullable=False)
    room_type = db.Column(db.String(50))
    length = db.Column(db.Float)
    width = db.Column(db.Float)
    area = db.Column(db.Float, Computed("length * width"))
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

class Device(db.Model):
    __tablename__ = 'devices'
    device_id = db.Column(db.Integer, primary_key=True)
    user_id = db.Column(db.Integer, db.ForeignKey('users.user_id'), nullable=False)
    room_id = db.Column(db.Integer, db.ForeignKey('rooms.room_id'))
    device_name = db.Column(db.String(100), nullable=False)
    device_type = db.Column(db.String(50))
    power_rating = db.Column(db.Float)
    voltage = db.Column(db.Float)
    is_automated = db.Column(db.Boolean, default=False)
    status = db.Column(db.String(10), default='OFF')
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

class Sensor(db.Model):
    __tablename__ = 'sensors'
    sensor_id = db.Column(db.Integer, primary_key=True)
    room_id = db.Column(db.Integer, db.ForeignKey('rooms.room_id'))
    sensor_type = db.Column(db.String(50))
    value = db.Column(db.Float)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

class Consumption(db.Model):
    __tablename__ = 'consumptions'
    consumption_id = db.Column(db.Integer, primary_key=True)
    device_id = db.Column(db.Integer, db.ForeignKey('devices.device_id'))
    user_id = db.Column(db.Integer, db.ForeignKey('users.user_id'))
    power_used = db.Column(db.Float)
    timestamp = db.Column(db.DateTime, default=datetime.utcnow)

class Alert(db.Model):
    __tablename__ = 'alerts'
    alert_id = db.Column(db.Integer, primary_key=True)
    user_id = db.Column(db.Integer, db.ForeignKey('users.user_id'))
    message = db.Column(db.String(255))
    level = db.Column(db.String(50))
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

class ElectricityBill(db.Model):
    __tablename__ = 'electricity_bills'
    bill_id = db.Column(db.Integer, primary_key=True)
    user_id = db.Column(db.Integer, db.ForeignKey('users.user_id'))
    month = db.Column(db.String(20))
    total_units = db.Column(db.Float)
    total_amount = db.Column(db.Float)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

class AutomationRule(db.Model):
    __tablename__ = 'automation_rules'
    rule_id = db.Column(db.Integer, primary_key=True)
    device_id = db.Column(db.Integer, db.ForeignKey('devices.device_id'))
    condition = db.Column(db.String(255))
    action = db.Column(db.String(255))
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
