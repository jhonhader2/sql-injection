# Proyecto: Análisis de Vulnerabilidades SQL Injection

Proyecto educativo desarrollado para la **Especialización en Desarrollo de Software** de la **Universidad Minuto de Dios - UNIMINUTO**, como parte de la electiva **Seguridad en Aplicaciones Web - Semana 3**.

## 📋 Descripción

Este proyecto implementa un sistema de autenticación web con dos versiones:
- **Versión vulnerable**: Demuestra vulnerabilidades de inyección SQL
- **Versión protegida**: Implementa medidas de seguridad con prepared statements

El objetivo es analizar, identificar y explotar vulnerabilidades SQL Injection, así como implementar estrategias de mitigación.

## 🚀 Instalación y Configuración

### Requisitos Previos
- Servidor web local (Laragon, XAMPP, WAMP, etc.)
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Navegador web moderno

### Pasos de Instalación

1. **Clonar o descargar el proyecto**
   ```bash
   git clone https://github.com/jhonhader2/sql-injection.git
   cd sql-injection
   ```

2. **Configurar el servidor web**
   - Colocar el proyecto en la carpeta `www` o `htdocs` según tu servidor
   - Asegurar que el servidor web y MySQL estén ejecutándose

3. **Crear la base de datos**
   - Abrir phpMyAdmin: `http://localhost/phpmyadmin`
   - Importar el archivo `sql/crear_base_datos.sql`
   - O ejecutar desde la línea de comandos:
     ```bash
     mysql -u root -p < sql/crear_base_datos.sql
     ```

4. **Verificar la configuración**
   - Acceder a: `http://localhost/injection/`
   - Deberías ver la página de entrada con opciones para ambas versiones

## 📁 Estructura del Proyecto

```
injection/
├── index.php                 # Página de entrada principal
├── README.md                 # Este archivo
├── vulnerable/              # Versión vulnerable
│   ├── index.php            # Formulario de acceso vulnerable
│   ├── validar.php          # Validación vulnerable (SQL Injection)
│   └── conexion.php         # Configuración de conexión
├── no_vulnerable/           # Versión protegida
│   ├── index.php            # Formulario de acceso protegido
│   ├── validar.php          # Validación protegida (Prepared Statements)
│   └── conexion.php         # Configuración de conexión
├── sql/                     # Scripts de base de datos
│   └── crear_base_datos.sql # Script SQL para crear BD y usuarios
└── docs/                    # Documentación complementaria
    ├── GUIA_INFORME.md      # Guía para el informe (Markdown)
    ├── GUIA_INFORME.html    # Guía para el informe (HTML)
    └── sem3_acti_desc.pdf   # Descripción oficial de la actividad
```

## 🔧 Configuración de Base de Datos

### Archivo: `sql/crear_base_datos.sql`

Este script crea:
- Base de datos: `seguridadaccesos`
- Tabla: `accesos` con campos `id`, `usuario`, `clave`
- Usuarios de prueba:
  - `admin` / `admin123`
  - `usuario` / `password123`
  - `test` / `test123`
  - `demo` / `demo123`

### Configuración de Conexión

Los archivos `conexion.php` en ambas carpetas contienen:
```php
$server = "localhost";
$user   = "root";
$pass   = "";  // Ajustar según tu configuración
$db     = "seguridadaccesos";
```

**Nota:** Ajusta las credenciales según tu configuración de MySQL.

## 🎯 Uso del Proyecto

### Acceso a las Versiones

1. **Página Principal**
   - URL: `http://localhost/injection/`
   - Permite elegir entre versión vulnerable y protegida

2. **Versión Vulnerable**
   - URL: `http://localhost/injection/vulnerable/index.php`
   - Incluye detección automática de tipos de inyección SQL
   - Muestra información educativa sobre la vulnerabilidad explotada

3. **Versión Protegida**
   - URL: `http://localhost/injection/no_vulnerable/index.php`
   - Implementa prepared statements
   - Bloquea intentos de inyección SQL

### Pruebas de Inyección SQL

#### Payloads Recomendados (Versión Vulnerable)

1. `admin' OR '1'='1'#` - Bypass con OR y comentario (siempre funciona)
2. `' OR 1=1#` - Bypass simple (siempre funciona)
3. `admin'#` - Solo comentario (requiere que el usuario "admin" exista)

**Nota:** Para una lista completa de payloads y explicaciones detalladas, consulta la [Guía del Informe](docs/GUIA_INFORME.md#payloads-para-pruebas).

#### Verificación de Protección

Los mismos payloads **NO deben funcionar** en la versión protegida (`no_vulnerable/`). Esto demuestra la efectividad de los prepared statements.

## 🔍 Funcionalidades

### Detección Automática de Vulnerabilidades

El sistema `vulnerable/validar.php` detecta automáticamente 5 tipos de inyección SQL y muestra información educativa detallada mediante SweetAlert2. Para más información, consulta la [Guía del Informe](docs/GUIA_INFORME.md).

### Página Informativa

Al acceder directamente a `vulnerable/validar.php` (sin POST), se muestra información educativa sobre la vulnerabilidad, ubicación del código y payloads de prueba recomendados.

## 📚 Documentación

Para información detallada sobre cómo elaborar el informe académico, consulta:

- **[Guía del Informe (Markdown)](docs/GUIA_INFORME.md)**: Guía completa para elaborar el informe académico
- **[Guía del Informe (HTML)](docs/GUIA_INFORME.html)**: Versión HTML optimizada para impresión/PDF
- **[Descripción de la Actividad](docs/sem3_acti_desc.pdf)**: Descripción oficial de la actividad

Las guías incluyen:
- Estructura completa del informe (9 secciones)
- Payloads de prueba documentados
- Estrategias de mitigación
- Referencias bibliográficas en APA
- Checklist de evidencias

## 🛡️ Medidas de Seguridad Implementadas

### Versión Protegida (`no_vulnerable/`)

1. **Prepared Statements**: Previene inyección SQL
2. **Validación de entrada**: Verificación de datos POST
3. **Manejo de errores**: Try-catch para errores de conexión
4. **Principio de menor privilegio**: Usuario de BD con permisos mínimos (recomendado)

## ⚠️ Advertencia

Este proyecto es **exclusivamente para fines educativos**. Las vulnerabilidades están implementadas intencionalmente para:
- Aprender sobre seguridad web
- Identificar vulnerabilidades SQL Injection
- Implementar medidas de mitigación
- Elaborar informes académicos

**NO usar en producción ni para actividades maliciosas.**

## 👥 Autores

- **Mario David Poveda Cely**
- **Jhon Hader Rodriguez Perdomo**

**Programa**: Especialización en Desarrollo de Software  
**Universidad**: Universidad Minuto de Dios - UNIMINUTO  
**Asignatura**: Seguridad en Aplicaciones Web  
**Semana**: 3

## 🔗 Repositorio

- **GitHub**: [https://github.com/jhonhader2/sql-injection.git](https://github.com/jhonhader2/sql-injection.git)

## 📄 Licencia

Este proyecto es de uso educativo. Todos los derechos reservados.

## 🔗 Recursos

- [OWASP SQL Injection](https://owasp.org/www-community/attacks/SQL_Injection)
- [PHP Prepared Statements](https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 📝 Notas de Desarrollo

- Framework CSS: Bootstrap 5
- Librería de alertas: SweetAlert2
- Lenguaje: PHP 7.4+
- Base de datos: MySQL 5.7+

---

**Proyecto desarrollado con fines educativos para la Universidad Minuto de Dios - UNIMINUTO**

