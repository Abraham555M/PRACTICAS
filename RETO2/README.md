README - API PHP + Interfaz Web (Reto 2)

Estructura del proyecto:
/app
  /api/get_cliente.php -> Endpoint API 
  /index.php -> Interfaz web
/data -> CSVs / Excel originales 
docker-compose.yml -> Levanta MySQL + PHP-Apache
init_db.sql -> Crea tablas si no existen (en /data para import)

Variables de entorno:
MYSQL_ROOT_PASSWORD, MYSQL_DATABASE, MYSQL_USER, MYSQL_PASSWORD, API_KEY, DEUDA_MONEDA

Cómo ejecutar:
1) Ejecutar:
   docker compose up --build

2) Acceder a la interfaz web en: http://localhost:8080

3) Para consumir la API directamente (ejemplo):
   curl -H "X-API-KEY: tu_api_key" "http://localhost:8080/api/get_cliente.php?dni=00004589"