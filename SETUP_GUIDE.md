# Sky Link - Setup and Next Steps

## What Has Been Completed

### ✅ Backend Foundation
1. **Laravel 12.x** installed and configured
2. **Database Migrations** - All 11 tables created:
   - aircraft
   - flights
   - gates
   - employees
   - flight_gate_assignments
   - turnaround_tasks
   - passenger_manifests
   - security_incidents
   - gate_maintenance_windows
   - lost_items
   - custom_alerts

3. **Eloquent Models** - All models created with:
   - UUID primary keys
   - Relationships defined
   - Fillable attributes
   - Type casting

4. **API Controllers** - Skeleton controllers created:
   - FlightController
   - PassengerController
   - GateController
   - TurnaroundTaskController
   - SecurityController

### ✅ Frontend Foundation
1. **React Application** - Create React App initialized

## Next Steps to Complete the System

### 1. Complete API Routes (`backend/routes/api.php`)
Add routes for all controllers:
```php
Route::apiResource('flights', FlightController::class);
Route::apiResource('passengers', PassengerController::class);
Route::apiResource('gates', GateController::class);
Route::apiResource('tasks', TurnaroundTaskController::class);
Route::apiResource('security', SecurityController::class);

// Custom routes
Route::get('/flights/radar', [FlightController::class, 'radar']);
Route::put('/flights/{id}/eta', [FlightController::class, 'updateETA']);
Route::post('/gates/{id}/assign', [GateController::class, 'assign']);
Route::get('/passengers/search', [PassengerController::class, 'search']);
```

### 2. Implement API Controllers
Each controller needs CRUD operations:
- `index()` - List all
- `show($id)` - Get details
- `store(Request $request)`冻Create new
- `update(Request $request, $id)` - Update
- `destroy($id)` - Delete

### 3. Add Authentication
- Install Laravel Sanctum: `composer require laravel/sanctum`
- Configure Sanctum
- Create authentication endpoints
- Protect API routes with middleware

### 4. Implement Gate Assignment Algorithm
Create a service class (`app/Services/GateAssignmentService.php`):
- Check aircraft size compatibility
- Calculate minimum turnaround time (TAT)
- Consider connecting passenger flow
- Respect maintenance windows
- Minimize taxi and walking time

### 5. Real-Time Updates (WebSockets)
- Install Laravel Echo and Pusher/Soketi
- Create broadcast events
- Set up channels for real-time updates

### 6. React Frontend Setup
Install dependencies:
```bash
cd frontend
npm install axios react-router-dom @tanstack/react-query
npm install socket.io-client  # For real-time updates
```

Create folder structure:
```
frontend/src/
├── components/
│   ├── FlightRadar/
│   ├── GateDashboard/
│   ├── PassengerSearch/
│   └── TurnaroundTasks/
├── pages/
│   ├── Dashboard/
│   ├── Flights/
│   ├── Gates/
│   └── Security/
├── services/
│   └── api.js
└── App.js
```

### 7. Key Features to Implement

#### Air Traffic Controller Dashboard
- Real-time radar map (use leaflet or react-map-gl)
- Auto-refresh every 5 seconds
- Filterable by status, airline, etc.

#### Gate Assignment Interface
- Visual gate layout
- Drag-and-drop flight assignment
- Maintenance window indicators
- Optimization suggestions

#### Mobile Interfaces
- Baggage Handler interface
- Catering Supervisor checklist
- Touch-friendly UI

#### Security Dashboard
- Incident list
- Camera feed integration (simulated)
- Dwell time alerts
- PDF report generation

### 8. Additional Services to Create

#### Notification System
- Email notifications
- SMS notifications (via Twilio)
- In-app notifications
- Push notifications for mobile

#### PDF Report Generation
- Install: `composer require barryvdh/laravel-dompdf`
- Create report templates
- Generate TSA compliance reports

#### System Health Monitoring
- Server metrics endpoint
- CPU, memory, network monitoring
- Alert system for capacity drops

## Database Configuration

Update `backend/.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sky_link
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:
```bash
cd backend
php artisan migrate
```

## Testing the Setup

1. Start Laravel server:
```bash
cd backend
php artisan serve
```

2. Start React dev server:
```bash
cd frontend
npm start
```

3. Test API endpoints with Postman or curl

## Useful Commands

### Backend
```bash
php artisan make:migration create_table_name
php artisan migrate
php artisan make:controller ControllerName
php artisan make:model ModelName
php artisan route:list
```

### Frontend
```bash
npm install package-name
npm start
npm run build
```

## Important Notes

1. **CORS Configuration**: Update `backend/config/cors.php` to allow frontend origin
2. **Environment Variables**: Copy `.env.example` to `.env` and configure
3. **UUID Generation**: Laravel 9+ uses `Illuminate\Database\Eloquent\Concerns\HasUuids`
4. **Real-time Updates**: Consider using Laravel Broadcasting with Pusher or Soketi
5. **File Uploads**: Configure storage for lost item photos

## Support and Documentation

- Laravel Docs: https://laravel.com/docs
- React Docs: https://react.dev
- API Design: Follow RESTful conventions






