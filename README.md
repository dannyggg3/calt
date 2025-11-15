# CALT - Sistema de Gestión de Laboratorio de Ensayos

## 📋 Descripción

Sistema web para gestión integral de laboratorio de pruebas y ensayos de materiales (CALTU - Ambato, Ecuador). Administra solicitudes de pruebas, clientes, empresas, servicios de ensayo y generación de reportes PDF. Diseñado para laboratorios que realizan pruebas de resistencia, abrasamiento, flexión y solidez de materiales.

## 🛠️ Stack Tecnológico

- **PHP** + MySQL + Composer
- **MPDF 7.1** - Generación de PDFs
- **Bootstrap 3** + jQuery + DataTables
- **tavo1987/ec-validador-cedula-ruc** - Validación Ecuador

## 🏗️ Arquitectura MVC

```
modelos/     → 16 clases (Solicitud, Usuario, Cliente, etc.)
vistas/      → 22 páginas + 17 scripts JS
ajax/        → 16 controladores
config/      → Conexión BD + constantes
reportes/    → 6 generadores PDF
```

## ✨ Características

### 📝 Gestión de Solicitudes
- Creación de solicitudes de ensayo
- Asignación a delegados (laboratoristas)
- Desglose de servicios por solicitud
- Estados de procesamiento

### 👥 Gestión
- Usuarios con permisos
- Clientes (validación RUC)
- Empresas
- Laboratorios
- Servicios/Métodos de ensayo

### 🧪 Tipos de Ensayos
- Resistencia a la flexión
- Resistencia a la abrasión
- Resistencia a la solidez
- Abrasamiento de suela

### 📄 Reportes PDF
- Reportes de solicitudes
- Órdenes de trabajo
- Reportes de ensayos con mPDF

## 🔧 Instalación

```bash
# 1. Clonar
git clone https://github.com/dannyggg3/calt.git
cd calt

# 2. Composer
composer install

# 3. Configurar BD en config/global.php

# 4. Importar BD
mysql -u root -p < db/db_caltu.sql

# 5. Configurar servidor
# DocumentRoot: /ruta/calt
```

## 📊 Estadísticas

- Modelos: 16
- Controladores: 16
- Vistas: 22
- Reportes PDF: 6
- Scripts JS: 17

## 👤 Autor

**dannyggg3** - [@dannyggg3](https://github.com/dannyggg3)
