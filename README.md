# ToyCar Store - Desarrollo de Tienda en Línea con WordPress y WooCommerce

## Datos del Estudiante
* **Nombre:** Jonathan Vergara Navarro
* **Materia:** Desarrollo de Sitios Web
* **Profesor:** M.C. Luis Yael Méndez Sánchez
* **Periodo:** Otoño 2025

---

## 📋 Descripción del Proyecto
Este repositorio contiene el código fuente y la base de datos de **ToyCar Store**, una aplicación web de comercio electrónico completamente funcional. El proyecto fue desarrollado utilizando el CMS **WordPress** en su versión más reciente, integrando **WooCommerce** para la gestión de la tienda.

El sitio implementa prácticas profesionales de desarrollo web, incluyendo:
* Diseño responsivo y personalizado con **Elementor** y tema **Astra**.
* Gestión avanzada de productos (simples y variables).
* Configuración de zonas de envío y pasarelas de pago.
* Optimización SEO técnica (Meta-títulos, sitemaps).
* Seguridad y protección contra SPAM.

## 🏎️ Tema Elegido: ToyCar Store
Para este proyecto se eligió el dominio de una **Juguetería especializada en vehículos a escala, sets, pistas y a control remoto**.

## ⚙️ Pasos para ejecutar el sitio en local

Para visualizar este proyecto en tu computadora, sigue estos pasos:

### 1. Requisitos Previos
* Tener instalado **XAMPP**, Laragon o LocalWP.
* Servidor Apache y MySQL iniciados.

### 2. Instalación de Archivos
1.  Descarga este repositorio o clónalo:
    ```bash
    git clone [https://github.com/JohnDave06/toycar-store.git](https://github.com/JohnDave06/toycar-store.git)
    ```
2.  Copia todos los archivos de la carpeta descargada dentro de tu directorio de servidor local.

### 3. Importación de la Base de Datos
1.  Abre **phpMyAdmin** en tu navegador (`http://localhost/phpmyadmin`).
2.  Crea una nueva base de datos vacía (ejemplo: `toycar_db`).
3.  Ve a la pestaña **Importar**.
4.  Selecciona el archivo `.sql` que se encuentra en la carpeta de Base de datos y ejecuta la importación.

### 4. Conexión y Configuración
1.  Abre el archivo `wp-config.php` que está en la carpeta del proyecto.
2.  Localiza las configuraciones de base de datos y ajústalas según tus credenciales locales:
    ```php
    define( 'DB_NAME', 'bd_makeupstore' ); 
    define( 'DB_USER', 'root' );   
    define( 'DB_PASSWORD', '' );  
    ```
3.  **Nota Importante:** Si la URL del sitio cambia (por ejemplo, de `localhost/makeupstore` a `localhost/toycarstore`, deberás actualizar las URLs en la base de datos usando un script de reemplazo o mediante WP-CLI.
