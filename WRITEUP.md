# WRITEUP — UniPortal CTF

> ⚠️ **SPOILERS**: este documento contiene la solución completa del reto.

El reto se resuelve con una metodología de caja negra progresiva en cuatro fases.

## Fase 1 — Reconocimiento y fuga de información

Partiendo de las credenciales de alumno, un fuzzing de directorios sobre el servidor revela
un directorio de desarrollo oculto:

```
/dev/backups/
```

Dentro, `dev_notes.html` contiene una nota del equipo de IT con el **UUID de un docente dado de
baja** (Héctor Vargas): `550e8400-e29b-41d4-a716-446655440000`.

`robots.txt` ayuda a orientar el reconocimiento, al listar rutas como `/admin/`, `/includes/` y
`/dev/backups/`.

## Fase 2 — Falsificación de identidad (JWT spoofing)

El portal de alumnos guarda la sesión en una cookie `auth_token` con un **JSON Web Token**.
La firma (HS256) usa un **secreto débil** que se obtiene por diccionario, por ejemplo con
Hashcat (modo 16500):

```bash
hashcat -m 16500 token.jwt /ruta/a/rockyou.txt
```

El secreto resultante es `kobebryant`.

Con el secreto y el UUID del exprofesor obtenido en la fase anterior, se forja un token nuevo
con `"rol": "Docente"` y el UUID de Héctor Vargas, y se accede al **panel docente**.

## Fase 3 — SQL Injection en el buscador

El buscador de alumnos del panel (`/admin/panel.php?busqueda=`) concatena la entrada en la
consulta SQL. El reto incluye un WAF (`includes/waf.php`) como capa adicional. Es una
inyección explotable de forma manual o con SQLmap:

```bash
sqlmap -u "http://127.0.0.1:8080/admin/panel.php?busqueda=test" \
  --cookie="auth_token=<token_forjado>" --dump -T profesores
```

Así se vuelca la tabla `profesores` y se obtiene la contraseña en claro del **Dr. Arturo Gómez**
(departamento de Ciberseguridad): `PwoassrdSuperSegura123!`.

## Fase 4 — Control de acceso y explotación final

El panel solo permite modificar actas a los docentes del departamento de Ciberseguridad (ID 3).
El token forjado de Héctor Vargas pertenece a otro departamento, así que se inicia sesión como
el **Dr. Arturo Gómez** con la contraseña obtenida en la fase 3.

Ya con un docente autorizado, se modifica una calificación desde el panel y se obtiene la flag:

```
FLAG{Pr1v1l3g3_3sc4l4t10n_M4st3r}
```

## Resumen de vulnerabilidades y mitigaciones

| # | Vulnerabilidad | Causa | Mitigación |
|---|----------------|-------|------------|
| 1 | Fuga de información | Backups y notas internas accesibles desde la web | Sacar los backups del *webroot*; no exponer rutas internas en `robots.txt` |
| 2 | JWT con secreto débil | Secreto adivinable por diccionario (`kobebryant`) | Secreto largo y aleatorio; rotación de claves; validar `exp` y revocar sesiones de bajas |
| 3 | SQL Injection | Concatenación directa de la entrada en la consulta | Consultas parametrizadas (*prepared statements*); no confiar en un WAF como única defensa |
| 4 | Control de acceso roto | Autorización que se puede burlar reusando credenciales | Comprobar permisos en servidor en cada acción; principio de mínimo privilegio |

## Autor

Enrique Fernández de Larrinoa — Proyecto Final de Ciclo (CFGM SMR).
