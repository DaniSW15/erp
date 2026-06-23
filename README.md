readme_content = """# ERP Admin System (ERN)

Sistema de administración de ERP, infraestructura, redes, comunicaciones, respaldos y seguridad.

## 📋 Tabla de Contenidos

- [Descripción](#descripción)
- [Arquitectura](#arquitectura)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Dominios](#dominios)
- [API Endpoints](#api-endpoints)
- [Colas y Scheduling](#colas-y-scheduling)
- [Documentación API (Swagger)](#documentación-api-swagger)
- [Testing](#testing)
- [Comandos Útiles](#comandos-útiles)
- [Seguridad](#seguridad)
- [Contribución](#contribución)
- [Licencia](#licencia)

---

## 🎯 Descripción

ERN es un sistema integral para la administración de:

- **ERP**: Gestión y conexión con sistemas ERP externos (MySQL, SQL Server, PostgreSQL)
- **Infraestructura**: Monitoreo de servidores, redes y equipos de comunicación
- **Bases de Datos**: Administración de múltiples motores de base de datos
- **Respaldos**: Creación, programación y verificación de backups automatizados
- **Seguridad**: Control de acceso, auditoría y alertas de seguridad
- **Comunicaciones**: Configuración de servicios de internet, correo y equipos

### Características Principales

- Arquitectura **Domain-Driven Design (DDD)** con Laravel
- API RESTful documentada con **Swagger/OpenAPI**
- Procesamiento asíncrono con **colas y jobs**
- Scheduling automático de tareas (respaldos, monitoreo)
- Conexión SSH para administración remota de servidores
- Notificaciones multi-canal (email, Slack, logs)
- Frontend desacoplado (preparado para Svelte/Angular)

---

## 🏗️ Arquitectura

### Patrones Implementados

| Patrón                   | Uso                                                        |
| ------------------------ | ---------------------------------------------------------- |
| **Domain-Driven Design** | Separación por áreas de negocio (Backup, Server, Security) |
| **Repository Pattern**   | Abstracción del acceso a datos                             |
| **Service Layer**        | Lógica de negocio pura, reusable                           |
| **Actions**              | Operaciones atómicas y testeables                          |
| **DTOs**                 | Transferencia tipada de datos                              |
| **Jobs/Queues**          | Procesamiento asíncrono de tareas pesadas                  |

### Stack Tecnológico

| Capa                    | Tecnología                    |
| ----------------------- | ----------------------------- |
| Backend                 | Laravel 11 (PHP 8.3+)         |
| Base de Datos Principal | MySQL 8.0+                    |
| Conexiones Externas     | MySQL, SQL Server, PostgreSQL |
| Colas                   | Database (Redis opcional)     |
| Autenticación API       | Laravel Sanctum               |
| Documentación           | Swagger/OpenAPI (l5-swagger)  |
| SSH Remoto              | phpseclib                     |
| Frontend (futuro)       | SvelteKit                     |

---

## 📋 Requisitos

- PHP >= 8.3
- Composer >= 2.0
- MySQL >= 8.0
- Node.js >= 20 (para frontend futuro)
- Extensión PHP: `pdo_mysql`, `mbstring`, `openssl`, `json`, `fileinfo`

---

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/ern.git
cd ern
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

Editar `.env`:

```env
APP_NAME=ERN
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ern
DB_USERNAME=root
DB_PASSWORD=tu_password

QUEUE_CONNECTION=database

# Conexiones ERP externas (opcional)
ERP_DB_HOST=192.168.1.100
ERP_DB_DATABASE=erp_cliente
ERP_DB_USERNAME=readonly
ERP_DB_PASSWORD=secret
```

### 4. Crear base de datos

```bash
mysql -u root -p -e "CREATE DATABASE ern CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Configurar colas

```bash
php artisan queue:table
php artisan migrate
```

### 7. Generar documentación Swagger

```bash
php artisan l5-swagger:generate
```

### 8. Iniciar servidor

```bash
# Terminal 1: Servidor web
php artisan serve

# Terminal 2: Worker de colas
php artisan queue:work --verbose
```

Acceder a:

- **API**: http://localhost:8000/api/v1
- **Documentación Swagger**: http://localhost:8000/api/documentation
- **Health Check**: http://localhost:8000/api/health

---

## ⚙️ Configuración

### Configuración de SSH para servidores remotos

1. Generar clave SSH (si no existe):

```bash
ssh-keygen -t rsa -b 4096 -C "ern@tuempresa.com"
```

2. Agregar clave pública a servidores destino:

```bash
ssh-copy-id -i ~/.ssh/id_rsa.pub usuario@servidor-remoto
```

3. Configurar en la base de datos:

```bash
php artisan tinker
>>> \\App\\Domains\\Server\\Models\\Server::create([
...     'name' => 'Servidor Producción',
...     'host' => '192.168.1.100',
...     'ssh_port' => 22,
...     'ssh_username' => 'admin',
...     'auth_type' => 'key',
...     'auth_credential' => '/home/usuario/.ssh/id_rsa',
...     'is_active' => true,
... ]);
```

### Configuración de Scheduling (Cron)

Agregar al crontab:

```bash
* * * * * cd /var/www/ern && php artisan schedule:run >> /dev/null 2>&1
```

O en desarrollo:

```bash
php artisan schedule:work
```

---

## 📁 Estructura del Proyecto

```
ern/
├── app/
│   ├── Console/
│   │   ├── Commands/              # Comandos CLI personalizados
│   │   │   ├── BackupRunCommand.php
│   │   │   ├── ScheduleBackupCommand.php
│   │   │   └── CheckFailedBackupsCommand.php
│   │   └── Kernel.php           # Scheduling automático
│   │
│   ├── Domains/                 # Lógica de negocio por dominio
│   │   ├── Backup/
│   │   │   ├── Actions/
│   │   │   │   └── CreateBackupAction.php
│   │   │   ├── Data/
│   │   │   │   └── CreateBackupDTO.php
│   │   │   ├── Enums/
│   │   │   │   └── BackupStatus.php
│   │   │   ├── Models/
│   │   │   │   └── Backup.php
│   │   │   ├── Repositories/
│   │   │   │   ├── BackupRepositoryInterface.php
│   │   │   │   └── EloquentBackupRepository.php
│   │   │   └── Services/
│   │   │       ├── BackupExecutorService.php
│   │   │       └── LocalBackupExecutorService.php
│   │   │
│   │   ├── Infrastructure/
│   │   │   ├── Models/
│   │   │   │   └── Server.php
│   │   │   ├── Repositories/
│   │   │   │   ├── ServerRepositoryInterface.php
│   │   │   │   └── EloquentServerRepository.php
│   │   │   └── Services/
│   │   │       ├── ServerConnector.php
│   │   │       └── NotificationService.php
│   │   │
│   │   ├── Security/            # (Pendiente implementación)
│   │   └── Erp/                 # (Pendiente implementación)
│   │
│   ├── Features/
│   │   └── Api/
│   │       └── BackupController.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   │   └── CreateBackupRequest.php
│   │   └── Resources/
│   │       └── BackupResource.php
│   │
│   ├── Jobs/
│   │   └── ProcessBackupJob.php
│   │
│   ├── Models/                  # Models base de Laravel
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── ...
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php                  # Rutas API v1
│   ├── web.php
│   └── console.php
├── storage/
├── tests/
│   ├── Feature/
│   │   └── Domains/
│   │       └── Backup/
│   │           └── CreateBackupActionTest.php
│   └── Unit/
├── .env.example
├── composer.json
├── phpunit.xml
└── README.md
```

---

## 🏢 Dominios

### Backup

Gestión completa de respaldos: creación, programación, monitoreo y recuperación.

**Estados de un backup:**

- `pending` - Pendiente de ejecución
- `running` - En ejecución
- `completed` - Completado exitosamente
- `failed` - Falló
- `verifying` - En verificación de integridad

**Tipos de backup:**

- `full` - Respaldo completo del servidor
- `incremental` - Solo cambios desde el último backup
- `database` - Respaldo específico de base de datos

### Infrastructure

Administración de servidores, redes y conectividad.

**Funcionalidades:**

- Registro de servidores con credenciales SSH
- Verificación de conectividad (ping/SSH)
- Ejecución remota de comandos
- Notificaciones de estado

### Security (Pendiente)

- Roles y permisos (Spatie Permission)
- Auditoría de actividades
- Control de acceso lógico
- Alertas de seguridad

### ERP (Pendiente)

- Conexión a ERPs externos
- Sincronización de datos
- Logs de integración

---

## 🔌 API Endpoints

### Backups

| Método | Endpoint                             | Descripción                     |
| ------ | ------------------------------------ | ------------------------------- |
| `POST` | `/api/v1/backups`                    | Crear nuevo backup (encola job) |
| `GET`  | `/api/v1/servers/{serverId}/backups` | Listar backups de un servidor   |
| `GET`  | `/api/v1/backups/{id}`               | Ver detalle de un backup        |
| `GET`  | `/api/v1/backups/failed/recent`      | Backups fallidos últimas 24h    |

### Health Check

| Método | Endpoint      | Descripción                  |
| ------ | ------------- | ---------------------------- |
| `GET`  | `/api/health` | Verificar estado del sistema |

### Ejemplos de uso

**Crear backup:**

```bash
curl -X POST http://localhost:8000/api/v1/backups \\
  -H "Content-Type: application/json" \\
  -d '{
    "server_id": 1,
    "type": "database",
    "database_name": "erp_production",
    "notify_on_complete": true
  }'
```

**Respuesta:**

```json
{
    "message": "Respaldo encolado correctamente",
    "server_id": 1,
    "type": "database",
    "status": "queued"
}
```

**Listar backups:**

```bash
curl http://localhost:8000/api/v1/servers/1/backups
```

---

## ⏰ Colas y Scheduling

### Jobs Disponibles

| Job                | Descripción                        | Cuándo se ejecuta |
| ------------------ | ---------------------------------- | ----------------- |
| `ProcessBackupJob` | Ejecuta un backup en segundo plano | API o scheduling  |

### Scheduling Automático

Configurado en `app/Console/Kernel.php`:

| Tarea              | Frecuencia   | Hora     |
| ------------------ | ------------ | -------- |
| Backup full diario | Diaria       | 02:00 AM |
| Backup incremental | Cada 4 horas | --:00    |
| Verificar fallos   | Cada hora    | --:00    |

### Comandos CLI

```bash
# Ejecutar backup manual
php artisan backup:run 1 database --database=erp_db

# Programar backups para todos los servidores activos
php artisan backup:schedule --type=full

# Verificar backups fallidos
php artisan backup:check-failed

# Ver jobs en cola
php artisan queue:monitor

# Reintentar jobs fallidos
php artisan queue:retry all
```

---

## 📚 Documentación API (Swagger)

La documentación interactiva está disponible en:

```
http://localhost:8000/api/documentation
```

### Generar documentación

```bash
php artisan l5-swagger:generate
```

### Anotaciones en controladores

Los endpoints están documentados con anotaciones OpenAPI en los controladores:

```php
/**
 * @OA\\Post(
 *     path="/api/v1/backups",
 *     summary="Crear respaldo",
 *     tags={"Backups"},
 *     ...
 * )
 */
```

---

## 🧪 Testing

### Ejecutar tests

```bash
# Todos los tests
php artisan test

# Con coverage
php artisan test --coverage

# Tests específicos
php artisan test --filter=BackupTest
```

### Estructura de tests

```
tests/
├── Feature/
│   └── Domains/
│       └── Backup/
│           ├── CreateBackupActionTest.php
│           └── BackupApiTest.php
└── Unit/
    └── Domains/
        └── Backup/
            └── BackupStatusTest.php
```

### Ejemplo de test

```php
<?php

namespace Tests\\Feature\\Domains\\Backup;

use Tests\\TestCase;
use App\\Domains\\Backup\\Actions\\CreateBackupAction;
use App\\Domains\\Backup\\Data\\CreateBackupDTO;
use App\\Domains\\Server\\Models\\Server;

class CreateBackupActionTest extends TestCase
{
    public function test_can_create_backup(): void
    {
        $server = Server::factory()->create();

        $dto = new CreateBackupDTO(
            serverId: $server->id,
            type: 'full',
            notifyOnComplete: false,
        );

        $action = app(CreateBackupAction::class);
        $backup = $action->execute($dto);

        $this->assertDatabaseHas('backups', [
            'id' => $backup->id,
            'server_id' => $server->id,
            'type' => 'full',
        ]);
    }
}
```

---

## 🛠️ Comandos Útiles

```bash
# Desarrollo
php artisan serve                    # Iniciar servidor
php artisan queue:work               # Procesar colas
php artisan schedule:work            # Ejecutar scheduling
php artisan tinker                   # Consola interactiva

# Base de datos
php artisan migrate:fresh --seed     # Resetear BD con datos de prueba
php artisan db:seed --class=ServerSeeder

# Caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Documentación
php artisan l5-swagger:generate

# Mantenimiento
php artisan down                     # Modo mantenimiento
php artisan up                       # Salir de mantenimiento
```

---

## 🔒 Seguridad

### Autenticación

- Implementar Laravel Sanctum para autenticación API
- Tokens por usuario con permisos específicos
- Middleware de autenticación en rutas sensibles

### Credenciales SSH

- Las credenciales se almacenan encriptadas en la BD
- Uso de claves SSH preferido sobre passwords
- Rotación periódica de claves recomendada

### Buenas prácticas

- Nunca commitear `.env`
- Usar HTTPS en producción
- Rate limiting en API
- Validación estricta en Form Requests
- Logs de auditoría con spatie/laravel-activitylog

---

## 🤝 Contribución

1. Fork el repositorio
2. Crear rama feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commitear cambios (`git commit -am 'Agregar funcionalidad X'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Crear Pull Request

### Estándares de código

- PSR-12
- PHPStan nivel 8
- Tests obligatorios para nuevas funcionalidades
- Documentación Swagger para nuevos endpoints

---

## 📄 Licencia

Este proyecto es privado y confidencial. Uso exclusivo para [Tu Empresa].

---

## 📞 Soporte

- **Email**: soporte@tuempresa.com
- **Issues**: [GitHub Issues](https://github.com/tu-usuario/ern/issues)
- **Documentación**: [Wiki](https://github.com/tu-usuario/ern/wiki)

---

## 🗺️ Roadmap

- [x] Dominio Backup (completo)
- [x] Colas y Scheduling
- [x] Documentación Swagger
- [ ] Dominio Server/Infraestructura (monitoreo)
- [ ] Dominio Security (roles, permisos, auditoría)
- [ ] Dominio ERP (conexiones externas)
- [ ] Frontend SvelteKit
- [ ] Dashboard en tiempo real (WebSockets)
- [ ] Reportes y métricas
- [ ] Integración con Slack/Teams

---

**Desarrollado con ❤️ usando Laravel y Domain-Driven Design.**
"""

# Guardar el archivo

with open('/mnt/agents/output/README.md', 'w', encoding='utf-8') as f:
f.write(readme_content)

print("README.md generado exitosamente")
print(f"Tamaño: {len(readme_content)} caracteres")
