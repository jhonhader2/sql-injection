# Guía para el Informe de Inyección SQL

> **Nota:** Esta guía complementa el [README.md](../README.md) del proyecto. Para información sobre instalación y uso básico, consulta el README principal.

## Estructura del Informe (2 puntos)

### 1. Introducción
- Contexto sobre seguridad web
- Importancia de la inyección SQL
- Objetivos del informe

### 2. Marco Teórico
- ¿Qué es la inyección SQL?
- Tipos de inyección SQL
- Impacto en las organizaciones
- Referencias bibliográficas (APA)

### 3. Metodología
- Descripción del entorno de prueba
  - Servidor local: Laragon/XAMPP
  - Base de datos: MySQL
  - Lenguaje: PHP
  - Estructura del proyecto:
    - `vulnerable/` - Versión con vulnerabilidad SQL
    - `no_vulnerable/` - Versión protegida con prepared statements
- Configuración inicial
  - **Importante:** Ejecutar el script `sql/crear_base_datos.sql` en phpMyAdmin o MySQL para crear la base de datos y usuarios de prueba
  - El script crea la base de datos `seguridadaccesos`, la tabla `accesos` e inserta usuarios de prueba:
    - `admin` / `admin123`
    - `usuario` / `password123`
    - `test` / `test123`
    - `demo` / `demo123`
  - **Sin estos usuarios, algunas pruebas (como `admin'#`) no funcionarán**
- Herramientas utilizadas
  - Navegador web (Chrome/Firefox)
  - Editor de código (para revisar código fuente)
  - phpMyAdmin (para verificar la base de datos y ejecutar el script SQL)
- Fases de prueba (identificación y explotación)
  - Acceso a versión vulnerable: `http://localhost/injection/vulnerable/index.php`
  - Acceso a versión protegida: `http://localhost/injection/no_vulnerable/index.php`

### 4. Resultados - Fase de Identificación
**Evidencias a incluir:**
- Capturas de pantalla del código vulnerable (`vulnerable/validar.php`)
- Explicación de la vulnerabilidad encontrada
- Línea de código específica donde está el problema
- Acceso a la versión vulnerable: `http://localhost/injection/vulnerable/index.php`
- **NUEVO:** Acceso directo a información de vulnerabilidad: `http://localhost/injection/vulnerable/validar.php` (sin POST)

**Ejemplo de vulnerabilidad identificada:**
```php
// Línea 87 de vulnerable/validar.php
$sql = "SELECT * FROM accesos WHERE usuario = '$usuario' AND clave = '$clave'";
```
**Problema:** Concatenación directa de variables sin sanitización. Las variables `$usuario` y `$clave` se insertan directamente en la consulta SQL sin validación ni escape, permitiendo la inyección de código SQL malicioso.

**Ubicación exacta:** `vulnerable/validar.php`, línea 87

**Funcionalidad educativa:**
El sistema detecta automáticamente el tipo de inyección SQL utilizada y muestra información detallada:
- Tipo de vulnerabilidad explotada
- Detalles técnicos de cómo funciona
- Payload exacto utilizado
- Consulta SQL resultante

### 5. Resultados - Fase de Explotación
**Pruebas a realizar y documentar:**

#### Prueba 1: Bypass de autenticación con comentario #
**Payload:** `admin' OR '1'='1'#`
- Usuario: `admin' OR '1'='1'#`
- Contraseña: `cualquiercosa`
- **Resultado esperado:** Acceso permitido sin credenciales válidas
- **Tipo detectado:** "SQL Injection - Bypass de autenticación (OR-based con comentario)"
- **Explicación:** El `#` comenta el resto de la consulta, ignorando la validación de la contraseña. La condición `'1'='1'` siempre es verdadera.
- **Captura:** Mostrar el mensaje de éxito con SweetAlert2 que incluye:
  - Tipo de vulnerabilidad detectada
  - Detalles técnicos
  - Payload usado
  - Consulta SQL resultante

#### Prueba 2: Bypass simple con OR
**Payload:** `' OR 1=1#`
- Usuario: `' OR 1=1#`
- Contraseña: `cualquiercosa`
- **Resultado:** Bypass completo - la condición `1=1` siempre es verdadera
- **Tipo detectado:** "SQL Injection - Bypass de autenticación (OR-based)"
- **Explicación:** Cierra la comilla del usuario, agrega condición siempre verdadera y comenta el resto

#### Prueba 3: Bypass con comentario -- (requiere espacio)
**Payload:** `admin' OR '1'='1' -- ` (nota: espacio después de --)
- Usuario: `admin' OR '1'='1' -- `
- Contraseña: `cualquiercosa`
- **Resultado:** Bypass completo
- **Tipo detectado:** "SQL Injection - Bypass de autenticación (OR-based con comentario)"
- **Nota:** En MySQL, el comentario `--` requiere un espacio después para funcionar

