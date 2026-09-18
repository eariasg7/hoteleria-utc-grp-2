## Cómo levantar el proyecto

### Opción A: Con Docker

1. Instalar Docker Desktop
2. Clonar el repo
3. Ejecutar:
   ```bash
   docker compose up -d
   ```
4. url http://localhost/hoteleria-utc-grp-2

### Opción B: Con XAMPP

1. Instalar XAMPP desde https://www.apachefriends.org
2. Copiar la carpeta `hoteleria-utc-grp-2/` de este repo dentro de `C:\xampp\htdocs\`
3. Abrir phpMyAdmin (http://localhost/phpmyadmin), crear una base de datos llamada `midb`
4. Importar el archivo `init.sql` en esa base de datos
5. Abrir http://localhost/hoteleria-utc-grp-2