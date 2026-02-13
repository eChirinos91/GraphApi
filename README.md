# Graph API - Gestión de Árbol de Nodos

API REST desarrollada en Laravel 12 para gestionar un árbol jerárquico de nodos con soporte para traducción multiidioma y conversión de zonas horarias.

## 🌐 Demo en Producción

La API está desplegada y disponible en:

**🏠 Página Principal:** https://graphapi.plugnova.info

**🔗 URL Base API:** https://graphapi.plugnova.info/api

**📖 Documentación Swagger:** https://graphapi.plugnova.info/api/documentation

**📥 Descargar Colección Postman:** https://graphapi.plugnova.info/download/postman-collection

**⚙️ Servidor:** VPS Ubuntu 22.04 con Apache + PHP 8.2 + MySQL

## 🚀 Características

- ✅ **Gestión de árbol jerárquico** con múltiples nodos raíz
- ✅ **Traducción automática** de títulos a múltiples idiomas (ISO 639-1)
- ✅ **Conversión de zonas horarias** para timestamps
- ✅ **Profundidad configurable** al listar nodos hijos
- ✅ **Validación inteligente** para eliminación de nodos
- ✅ **Documentación Swagger/OpenAPI** integrada
- ✅ **Código bien estructurado** siguiendo mejores prácticas de Laravel
- ✅ **Colección de Postman** incluida para pruebas

## 📋 Requisitos

- PHP 8.2 o superior
- Composer
- MySQL 5.7 o superior
- Git

## 🔧 Instalación

### 1. Clonar el repositorio
```bash
git clone https://github.com/wmcarlosv/GraphApi.git
cd GraphApi
```

### 2. Instalar dependencias
```bash
composer install
```

### 3. Configurar entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar base de datos
Edita el archivo `.env` con tus credenciales de MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=GraphApi
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 5. Ejecutar migraciones y seeders
```bash
php artisan migrate:fresh --seed
```

### 6. Generar documentación Swagger
```bash
php artisan l5-swagger:generate
```

### 7. Iniciar servidor
```bash
php artisan serve
```

La API estará disponible en: `http://localhost:8000`

### 8. Visualizar la página de bienvenida
```bash
# Abre tu navegador en la raíz del proyecto
http://localhost:8000
```

La página de bienvenida incluye:
- 📋 Descripción del proyecto
- 🎯 Características principales visuales
- 🔗 Botones de acceso rápido a Swagger y API
- 📥 Descarga directa de la colección de Postman
- 🏷️ Stack tecnológico

## 📚 Documentación API

Accede a la documentación interactiva Swagger en:

**Local:**
```
http://localhost:8000/api/documentation
```

**Producción:**
```
https://graphapi.plugnova.info/api/documentation
```

### Cambiar entre Servidores en Swagger

La documentación Swagger incluye **múltiples servidores configurados**. En la interfaz de Swagger UI verás un **dropdown** en la parte superior que te permite elegir entre:

- 🌐 **Servidor de Producción** - `https://graphapi.plugnova.info`
- 💻 **Servidor Local (Desarrollo)** - `http://localhost:8000`

Simplemente selecciona el servidor que deseas usar y todas las peticiones de prueba se ejecutarán contra ese entorno.

## 📮 Colección de Postman

El proyecto incluye una colección completa de Postman para facilitar las pruebas de la API.

### Archivo de Colección
📁 `GraphAPI_Postman_Collection.json`

### Cómo Importar en Postman

1. Abre Postman
2. Haz clic en **"Import"** (botón superior izquierdo)
3. Selecciona el archivo `GraphAPI_Postman_Collection.json`
4. Confirma la importación

### Peticiones Incluidas

La colección incluye **10 peticiones pre-configuradas**:

- ✅ Listar Nodos Raíz
- ✅ Crear Nodo Raíz
- ✅ Crear Nodo Hijo
- ✅ Obtener Nodo por ID
- ✅ Listar Hijos (Profundidad 1, 2 y 3+)
- ✅ Eliminar Nodo Sin Hijos
- ✅ Eliminar Nodo Con Hijos (Error esperado)
- ✅ Eliminar Nodo Inexistente (Error esperado)

### Variables Configurables

| Variable | Valor por Defecto | Descripción |
|----------|-------------------|-------------|
| `base_url` | `http://localhost:8000` | Cambiar a `https://graphapi.plugnova.info` para producción |
| `language` | `es` | Código ISO 639-1 (es, en, fr, de, pt, it) |
| `timezone` | `UTC` | Zona horaria (America/New_York, Europe/Madrid) |
| `node_id` | `1` | ID del nodo para consultas |
| `parent_id` | `1` | ID del padre al crear nodos |
| `depth` | `1` | Profundidad de jerarquía |

### Características de la Colección

- ✅ **Tests automáticos** en cada petición
- ✅ **Ejemplos de respuestas** exitosas y de error
- ✅ **Variables dinámicas** fáciles de configurar
- ✅ **Documentación inline** en cada endpoint
- ✅ **Scripts pre/post-request** para validación

### Cambiar entre Local y Producción

Para usar la API en producción, edita la variable `base_url`:

1. Clic derecho en la colección → **"Edit"**
2. Pestaña **"Variables"**
3. Cambiar `base_url` de `http://localhost:8000` a `https://graphapi.plugnova.info`
4. Guardar cambios

