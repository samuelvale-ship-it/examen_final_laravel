# 🧩 Backend - Sistema de Gestión de Empleados (Laravel 10)

## 👨‍💻 Proyecto desarrollado por
*Samuel Vale*  
Universidad Adventista de Bolivia (UAB)  
Carrera: Ingeniería en Sistemas  
Gestión: 2025

---

## 🚀 Descripción del Proyecto
Este proyecto constituye el *backend del examen práctico final* de la asignatura de Tecnologías de Internet.  
Fue desarrollado con *Laravel 10* y *MySQL*, exponiendo una API RESTful para gestionar empleados (crear, listar y eliminar).  
El frontend fue implementado en *Angular 16*, el cual consume los endpoints generados en este servidor.

---

## ⚙️ Tecnologías utilizadas
- PHP 8.1
- Laravel 10.x
- Composer 2.x
- MySQL 8.x
- XAMPP (servidor local)
- Postman (para pruebas iniciales)

---

## 📂 Estructura del proyecto
app/
├── Http/
│ └── Controllers/
│ └── EmpleadoController.php
├── Models/
│ └── Empleado.php
database/
├── migrations/
│ └── 2025_10_30_create_empleados_table.php
├── seeders/
│ └── EmpleadoSeeder.php
routes/
└── api.php
⚠️ Problemas encontrados y soluciones
| 🐞 **Problema**                                                          | ⚙️ **Causa**                                    | ✅ **Solución aplicada**                                          |
| ------------------------------------------------------------------------ | ----------------------------------------------- | ---------------------------------------------------------------- |
| `php` no se reconocía como comando                                       | PATH de PHP no configurado                      | Se agregó la ruta de **XAMPP (php.exe)** al **PATH** del sistema |
| Error **403 “Forbidden”** en phpMyAdmin                                  | Configuración de permisos Apache en **Laragon** | Se migró el entorno a **XAMPP**, donde funcionó correctamente    |
| `Integrity constraint violation (Duplicate entry)` al ejecutar *seeders* | Datos duplicados en `empleados_email_unique`    | Se vació la tabla y se controló el **seeding**                   |
| Error **CORS** con Angular                                               | Falta de configuración en `config/cors.php`     | Se permitió acceso global `'allowed_origins' => ['*']'`          |
