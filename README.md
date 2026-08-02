# 🌴 Sistema de Catálogo Turístico de El Salvador

Aplicación web desarrollada en Laravel para explorar lugares turísticos de El Salvador mediante un catálogo dinámico basado en archivos JSON. El proyecto está pensado para comprender el patrón MVC, la lectura de datos desde archivos externos y la navegación entre vistas en una aplicación PHP moderna.

## 🚀 Características

- Listado de destinos turísticos disponibles
- Visualización del detalle de cada lugar
- Información clave como departamento, categoría, precio y descripción
- Formulario de contacto para solicitar más información
- Uso de archivos JSON como fuente de datos de prueba
- Estructura MVC clara y organizada en Laravel

## 🛠️ Tecnologías utilizadas

- PHP 8.x
- Laravel 12
- Blade Templates
- JSON como almacenamiento de datos de prueba
- HTML, CSS y PHP
- Composer

## 📁 Estructura del proyecto

- `app/Http/Controllers/DestinationController.php`: controlador principal para listar, mostrar y procesar formularios
- `app/Models/Destination.php`: modelo encargado de leer y buscar datos desde el archivo JSON
- `resources/views/destinations/`: vistas Blade del catálogo, detalle y contacto
- `routes/web.php`: definición de rutas principales de la aplicación
- `storage/app/destinations.json`: archivo JSON con los datos iniciales de prueba

## ⚙️ Requisitos previos

- PHP 8.2 o superior
- Composer instalado
- Servidor local o entorno de ejecución compatible con Laravel, como:
  - PHP built-in server
  - XAMPP
  - Laragon
  - Docker

## ▶️ Instalación y configuración

1. Clona o descarga este repositorio.
2. Accede a la carpeta del proyecto:

```bash
cd tourist-catalog
```

3. Instala las dependencias de Laravel:

```bash
composer install
```

4. Copia el archivo de entorno de ejemplo:

```bash
cp .env.example .env
```

5. Genera la clave de la aplicación:

```bash
php artisan key:generate
```

6. Inicia el servidor local:

```bash
php artisan serve
```

7. Abre la aplicación en tu navegador:

```text
http://127.0.0.1:8000/
```

## 🗂️ Archivos JSON de prueba

El archivo principal de datos es:

- `storage/app/destinations.json`

Contiene una colección de destinos turísticos con campos como:

- `title`
- `slug`
- `department`
- `category`
- `price`
- `description`
- `highlights`

## 🧭 Flujo MVC implementado

El flujo del proyecto se organiza de la siguiente forma:

1. La ruta definida en `routes/web.php` recibe la solicitud del usuario.
2. El `DestinationController` procesa la petición y decide qué vista mostrar o qué acción ejecutar.
3. El modelo `Destination` accede al archivo JSON y retorna la información necesaria.
4. La vista Blade renderiza la interfaz con los datos obtenidos.

Este flujo permite observar de manera clara cómo las solicitudes pasan entre las capas de una aplicación Laravel.

## ✨ Funcionalidades disponibles

- Ver el catálogo completo de destinos turísticos
- Consultar el detalle completo de cada destino
- Identificar el departamento, categoría y precio de cada lugar
- Enviar una solicitud de información desde el formulario de contacto
- Guardar las solicitudes de contacto en un archivo JSON local

## 📸 Capturas de pantalla

Las capturas del sistema funcionando se encuentran en la carpeta `capturas/` y pueden consultarse en el repositorio:

### Inicio

![Inicio](capturas/inicio.png)

### Detalle del destino

![Detalle](capturas/detalle.png)

### Formulario de contacto

![Contacto](capturas/contacto.png)

## 🧪 Verificación rápida

Puedes comprobar que la aplicación funciona correctamente ejecutando:

```bash
php artisan route:list
```

Y luego iniciar el servidor con:

```bash
php artisan serve
```

## 📝 Notas

- El proyecto está pensado como una pequeña aplicación educativa para practicar Laravel y MVC.
- El uso de JSON permite entender cómo trabajar con estructuras de datos externas sin necesidad de una base de datos.
- Está diseñado para ser una base simple, clara y didáctica para entregar como actividad académica.
