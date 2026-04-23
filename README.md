# Identificación de estructura y arquitectura del sistema

## 1. Tipo de arquitectura
El proyecto base utiliza una arquitectura MVC (Modelo-Vista-Controlador), donde:
- **Modelos**: Gestionan la lógica de acceso a datos y reglas de negocio.
- **Vistas**: Presentan la información al usuario (archivos en `views/`).
- **Controladores**: Gestionan la lógica de la aplicación y la interacción entre modelos y vistas (archivos en `controllers/`).

## 2. Módulos o componentes identificados
- **app/config/**: Configuración y utilidades generales (conexión a base de datos, sesiones).
- **app/controllers/**: Lógica de negocio dividida en submódulos:
  - `crudAdministrador/`: Funcionalidades para administradores (gestión de usuarios, animales, adopciones, reportes).
  - `crudAdoptante/`: Funcionalidades para adoptantes (solicitudes, perfil, animales propios).
  - `loginControllers/`: Gestión de autenticación y sesiones.
- **app/models/**: Modelos de datos y lógica de acceso a la base de datos.
- **app/views/**: Vistas para usuarios y administradores, incluyendo menús, dashboards y formularios.
- **public/css/**: Hojas de estilo.

## 3. Propuestas de mejora arquitectónica
- Unificar y centralizar la gestión de rutas y controladores para evitar duplicidad y facilitar el mantenimiento.
- Implementar un sistema de plantillas para las vistas para evitar repetición de código HTML.
- Separar la lógica de validación y sanitización de datos en utilidades independientes.
- Adoptar un autoloading de clases y namespaces para mejorar la organización y escalabilidad.
- Documentar mejor los módulos y funciones clave.
