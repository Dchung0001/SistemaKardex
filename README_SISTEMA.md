# Sistema de Gestión de Almacén y Producción

Este sistema permite la gestión empresarial de almacenes y producción mediante fórmulas.

## Requisitos
- PHP 8.2+
- Composer
- MySQL

## Instalación rápida
1. `CREATE DATABASE kardex_db;`
2. `php artisan migrate`
3. `php artisan db:seed`
4. `php artisan serve`

## Funcionalidades
- CRUD de Productos e Insumos
- Gestión de Almacenes
- Definición de Fórmulas Dinámicas
- Órdenes de Producción con validación de Stock
- Kardex (Movimientos de Inventario)
- Reportes de Consumo y Stock
