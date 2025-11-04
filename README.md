# Sky Link - Global Airport Management System (GAMS)

A comprehensive aviation operations command center built with Laravel (backend) and React (frontend) to manage, coordinate, and accelerate the movement of flights, passengers, and baggage across the entire airport.

## Project Structure

```
sky_link/
├── backend/          # Laravel API backend
├── frontend/         # React frontend application
└── README.md         # This file
```

## Features

### Core Modules

1. **Flight Management**
   - Real-time flight tracking within 100-mile radius
   - Status updates (Scheduled, Airborne, Landed, Delayed, Canceled)
   - Estimated Arrival Time (ETA) management
   - Automatic audit logging

2. **Passenger Management**
   - Passenger manifest tracking
   - Connection flight management
   - Tight connection detection (< 45 minutes)
   - Baggage tracking
   - Lost & Found system

3. **Gates and Stands**
   - Gate assignment optimization algorithm
   - Maintenance window management
   - Gate availability status
   - Aircraft size compatibility

4. **Ground Handling**
   - Turnaround task management (Fueling, Catering, Baggage, Cleaning)
   - Mobile interfaces for handlers
   - SLA tracking with color-coded dashboards
   - Real-time status updates

5. **Security Protocols**
   - Security incident tracking
   - Dwell time alerts
   - Camera analytics integration
   - TSA compliance reporting
   - 90-day data retention

6. **System Monitoring**
   - System health dashboard
   - Server uptime and performance monitoring
   - Automatic alerts

## Database Schema

### Core Tables

- **aircraft** - Aircraft information and specifications
- **flights** - Flight schedules and status
- **gates** - Gate/stand information
- **employees** - Employee records by department
- **flight_gate_assignments** - Gate assignments for flights
- **turnaround_tasks** - Ground handling tasks
- **passenger_manifests** - Passenger records per flight
- **security_incidents** - Security event tracking

### Additional Tables

- **gate_maintenance_windows** - Gate maintenance scheduling
- **lost_items** - Lost & Found items
- **custom_alerts** - Customizable alert system

## Tech Stack

### Backend (Laravel)
- Laravel 12.x
- PHP 8.2+
- MySQL/PostgreSQL
- UUID primary keys
- RESTful API

### Frontend (React)
- React 18.x
- Modern UI framework
- Real-time updates
- Mobile-responsive design

## Setup Instructions

### Backend Setup

1. Navigate to backend directory:
```bash
cd backend
```

2. Copy environment file:
```bash
cp .env.example .env
```

3. Update `.env` with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sky_link
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. Install dependencies:
```bash
composer install
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Run migrations:
```bash
php artisan migrate
```

7. Start the development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

### Frontend Setup

1. Navigate to frontend directory:
```bash
cd frontend
```

2. Install dependencies:
```bash
npm install
```

3. Start the development server:
```bash
npm start
```

The application will be available at `http://localhost:3000`

## API Endpoints (To Be Implemented)

### Flights
- `GET /api/flights` - List all flights
- `GET /api/flights/{id}` - Get flight details
- `PUT /api/flights/{id}/eta` - Update ETA
- `GET /api/flights/radar` - Real-time radar data

### Passengers
- `GET /api/passengers/search` - Search passengers
- `GET /api/passengers/{ticket}` - Get passenger details

### Gates
- `GET /api/gates` - List all gates
- `POST /api/gates/{id}/assign` - Assign gate to flight
- `POST /api/gates/{id}/maintenance` - Create maintenance window

### Turnaround Tasks
- `GET /api/tasks` - List turnaround tasks
- `PUT /api/tasks/{id}/status` - Update task status

### Security
- `GET /api/security/incidents` - List security incidents
- `POST /api/security/incidents` - Create incident
- `GET /api/security/reports` - Generate compliance reports

## User Roles

- Air Traffic Controller
- Airline Operations Manager
- Customs Agent
- Passenger Service Agent
- Airport Retail Manager
- Lost & Found Clerk
- Gate Assignment Coordinator
- Maintenance Crew Chief
- Fueling Operator
- Baggage Handler
- Catering Supervisor
- Ramp Manager
- Security Officer
- TSA Compliance Auditor
- IT System Administrator

## Development Status

### Completed ✅
- Laravel backend structure
- React frontend structure
- Database migrations (all core tables)
- Eloquent models with relationships
- UUID primary keys implementation

### In Progress 🔄
- API Controllers
- Real-time updates (WebSockets)
- Gate assignment optimization algorithm
- Frontend components

### Pending 📋
- Authentication system
- Real-time radar map
- Mobile interfaces
- Security dashboard
- Notification system
- PDF report generation
- System health monitoring

## Contributing

This is a development project. Contributions and improvements are welcome!

## License

Proprietary - Internal Use Only






