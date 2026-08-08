from fastapi import FastAPI
import os
import pymysql

app = FastAPI()

@app.get("/")
def read_root():
    return {"message": "API FastAPI funcionando corretamente!"}

@app.get("/health")
def health_check():
    return {"status": "ok"}

@app.get("/info")
def get_info():
    ambiente = os.getenv("APP_ENV", "desconhecido")
    return {
        "app": "Projeto Final Preparatório",
        "ambiente": ambiente
    }

@app.get("/db-check")
def db_check():
    try:
        host = os.getenv("DB_HOST", "db")
        port = int(os.getenv("DB_PORT", 3306))
        user = os.getenv("DB_USER", "appuser")
        password = os.getenv("DB_PASSWORD", "apppass")
        database = os.getenv("DB_NAME", "appdb")

        connection = pymysql.connect(
            host=host,
            port=port,
            user=user,
            password=password,
            database=database
        )
        connection.close()
        return {"database": "connected"}
    
    except Exception as e:
        return {
            "database": "error",
            "detail": str(e)
        }