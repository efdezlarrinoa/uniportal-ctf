# UniPortal CTF — Entorno de explotación web

Entorno **Capture The Flag (CTF)** de tipo web, desarrollado como **Proyecto Final de Ciclo
(CFGM Sistemas Microinformáticos y Redes, SMR)**.

Simula la intranet académica de una universidad ficticia (*Universidad Politécnica UniPortal*)
con un portal público, un acceso de estudiantes y un panel docente. El reto recrea una cadena
de ataque completa sobre una aplicación web con malas prácticas de programación, pensada como
laboratorio de entrenamiento en pentesting web.

> ⚠️ **Aviso**: esta aplicación es **deliberadamente vulnerable** y tiene fines exclusivamente
> educativos. Ejecútala solo en un entorno aislado y local. No la publiques en Internet ni la
> despliegues en redes de producción.

## Tecnologías

- **PHP 7.4 + Apache** (contenedor, simulando un entorno *legacy*)
- **MySQL 5.7** (base de datos `uniportal_db`: usuarios, roles, departamentos y calificaciones)
- **Docker Compose** para orquestar los servicios
- **TailwindCSS** en el frontend

## Despliegue

Requisitos: Docker y Docker Compose.

```bash
git clone https://github.com/efdezlarrinoa/uniportal-ctf.git
cd uniportal-ctf
docker compose up -d --build
```

La aplicación queda disponible solo en tu máquina, en **http://127.0.0.1:8080**.

Para detenerla y borrar los contenedores:

```bash
docker compose down
```

## Punto de partida

El jugador empieza con credenciales legítimas de un alumno:

- **Usuario:** `epastor@alumnos.uniportal.local`
- **Contraseña:** `Alumno123!`

## Vulnerabilidades del reto

El objetivo es escalar de alumno a docente y modificar un acta. La cadena combina:

1. **Descubrimiento de directorios / fuga de información** — un directorio de desarrollo oculto
   expone notas internas del equipo de IT.
2. **JWT con secreto débil** — las sesiones usan JSON Web Tokens firmados con un secreto
   adivinable por diccionario, lo que permite falsificar un token y suplantar a un docente.
3. **SQL Injection** — el buscador del panel docente concatena la entrada del usuario
   directamente en la consulta. Incluye un *WAF* (`includes/waf.php`) a modo de capa adicional.
4. **Control de acceso roto (IDOR / lógica de negocio)** — la autorización por departamento se
   puede burlar para modificar calificaciones ajenas.

La resolución paso a paso está en **[WRITEUP.md](WRITEUP.md)** (contiene *spoilers*).

## Herramientas usadas en la resolución

- Fuzzing de directorios: Gobuster / Feroxbuster
- Crackeo del JWT: Hashcat (con un diccionario de contraseñas, p. ej. `rockyou.txt`)
- SQL Injection: SQLmap o explotación manual

## Autor

Enrique Fernández de Larrinoa — [github.com/efdezlarrinoa](https://github.com/efdezlarrinoa)

Proyecto Final de Ciclo (CFGM SMR).
