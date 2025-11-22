# CRUD API Restfull

CRUD API Restfull está desarrollado haciendo uso del framework PHP de código abierto como CodeIgniter 3 con base de datos *MySQL*, Además, se integra con la libreria de **codeigniter-restserver**.

## Documentación
- [Stack tecnológico](#stack-tecnológico)
- [Crear los objetos de base de datos](#crear-los-objetos-de-base-de-datos)
- [Configurar la conexión a la base de datos](#configurar-la-conexión-a-la-base-de-datos)
- [Ejecución Local](#ejecución-local)
- [Captura de resultados](#captura-de-resultados)
- [Ejecución Local](#ejecución-local)

## Stack tecnológico

**Lenguaje de Programación:** PHP

**Base de datos:** MySQL

**Servidor de Aplicación:** Apache 2.4.58

## Crear los objetos de base de datos

#### ⚡️ Crea la base de datos ralacional de nombre *demo*
#### 📖 La base de datos nos pemritirá crear las tablas para el almacenamiento y recuperación de datos regisrados.
#### 🛠️ Script para crear la base de datos
```sql
CREATE SCHEMA IF NOT EXISTS `demo` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
```

##

#### ⚡️ Crea la tabla *azure_api_user*
#### 📖 La tabla almacenará los registros necesarios del usuario.
#### 🛠️ Script para crear la tabla *azure_api_user*
```sql
--
-- Estructura de tabla para la tabla `azure_api_user`
--

CREATE TABLE `azure_api_user` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- PRIMARY KEY de la tabla `azure_api_user`
--
ALTER TABLE `azure_api_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de la tabla `azure_website_employee`
--
ALTER TABLE `azure_api_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
```
#### 🛠️ Script para registrar datos iniciales *azure_api_user*
```sql
INSERT INTO `azure_api_user` (`id`, `first_name`, `last_name`, `user`, `password`, `email`) VALUES (1, 'Hadson', 'Paredes', 'hadson', '123@a', 'hadson1@gmail.com');
INSERT INTO `azure_api_user` (`id`, `first_name`, `last_name`, `user`, `password`, `email`) VALUES (2, 'Diego', 'Paredes', 'diego', '123@a', 'diego@gmail.com');
```

## Configurar la conexión a la base de datos

1. En el archivo **database.php** en la ruta *application\config\database.php* configurar la conexión a la base de datos

#### 🛠️ Script PHP para Definir la conexión a la BD

```php
	'hostname' => 'localhost',
	'username' => 'root',
	'password' => '',
	'database' => 'demo',
	'dbdriver' => 'mysqli',
```

## Ejecución Local

1. Stack tecnológico
- XAMPP Control Panel v3.3.0
- Servidor Apache
- Servidor MySQL
- Libreria **codeigniter-restserver**

2. Clonar el proyecto api-restaurante

```bash
  git clone https://github.com/devhadson/restfull-web-api-codeIgniter.git
```
3. Crea la base de datos ralacional de nombre *demo*
4. Crea las tabla *azure_api_user*
5. Crear la conexión a la base de datos desde el archivo **database.php** que esta en la ruta *application\config\database.php*

## Captura de resultados

### Verbo GET
![App Screenshot](/doc/img/01.Verbo-GET.png "Optional title")

### Verbo POST
![App Screenshot](/doc/img/02.Verbo-POST.png "Optional title")

### Verbo PUT
![App Screenshot](/doc/img/03.Verbo-PUT.png "Optional title")

### Verbo DELETE
![App Screenshot](/doc/img/04.Verbo-DELETE.png "Optional title")