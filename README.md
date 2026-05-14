# Contenido

Proyecto en etapa inicial / incompleto. Solo tiene estructura base de Laravel.

## 📋 Información General

- **Estado:** ⚠️ Incompleto / En construcción

## 🛠️ Stack (detectado)

- **Base:** Laravel (PHP) — solo tiene `app/` y `composer.phar`
- La estructura está muy incipiente, sin `.env`, sin migraciones visibles

## 🚀 Para retomar el proyecto

```bash
cd C:\xampp\htdocs\Contenido

# Si tiene composer.json, instalar deps:
composer install

# Crear .env y configurar BD
copy .env.example .env
# Editar .env con credenciales locales

php artisan key:generate
php artisan migrate
php artisan serve
```

## ⚠️ Notas

- No hay información suficiente para saber el propósito de este proyecto
- Revisar carpeta `app/` para entender la lógica de negocio planeada

## 👤 Autor: Gastón Sterenberg
