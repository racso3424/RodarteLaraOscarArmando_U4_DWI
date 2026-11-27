# 📚 Biblioteca DWI — Despliegue de Aplicación Web en contenedores

**Alumno:** Oscar Armando Rodarte Lara
**Materia:** Desarrollo Web Integral — Unidad 4
**Repositorio:** https://github.com/racso3424/RodarteLaraOscarArmando_U4_DWI

Sistema web de **préstamo de libros** para una biblioteca (caso de estudio), desarrollado con
**PHP 8.3 + Laravel 12, Bootstrap 5, HTML y AlertifyJS**, y desplegado con **Docker Compose**
con una infraestructura de nube completa: servidor de aplicaciones, servidor de base de datos,
balanceo de cargas, dominio y certificados SSL.

---

## 1. Caso de estudio

La biblioteca necesita controlar su catálogo, a sus socios y los préstamos de ejemplares.

| Módulo | Funcionalidad |
|---|---|
| **Autenticación** | Inicio/cierre de sesión del bibliotecario (con límite de intentos). |
| **Libros** | CRUD, búsqueda, control de ejemplares totales/disponibles, ISBN único. |
| **Socios** | CRUD, búsqueda, activar/desactivar, matrícula y correo únicos. |
| **Préstamos** | Registrar préstamo (máx. 3 por socio, bloquea si tiene vencidos, plazo ≤ 30 días), registrar devolución, filtros Activos/Vencidos/Devueltos, cálculo de días de retraso. |
| **Panel** | Estadísticas, préstamos vencidos, últimos movimientos y **prueba en vivo del balanceo de cargas**. |

**AlertifyJS** se usa para: notificaciones de éxito/error/advertencia (mensajes flash y errores de validación),
diálogos de confirmación (eliminar, devolver, cerrar sesión) y validación en el cliente.

---

## 2. Arquitectura de la infraestructura

```mermaid
flowchart LR
    U["Usuario / Navegador"] -->|"https://dominio"| DNS["DNS: hosts local o DuckDNS"]
    DNS --> LB["lb - Nginx<br/>Balanceador de cargas<br/>SSL :80 / :443"]
    LB -->|least_conn| A1["app1 - Apache + PHP 8.3<br/>Laravel"]
    LB -->|least_conn| A2["app2 - Apache + PHP 8.3<br/>Laravel"]
    A1 --> DB[("db - MySQL 8<br/>datos + sesiones")]
    A2 --> DB
    CB["certbot<br/>Let's Encrypt"] -. renueva .-> LB
```

| Requisito | Servicio (contenedor) | Implementación |
|---|---|---|
| **Aplicación Web** | `src/` | Laravel 12 + Bootstrap 5 + AlertifyJS |
| **Servidor de aplicaciones** | `app1`, `app2` | `php:8.3-apache` (imagen propia [docker/app/Dockerfile](docker/app/Dockerfile)), OPcache, healthcheck en `/up` |
| **Servidor de base de datos** | `db` | `mysql:8.0` con volumen persistente, red interna **sin acceso desde Internet** |
| **Balanceo de cargas** | `lb` | Nginx `upstream` con `least_conn`, failover (`max_fails`, `proxy_next_upstream`) — [default.conf.template](docker/nginx/templates/default.conf.template) |
| **Configuración de dominio** | `lb` + `duckdns` | Variable `DOMAIN`; local con archivo *hosts*, en la nube con DuckDNS (DNS dinámico gratuito) |
| **Certificados de seguridad** | `lb` + `certbot` | HTTPS TLS 1.2/1.3, redirección 80→443, HSTS. Autofirmado en local, **Let's Encrypt** en producción con renovación automática |
| **Repositorio** | GitHub | Este repositorio |

**Sesiones compartidas:** como hay dos servidores de aplicaciones, las sesiones y la caché de Laravel se guardan en MySQL
(`SESSION_DRIVER=database`), así el usuario no pierde su sesión aunque el balanceador lo envíe a otro nodo.
Además, el registro de préstamos usa `lockForUpdate()` para evitar que dos nodos presten el mismo ejemplar a la vez.

### Estructura del repositorio

```
├── docker-compose.yml          # Orquestación de toda la infraestructura
├── .env.example                # Variables (dominio, claves, BD)
├── docker/
│   ├── app/                    # Servidor de aplicaciones (Dockerfile, Apache, PHP, entrypoint)
│   └── nginx/                  # Balanceador + SSL (Dockerfile, plantilla, script de certificado)
├── scripts/init-letsencrypt.sh # Obtiene el certificado real de Let's Encrypt
└── src/                        # Aplicación Laravel (caso de estudio Biblioteca)
```

---

## 3. Despliegue local (Docker Desktop)

**Requisitos:** Docker Desktop y Git.

```bash
git clone https://github.com/racso3424/RodarteLaraOscarArmando_U4_DWI.git
cd RodarteLaraOscarArmando_U4_DWI
cp .env.example .env            # en PowerShell: Copy-Item .env.example .env
```

