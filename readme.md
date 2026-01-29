# Welcome Shortcode MVC (WordPress)

Shortcode simple y robusto para mostrar un mensaje de bienvenida en WordPress, siguiendo una **arquitectura MVC**, con validaciones y manejo de errores para evitar fallos en producción.

---

## 📌 ¿Qué hace este shortcode?

- Si el usuario **está logueado**, muestra un mensaje personalizado con su nombre.
- Si el usuario **no está logueado**, muestra un mensaje genérico (modo **guest / comodín**).
- Maneja errores de forma segura (no rompe el front ni el admin).

Ejemplo:

```
👋 Bienvenido, Diego
```

---

## 🧱 Arquitectura

Se utiliza una implementación **MVC adaptada a WordPress**:

- **Model** → Obtiene datos del usuario
- **View** → Renderiza HTML
- **Controller** → Orquesta la lógica

---

## 📁 Estructura de archivos

```
welcome-shortcode-mvc/
 ├── welcome-shortcode.php
 ├── WelcomeController.php
 ├── WelcomeModel.php
 ├── WelcomeView.php
 └── README.md
```

> Recomendado: usarlo como **plugin** en lugar de incluirlo en el theme.

---

## ⚙️ Instalación

1. Crear una carpeta en `wp-content/plugins/`:

```
wp-content/plugins/welcome-shortcode-mvc/
```

2. Copiar todos los archivos del shortcode dentro.
3. Activar el plugin desde el panel de WordPress.

---

## ▶️ Uso del shortcode

Insertar el shortcode en cualquier página, post o widget:

```
[welcome_message]
```

---

## 🧠 Lógica de funcionamiento

> **Guest / Comodín**: cuando el usuario no está autenticado o no se puede obtener un nombre válido, el sistema entra automáticamente en modo _guest_, mostrando un mensaje genérico y seguro.

1. WordPress ejecuta el shortcode `[welcome_message]`
2. El **Controller**:
   - Valida que las clases existan
   - Llama al **Model**

3. El **Model**:
   - Verifica si el usuario está logueado
   - Obtiene `display_name` de forma segura

4. El **Controller** decide qué vista renderizar
5. La **View** devuelve HTML escapado

---

## 🧪 Casos de prueba cubiertos

| Caso                        | Resultado                          |
| --------------------------- | ---------------------------------- |
| Usuario logueado            | Mensaje con nombre                 |
| Usuario no logueado         | Mensaje genérico (guest / comodín) |
| Usuario sin `display_name`  | Mensaje genérico                   |
| Funciones WP no disponibles | Manejo seguro                      |
| Error inesperado            | Mensaje de error controlado        |

---

## 🔐 Seguridad

- Protección contra acceso directo (`ABSPATH`)
- Escapado de salida (`esc_html`)
- Registro de errores en `error_log`

---

## 🎨 Personalización

Podés modificar los mensajes desde `WelcomeView.php`:

```php
return '<div class="welcome-message">👋 Bienvenido a nuestro sitio</div>';
```

O agregar estilos CSS:

```css
.welcome-message {
  font-size: 18px;
  margin: 10px 0;
}
```

---

## 📄 Licencia

Uso libre para proyectos personales o comerciales.

---

🚀 Hecho para WordPress, pensado para no explotar en producción.
