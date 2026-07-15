# 🏗️ Plan de Construcción desde Cero — Inmobiliaria Beatriz en Laravel

> **Alcance**: Construir el sistema de gestión inmobiliaria completo usando Laravel 11,  
> Blade + Livewire 3, Tailwind CSS y **una sola base de datos** con `proyecto_id` como eje central.

---

## Índice
1. [Stack Tecnológico](#1-stack-tecnológico)
2. [Instalación Inicial](#2-instalación-inicial)
3. [Diseño de la Base de Datos Unificada](#3-diseño-de-la-base-de-datos-unificada)
4. [Estructura de Directorios](#4-estructura-de-directorios)
5. [Sistema de Autenticación y Roles](#5-sistema-de-autenticación-y-roles)
6. [Módulos del Sistema — Detalle por Módulo](#6-módulos-del-sistema)
7. [Rutas del Sistema](#7-rutas-del-sistema)
8. [Sprints de Desarrollo](#8-sprints-de-desarrollo)
9. [Convenciones y Estándares](#9-convenciones-y-estándares)
10. [Despliegue en Producción](#10-despliegue-en-producción)

---

## 1. Stack Tecnológico

| Capa | Tecnología | Versión | Propósito |
|---|---|---|---|
| Framework | **Laravel** | 11.x | Backend, routing, ORM |
| PHP | PHP | 8.2+ | Lenguaje base |
| Frontend | **Livewire** | 3.x | Reactividad sin SPA |
| CSS | **Tailwind CSS** | 3.x | Estilos utilitarios |
| Íconos | **Font Awesome** | 6 | Íconos del sistema |
| Gráficos | **Chart.js** | 4.x | Dashboards, estadísticas |
| Auth | **Laravel Breeze** | 2.x | Login, registro, reset |
| Permisos | **Spatie Permission** | 6.x | Roles y permisos granulares |
| Excel | **Maatwebsite Excel** | 3.x | Exportar reportes |
| PDF | **barryvdh DomPDF** | 3.x | Contratos, boletas |
| BD | **MySQL** | 8.0+ | Base de datos única |
| Storage | **Laravel Storage** | — | Archivos, contratos, fotos |
| Testing | **PestPHP** | 2.x | Tests automatizados |

---

## 2. Instalación Inicial

### 2.1 Crear el proyecto

```bash
# Crear proyecto Laravel
composer create-project laravel/laravel inmobiliaria-beatriz
cd inmobiliaria-beatriz

# Instalar Breeze con Blade
composer require laravel/breeze --dev
php artisan breeze:install blade

# Instalar Livewire
composer require livewire/livewire

# Instalar Tailwind (Breeze ya lo incluye, solo verificar)
npm install
npm run build

# Instalar paquetes clave
composer require spatie/laravel-permission
composer require phpoffice/phpspreadsheet:^5.8
composer require barryvdh/laravel-dompdf
```

### 2.2 Configurar `.env`

```env
APP_NAME="Inmobiliaria Beatriz"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inmobiliaria_beatriz
DB_USERNAME=root
DB_PASSWORD=tu_password

# Storage
FILESYSTEM_DISK=local

# Mail (para notificaciones de cobranza)
MAIL_MAILER=smtp
MAIL_FROM_ADDRESS=sistema@inmobiliariabeatriz.com
MAIL_FROM_NAME="Inmobiliaria Beatriz"
```

### 2.3 Publicar configuraciones

```bash
# Spatie Permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate

# Storage link
php artisan storage:link
```

---

## 3. Diseño de la Base de Datos Unificada

### 🔑 Principio Central
Toda tabla que antes existía replicada en cada base de datos de proyecto ahora tiene **`proyecto_id BIGINT UNSIGNED`** que la vincula a la tabla `proyectos`.

### 3.1 Orden de Migraciones

```
# Las migraciones se crean en este orden (respetar dependencias)

Bloque 1 — Núcleo:
  ├── create_proyectos_table
  └── create_users_table  (modifica la de Breeze)

Bloque 2 — Tablas de proyecto (dependen de proyectos y users):
  ├── create_lotes_table
  ├── create_clientes_table
  ├── create_pagos_table
  ├── create_cronograma_pagos_table
  ├── create_ingresos_table
  ├── create_egresos_table
  ├── create_documentos_cliente_table
  ├── create_pago_archivos_table
  └── create_requerimientos_table

Bloque 3 — Módulos globales (no dependen de proyectos):
  ├── create_departamentos_table
  ├── create_colaboradores_table
  ├── create_proveedores_table
  ├── create_pedidos_caja_chica_table
  ├── create_caja_general_table
  ├── create_asistencias_table
  ├── create_categorias_inventario_table
  ├── create_inventario_oficina_table
  └── create_leads_table

Bloque 4 — Pivot tables:
  └── create_proyecto_user_table
```

### 3.2 Definición de Cada Migración

#### `proyectos`
```php
Schema::create('proyectos', function (Blueprint $table) {
    $table->id();
    $table->string('nombre', 100);
    $table->string('slug', 100)->unique();    // 'victor', 'nuevo', etc.
    $table->string('color', 7)->default('#3498db');
    $table->string('ubicacion', 255)->nullable();
    $table->string('departamento', 100)->nullable();
    $table->string('provincia', 100)->nullable();
    $table->string('distrito', 100)->nullable();
    $table->text('descripcion')->nullable();
    $table->enum('estado', ['activo', 'inactivo', 'liquidado'])->default('activo');
    $table->timestamps();
});
```

#### `users` (extender la de Breeze)
```php
// En la migración de Breeze, agregar:
$table->string('usuario', 100)->unique()->nullable(); // login handle
$table->enum('rol', ['dueño','gerencia','administracion','asesor','marketing','almacen'])
      ->default('asesor');
$table->json('paginas_permitidas')->nullable();
```

#### `lotes`
```php
Schema::create('lotes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->string('manzana', 10);
    $table->integer('numero');
    $table->decimal('metraje', 10, 2)->default(0);
    $table->decimal('precio_inicial', 10, 2)->default(0);
    $table->enum('estado', ['Libre','Reservado','Financiamiento','Vendido'])
          ->default('Libre');
    $table->timestamps();
    $table->unique(['proyecto_id', 'manzana', 'numero']);
});
```

#### `clientes`
```php
Schema::create('clientes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lote_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('asesor_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('nombres', 100);
    $table->string('apellidos', 100);
    $table->string('dni', 20);
    $table->string('telefono', 20)->nullable();
    $table->string('email', 150)->nullable();
    $table->string('direccion', 255)->nullable();
    $table->enum('estado', ['financiamiento','reservado','contado','desistido'])
          ->default('reservado');
    $table->decimal('precio_lote', 10, 2)->default(0);
    $table->decimal('cuota_mensual', 10, 2)->default(0);
    $table->integer('numero_cuotas')->default(0);
    $table->decimal('total_pagado', 10, 2)->default(0);
    $table->decimal('precio_restante', 10, 2)->default(0);
    $table->date('fecha_registro');
    $table->date('fecha_limite_pago')->nullable();
    // Co-titular
    $table->string('co_titular_nombres', 100)->nullable();
    $table->string('co_titular_apellidos', 100)->nullable();
    $table->string('co_titular_dni', 20)->nullable();
    $table->timestamps();
});
```

#### `pagos`
```php
Schema::create('pagos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lote_id')->nullable()->constrained()->nullOnDelete();
    $table->date('fecha_pago');
    $table->date('fecha_inicio');
    $table->date('fecha_final');
    $table->decimal('monto', 10, 2);
    $table->string('estado', 50)->default('pagado');
    $table->boolean('es_pago_inicial')->default(false);
    $table->boolean('es_reserva')->default(false);
    $table->text('notas')->nullable();
    $table->string('archivo_comprobante', 255)->nullable();
    $table->timestamps();
});
```

#### `cronograma_pagos`
```php
Schema::create('cronograma_pagos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lote_id')->nullable()->constrained()->nullOnDelete();
    $table->integer('numero_cuota');
    $table->date('fecha_vencimiento');
    $table->decimal('monto', 10, 2);
    $table->string('estado', 50)->default('pendiente');
    $table->timestamps();
});
```

#### `ingresos`
```php
Schema::create('ingresos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->foreignId('cliente_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('lote_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('pago_id')->nullable()->constrained()->nullOnDelete();
    $table->date('fecha');
    $table->string('concepto', 255);
    $table->decimal('monto', 10, 2);
    $table->text('notas')->nullable();
    $table->timestamps();
});
```

#### `egresos`
```php
Schema::create('egresos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->date('fecha');
    $table->string('categoria', 100)->default('General');
    $table->decimal('monto', 10, 2);
    $table->text('descripcion')->nullable();
    $table->string('archivo', 255)->nullable();
    $table->timestamps();
});
```

#### `caja_general`
```php
Schema::create('caja_general', function (Blueprint $table) {
    $table->id();
    $table->enum('tipo', ['Ingreso', 'Egreso']);
    $table->decimal('monto', 10, 2);
    $table->text('concepto');
    $table->decimal('saldo_anterior', 10, 2);
    $table->decimal('saldo_nuevo', 10, 2);
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('proyecto_id')->nullable()->constrained()->nullOnDelete();
    $table->string('voucher_nombre', 255)->nullable();
    $table->string('voucher_ruta', 500)->nullable();
    $table->timestamps();
});
```

#### `colaboradores`
```php
Schema::create('colaboradores', function (Blueprint $table) {
    $table->id();
    $table->string('nombre', 100);
    $table->string('apellido', 100);
    $table->string('cargo', 100);
    $table->string('celular', 20);
    $table->string('dni', 20);
    $table->decimal('honorarios', 10, 2)->default(0);
    $table->string('fecha_pago', 50);
    $table->enum('tipo_pago', ['recibo_honorarios', 'planilla'])
          ->default('recibo_honorarios');
    $table->foreignId('departamento_id')->nullable()->constrained()->nullOnDelete();
    $table->string('foto', 255)->nullable();
    $table->string('contrato', 255)->nullable();
    $table->timestamps();
});
```

#### `proveedores`
```php
Schema::create('proveedores', function (Blueprint $table) {
    $table->id();
    $table->string('nombre_empresa', 200);
    $table->string('ruc', 20);
    $table->string('persona_contacto', 150)->nullable();
    $table->string('telefono', 20)->nullable();
    $table->string('email', 100)->nullable();
    $table->string('categoria', 100)->nullable();
    $table->string('subcategoria', 100)->nullable();
    $table->decimal('monto_total', 10, 2)->default(0);
    $table->decimal('monto_pagado', 10, 2)->default(0);
    $table->decimal('monto_pendiente', 10, 2)->default(0);
    $table->date('fecha_proximo_pago')->nullable();
    $table->string('numero_cuenta_bancaria', 50)->nullable();
    $table->string('numero_yape_plin', 20)->nullable();
    $table->string('contrato_archivo', 255)->nullable();
    $table->timestamps();
});
```

#### `pedidos_caja_chica`
```php
Schema::create('pedidos_caja_chica', function (Blueprint $table) {
    $table->id();
    $table->date('fecha_solicitud');
    $table->string('solicitante', 100);
    $table->decimal('monto_solicitado', 10, 2);
    $table->foreignId('proyecto_id')->nullable()->constrained()->nullOnDelete();
    $table->text('detalle');
    $table->string('archivo', 255)->nullable();
    $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
    $table->foreignId('respondido_por')->nullable()->constrained('users')->nullOnDelete();
    $table->text('comentario_respuesta')->nullable();
    $table->timestamp('fecha_respuesta')->nullable();
    $table->timestamps();
});
```

#### `asistencias`
```php
Schema::create('asistencias', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->enum('tipo', ['entrada', 'salida']);
    $table->date('fecha');
    $table->time('hora');
    $table->string('foto_path', 255)->nullable();
    $table->decimal('latitud', 10, 8)->nullable();
    $table->decimal('longitud', 11, 8)->nullable();
    $table->text('notas')->nullable();
    $table->timestamps();
});
```

#### `inventario_oficina`
```php
Schema::create('categorias_inventario', function (Blueprint $table) {
    $table->id();
    $table->string('nombre', 100)->unique();
    $table->string('color', 7)->default('#4A90E2');
    $table->timestamps();
});

Schema::create('inventario_oficina', function (Blueprint $table) {
    $table->id();
    $table->foreignId('categoria_id')->constrained('categorias_inventario')->cascadeOnDelete();
    $table->string('nombre_bien', 200);
    $table->string('codigo_inventario', 50)->unique()->nullable();
    $table->string('marca', 100)->nullable();
    $table->enum('estado', ['Excelente', 'Bueno', 'Regular', 'Malo', 'En reparación'])
          ->default('Bueno');
    $table->string('ubicacion', 200)->nullable();
    $table->string('responsable', 100)->nullable();
    $table->decimal('valor_compra', 10, 2)->nullable();
    $table->enum('tipo_adquisicion', ['Comprado', 'Alquiler'])->default('Comprado');
    $table->text('foto_base64')->nullable();
    $table->text('observaciones')->nullable();
    $table->timestamps();
});
```

#### `leads`
```php
Schema::create('leads', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('asesor_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('nombres', 150);
    $table->string('telefono', 20)->nullable();
    $table->string('email', 150)->nullable();
    $table->string('origen', 100)->nullable();  // Facebook, WhatsApp, etc.
    $table->enum('estado', ['nuevo', 'contactado', 'interesado', 'descartado'])
          ->default('nuevo');
    $table->text('notas')->nullable();
    $table->timestamps();
});
```

#### `proyecto_user` (pivot)
```php
Schema::create('proyecto_user', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->unique(['proyecto_id', 'user_id']);
});
```

#### `documentos_cliente` y `requerimientos`
```php
Schema::create('documentos_cliente', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();
    $table->string('tipo_documento', 100);
    $table->string('archivo', 255);
    $table->timestamps();
});

Schema::create('requerimientos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
    $table->text('descripcion');
    $table->string('estado', 50)->default('pendiente');
    $table->string('prioridad', 20)->default('normal');
    $table->timestamps();
});
```

---

## 4. Estructura de Directorios

```
inmobiliaria-beatriz/
│
├── app/
│   ├── Models/
│   │   ├── Proyecto.php
│   │   ├── User.php
│   │   ├── Lote.php
│   │   ├── Cliente.php
│   │   ├── Pago.php
│   │   ├── CronogramaPago.php
│   │   ├── Ingreso.php
│   │   ├── Egreso.php
│   │   ├── CajaGeneral.php
│   │   ├── Colaborador.php
│   │   ├── Departamento.php
│   │   ├── Proveedor.php
│   │   ├── PedidoCajaChica.php
│   │   ├── Asistencia.php
│   │   ├── CategoriaInventario.php
│   │   ├── InventarioOficina.php
│   │   ├── Lead.php
│   │   ├── Requerimiento.php
│   │   └── DocumentoCliente.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           ← Breeze (no tocar)
│   │   │   │
│   │   │   ├── DashboardGeneralController.php
│   │   │   ├── ProyectoController.php   (solo Admin)
│   │   │   │
│   │   │   ├── Proyecto/       ← Módulos con scope de proyecto
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── LoteController.php
│   │   │   │   ├── ClienteController.php
│   │   │   │   ├── PagoController.php
│   │   │   │   ├── CronogramaController.php
│   │   │   │   ├── IngresoController.php
│   │   │   │   ├── EgresoController.php
│   │   │   │   ├── FlujoCajaController.php
│   │   │   │   ├── DocumentoController.php
│   │   │   │   └── RequerimientoController.php
│   │   │   │
│   │   │   └── Global/         ← Módulos globales (sin scope de proyecto)
│   │   │       ├── CajaGeneralController.php
│   │   │       ├── ColaboradorController.php
│   │   │       ├── ProveedorController.php
│   │   │       ├── PedidoCajaChicaController.php
│   │   │       ├── AsistenciaController.php
│   │   │       ├── InventarioController.php
│   │   │       ├── LeadController.php
│   │   │       └── Admin/
│   │   │           ├── UserController.php
│   │   │           └── PermisoController.php
│   │   │
│   │   └── Middleware/
│   │       └── EnsureProyectoAccess.php
│   │
│   ├── Livewire/
│   │   ├── Dashboard/
│   │   │   ├── GeneralStats.php
│   │   │   └── ProyectoStats.php
│   │   ├── Lotes/
│   │   │   ├── LotesMap.php          ← Mapa interactivo de manzanas
│   │   │   └── LoteForm.php
│   │   ├── Clientes/
│   │   │   ├── ClienteTable.php      ← Tabla con búsqueda en tiempo real
│   │   │   ├── ClienteForm.php
│   │   │   └── ClienteShow.php
│   │   ├── Cobranza/
│   │   │   ├── CronogramaTable.php
│   │   │   └── RegistrarPago.php
│   │   ├── CajaGeneral/
│   │   │   └── CajaTable.php
│   │   └── Colaboradores/
│   │       └── ColaboradorTable.php
│   │
│   ├── Services/
│   │   ├── EstadisticasService.php   ← Lógica del Dashboard General
│   │   ├── FlujoCajaService.php      ← Cálculos de flujo
│   │   ├── CronogramaService.php     ← Generación automática de cuotas
│   │   └── ExportService.php         ← Excel/PDF
│   │
│   └── Policies/
│       ├── ProyectoPolicy.php
│       └── ClientePolicy.php
│
├── database/
│   ├── migrations/           ← Una migración por tabla
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RolesPermisosSeeder.php
│       ├── ProyectoSeeder.php
│       └── UserSeeder.php
│
└── resources/
    ├── views/
    │   ├── layouts/
    │   │   ├── app.blade.php         ← Layout principal (navbar + sidebar)
    │   │   └── auth.blade.php        ← Login
    │   │
    │   ├── dashboard/
    │   │   ├── general.blade.php
    │   │   └── proyecto.blade.php
    │   │
    │   ├── lotes/
    │   │   ├── index.blade.php       ← Mapa visual + tabla
    │   │   └── _form.blade.php
    │   │
    │   ├── clientes/
    │   │   ├── index.blade.php
    │   │   ├── create.blade.php
    │   │   ├── edit.blade.php
    │   │   └── show.blade.php        ← Ficha completa + cronograma
    │   │
    │   ├── cobranza/
    │   │   └── index.blade.php       ← Cronograma filtrable por estado
    │   │
    │   ├── ingresos/index.blade.php
    │   ├── egresos/index.blade.php
    │   ├── flujo-caja/index.blade.php
    │   ├── documentos/index.blade.php
    │   ├── requerimientos/index.blade.php
    │   │
    │   ├── caja-general/index.blade.php
    │   ├── colaboradores/index.blade.php
    │   ├── proveedores/index.blade.php
    │   ├── caja-chica/index.blade.php
    │   ├── asistencias/index.blade.php
    │   ├── inventario/index.blade.php
    │   ├── leads/index.blade.php
    │   │
    │   └── admin/
    │       ├── users/index.blade.php
    │       ├── proyectos/index.blade.php
    │       └── permisos/index.blade.php
    │
    └── css/
        └── app.css                   ← Tailwind + variables CSS personalizadas
```

---

## 5. Sistema de Autenticación y Roles

### 5.1 Roles del Sistema

| Rol | Acceso |
|---|---|
| `dueño` | Todo el sistema, todos los proyectos |
| `gerencia` | Todo excepto admin de usuarios |
| `administracion` | Caja general, colaboradores, cobranza |
| `asesor` | Solo los proyectos asignados: clientes, lotes, cobranza |
| `marketing` | Solo leads y dashboard |
| `almacen` | Solo inventario |

### 5.2 Seeder de Roles y Permisos

```php
// database/seeders/RolesPermisosSeeder.php
public function run(): void
{
    $permisos = [
        // Proyectos
        'ver-proyectos', 'crear-proyectos', 'editar-proyectos', 'eliminar-proyectos',
        // Lotes
        'ver-lotes', 'editar-lotes',
        // Clientes
        'ver-clientes', 'crear-clientes', 'editar-clientes', 'eliminar-clientes',
        // Pagos / Cobranza
        'ver-pagos', 'registrar-pagos', 'ver-cronograma',
        // Ingresos / Egresos
        'ver-ingresos', 'registrar-ingresos',
        'ver-egresos', 'registrar-egresos',
        // Caja General
        'ver-caja-general', 'registrar-caja-general',
        // RRHH
        'ver-colaboradores', 'gestionar-colaboradores',
        'ver-pedidos-caja-chica', 'aprobar-pedidos-caja-chica',
        // Proveedores
        'ver-proveedores', 'gestionar-proveedores',
        // Asistencias
        'ver-asistencias', 'marcar-asistencia',
        // Inventario
        'ver-inventario', 'gestionar-inventario',
        // Leads
        'ver-leads', 'gestionar-leads',
        // Admin
        'gestionar-usuarios', 'gestionar-permisos',
    ];

    foreach ($permisos as $permiso) {
        Permission::create(['name' => $permiso]);
    }

    // Rol: dueño (todo)
    Role::create(['name' => 'dueño'])->givePermissionTo(Permission::all());

    // Rol: gerencia
    Role::create(['name' => 'gerencia'])->givePermissionTo([
        'ver-proyectos', 'ver-lotes', 'editar-lotes',
        'ver-clientes', 'crear-clientes', 'editar-clientes',
        'ver-pagos', 'registrar-pagos', 'ver-cronograma',
        'ver-ingresos', 'registrar-ingresos',
        'ver-egresos', 'registrar-egresos',
        'ver-caja-general', 'registrar-caja-general',
        'ver-colaboradores', 'gestionar-colaboradores',
        'ver-pedidos-caja-chica', 'aprobar-pedidos-caja-chica',
        'ver-proveedores', 'ver-leads', 'gestionar-leads',
    ]);

    // Rol: asesor
    Role::create(['name' => 'asesor'])->givePermissionTo([
        'ver-lotes', 'ver-clientes', 'crear-clientes', 'editar-clientes',
        'ver-pagos', 'registrar-pagos', 'ver-cronograma',
        'ver-leads', 'gestionar-leads',
        'marcar-asistencia',
    ]);

    Role::create(['name' => 'administracion'])->givePermissionTo([
        'ver-proyectos', 'ver-lotes', 'ver-clientes', 'ver-pagos', 'ver-cronograma',
        'ver-ingresos', 'ver-egresos',
        'ver-caja-general', 'registrar-caja-general',
        'ver-colaboradores', 'gestionar-colaboradores',
        'ver-pedidos-caja-chica', 'aprobar-pedidos-caja-chica',
        'ver-proveedores', 'gestionar-proveedores',
    ]);

    Role::create(['name' => 'marketing'])->givePermissionTo([
        'ver-leads', 'gestionar-leads', 'ver-proyectos',
    ]);

    Role::create(['name' => 'almacen'])->givePermissionTo([
        'ver-inventario', 'gestionar-inventario',
    ]);
}
```

### 5.3 Middleware de Acceso por Proyecto

```php
// app/Http/Middleware/EnsureProyectoAccess.php
public function handle(Request $request, Closure $next): Response
{
    $proyecto = $request->route('proyecto');

    // El dueño accede a todo sin restricción
    if ($request->user()->hasRole('dueño')) {
        return $next($request);
    }

    // Verificar si el usuario está asignado a este proyecto
    if (!$request->user()->proyectos->contains('slug', $proyecto->slug)) {
        abort(403, 'No tienes acceso a este proyecto.');
    }

    return $next($request);
}
```

### 5.4 Modelo User con Relaciones

```php
// app/Models/User.php
class User extends Authenticatable
{
    use HasRoles; // Spatie

    public function proyectos(): BelongsToMany
    {
        return $this->belongsToMany(Proyecto::class);
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    // Helper: verificar si tiene acceso a un proyecto
    public function puedeAcceder(Proyecto $proyecto): bool
    {
        return $this->hasRole('dueño') || $this->proyectos->contains($proyecto);
    }
}
```

---

## 6. Módulos del Sistema

### Módulo 1: Dashboard General
**Vista**: `/` — Estadísticas consolidadas de todos los proyectos
- Tarjetas: Total clientes, total ingresos, egresos, flujo de caja
- Gráfico de barras: ingresos vs egresos por proyecto
- Gráfico de pie: estado de lotes (Libre/Reservado/Vendido)
- Tabla ranking de asesores (todos los proyectos)
- Filtro por mes/año

```php
// app/Services/EstadisticasService.php
public function getEstadisticasGenerales(Carbon $inicio, Carbon $fin): array
{
    // Una sola query con GROUP BY proyecto_id
    return Proyecto::with([
        'clientes' => fn($q) => $q->whereBetween('fecha_registro', [$inicio, $fin]),
        'ingresos' => fn($q) => $q->whereBetween('fecha', [$inicio, $fin]),
        'egresos'  => fn($q) => $q->whereBetween('fecha', [$inicio, $fin]),
        'lotes',
    ])->get()->map(fn($p) => [
        'nombre'          => $p->nombre,
        'color'           => $p->color,
        'clientes_total'  => $p->clientes->count(),
        'ingresos_total'  => $p->ingresos->sum('monto'),
        'egresos_total'   => $p->egresos->sum('monto'),
        'lotes_libres'    => $p->lotes->where('estado', 'Libre')->count(),
        'lotes_vendidos'  => $p->lotes->where('estado', 'Vendido')->count(),
        'lotes_reservados'=> $p->lotes->where('estado', 'Reservado')->count(),
    ])->toArray();
}
```

### Módulo 2: Dashboard por Proyecto
**Vista**: `/proyecto/{slug}/dashboard`
- KPIs del proyecto: clientes, lotes, ingresos del mes
- Gráfico de lotes por estado (visual de manzanas)
- Lista de últimos pagos recibidos
- Alertas de cuotas vencidas

### Módulo 3: Lotes
**Vista**: `/proyecto/{slug}/lotes`
- Mapa visual interactivo de manzanas y lotes (Livewire)
- Colores por estado: verde=Libre, amarillo=Reservado, azul=Financiamiento, rojo=Vendido
- Click en lote → modal con detalle y acciones
- CRUD de lotes (Admin/Gerencia)

### Módulo 4: Clientes
**Vista**: `/proyecto/{slug}/clientes`
- Tabla con búsqueda en tiempo real (Livewire), filtros por estado/asesor
- Formulario de registro vincula automáticamente lote y genera cronograma
- Ficha de cliente: datos personales + historial de pagos + cronograma
- Exportar lista a Excel

```php
// app/Services/CronogramaService.php
public function generarCronograma(Cliente $cliente): void
{
    $cuotas = [];
    $fecha = Carbon::parse($cliente->fecha_registro)->addMonth();

    for ($i = 1; $i <= $cliente->numero_cuotas; $i++) {
        $cuotas[] = [
            'proyecto_id'      => $cliente->proyecto_id,
            'cliente_id'       => $cliente->id,
            'lote_id'          => $cliente->lote_id,
            'numero_cuota'     => $i,
            'fecha_vencimiento'=> $fecha->copy()->format('Y-m-d'),
            'monto'            => $cliente->cuota_mensual,
            'estado'           => 'pendiente',
        ];
        $fecha->addMonth();
    }

    CronogramaPago::insert($cuotas);
}
```

### Módulo 5: Cobranza
**Vista**: `/proyecto/{slug}/cobranza`
- Cronograma de pagos filtrado por: pendiente, vencido, pagado
- Alertas visuales de cuotas vencidas (rojo) y próximas a vencer (amarillo)
- Botón "Registrar Pago" → modal → genera ingreso automáticamente
- Exportar estado de cuenta por cliente (PDF)

### Módulo 6: Ingresos
**Vista**: `/proyecto/{slug}/ingresos`
- Registro de ingresos con categoría y comprobante
- Filtros por fecha, concepto, cliente
- Total del mes destacado
- Exportar a Excel

### Módulo 7: Egresos
**Vista**: `/proyecto/{slug}/egresos`
- Registro de egresos con categoría y archivo adjunto
- Filtros por fecha y categoría
- Total del mes destacado

### Módulo 8: Flujo de Caja
**Vista**: `/proyecto/{slug}/flujo-caja`
- Tabla mensual: Ingreso / Egreso / Saldo acumulado
- Gráfico de línea de saldo a lo largo del tiempo
- Balance actual del proyecto

### Módulo 9: Caja General
**Vista**: `/caja-general`
- Registro de ingresos y egresos de la empresa (no de proyectos)
- Saldo actual en tiempo real
- Upload de vouchers
- Filtros por tipo, fecha, proyecto

### Módulo 10: Colaboradores / RRHH
**Vista**: `/colaboradores`
- Lista de colaboradores con foto, cargo, departamento
- CRUD completo con upload de foto y contrato
- Registro de honorarios y tipo de pago

### Módulo 11: Pedidos Caja Chica
**Vista**: `/caja-chica`
- Listado de solicitudes con estado (pendiente/aprobado/rechazado)
- Botón de aprobar/rechazar para roles autorizados
- Upload de comprobante

### Módulo 12: Proveedores
**Vista**: `/proveedores`
- Lista de proveedores con deuda, RUC, categoría
- Control de montos total/pagado/pendiente
- Upload de contratos

### Módulo 13: Asistencias
**Vista**: `/asistencias`
- Marcado de entrada/salida con foto y geolocalización
- Reporte mensual por usuario
- Vista de resumen para RRHH

### Módulo 14: Inventario Oficina
**Vista**: `/inventario`
- Lista de bienes por categoría con estado
- CRUD con foto del bien
- Filtros por estado, categoría, responsable

### Módulo 15: Leads / Marketing
**Vista**: `/leads`
- Registro de prospectos desde Facebook, WhatsApp, etc.
- Estado del lead: nuevo → contactado → interesado → descartado
- Asignación de leads a asesores
- Estadísticas de conversión

### Módulo 16: Panel de Administración
**Vista**: `/admin/...`
- **Usuarios**: CRUD, asignar roles, asignar proyectos
- **Proyectos**: Crear nuevo proyecto inmobiliario (INSERT en tabla `proyectos`)
- **Permisos**: Ver y ajustar permisos por usuario
- **Páginas del sistema**: Configurar visibilidad del menú

---

## 7. Rutas del Sistema

```php
// routes/web.php

// Página de inicio → redirige al dashboard
Route::get('/', fn() => redirect()->route('dashboard.general'));

// Auth (Breeze)
require __DIR__.'/auth.php';

// Dashboard General (requiere autenticación)
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardGeneralController::class, 'index'])
         ->name('dashboard.general');

    // ─── Módulos con scope de PROYECTO ─────────────────────────────
    Route::prefix('proyecto/{proyecto:slug}')
         ->name('proyecto.')
         ->middleware(['auth', EnsureProyectoAccess::class])
         ->group(function () {

        Route::get('/dashboard', [Proyecto\DashboardController::class, 'index'])
             ->name('dashboard');

        Route::resource('lotes',          Proyecto\LoteController::class);
        Route::resource('clientes',       Proyecto\ClienteController::class);
        Route::resource('pagos',          Proyecto\PagoController::class);
        Route::resource('ingresos',       Proyecto\IngresoController::class);
        Route::resource('egresos',        Proyecto\EgresoController::class);
        Route::resource('requerimientos', Proyecto\RequerimientoController::class);

        Route::get('/cobranza',           [Proyecto\CronogramaController::class, 'index'])
             ->name('cobranza');
        Route::get('/flujo-caja',         [Proyecto\FlujoCajaController::class, 'index'])
             ->name('flujo-caja');
        Route::get('/documentos',         [Proyecto\DocumentoController::class, 'index'])
             ->name('documentos');
        Route::post('/documentos',        [Proyecto\DocumentoController::class, 'store'])
             ->name('documentos.store');

        // Exportaciones
        Route::get('/clientes/exportar',  [Proyecto\ClienteController::class, 'exportar'])
             ->name('clientes.exportar');
        Route::get('/ingresos/exportar',  [Proyecto\IngresoController::class, 'exportar'])
             ->name('ingresos.exportar');
    });

    // ─── Módulos GLOBALES ───────────────────────────────────────────
    Route::resource('caja-general',   Global\CajaGeneralController::class)
         ->middleware('permission:ver-caja-general');
    Route::resource('colaboradores',  Global\ColaboradorController::class)
         ->middleware('permission:ver-colaboradores');
    Route::resource('proveedores',    Global\ProveedorController::class)
         ->middleware('permission:ver-proveedores');
    Route::resource('caja-chica',     Global\PedidoCajaChicaController::class)
         ->middleware('permission:ver-pedidos-caja-chica');
    Route::resource('asistencias',    Global\AsistenciaController::class)
         ->middleware('permission:ver-asistencias');
    Route::resource('inventario',     Global\InventarioController::class)
         ->middleware('permission:ver-inventario');
    Route::resource('leads',          Global\LeadController::class)
         ->middleware('permission:ver-leads');

    // ─── PANEL DE ADMINISTRACIÓN (solo dueño) ──────────────────────
    Route::prefix('admin')->name('admin.')->middleware('role:dueño')->group(function () {
        Route::resource('proyectos', ProyectoController::class);
        Route::resource('users',     Global\Admin\UserController::class);
        Route::resource('permisos',  Global\Admin\PermisoController::class);
    });
});
```

---

## 8. Sprints de Desarrollo

### Sprint 1 — Fundación (3 días)
- [ ] Crear proyecto Laravel + instalar dependencias
- [ ] Configurar `.env` y base de datos
- [ ] Crear todas las migraciones en orden
- [ ] Crear todos los Eloquent Models con relaciones (`hasMany`, `belongsTo`, `belongsToMany`)
- [ ] Crear Seeders: Roles, Permisos, 2 Proyectos de prueba, 3 Usuarios (dueño, gerente, asesor)
- [ ] Ejecutar `php artisan migrate --seed`
- [ ] Configurar Tailwind + Vite
- [ ] **Entregable**: BD creada, login funcional, dashboard en blanco

### Sprint 2 — Auth + Layout + Admin (3 días)
- [ ] Personalizar vista de login (diseño de Inmobiliaria Beatriz)
- [ ] Crear layout principal `app.blade.php` con sidebar dinámico y navbar
- [ ] Sidebar muestra proyectos del usuario y módulos globales según rol
- [ ] Panel Admin: Gestión de usuarios (CRUD + asignar roles y proyectos)
- [ ] Panel Admin: Gestión de proyectos (crear proyecto → INSERT en `proyectos`)
- [ ] Middleware `EnsureProyectoAccess` funcionando
- [ ] **Entregable**: Login, layout, sidebar, admin de usuarios y proyectos

### Sprint 3 — Lotes + Dashboard por Proyecto (4 días)
- [ ] CRUD de lotes con validación
- [ ] Componente Livewire `LotesMap`: mapa visual de manzanas con colores por estado
- [ ] Click en lote abre modal con info + acción (reservar, liberar, asignar)
- [ ] Dashboard por proyecto con KPIs básicos (Chart.js)
- [ ] **Entregable**: Módulo de lotes completo y visual, dashboard de proyecto

### Sprint 4 — Clientes + Cobranza (5 días)
- [ ] CRUD de clientes con búsqueda en tiempo real (Livewire `ClienteTable`)
- [ ] Formulario de registro: seleccionar proyecto → lote disponible → datos personales
- [ ] Al guardar: actualizar estado del lote + generar cronograma automáticamente
- [ ] Vista de ficha de cliente: datos + historial de pagos + cronograma
- [ ] Módulo Cobranza: cronograma filtrable, botón "Registrar Pago"
- [ ] Al registrar pago: actualizar cronograma + generar ingreso automáticamente
- [ ] Exportar estado de cuenta del cliente (PDF con DomPDF)
- [ ] **Entregable**: Gestión completa de clientes y cobranza

### Sprint 5 — Ingresos, Egresos, Flujo de Caja (3 días)
- [ ] CRUD de ingresos y egresos por proyecto
- [ ] Filtros por fecha, categoría, exportar Excel
- [ ] Módulo Flujo de Caja: saldo acumulado, gráfico de línea
- [ ] **Entregable**: Control financiero por proyecto completo

### Sprint 6 — Dashboard General (2 días)
- [ ] `EstadisticasService` con queries optimizadas (una sola consulta con `WITH`)
- [ ] Cards consolidadas: total clientes, ingresos, egresos, flujo de caja
- [ ] Gráfico de barras: ingresos vs egresos por proyecto
- [ ] Gráfico de pie: estado global de lotes
- [ ] Tabla de ranking de asesores
- [ ] Filtro por rango de fechas con Livewire
- [ ] **Entregable**: Dashboard General funcionando con todos los proyectos

### Sprint 7 — Módulos Globales (4 días)
- [ ] Caja General (CRUD + saldo en tiempo real + vouchers)
- [ ] Colaboradores (CRUD + foto + departamento)
- [ ] Pedidos Caja Chica (flujo de aprobación)
- [ ] Proveedores (CRUD + montos + contratos)
- [ ] **Entregable**: Módulos financieros globales

### Sprint 8 — Módulos de Soporte (3 días)
- [ ] Asistencias (marcado con foto + geolocalización)
- [ ] Inventario Oficina (CRUD por categoría)
- [ ] Leads / Marketing (pipeline de leads)
- [ ] Documentos de clientes (upload a Storage)
- [ ] Requerimientos por proyecto
- [ ] **Entregable**: Sistema completo con todos los módulos

### Sprint 9 — Pulido y Producción (3 días)
- [ ] Notificaciones por email: cuotas vencidas (Laravel Scheduler)
- [ ] Optimización de queries (eager loading, índices)
- [ ] Tests básicos con PestPHP
- [ ] Configurar para Hostinger (`.htaccess`, `public/` como document root)
- [ ] Variables de entorno de producción
- [ ] **Entregable**: Sistema desplegado en producción

---

## 9. Convenciones y Estándares

### Nomenclatura
```
Models:       PascalCase singular   → Proyecto, Cliente, CronogramaPago
Controllers:  PascalCase + Controller → ClienteController
Migrations:   snake_case fecha       → 2024_01_01_create_clientes_table
Views:        kebab-case carpeta/archivo → clientes/index.blade.php
Livewire:     PascalCase carpeta     → Clientes/ClienteTable
Rutas:        kebab-case             → proyecto/{slug}/flujo-caja
```

### Controladores (patrón estándar)
```php
// Controladores de proyecto siempre reciben $proyecto como primer argumento
public function index(Proyecto $proyecto): View
{
    $this->authorize('access', $proyecto);  // Policy

    $clientes = $proyecto->clientes()
        ->with(['lote', 'asesor'])
        ->orderByDesc('created_at')
        ->paginate(20);

    return view('clientes.index', compact('proyecto', 'clientes'));
}
```

### Eager Loading (evitar N+1)
```php
// Siempre cargar relaciones con ->with()
$proyecto->load(['lotes', 'clientes.pagos', 'clientes.asesor']);
```

### Validación en Form Requests
```php
// Usar Form Requests dedicados, no validar en el controller
php artisan make:request StoreClienteRequest
php artisan make:request StorePagoRequest
```

---

## 10. Despliegue en Producción (Hostinger)

```bash
# En el servidor de Hostinger (SSH)
cd /home/usuario/

# Clonar el repositorio
git clone https://github.com/tu-repo/inmobiliaria-beatriz.git
cd inmobiliaria-beatriz

# Instalar dependencias
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Configurar .env de producción
cp .env.example .env
php artisan key:generate

# Editar .env con datos de producción (BD de Hostinger, mail, etc.)
nano .env

# Ejecutar migraciones + seeders iniciales
php artisan migrate --seed

# Optimizar
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permisos de carpetas
chmod -R 775 storage bootstrap/cache
```

### Configurar Document Root en Hostinger
En el panel de Hostinger → **Dominios** → **Administrar** → cambiar document root de  
`/home/usuario/inmobiliaria-beatriz` → `/home/usuario/inmobiliaria-beatriz/public`

---

## Resumen de Tiempos Estimados

| Sprint | Módulos | Días |
|---|---|---|
| 1 | Fundación (BD + Models + Seeders) | 3 |
| 2 | Auth + Layout + Admin | 3 |
| 3 | Lotes + Dashboard Proyecto | 4 |
| 4 | Clientes + Cobranza | 5 |
| 5 | Ingresos + Egresos + Flujo Caja | 3 |
| 6 | Dashboard General | 2 |
| 7 | Módulos Globales (Caja, RRHH) | 4 |
| 8 | Módulos de Soporte | 3 |
| 9 | Pulido + Deploy | 3 |
| **Total** | | **~30 días** |