1. **Generar la APP_KEY** y pegarla en `.env`:
   ```bash
   docker run --rm php:8.3-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
   ```
2. **Configurar el dominio local.** Abrir como administrador `C:\Windows\System32\drivers\etc\hosts`
   (Linux/Mac: `/etc/hosts`) y agregar:
   ```
   127.0.0.1   biblioteca.local
   ```
3. **Levantar la infraestructura:**
   ```bash
   docker compose up -d --build
   docker compose ps           # todos deben aparecer "healthy" / "running"
   ```
4. Abrir **https://biblioteca.local** → aceptar el aviso del certificado autofirmado
   → iniciar sesión con `admin@biblioteca.com` / `password`.

> Si los puertos 80/443 están ocupados (p. ej. Apache de XAMPP), detén XAMPP o cambia
> `HTTP_PORT=8080` y `HTTPS_PORT=8443` en `.env` y entra a `https://biblioteca.local:8443`.

---

## 4. Despliegue en la nube (AWS EC2, Azure VM, Google Compute Engine o DigitalOcean)

1. **Crear la máquina virtual** (Ubuntu 22.04/24.04, 1 vCPU / 2 GB RAM es suficiente) y abrir en el
   firewall / grupo de seguridad los puertos **22, 80 y 443**.
2. **Instalar Docker** en la VM:
   ```bash
   curl -fsSL https://get.docker.com | sudo sh
   sudo usermod -aG docker $USER && newgrp docker
   ```
3. **Configurar el dominio (DuckDNS, gratuito):**
   - Entrar a https://www.duckdns.org, iniciar sesión y crear un subdominio, p. ej. `biblioteca-oscar`.
   - Asignarle la **IP pública** de la VM y copiar el *token*.
4. **Clonar y configurar:**
   ```bash
   git clone https://github.com/racso3424/RodarteLaraOscarArmando_U4_DWI.git
   cd RodarteLaraOscarArmando_U4_DWI
   cp .env.example .env && nano .env
   ```
   ```ini
   DOMAIN=biblioteca-oscar.duckdns.org
   APP_KEY=base64:....
   DB_PASSWORD=una-contraseña-segura
   DB_ROOT_PASSWORD=otra-contraseña-segura
   LETSENCRYPT_EMAIL=tu-correo@ejemplo.com
   DUCKDNS_SUBDOMAIN=biblioteca-oscar
   DUCKDNS_TOKEN=tu-token-de-duckdns
   ```
5. **Desplegar y obtener el certificado SSL de Let's Encrypt:**
   ```bash
   sh scripts/init-letsencrypt.sh
   ```
   El script levanta todos los contenedores (perfil `prod`: incluye `certbot` y `duckdns`),
   solicita el certificado real y recarga Nginx. Certbot lo renueva automáticamente cada 12 h
   y Nginx se recarga cada 6 h.
6. Abrir **https://biblioteca-oscar.duckdns.org** 🔒

---

## 5. Verificación de la infraestructura

```bash
# Estado de los contenedores
docker compose ps

# Balanceo de cargas: las respuestas alternan entre app1 y app2
for i in 1 2 3 4 5 6; do curl -sk https://biblioteca.local/servidor; echo; done

# Cabeceras: nodo que respondió, HSTS, etc.
curl -skI https://biblioteca.local/login

# Redirección HTTP -> HTTPS
curl -sI http://biblioteca.local

# Certificado
openssl s_client -connect biblioteca.local:443 -servername biblioteca.local </dev/null | openssl x509 -noout -subject -dates

# Tolerancia a fallos: apagar un nodo y la app sigue respondiendo
docker compose stop app2
curl -sk https://biblioteca.local/servidor     # responde app1
docker compose start app2

# Consultar la base de datos
docker compose exec db mysql -u biblioteca -p biblioteca -e "SELECT titulo, ejemplares_disponibles FROM libros;"
```

En la aplicación, el **panel de inicio** tiene el botón **"Probar balanceo de cargas"** que hace 6 peticiones
y muestra (con AlertifyJS) cuántas atendió cada servidor. El pie de página también indica el nodo que generó cada página.

### Comandos útiles

| Acción | Comando |
|---|---|
| Ver logs | `docker compose logs -f app1 app2 lb` |
| Reconstruir tras cambios | `docker compose up -d --build` |
| Detener | `docker compose down` |
| Borrar todo (incluye BD) | `docker compose down -v` |
| Artisan | `docker compose exec app1 php artisan migrate:status` |

---

## 6. Tecnologías

PHP 8.3 · Laravel 12 · MySQL 8 · Apache 2.4 · Nginx 1.27 · Docker / Docker Compose ·
Let's Encrypt (Certbot) · DuckDNS · Bootstrap 5.3 · Bootstrap Icons · AlertifyJS 1.14
