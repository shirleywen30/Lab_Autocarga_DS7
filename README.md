# Lab_Autocarga_DS7

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-2.x-885630?style=flat&logo=composer&logoColor=white)
![PSR-4](https://img.shields.io/badge/Standard-PSR--4-blue?style=flat)

Implementación del estándar PSR-4 usando Composer Autoload para gestionar la carga automática de clases en PHP, eliminando por completo el uso de `require` e `include` manuales.

---

## Descripción

Este proyecto corresponde al laboratorio del curso **Desarrollo de Software VII**. Se demuestra cómo el autoloader de Composer resuelve automáticamente qué archivo cargar cuando se instancia una clase, basándose en el namespace y la convención de carpetas definida por PSR-4.

---

## Guía de Instalación

### Requisitos

- PHP >= 8.0
- Composer >= 2.0

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/shirleywen30/autocarga.git
cd autocarga

# 2. Generar el autoloader
# La carpeta vendor/ fue excluida del repositorio a propósito.
# Debe regenerarse localmente con:
composer install

# 3. Ejecutar la prueba
php Prueba.php
```

Si ya tienes la carpeta `vendor/` y solo modificaste el `composer.json`, basta con ejecutar:

```bash
composer dump-autoload
```

---

## Estructura de Archivos


<img width="285" height="444" alt="estructura" src="https://github.com/user-attachments/assets/119c402e-0a59-4873-a7a3-4da6916c1e67" />


### Relación Namespace — Carpeta física

| Namespace                  | Carpeta física              |
|----------------------------|-----------------------------|
| `App\`                     | `src/App/`                  |
| `Database\`                | `src/Database/`             |
| `Database\Model\`          | `src/Database/Model/`       |
| `Database\Connection\`     | `src/Database/Connection/`  |

Este mapeo se define en el archivo `composer.json`:

```json
"autoload": {
    "psr-4": {
        "App\\": "src/App/",
        "Database\\": "src/Database/"
    }
}
```

---

## Prueba de Ejecución

El archivo `Prueba.php` utiliza una sola línea para reemplazar todos los `require` manuales:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Bienvenida;
use Database\Model\User;
use Database\Connection\DatabaseConnection;

$saludo = new Bienvenida();
echo $saludo->saludo("Maria") . PHP_EOL;

$usuario = new User("Maria Gomez", "maria@correo.com");
echo $usuario->getInfo() . PHP_EOL;

$db = new DatabaseConnection("db.miservidor.com");
echo $db->getStatus() . PHP_EOL;
```

Salida esperada al ejecutar `php Prueba.php`:

<img width="481" height="132" alt="salida" src="https://github.com/user-attachments/assets/6b56d9d7-4765-40a5-a3d8-8db89ab74693" />


> La sentencia `use` no carga ningún archivo. Únicamente crea un alias corto dentro del archivo actual para no tener que escribir el namespace completo cada vez. Es Composer quien localiza y carga el archivo correspondiente en tiempo de ejecución.

---

## Conclusiones Técnicas

### Mantenibilidad

Agregar nuevas clases al proyecto no requiere modificar ningún archivo de configuración global. Basta con respetar la convención de carpetas y declarar el namespace correcto en la primera línea del archivo. El autoloader de Composer resuelve todo en tiempo de ejecución, lo que hace que el proyecto escale sin fricción.

### Eficiencia de Memoria - Lazy Loading

Composer carga en memoria únicamente las clases que se instancian durante cada petición. En un proyecto con 200 clases donde una petición específica solo utiliza 15, las otras 185 nunca se cargan. Esto reduce el consumo de RAM y mejora el tiempo de respuesta del servidor de forma directamente proporcional al tamaño del proyecto.

### Estandarización PSR-4

Seguir PSR-4 garantiza compatibilidad con el ecosistema PHP completo. Frameworks como Laravel y Symfony utilizan exactamente este mismo estándar. Esto permite integrar cualquier librería externa sin conflictos de namespace y facilita la incorporación de nuevos desarrolladores al equipo, ya que la estructura del proyecto resulta predecible y familiar.

---

## Referencias

- [PHP-FIG PSR-4 Specification](https://www.php-fig.org/psr/psr-4/)
- [Documentación oficial de Composer Autoload](https://getcomposer.org/doc/04-schema.md#autoload)

---

## Autora

**Shirley Wen**  
Facultad de Ingeniería en Sistemas Computacionales
Licenciatura en Desarrollo y Gestión de Software
Universidad Tecnológica de Panamá 
Desarrollo de Software VII — I Semestre 2026