#### Prueba 4: Union-based injection
**Payload:** `' UNION SELECT NULL, NULL, NULL#`
- Usuario: `' UNION SELECT NULL, NULL, NULL#`
- Contraseña: `cualquiercosa`
- **Tipo detectado:** "SQL Injection - Union-based injection"
- **Explicación:** Se intenta usar UNION SELECT para extraer información adicional o combinar resultados de múltiples consultas

#### Prueba 5: Solo comentario SQL
**Payload:** `admin'#`
- Usuario: `admin'#`
- Contraseña: `cualquiercosa`
- **Tipo detectado:** "SQL Injection - Comentario SQL"
- **Explicación:** El comentario `#` ignora toda la validación de contraseña. El sistema detecta el comentario y ejecuta solo la parte del usuario: `SELECT * FROM accesos WHERE usuario = 'admin'`
- **Nota importante:** Para que este payload funcione, debe existir un usuario llamado "admin" en la tabla `accesos`. Si el usuario no existe, el acceso será denegado aunque la inyección SQL funcione técnicamente.

**Evidencias requeridas:**
- Capturas de pantalla de cada prueba
- URL con los parámetros inyectados
- Respuesta del sistema con detección automática del tipo de vulnerabilidad
- Explicación técnica de cada payload
- **Captura del mensaje SweetAlert2** que muestra:
  - Tipo de vulnerabilidad detectada automáticamente
  - Detalles técnicos
  - Payload exacto utilizado
  - Consulta SQL resultante

**Tipos de vulnerabilidades detectadas automáticamente:**
1. **SQL Injection - Bypass de autenticación (OR-based con comentario)**: Cuando se combina OR + condición verdadera + comentario
   - Ejemplo: `admin' OR '1'='1'#`
   - Siempre funciona, no requiere que el usuario exista
2. **SQL Injection - Bypass de autenticación (OR-based)**: Cuando se usa OR + condición verdadera
   - Ejemplo: `' OR 1=1#`
   - Siempre funciona
3. **SQL Injection - Union-based injection**: Cuando se detecta UNION SELECT
   - Ejemplo: `' UNION SELECT NULL, NULL, NULL#`
