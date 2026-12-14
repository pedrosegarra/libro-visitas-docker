# Libro de visitas con Docker

Un libro de visitas en PHP con dos contenedores:

- **web**: Nginx, publica la aplicación en el puerto 8080.
- **app**: PHP-FPM, con una imagen propia hecha con `docker/app/Dockerfile`.

Los mensajes se guardan en una base de datos SQLite dentro del volumen `datos`.

## Qué necesitas

- Git.
- Docker con el plugin Compose (en Linux, Docker Engine; en Windows o macOS, Docker Desktop).

## Ponerlo en marcha desde cero

```bash
# 1. Clona tu repositorio (cambia TU-USUARIO por tu usuario de GitHub)
git clone https://github.com/TU-USUARIO/libro-visitas-docker.git
cd libro-visitas-docker

# 2. Crea tu configuración local y cambia el título si quieres
cp .env.example .env
nano .env

# 3. Arranca y comprueba que hay dos contenedores en marcha
docker compose up -d --build
docker compose ps
```

Abre <http://localhost:8080> en el navegador.

## Trabajo diario

```bash
git pull                 # trae lo último
# ... trabajas ...
git add .
git commit -m "Explica aquí el cambio"
git push                 # si pide contraseña, pega tu token de GitHub
```

La primera vez en un equipo, Git puede pedirte quién eres:

```bash
git config --global user.name "Tu Nombre"
git config --global user.email "tu-correo@example.com"
```

## Parar

```bash
docker compose down      # borra los contenedores; los mensajes siguen en el volumen
docker compose down -v   # borra también el volumen: se pierden los mensajes
```

## Qué viaja con el repositorio

| Viaja | No viaja |
|---|---|
| El código, `compose.yaml`, el `Dockerfile`, `nginx.conf` y el `.env.example` | El `.env` (está en el `.gitignore`) |
| Los mensajes de ejemplo, porque los crea el código | Los mensajes que escribes, porque viven en el volumen de cada equipo |
