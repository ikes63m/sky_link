<?php

namespace Database\Seeders;

use App\Models\Aircraft;
use App\Models\Employee;
use App\Models\Gate;
use App\Models\Flight;
use App\Models\FlightGateAssignment;
use App\Models\TurnaroundTask;
use App\Models\PassengerManifest;
use App\Models\SecurityIncident;
use App\Models\GateMaintenanceWindow;
use App\Models\LostItem;
use App\Models\CustomAlert;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PopulateDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting database population...');

        // 1. Create Aircraft (100 entries)
        $this->command->info('Creating 100 aircraft...');
        $aircraftIataCodes = ['B738', 'A320', 'B777', 'A350', 'B787', 'A380', 'B737', 'A330', 'E190', 'CRJ9'];
        $aircraftModels = [
            'B738' => 'Boeing 737-800',
            'A320' => 'Airbus A320',
            'B777' => 'Boeing 777',
            'A350' => 'Airbus A350',
            'B787' => 'Boeing 787 Dreamliner',
            'A380' => 'Airbus A380',
            'B737' => 'Boeing 737 MAX',
            'A330' => 'Airbus A330',
            'E190' => 'Embraer E190',
            'CRJ9' => 'Bombardier CRJ-900',
        ];
        $aircraft = [];
        for ($i = 0; $i < 100; $i++) {
            $iata = $aircraftIataCodes[$i % count($aircraftIataCodes)];
            $aircraft[] = Aircraft::create([
                'iata_code' => $iata,
                'model_name' => $aircraftModels[$iata],
                'max_passenger_capacity' => rand(150, 450),
                'max_fuel_liters' => rand(20000, 250000),
                'last_service_date' => Carbon::now()->subDays(rand(1, 180)),
            ]);
        }

        // 2. Create Employees (100 entries)
        $this->command->info('Creating 100 employees...');
        $departments = ['Security', 'ATC', 'Ramp', 'Catering', 'Baggage', 'Gate_Assignment', 'Customs', 'Maintenance', 'IT', 'Lost_Found', 'Retail'];
        $jobTitles = [
            'Security' => 'Security Officer',
            'ATC' => 'Air Traffic Controller',
            'Ramp' => 'Ramp Manager',
            'Catering' => 'Catering Supervisor',
            'Baggage' => 'Baggage Handler',
            'Gate_Assignment' => 'Gate Coordinator',
            'Customs' => 'Customs Agent',
            'Maintenance' => 'Maintenance Crew Chief',
            'IT' => 'System Administrator',
            'Lost_Found' => 'Lost & Found Clerk',
            'Retail' => 'Retail Manager',
        ];
        $employees = [];
        for ($i = 0; $i < 100; $i++) {
            $dept = $departments[$i % count($departments)];
            $employees[] = Employee::create([
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'department' => $dept,
                'job_title' => $jobTitles[$dept],
                'contact_phone' => '+1' . rand(2000000000, 9999999999),
                'is_active' => rand(0, 10) < 9, // 90% active
            ]);
        }

        // 3. Create Gates (100 entries)
        $this->command->info('Creating 100 gates...');
        $terminals = ['T1', 'T2', 'T3', 'T4', 'T5'];
        $aircraftSizes = ['Small', 'Medium', 'Large'];
        $gates = [];
        for ($i = 0; $i < 100; $i++) {
            $terminal = $terminals[$i % count($terminals)];
            $gateNum = chr(65 + ($i % 26)) . (floor($i / 26) + 1); // A1, A2, ..., Z4
            $gates[] = Gate::create([
                'terminal_code' => $terminal,
                'gate_number' => $gateNum,
                'max_aircraft_size' => $aircraftSizes[array_rand($aircraftSizes)],
                'is_operational' => rand(0, 10) < 8, // 80% operational
                'notes' => rand(0, 1) ? fake()->sentence() : null,
            ]);
        }

        // 4. Create Flights (100 entries)
        $this->command->info('Creating 100 flights...');
        $airlineCodes = ['SKY', 'AA', 'UA', 'DL', 'BA', 'LH', 'AF', 'EK', 'SQ', 'CX'];
        $airports = ['JFK', 'LAX', 'ORD', 'MIA', 'DFW', 'ATL', 'SFO', 'SEA', 'DEN', 'BOS', 'LHR', 'CDG', 'DXB', 'NRT', 'SIN'];
        $statuses = ['Scheduled', 'Airborne', 'Landed', 'Delayed', 'Canceled'];
        $flights = [];
        for ($i = 0; $i < 100; $i++) {
            $departure = Carbon::now()->addHours(rand(-24, 48));
            $flights[] = Flight::create([
                'aircraft_id' => $aircraft[array_rand($aircraft)]->aircraft_id,
                'airline_code' => $airlineCodes[$i % count($airlineCodes)],
                'flight_number' => $airlineCodes[$i % count($airlineCodes)] . rand(100, 9999),
                'origin_airport_iata' => $airports[array_rand($airports)],
                'destination_airport_iata' => $airports[array_rand($airports)],
                'scheduled_departure' => $departure,
                'actual_arrival' => in_array($statuses[array_rand($statuses)], ['Landed']) 
                    ? $departure->copy()->addHours(rand(2, 12)) 
                    : null,
                'status' => $statuses[array_rand($statuses)],
                'current_passenger_count' => rand(50, 350),
            ]);
        }

        // 5. Create Gate Maintenance Windows (100 entries)
        $this->command->info('Creating 100 gate maintenance windows...');
        for ($i = 0; $i < 100; $i++) {
            $gate = $gates[array_rand($gates)];
            $start = Carbon::now()->addHours(rand(-12, 72));
            GateMaintenanceWindow::create([
                'gate_id' => $gate->gate_id,
                'reported_by_employee_id' => $employees[array_rand($employees)]->employee_id,
                'reason' => fake()->randomElement([
                    'Electrical repairs',
                    'Plumbing maintenance',
                    'Jet bridge inspection',
                    'Surface repairs',
                    'Equipment replacement',
                    'Scheduled maintenance',
                ]),
                'start_time' => $start,
                'end_time' => $start->copy()->addHours(rand(2, 24)),
            ]);
        }

        // 6. Create Flight Gate Assignments (100 entries)
        $this->command->info('Creating 100 flight gate assignments...');
        $assignments = [];
        for ($i = 0; $i < 100; $i++) {
            $flight = $flights[array_rand($flights)];
            $gate = $gates[array_rand($gates)];
            $start = $flight->scheduled_departure->copy()->subHours(rand(1, 3));
            $assignments[] = FlightGateAssignment::create([
                'flight_id' => $flight->flight_id,
                'gate_id' => $gate->gate_id,
                'assigned_start_time' => $start,
                'assigned_end_time' => $start->copy()->addHours(rand(1, 4)),
                'is_active' => rand(0, 10) < 8,
                'reason_for_change' => rand(0, 1) ? fake()->sentence() : null,
                'assigned_by_employee_id' => $employees[array_rand($employees)]->employee_id,
            ]);
        }

        // 7. Create Turnaround Tasks (100 entries)
        $this->command->info('Creating 100 turnaround tasks...');
        $taskTypes = ['Fueling', 'Catering', 'Baggage_Load', 'Baggage_Unload', 'Cleaning'];
        $taskStatuses = ['Pending', 'In Progress', 'Completed', 'Delayed'];
        for ($i = 0; $i < 100; $i++) {
            $assignment = $assignments[array_rand($assignments)];
            $scheduled = $assignment->assigned_start_time->copy();
            $status = $taskStatuses[array_rand($taskStatuses)];
            TurnaroundTask::create([
                'assignment_id' => $assignment->assignment_id,
                'task_type' => $taskTypes[array_rand($taskTypes)],
                'description' => fake()->sentence(),
                'status' => $status,
                'scheduled_start' => $scheduled,
                'actual_start' => $status !== 'Pending' ? $scheduled->copy()->addMinutes(rand(0, 30)) : null,
                'actual_completion' => $status === 'Completed' 
                    ? $scheduled->copy()->addHours(rand(1, 3)) 
                    : null,
                'assigned_employee_id' => rand(0, 1) ? $employees[array_rand($employees)]->employee_id : null,
                'notes' => rand(0, 1) ? fake()->paragraph() : null,
            ]);
        }

        // 8. Create Passenger Manifests (100 entries)
        $this->command->info('Creating 100 passenger manifests...');
        $securityStatuses = ['Not Cleared', 'Cleared', 'Pre-Check'];
        for ($i = 0; $i < 100; $i++) {
            $flight = $flights[array_rand($flights)];
            $hasConnection = rand(0, 1);
            PassengerManifest::create([
                'flight_id' => $flight->flight_id,
                'ticket_number' => 'SKY' . str_pad($i, 10, '0', STR_PAD_LEFT),
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'seat_number' => chr(65 + ($i % 26)) . rand(1, 40),
                'check_in_time' => rand(0, 1) ? Carbon::now()->subHours(rand(1, 6)) : null,
                'security_status' => $securityStatuses[array_rand($securityStatuses)],
                'baggage_tag_number' => rand(0, 1) ? 'BG' . rand(100000, 999999) : null,
                'connection_flight_id' => $hasConnection && rand(0, 1) 
                    ? $flights[array_rand($flights)]->flight_id 
                    : null,
                'is_tight_connection' => $hasConnection && rand(0, 1),
            ]);
        }

        // 9. Create Security Incidents (100 entries)
        $this->command->info('Creating 100 security incidents...');
        $incidentTypes = ['Dwell Time Alert', 'Unattended Item', 'Access Breach', 'Screening Anomaly'];
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $resolutionStatuses = ['New', 'Investigating', 'Resolved', 'Closed'];
        for ($i = 0; $i < 100; $i++) {
            SecurityIncident::create([
                'flight_id' => rand(0, 1) ? $flights[array_rand($flights)]->flight_id : null,
                'gate_id' => rand(0, 1) ? $gates[array_rand($gates)]->gate_id : null,
                'incident_type' => $incidentTypes[array_rand($incidentTypes)],
                'description' => fake()->paragraph(),
                'severity' => $severities[array_rand($severities)],
                'reported_time' => Carbon::now()->subHours(rand(1, 168)),
                'resolution_status' => $resolutionStatuses[array_rand($resolutionStatuses)],
                'dispatched_employee_id' => rand(0, 1) ? $employees[array_rand($employees)]->employee_id : null,
                'resolution_details' => rand(0, 1) ? fake()->paragraph() : null,
                'retained_data_link' => rand(0, 1) ? 'https://camera-system.example.com/incident/' . Str::uuid() : null,
            ]);
        }

        // 10. Create Lost Items (100 entries)
        $this->command->info('Creating 100 lost items...');
        $itemTypes = ['Bag', 'Phone', 'Wallet', 'Jacket', 'Laptop', 'Watch', 'Keys', 'Umbrella', 'Book', 'Sunglasses'];
        $itemStatuses = ['Reported', 'Claimed', 'Disposed'];
        for ($i = 0; $i < 100; $i++) {
            LostItem::create([
                'logged_by_employee_id' => $employees[array_rand($employees)]->employee_id,
                'item_type' => $itemTypes[array_rand($itemTypes)],
                'flight_number' => rand(0, 1) ? $flights[array_rand($flights)]->flight_number : null,
                'location' => fake()->randomElement([
                    'Terminal 1 - Gate A5',
                    'Terminal 2 - Security Checkpoint',
                    'Terminal 3 - Baggage Claim',
                    'Terminal 4 - Food Court',
                    'Terminal 5 - Restroom',
                ]),
                'time_found' => Carbon::now()->subHours(rand(1, 720)),
                'photo_path' => rand(0, 1) ? '/storage/lost-items/item-' . $i . '.jpg' : null,
                'description' => fake()->sentence(),
                'status' => $itemStatuses[array_rand($itemStatuses)],
                'claiming_passenger_manifest_id' => null,
            ]);
        }

        // 11. Create Custom Alerts (100 entries)
        $this->command->info('Creating 100 custom alerts...');
        $alertTypes = ['Flight_Landing', 'Gate_Change', 'Security', 'Custom'];
        for ($i = 0; $i < 100; $i++) {
            CustomAlert::create([
                'created_by_employee_id' => $employees[array_rand($employees)]->employee_id,
                'alert_type' => $alertTypes[array_rand($alertTypes)],
                'origin_country' => rand(0, 1) ? fake()->countryCode() : null,
                'flight_number' => rand(0, 1) ? $flights[array_rand($flights)]->flight_number : null,
                'minutes_before' => rand(0, 1) ? rand(15, 60) : null,
                'message' => fake()->sentence(),
                'is_active' => rand(0, 10) < 7,
                'triggered_at' => rand(0, 1) ? Carbon::now()->subHours(rand(1, 48)) : null,
            ]);
        }

        $this->command->info('✅ Database populated successfully!');
        $this->command->info('Created:');
        $this->command->info('  - 100 Aircraft');
        $this->command->info('  - 100 Employees');
        $this->command->info('  - 100 Gates');
        $this->command->info('  - 100 Flights');
        $this->command->info('  - 100 Gate Maintenance Windows');
        $this->command->info('  - 100 Flight Gate Assignments');
        $this->command->info('  - 100 Turnaround Tasks');
        $this->command->info('  - 100 Passenger Manifests');
        $this->command->info('  - 100 Security Incidents');
        $this->command->info('  - 100 Lost Items');
        $this->command->info('  - 100 Custom Alerts');
    }
}
