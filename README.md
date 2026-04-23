# 🛠 SistemaTickets — Sistema de Gestión de Tickets

SistemaTickets es una aplicación web desarrollada con Laravel que permite a los usuarios crear, gestionar y dar seguimiento a tickets de soporte de manera eficiente, centralizada y en tiempo real.

---

## 🚀 Características principales

* 🎫 Creación de tickets de soporte
* 📋 Visualización de tickets del usuario
* 🔄 Seguimiento de estado (pendiente, en proceso, cerrado)
* 👤 Autenticación de usuarios
* 📊 Dashboard con últimos tickets
* 🎨 Interfaz moderna basada en Tailwind CSS

---

## 🧱 Tecnologías utilizadas

* **Backend:** PHP con Laravel
* **Frontend:** Blade + Tailwind CSS
* **Base de datos:** MySQL
* **Build tools:** Vite
* **Autenticación:** Laravel Breeze / Jetstream (dependiendo de tu setup)

---

## 📁 Estructura del proyecto (simplificada)

```
app/
├── Models/
├── Http/
│   ├── Controllers/
│   └── Requests/

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   └── usuario/
│       ├── dashboard.blade.php
│       └── tickets/

routes/
└── web.php
```

---

## ⚙️ Instalación

1. Clonar el repositorio:

```bash
git clone https://github.com/tu-usuario/SistemaTickets.git
```

2. Instalar dependencias:

```bash
composer install
npm install
```

3. Configurar entorno:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configurar base de datos en `.env`

5. Ejecutar migraciones:

```bash
php artisan migrate
```

6. Levantar el servidor:

```bash
php artisan serve
npm run dev
```


## 🔐 Roles y permisos

* Usuario:

  * Crear tickets
  * Ver sus tickets
  * Consultar estado


## 📄 Licencia

Este proyecto es de uso académico.  Puedes adaptarlo según tus necesidades.



