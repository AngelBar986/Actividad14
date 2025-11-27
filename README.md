
# Notes API - Proyecto CRUD en PHP Nativo  
Documentación oficial con **evidencias incluidas** (capturas E1–E5)

---

## 📌 Objetivo
Construir una **API REST en PHP nativo** que permita realizar operaciones CRUD (crear, leer, actualizar y eliminar) sobre notas personales.

---

## 🛠 Tecnologías utilizadas
- PHP 8 (nativo, sin frameworks)
- MySQL / MariaDB
- XAMPP (Apache + MySQL)
- Postman
- JSON como formato de intercambio

---

## 🗄 Base de datos

### Base de datos: `notes_api`  
### Tabla: `notes`

| Campo          | Tipo         | Descripción                   |
|----------------|--------------|-------------------------------|
| id             | INT (PK, AI) | Identificador único           |
| title          | VARCHAR(255) | Título de la nota             |
| author         | VARCHAR(255) | Autor de la nota              |
| body           | TEXT         | Contenido                     |
| classification | VARCHAR(100) | Categoría                     |
| created_at     | TIMESTAMP    | Fecha de creación             |

---

# 🚀 Endpoints de la API

---

## ▶️ **GET – Obtener todas las notas**
`GET http://localhost/notes_app/api.php`

### 📸 Evidencia (E1)
![E1](./Capturas/E1.png)

---

## ▶️ **POST – Crear una nota**
`POST http://localhost/notes_app/api.php`

```json
{
  "title": "Prueba de API 2",
  "author": "Angel",
  "body": "Esta es la segunda nota creada desde Postman.",
  "classification": "Escuela"
}
```

### 📸 Evidencia (E2)
![E2](./Capturas/E2.png)

---

## ▶️ **PUT – Actualizar una nota**
`PUT http://localhost/notes_app/api.php?id=1`

```json
{
  "author": "Ángel Barrios",
  "body": "Ya edité esta nota usando PUT.",
  "classification": "Escuela"
}
```

### 📸 Evidencia (E3)
![E3](./Capturas/E3.png)

---

## ▶️ **DELETE – Eliminar una nota**
`DELETE http://localhost/notes_app/api.php?id=1`

### 📸 Evidencia (E4)
![E4](./Capturas/E4.png)

---

## ▶️ **GET – Comprobación final**
`GET http://localhost/notes_app/api.php`

### 📸 Evidencia (E5)
![E5](./Capturas/E5.png)

---

# 📂 Estructura del proyecto

```
notes_app/
│── api.php
│── database.php
│── README.md
│── Capturas/
│     ├── E1.png
│     ├── E2.png
│     ├── E3.png
│     ├── E4.png
│     └── E5.png
```

---

# 👨‍💻 Autor
**Angel Barrios**

Proyecto completado con API funcional + pruebas documentadas.

---