4. **SQL Injection - Comentario SQL**: Cuando se usa solo comentario (# o --)
   - Ejemplo: `admin'#`
   - **Importante:** Requiere que el usuario especificado exista en la base de datos
   - El sistema detecta el comentario y ejecuta solo la parte del usuario
5. **SQL Injection - Manipulación de consulta**: Otros intentos de manipulación

### 6. Estrategias de Mitigación (1.5 puntos)

#### Estrategia 1: Prepared Statements
**Implementación:**
- Mostrar código antes (vulnerable) vs después (protegido)
- Explicar cómo funcionan los prepared statements
- Código de `no_vulnerable/validar.php` (versión protegida)
- Acceso a la versión protegida: `http://localhost/injection/no_vulnerable/index.php`

**Código vulnerable (vulnerable/validar.php, línea 87):**
```php
$sql = "SELECT * FROM accesos WHERE usuario = '$usuario' AND clave = '$clave'";
$result = $conexion->query($sql);
```

**Nota:** El código incluye detección automática de tipos de inyección SQL (líneas 50-82) que identifica el tipo de vulnerabilidad explotada y muestra información educativa.

**Código protegido (no_vulnerable/validar.php):**
```php
$sql = "SELECT * FROM accesos WHERE usuario = ? AND clave = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave);
$stmt->execute();
$result = $stmt->get_result();
```

#### Estrategia 2: Validación de Entrada
- Sanitización de datos
- Validación de tipos
- Whitelist de caracteres permitidos

#### Estrategia 3: Principio de Menor Privilegio
- Usuario de BD con permisos mínimos
- No usar usuario root en producción

#### Estrategia 4: WAF (Web Application Firewall)
- Herramientas de detección
- Logs y monitoreo

**Evidencias:**
- Comparación código vulnerable vs protegido
- Capturas mostrando que las pruebas de explotación fallan en la versión protegida
- Tabla comparativa de medidas

### 7. Reflexión Legal (Devolución creativa)
- Implicaciones legales para el atacante
- Responsabilidades de las empresas
- Normativas aplicables (Ley 1581 de 2012, GDPR, etc.)
- Casos reales

### 8. Conclusiones
- Resumen de hallazgos
- Importancia de las medidas de seguridad
- Recomendaciones

### 9. Referencias Bibliográficas (APA)
- Pardo, J. R. (2019). La ciberseguridad como deber deontológico del abogado: el secreto profesional y la protección de datos. https://elibro-net.ezproxy.uniminuto.edu/es/ereader/uniminuto/118428
- Jimeno, J. (2019). Derecho de daños tecnológicos, ciberseguridad e insurtech. https://elibro-net.ezproxy.uniminuto.edu/es/ereader/uniminuto/118410
- Khawaja, G. (2018). Practical web penetration testing: Secure web applications using burp suite, nmap, metasploit, and more. Packt Publishing. https://ebookcentral.proquest.com/lib/bibliouniminuto-ebooks/reader.action?docID=5436572
- Recursos complementarios:
  - Calder, A. (2017). ISO27001/ISO27002: una Guía de Bolsillo. IT Governance Ltd. https://ebookcentral.proquest.com/lib/bibliouniminuto-ebooks/reader.action?docID=5255172

---

## Payloads para Pruebas

### Payloads Básicos (Recomendados):
1. `admin' OR '1'='1'#` - **Más confiable, usa # como comentario - siempre funciona**
2. `' OR 1=1#` - **Bypass simple y efectivo - siempre funciona**
3. `admin' OR '1'='1' -- ` - **Requiere espacio después de --**
4. `' OR '1'='1'#` - **Alternativa con comillas - siempre funciona**
5. `admin'#` - **Comenta toda la validación de contraseña - requiere que el usuario "admin" exista en la BD**

### Payloads Avanzados:
1. `admin' OR '1'='1' LIMIT 1#` - **Con límite de resultados**
2. `' OR 'x'='x#` - **Comparación de strings**
3. `admin'/**/OR/**/1=1#` - **Con comentarios SQL inline**

### Notas Importantes:
- **Usar `#` es más confiable** que `--` en MySQL (no requiere espacio)
- Todos los payloads deben probarse en: `http://localhost/injection/vulnerable/index.php`
- Verificar que los mismos payloads **NO funcionen** en: `http://localhost/injection/no_vulnerable/index.php`
- **Payloads con OR siempre funcionan** independientemente de si el usuario existe
- **Payloads solo con comentario** (ej: `admin'#`) requieren que el usuario especificado exista en la base de datos
- El sistema detecta automáticamente comentarios y ejecuta solo la parte del usuario cuando detecta `#` o `--`

---

## Formato del Documento
- Word (.docx)
- Times New Roman, tamaño 12
- Interlineado doble
- 5-8 páginas
- Incluir imágenes, tablas, diagramas

---

## Checklist de Evidencias

- [ ] Captura del código vulnerable
- [ ] Captura de la página informativa al acceder a `vulnerable/validar.php` directamente
- [ ] Captura del código protegido
- [ ] Capturas de cada prueba de explotación exitosa con detección automática
- [ ] Captura de los mensajes SweetAlert2 mostrando tipo de vulnerabilidad detectada
- [ ] Captura de pruebas fallidas en versión protegida
- [ ] Diagrama de flujo del ataque
- [ ] Tabla comparativa de medidas
- [ ] Referencias bibliográficas en APA

## Funcionalidades Educativas del Sistema

### Detección Automática de Vulnerabilidades
El sistema `vulnerable/validar.php` (líneas 50-82) incluye detección automática que identifica:
- **Tipo de inyección SQL** utilizada (5 tipos diferentes)
- **Patrones detectados** (OR, UNION, comentarios, comillas, condiciones siempre verdaderas)
- **Payload exacto** utilizado en el ataque
- **Consulta SQL resultante** para análisis educativo
- **Mensaje informativo** en SweetAlert2 con todos los detalles técnicos

### Página Informativa
Al acceder directamente a `http://localhost/injection/vulnerable/validar.php` (sin datos POST), se muestra:
- Tipo de vulnerabilidad presente (SQL Injection)
- Ubicación del código vulnerable (línea 87)
- Consulta SQL vulnerable (código completo)
- Payloads de prueba recomendados con ejemplos

### Página Principal
El archivo `index.php` en la raíz proporciona:
- Acceso centralizado a ambas versiones
- Enlace a la guía del informe
- Información institucional (UNIMINUTO, Especialización en Desarrollo de Software)

## Información del Proyecto

**Autores:**
- Mario David Poveda Cely
- Jhon Hader Rodriguez Perdomo

**Repositorio GitHub:** https://github.com/jhonhader2/sql-injection.git

**Instalación:**
1. Clonar repositorio: `git clone https://github.com/jhonhader2/sql-injection.git`
2. Ejecutar script SQL: `sql/crear_base_datos.sql` en phpMyAdmin
3. Acceder a: `http://localhost/injection/`

