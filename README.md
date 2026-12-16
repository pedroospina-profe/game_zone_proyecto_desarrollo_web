# game_zone_proyecto_desarrollo_web


# Colocar bien Este proyecto



1.Instalar y abrir XAMPP Control Panel:Requiere PHP y MySQL/MariaDB incluidos en XAMPP.Asegúrate de tener XAMPP instalado en tu equipo. Abre el XAMPP Control Panel e inicia los módulos Apache y MySQL (ambos deben quedar resaltados en verde).

2.Clonar el repositorio dentro de htdocs:Ruta estándar en Windows: C:\xampp\htdocs.Abre una terminal o Git Bash en la carpeta htdocs de tu instalación de XAMPP y clona el repositorio:Bashcd /c/xampp/htdocs
git clone https://github.com/pedroospina-profe/game_zone_proyecto_desarrollo_web.git
Esto creará la carpeta game_zone_proyecto_desarrollo_web dentro de htdocs.

3.Configurar la base de datos en phpMyAdmin:Solo si el proyecto incluye archivos .sql o conexión a MySQL.Abre tu navegador y entra a http://localhost/phpmyadmin.Crea una nueva base de datos (por ejemplo, game_zone) con cotejamiento utf8mb4_general_ci.Si el repositorio contiene un archivo .sql (revisa carpetas como database/, sql/ o la raíz), ve a la pestaña Importar, selecciona el archivo y ejecuta la importación.

4.Ajustar credenciales de conexión (si aplica):Revisa archivos de configuración o .env.Busca archivos de configuración de base de datos en el proyecto (por ejemplo config.php, conexion.php, db.php o .env.example). Configura:Host: localhostUsuario: rootContraseña: "" (vacía por defecto en XAMPP)Base de datos: el nombre que creaste en phpMyAdmin.

5.Abrir el proyecto en el navegador:Accede a la URL local correspondiente a la carpeta del repositorio:Plaintexthttp://localhost/game_zone_proyecto_desarrollo_web/
(Si el punto de entrada está en una subcarpeta como public/ o src/, agrega esa ruta al final, por ejemplo http://localhost/game_zone_proyecto_desarrollo_web/public/).Contenido listo para tu README.mdMarkdown# Game Zone — Proyecto Desarrollo Web

Guía paso a paso para descargar, configurar y ejecutar el proyecto localmente utilizando **XAMPP**.

## Requisitos previos

- [XAMPP](https://www.apachefriends.org/) instalado (incluye **Apache**, **PHP** y **MariaDB / MySQL**).
- [Git](https://git-scm.com/) instalado (opcional si prefieres descargar el `.zip` desde GitHub).
- Navegador web moderno (Chrome, Firefox, Edge).

---

## Instalación y ejecución paso a paso en XAMPP

### 1. Iniciar Apache y MySQL
1. Abre **XAMPP Control Panel**.
2. Haz clic en **Start** junto a **Apache**.
3. Si el proyecto utiliza base de datos, haz clic también en **Start** junto a **MySQL**.

### 2. Clonar el repositorio en `htdocs`
Abre una terminal en el directorio `htdocs` de XAMPP (en Windows suele ser `C:\xampp\htdocs`) y ejecuta:
