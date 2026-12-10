# HostPilot

Open-source hosting automation and billing platform — a WHMCS alternative.

## Current milestone

Laravel application foundation with a React + TypeScript interface and the first Domain Automation module boundary.

## Stack

- PHP 8.3+ / Laravel 12
- MySQL
- Redis (queues/cache)
- React + TypeScript + Vite
- Tailwind CSS

## Development

1. Install PHP dependencies: `composer install`
2. Install JS dependencies: `npm install`
3. Copy environment: `cp .env.example .env`
4. Generate app key: `php artisan key:generate`
5. Configure database in `.env`, then run `php artisan migrate`
6. Start app: `php artisan serve`
7. Start frontend: `npm run dev`

Never commit `.env`, API tokens, registrar credentials, or production secrets.

## Domain automation roadmap

- Registrar abstraction and capability contracts
- Domain availability checks
- Registration, transfer, renewal and nameserver workflows
- DNS record management
- Auditable order lifecycle and queued provisioning

Registrar operations must remain disabled until a real registrar adapter and credentials are configured.
