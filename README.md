# Formulario de Registro de Asistentes al Evento

Sistema de registro web completo para gestionar asistentes a eventos, desarrollado con HTML5, CSS3, Bootstrap 5 y PHP.

## Características Principales

- Formulario completo de registro con validación en cliente y servidor
- Diseño moderno y responsive con Bootstrap 5
- Gestión segura de contraseñas
- Sistema de preferencias de contacto
- Carga de archivos adjuntos
- Validación de datos en tiempo real
- Compatible con dispositivos móviles

## Tecnologías Utilizadas

- **Frontend:**
  - HTML5
  - CSS3 (con gradientes personalizados)
  - Bootstrap 5.3.0
  - JavaScript (vanilla)

- **Backend:**
  - PHP 7.4+

## Estructura del Proyecto

```
proyecto-evento/
│
├── formulario_registro_evento.html    # Formulario principal de registro
├── estilos.css                        # Estilos personalizados
└── procesar_evento.php                # Procesamiento y validación de datos
```

## Instalación

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/tu-usuario/formulario-registro-evento.git
   cd formulario-registro-evento
   ```

2. **Configurar servidor local:**
   - Instalar XAMPP, WAMP o MAMP
   - Copiar los archivos a la carpeta `htdocs` (XAMPP) o equivalente
   - Iniciar Apache desde el panel de control

3. **Acceder al formulario:**
   ```
   http://localhost/formulario-registro-evento/formulario_registro_evento.html
   ```

## Secciones del Formulario

### 1. Información Personal
- Nombre completo
- Correo electrónico
- Número de teléfono
- Fecha de nacimiento
- Género

### 2. Información del Evento
- Fecha del evento
- Tipo de entrada (General, VIP, Estudiante)
- Preferencias de comida (Vegetariano, Vegano, Sin gluten)

### 3. Información de Acceso
- Nombre de usuario
- Contraseña
- Confirmación de contraseña

### 4. Preferencias de Contacto
- Notificaciones por email
- Aceptación de términos y condiciones

### 5. Encuesta Adicional
- Calificación de eventos anteriores (1-10)
- Comentarios adicionales

### 6. Adjuntar Archivo
- Carga de documentos o imágenes

## Características de Diseño

- **Paleta de colores vibrante** con gradientes personalizados
- **Cards organizadas** con bordes laterales de colores
- **Inputs modernos** con efectos de focus
- **Botón principal animado** con efectos hover
- **Slider interactivo** que muestra el valor en tiempo real
- **Diseño responsive** adaptable a todos los dispositivos

## Validaciones Implementadas

### Validación del Cliente (JavaScript)
- Campos requeridos
- Formato de email válido
- Coincidencia de contraseñas

### Validación del Servidor (PHP)
- Campos obligatorios
- Formato de email con `filter_var()`
- Verificación de contraseñas coincidentes
- Rango de calificación (1-10)
- Sanitización de datos con `htmlspecialchars()`
- Aceptación de términos y condiciones

## Procesamiento de Datos

El archivo `procesar_evento.php` realiza:

1. Verificación del método POST
2. Validación de todos los campos
3. Procesamiento de archivos adjuntos
4. Generación de recibo de registro
5. Muestra de errores si los hay
6. Confirmación exitosa del registro

## Personalización de Estilos

Los colores de las cards se pueden personalizar en `estilos.css`:

```css
.card:nth-child(1) { border-left-color: #ff6b9d; }
.card:nth-child(2) { border-left-color: #feca57; }
/* ... más colores ... */
```

## Requisitos del Sistema

- PHP 7.4 o superior
- Servidor web (Apache, Nginx)
- Navegador web moderno
- Bootstrap 5.3.0 (cargado vía CDN)

## Uso

1. Abrir el formulario en el navegador
2. Completar todos los campos requeridos
3. Seleccionar preferencias (opcionales)
4. Hacer clic en "Enviar Registro"
5. Ver el recibo de confirmación o errores

## Solución de Problemas

**El formulario no procesa los datos:**
- Verificar que Apache esté corriendo
- Comprobar la ruta del archivo PHP en el atributo `action`

**Los estilos no se cargan:**
- Verificar la ruta del archivo `estilos.css`
- Comprobar que el archivo CSS esté en el mismo directorio

**No se pueden subir archivos:**
- Verificar permisos de escritura en el servidor
- Configurar `upload_max_filesize` en php.ini si es necesario



## Autor

Francisco Garcia Partida - [@pakoweb](https://github.com/pakoweb)