## 🛣️ Endpoints

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/nodes` | Listar todos los nodos raíz |
| POST | `/api/nodes` | Crear un nuevo nodo |
| GET | `/api/nodes/{id}` | Obtener un nodo específico |
| GET | `/api/nodes/{id}/children` | Listar hijos de un nodo |
| DELETE | `/api/nodes/{id}` | Eliminar un nodo (solo sin hijos) |

## 📝 Ejemplos de Uso

### Listar nodos raíz en español

**Local:**
```bash
curl -X GET http://localhost:8000/api/nodes \
  -H "Accept-Language: es"
```

**Producción:**
```bash
curl -X GET https://graphapi.plugnova.info/api/nodes \
  -H "Accept-Language: es"
```

**Respuesta:**
```json
{
  "data": [
    {
      "id": 1,
      "parent": null,
      "title": "uno",
      "created_at": "2025-10-23 15:00:28"
    },
    {
      "id": 2,
      "parent": null,
      "title": "dos",
      "created_at": "2025-10-23 15:00:28"
    }
  ]
}
```

### Crear un nodo hijo

**Local:**
```bash
curl -X POST http://localhost:8000/api/nodes \
  -H "Content-Type: application/json" \
  -H "Accept-Language: es" \
  -d '{"parent_id": 1}'
```

**Producción:**
```bash
curl -X POST https://graphapi.plugnova.info/api/nodes \
  -H "Content-Type: application/json" \
  -H "Accept-Language: es" \
  -d '{"parent_id": 1}'
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Nodo creado exitosamente",
  "data": {
    "id": 16,
    "parent": 1,
    "title": "dieciséis",
    "created_at": "2025-10-23 15:30:45"
  }
}
```

### Listar hijos con profundidad y zona horaria

**Local:**
```bash
curl -X GET "http://localhost:8000/api/nodes/1/children?depth=2&timezone=America/New_York" \
  -H "Accept-Language: en"
```

**Producción:**
```bash
curl -X GET "https://graphapi.plugnova.info/api/nodes/1/children?depth=2&timezone=America/New_York" \
  -H "Accept-Language: en"
```

### Eliminar un nodo

**Local:**
```bash
curl -X DELETE http://localhost:8000/api/nodes/15
```

**Producción:**
```bash
curl -X DELETE https://graphapi.plugnova.info/api/nodes/15
```

**Respuesta exitosa:**
```json
{
  "success": true,
  "message": "Nodo eliminado exitosamente"
}
```

**Error si tiene hijos:**
```json
{
  "success": false,
  "message": "No se puede eliminar el nodo porque tiene nodos hijos",
  "error": "NODE_HAS_CHILDREN"
}
```

## 🌍 Idiomas Soportados

Utiliza el header `Accept-Language` con códigos ISO 639-1:

- `es` - Español
- `en` - Inglés
- `fr` - Francés
- `de` - Alemán
- `pt` - Portugués
- `it` - Italiano
- Y muchos más...

## ⏰ Zonas Horarias

Utiliza el query parameter `timezone` con identificadores válidos:

- `America/New_York`
- `Europe/Madrid`
- `Asia/Tokyo`
- `UTC` (por defecto)

## 🏗️ Arquitectura

El proyecto sigue una arquitectura limpia y escalable:

```
app/
├── Exceptions/          # Excepciones personalizadas
├── Http/
│   ├── Controllers/     # Controladores API
│   ├── Requests/        # Form Requests (validación)
│   └── Resources/       # Transformación de respuestas
├── Models/              # Modelos Eloquent
└── Services/            # Lógica de negocio
```

## 🧪 Datos de Prueba

El seeder crea 15 nodos con la siguiente estructura:

```
1 (one/uno)
├── 4 (four/cuatro)
│   ├── 9 (nine/nueve)
│   │   ├── 11 (eleven/once)
│   │   └── 12 (twelve/doce)
│   └── 10 (ten/diez)
└── 5 (five/cinco)

2 (two/dos)
├── 6 (six/seis)
│   ├── 13 (thirteen/trece)
│   └── 14 (fourteen/catorce)
├── 7 (seven/siete)
└── 8 (eight/ocho)

3 (three/tres)
└── 15 (fifteen/quince)
```

## 🔒 Reglas de Negocio

1. **Nodos raíz**: Pueden existir múltiples nodos sin padre (`parent_id = null`)
2. **Títulos automáticos**: Se generan automáticamente basados en el ID del nodo
3. **Eliminación**: Solo se pueden eliminar nodos que NO tengan hijos
4. **Validación**: No se permite que un nodo sea su propio padre

## 🛠️ Tecnologías

- **Framework**: Laravel 12
- **PHP**: 8.2
- **Base de Datos**: MySQL
- **Documentación**: Swagger/OpenAPI (L5-Swagger)
- **Traducción**: kwn/number-to-words

## 📦 Dependencias Principales

```json
{
  "kwn/number-to-words": "^2.12",
  "darkaonline/l5-swagger": "^9.0"
}
```

## 🤝 Contribuir

Este proyecto fue desarrollado como parte de una prueba técnica siguiendo las mejores prácticas de Laravel.

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 📧 Contacto

Para consultas o soporte, contactar a: reclutamiento+test@grupoapok.com

---

Desarrollado con ❤️ usando Laravel 12
