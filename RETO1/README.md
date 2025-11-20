Reto 1 – Procesamiento de Excel y Carga a MySQL 

Preparación del entorno con Docker

Se crearon dos contenedores principales:
Contenedor Python
Incluye:
Pandas
OpenPyXL
SQLAlchemy
Validaciones de datos

Conexión a MySQL
Contenedor MySQL
Crea la base de datos:
reto_db
-------------------------------------
Manejo de servicios con docker-compose

Se usa docker-compose.yml para orquestar ambos contenedores:

Python depende de MySQL
Se utiliza un volumen ./data para compartir:
El Excel original
El Excel depurado generado al final

Lectura del Archivo Excel Original

En la carpeta /data se coloca el archivo:

DATA_POSTULANTE_DESARROLLADOR.xlsx

Desde process.py se validan las hojas obligatorias:

CLIENTE
TELEFONO
CORREO

Si alguna falta, el proceso se detiene automáticamente.
-----------------------------------
Proceso de Limpieza y Transformación
CLIENTE — Reglas aplicadas
DOCUMENTO

Debe tener 8 dígitos exactos

Si tiene menos: se completa con ceros a la izquierda
Ejemplo: 4567 → 00004567

FECHA_NACIMIENTO

Convertida a formato YYYY-MM-DD

Fechas inválidas → se eliminan o se marcan según el caso

GENERO

1 → Masculino

0 → Femenino

Valores vacíos → "SIN DEFINIR"

--TELEFONO — Reglas aplicadas
DOCUMENTO

Misma normalización del módulo CLIENTE

TELEFONO

Solo se aceptan celulares válidos del Perú:

9 dígitos

Debe empezar en 9

Todo lo que no cumple → se depura

FECHA_ACTUALIZACION

Viene en formato YYYY-MM

Se completa a:
YYYY-MM-01

CORREO — Reglas aplicadas

Se eliminan filas con correo vacío

Se valida estructura con regex

Se eliminan duplicados usando:
DOCUMENTO + CORREO

------------------------
Generación del Excel Depurado

Se genera:

output/RESULTADO_DEPURADO.xlsx

Con hojas:

CLIENTE_DEPURADO

TELEFONO_DEPURADO

CORREO_DEPURADO

Creación de Tablas e Inserción en MySQL

El script:

Se conecta al contenedor MySQL
Crea las tablas:

- cliente

- telefono

- correo

Inserta todos los datos depurados automáticamente
Todo esto corre al iniciar el contenedor Python

Ejecución del Proceso Completo

Desde la raíz del proyecto ejecutar:

docker compose up --build