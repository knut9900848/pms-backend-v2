<?php

namespace Database\Seeders;

use App\Models\Punch;
use App\Models\Client;
use App\Models\Project;
use App\Models\SubProject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PunchSeeder extends Seeder
{
    public function run(): void
    {
        $subProjects = SubProject::all();
        $types = ['MC', 'PC', 'RI', 'FAT'];
        $grades = ['A', 'B', 'C'];
        $statuses = ['OPEN', 'OPEN', 'OPEN', 'CLOSED'];
        $processMap = [
            'OPEN' => [1, 2, 3],
            'CLOSED' => [4],
        ];

        $disciplineCodes = [
            'STRL', 'PIPE', 'MECH', 'ELEC', 'INST', 'HVAC',
            'PAINT', 'INSUL', 'WELD', 'CIVIL', 'RIG',
        ];

        $punchDisciplines = [
            'Electrical', 'HVAC', 'Insulation', 'Mechanical',
            'Painting / Coating', 'Piping', 'Structural', 'Welding',
        ];

        $descriptions = [
            'Bolt tightening incomplete on flange connection',
            'Paint damage on structural steel beam',
            'Insulation missing on pipe section',
            'Cable tray support bracket misaligned',
            'Valve handwheel not installed',
            'Weld repair required on pipe joint',
            'Gasket replacement needed',
            'Instrument calibration pending',
            'Grounding cable not connected',
            'Fire damper installation incomplete',
            'Pipe support clamp loose',
            'Coating touch-up required on deck plate',
            'Pressure gauge not installed',
            'Electrical junction box cover missing',
            'Scaffold tag expired - renewal required',
            'HVAC duct connection not sealed',
            'Safety valve set pressure verification pending',
            'Cable gland not properly sealed',
            'Structural member alignment correction needed',
            'Piping hydro test punch - minor leak detected',
        ];

        $issuedByNames = [
            'Inspector Kim', 'Inspector Lee', 'Inspector Park',
            'QC Manager Choi', 'Lead Inspector Yoo', 'Site Inspector Moon',
        ];

        $baseDate = Carbon::parse('2025-12-01');

        for ($i = 1; $i <= 300; $i++) {
            $sp = $subProjects->random();
            $status = $statuses[array_rand($statuses)];
            $processes = $processMap[$status];
            $process = $processes[array_rand($processes)];
            $type = $types[array_rand($types)];
            $grade = $grades[array_rand($grades)];
            $priority = rand(1, 5);
            $discCode = $disciplineCodes[array_rand($disciplineCodes)];
            $punchDisc = $punchDisciplines[array_rand($punchDisciplines)];

            $issuedDate = $baseDate->copy()->addDays(rand(0, 100));
            $targetDate = $issuedDate->copy()->addDays(rand(7, 60));
            $closedDate = $status === 'CLOSED' ? $targetDate->copy()->subDays(rand(0, 10)) : null;

            $number = sprintf('%s-%s-%04d', $type, $discCode, $i);
            $tagNo = sprintf('%s-%s-%03d', $discCode, rand(100, 999), rand(1, 99));
            $refNo = sprintf('DWG-%s-%04d', $discCode, rand(1000, 9999));
            $sysNo = sprintf('SYS-%02d', rand(1, 30));

            Punch::firstOrCreate(
                ['number' => $number],
                [
                    'ref_no' => $refNo,
                    'type' => $type,
                    'discipline' => $punchDisc,
                    'grade' => $grade,
                    'tag_no' => $tagNo,
                    'sys_no' => $sysNo,
                    'priority' => $priority,
                    'issued_by' => $issuedByNames[array_rand($issuedByNames)],
                    'estimated_mh' => round(rand(5, 400) / 10, 1),
                    'issued_date' => $issuedDate->toDateString(),
                    'target_date' => $targetDate->toDateString(),
                    'closed_date' => $closedDate?->toDateString(),
                    'client_comment' => rand(0, 3) === 0 ? 'Client requires immediate attention' : null,
                    'vendor_comment' => rand(0, 3) === 0 ? 'Material on order, ETA 2 weeks' : null,
                    'description' => $descriptions[array_rand($descriptions)],
                    'working_summary' => $status === 'CLOSED' ? 'Work completed and verified by inspector.' : null,
                    'status' => $status,
                    'process' => $process,
                    'client_id' => $sp->client_id,
                    'project_id' => $sp->project_id,
                    'sub_project_id' => $sp->id,
                ],
            );
        }

        // Manual punch data (Firscomp / Cedar FLNG)
        $firscomp = Client::where('code', 'FIR')->first();
        $cedar = Project::where('code', 'CDR')->first();
        $firSub = SubProject::where('code', 'FIRP')->first();

        if ($firscomp && $cedar && $firSub) {
            $manualPunches = [
                [
                    'number' => 'ME023-R-0016',
                    'type' => 'RI',
                    'discipline' => 'Electrical',
                    'grade' => 'B',
                    'tag_no' => '63-K-5020A',
                    'priority' => 5,
                    'issued_date' => '2026-01-01',
                    'target_date' => '2026-03-31',
                    'closed_date' => '2026-03-27',
                    'description' => "[ TAG No. : 63-K-5020A]\nEarth cable was not installed on cable tray\n-Below 63-LCP-5020",
                    'status' => 'CLOSED',
                    'process' => 4,
                    'technicians' => ['jh.kim@ies.com'],
                ],
                [
                    'number' => 'ME023-R-0037',
                    'type' => 'RI',
                    'discipline' => 'Electrical',
                    'grade' => 'B',
                    'tag_no' => '63-K-5020B',
                    'priority' => 5,
                    'issued_date' => '2026-01-01',
                    'target_date' => '2026-03-31',
                    'closed_date' => null,
                    'description' => "[ TAG No. : 63-KM-5020B]\nSpring washer was not installed on section\nrelated to main motor",
                    'status' => 'OPEN',
                    'process' => 2,
                    'technicians' => ['jh.kim@ies.com', 'DL@ies.com'],
                ],
                [
                    'number' => 'ME023-R-0017',
                    'type' => 'RI',
                    'discipline' => 'Electrical',
                    'grade' => 'B',
                    'tag_no' => '63-K-5020B',
                    'priority' => 3,
                    'issued_date' => '2026-01-01',
                    'target_date' => '2026-03-31',
                    'closed_date' => '2026-03-27',
                    'description' => null,
                    'status' => 'CLOSED',
                    'process' => 4,
                    'technicians' => ['ks.yoo@pms.com'],
                ],
            ];

            foreach ($manualPunches as $mp) {
                $technicians = $mp['technicians'];
                unset($mp['technicians']);

                $punch = Punch::firstOrCreate(
                    ['number' => $mp['number']],
                    array_merge($mp, [
                        'client_id' => $firscomp->id,
                        'project_id' => $cedar->id,
                        'sub_project_id' => $firSub->id,
                    ]),
                );

                // Assign technicians
                $techIds = User::whereIn('email', $technicians)->pluck('id')->toArray();
                $punch->users()->syncWithoutDetaching($techIds);

                // Record technician history
                foreach ($techIds as $techId) {
                    $punch->technicianHistories()->firstOrCreate([
                        'technician_id' => $techId,
                        'action' => 'assigned',
                    ], [
                        'performed_by' => 1,
                    ]);
                }

                // Record initial status history
                $punch->statusHistories()->firstOrCreate([
                    'status' => 'OPEN',
                ], [
                    'user_id' => 1,
                ]);
            }
        }
    }
}
