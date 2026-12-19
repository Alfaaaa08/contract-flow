# ContractFlow 📋

> A modern, multi-tenant contract management system built with Laravel and React

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![React](https://img.shields.io/badge/React-18.x-61DAFB?style=flat&logo=react)](https://reactjs.org)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-2.x-9553E9?style=flat)](https://inertiajs.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Status](https://img.shields.io/badge/Status-In%20Development-yellow.svg)]()

## 🚀 About

ContractFlow is a contract management platform designed for businesses to manage their contracts, clients, and contract types across multiple tenants.

### ✨ Key Features

- 🏢 **Multi-Tenant Architecture** - Shared database with tenant-scoped models; every query is scoped to the authenticated user's tenant and fails closed when no tenant is resolved
- 📝 **Contract Management** - Create, edit, and track contracts lifecycle
- 👥 **Client Management** - Organize and manage client relationships
- 🏷️ **Contract Types** - Categorize contracts with custom types
- 🔍 **Advanced Filtering** - Search and filter contracts by name and status
- 📊 **Contract Stats** - Totals, value and contracts expiring in the next 30 days
- 🔐 **REST API** - JWT authentication and OpenAPI (Swagger) documentation
- 🎨 **Modern UI** - React, Tailwind CSS and shadcn/ui

### 🚧 Status

The JWT REST API is the actively developed part of the project. The Inertia web UI inherited from the starter kit is being reworked to use the same tenant model. See [ROADMAP.md](ROADMAP.md) for what comes next.

### 🛠️ Tech Stack

**Backend:**
- [Laravel 12](https://laravel.com) - PHP Framework
- [PostgreSQL](https://www.postgresql.org) - Primary Database
- [Stancl/Tenancy](https://tenancyforlaravel.com) - Multi-tenancy Package
- [tymon/jwt-auth](https://github.com/tymondesigns/jwt-auth) - JWT Authentication
- [L5-Swagger](https://github.com/DarkaOnLine/L5-Swagger) - OpenAPI Documentation

**Frontend:**
- [React 18](https://reactjs.org) - UI Library
- [Inertia.js](https://inertiajs.com) - Modern Monolith Adapter
- [Tailwind CSS](https://tailwindcss.com) and [shadcn/ui](https://ui.shadcn.com) - Styling and Components
- [TanStack Table](https://tanstack.com/table) - Data Tables
- [Vite](https://vitejs.dev) - Build Tool

**Development & Testing:**
- [Pest PHP](https://pestphp.com) - Backend Testing Framework
- [Vitest](https://vitest.dev) and [React Testing Library](https://testing-library.com/react) - Frontend Testing (configured)

## 🙏 Origins & Credits

ContractFlow started from [laravel-multi-tenant-saas-starter](https://github.com/alihamzahq/laravel-multi-tenant-saas-starter) by [Ali Hamza](https://github.com/alihamzahq), released under the MIT license. The starter provided the initial Laravel 12 + Inertia/React setup, the Stancl Tenancy wiring, the central admin panel, tenant authentication and a projects module (December 2025). Its planning notes are kept in [`docs/`](docs).

Everything contract-specific was built on top of it: the contract, client and contract type domain; the move from one database per tenant to a shared database with tenant-scoped models; the contracts UI; the JWT REST API with OpenAPI documentation; and the test suite.

## 📄 License

MIT. See [LICENSE](LICENSE), which keeps the starter kit's copyright notice.
