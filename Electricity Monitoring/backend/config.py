DB_USER = "root"
DB_PASS = "root"
DB_HOST = "127.0.0.1"
DB_NAME = "electricity_db"
SECRET_KEY = "my_flask_secret_key"

SQLALCHEMY_DATABASE_URI = f"mysql+pymysql://{DB_USER}:{DB_PASS}@{DB_HOST}/{DB_NAME}?charset=utf8mb4"
SQLALCHEMY_TRACK_MODIFICATIONS = False
