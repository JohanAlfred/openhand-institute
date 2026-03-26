# Institute Management System

A comprehensive educational institute management system with web portal, student mobile app, and staff mobile app.

## Phase 1 - Foundation (Completed)

### Backend (Laravel)
- Laravel 11 with PHP 8.2
- JWT Authentication (php-open-source-saver/jwt-auth)
- Role-based access control (Admin, Staff, Teacher, Student, Parent)
- PostgreSQL database
- Redis for caching and queues

### Frontend (React + Vite + Tailwind)
- React 18 with TypeScript
- Vite build system
- Tailwind CSS with custom theme (Liquid Glass + Bento Grid)
- React Router for navigation
- Zustand for state management
- Axios for API calls

### Mobile (React Native + Expo)
- Expo Router for navigation
- Secure token storage
- Role-based UI adaptation

## Quick Start

### Prerequisites
- Docker & Docker Compose
- Node.js 22+
- PHP 8.2 (for local development)

### Database Setup
```bash
docker-compose up -d
```

### Backend Setup
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### Frontend Setup
```bash
cd frontend
npm install
npm run dev
```

### Mobile Setup
```bash
cd mobile
npm install
npx expo start
```

## Demo Credentials
- Admin: admin@institute.com / password123
- Staff: staff@institute.com / password123
- Teacher: teacher@institute.com / password123
- Student: student@institute.com / password123
- Parent: parent@institute.com / password123

## Project Structure
```
/workspace/project
├── backend/          # Laravel API
├── frontend/          # React Web Portal
├── mobile/            # React Native Mobile App
├── docker-compose.yml # Database services
└── README.md
```

## Next Phases
- Phase 2: Core Modules (Batches, Subjects, Schedules)
- Phase 3: Student Management & Enrollment
- Phase 4: Payment & Billing System
- Phase 5: QR Code & Attendance System
- Phase 6: Resource Management (Tutes)
- Phase 7: Repeat Class Feature
- Phase 8: Integration & Testing