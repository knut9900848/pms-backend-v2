<?php

namespace Database\Seeders;

use App\Models\Punch;
use App\Models\PunchJsa;
use Illuminate\Database\Seeder;

class JsaSeeder extends Seeder
{
    public function run(): void
    {
        $ppePresets = [
            'default' => ['HARD HAT' => true, 'SAFETY GLOVES' => true, 'SAFETY SHOES' => true, 'SAFETY GLASSES' => true, 'HEARING PROTECTION' => true, 'WORK VEST/PFD' => true],
            'welding' => ['HARD HAT' => true, 'SAFETY GLOVES' => true, 'SAFETY SHOES' => true, 'SAFETY GLASSES' => true, 'FACE SHIELD' => true, 'RESPIRATOR' => true, 'FIRE EXTINGUISHER' => true, 'WORK VEST/PFD' => true],
            'electrical' => ['HARD HAT' => true, 'SAFETY GLOVES' => true, 'SAFETY SHOES' => true, 'SAFETY GLASSES' => true, 'LOCK OUT/TAG OUT' => true, 'ARC FLASH' => true, 'WORK VEST/PFD' => true],
            'painting' => ['HARD HAT' => true, 'SAFETY GLOVES' => true, 'SAFETY SHOES' => true, 'SAFETY GLASSES' => true, 'RESPIRATOR' => true, 'CHEMICAL PPE' => true, 'GOGGLES' => true, 'MSDS' => true, 'WORK VEST/PFD' => true],
            'height' => ['HARD HAT' => true, 'SAFETY GLOVES' => true, 'SAFETY SHOES' => true, 'SAFETY GLASSES' => true, 'HARNESS' => true, 'WORK VEST/PFD' => true, 'BARRICADES' => true],
        ];

        $stepsByDiscipline = [
            'Piping' => [
                [
                    'job_steps' => 'Isolate piping system and confirm zero energy state',
                    'hazards' => 'Residual pressure/fluid release causing burns or chemical exposure',
                    'controls' => "- Verify isolation valves are locked out/tagged out\n- Drain and depressurize line, confirm with pressure gauge\n- Obtain PTW (Permit to Work) before starting",
                ],
                [
                    'job_steps' => 'Set up scaffolding and prepare work area',
                    'hazards' => 'Fall from height, dropped objects striking personnel below',
                    'controls' => "- Inspect scaffold tag validity and structural integrity\n- Install barricades and warning signs below work zone\n- Use tool lanyards to prevent dropped objects",
                ],
                [
                    'job_steps' => 'Remove/replace pipe fittings, flanges, or gaskets',
                    'hazards' => 'Hand injury from sharp edges, bolt torque failure, heavy lifting strain',
                    'controls' => "- Wear cut-resistant gloves and use calibrated torque wrench\n- Use mechanical lifting aids for components over 25kg\n- Verify gasket material compatibility before installation",
                ],
                [
                    'job_steps' => 'Perform pressure test (hydro/pneumatic)',
                    'hazards' => 'Test failure causing high-pressure fluid release, projectile hazard',
                    'controls' => "- Establish exclusion zone during pressurization\n- Use calibrated test gauges and relief valves\n- Hold test pressure per specification and record results",
                ],
            ],
            'Mechanical' => [
                [
                    'job_steps' => 'Prepare equipment for maintenance (pump, valve, compressor)',
                    'hazards' => 'Unexpected equipment start-up, stored energy release',
                    'controls' => "- Implement LOTO (Lock Out/Tag Out) procedure\n- Verify zero energy state with try-start\n- Post warning signs on all isolation points",
                ],
                [
                    'job_steps' => 'Disassemble and inspect mechanical components',
                    'hazards' => 'Pinch points, heavy component handling, oil/grease slip hazard',
                    'controls' => "- Use appropriate lifting equipment (chain hoist, crane)\n- Clean work area of spilled fluids immediately\n- Mark and store removed parts in designated area",
                ],
                [
                    'job_steps' => 'Perform alignment check and reassembly',
                    'hazards' => 'Misalignment causing vibration damage, incorrect bolt torquing',
                    'controls' => "- Use laser alignment tool per manufacturer specification\n- Follow torque sequence pattern as per drawing\n- Document alignment readings for QA/QC records",
                ],
                [
                    'job_steps' => 'Conduct run test and verify operation',
                    'hazards' => 'Rotating equipment entanglement, abnormal vibration/noise',
                    'controls' => "- Ensure all guards are in place before start-up\n- Monitor vibration and temperature during initial run\n- Establish safe standoff distance during test",
                ],
            ],
            'Electrical' => [
                [
                    'job_steps' => 'Verify electrical isolation and confirm dead state',
                    'hazards' => 'Electric shock, arc flash from energized circuits',
                    'controls' => "- Follow LOTO procedure, apply personal locks\n- Use voltage tester to confirm zero voltage at work point\n- Wear arc-rated PPE (Category as per incident energy analysis)",
                ],
                [
                    'job_steps' => 'Install/repair cable, termination, or junction box',
                    'hazards' => 'Cable damage, incorrect termination causing short circuit',
                    'controls' => "- Verify cable type and size match design specification\n- Use insulated tools and proper crimping equipment\n- Label all conductors per wiring diagram before connecting",
                ],
                [
                    'job_steps' => 'Perform insulation resistance and continuity test',
                    'hazards' => 'Test voltage shock hazard, damage to sensitive instruments',
                    'controls' => "- Post warning signs during megger testing\n- Disconnect sensitive electronics before IR testing\n- Record all test values for commissioning documentation",
                ],
                [
                    'job_steps' => 'Re-energize and verify functionality',
                    'hazards' => 'Incorrect reconnection causing equipment damage or fire',
                    'controls' => "- Follow switching procedure approved by electrical engineer\n- Verify phase rotation before energizing motors\n- Stand clear of switchgear during energization",
                ],
            ],
            'Structural' => [
                [
                    'job_steps' => 'Inspect structural members and prepare for lifting',
                    'hazards' => 'Crane upset, rigging failure, structural collapse',
                    'controls' => "- Verify lift plan approved by lifting supervisor\n- Inspect all rigging gear (slings, shackles) with valid color code\n- Confirm ground conditions can support crane outrigger loads",
                ],
                [
                    'job_steps' => 'Position and fit structural steel/plates',
                    'hazards' => 'Crush injury during positioning, fall from height',
                    'controls' => "- Use tag lines to control load swing and rotation\n- Erectors must be 100% tied off with double-lanyard harness\n- Maintain communication between crane operator and signal person",
                ],
                [
                    'job_steps' => 'Perform bolt tightening and torquing',
                    'hazards' => 'Hand/finger pinch, dropped tools from height',
                    'controls' => "- Use calibrated torque wrench per bolt specification\n- Secure all hand tools with tool lanyards\n- Install drop nets below overhead work area",
                ],
                [
                    'job_steps' => 'Conduct NDE (Non-Destructive Examination) on welds',
                    'hazards' => 'Radiation exposure (radiography), chemical splash (MPI/DPI)',
                    'controls' => "- Establish radiation exclusion zone with warning lights\n- Wear chemical-resistant gloves when handling penetrant fluids\n- Ensure NDE technician certification is current",
                ],
            ],
            'Welding' => [
                [
                    'job_steps' => 'Set up welding equipment and prepare joint',
                    'hazards' => 'Fire from sparks/slag, UV radiation burn, fume inhalation',
                    'controls' => "- Clear flammable materials within 11m radius (hot work zone)\n- Obtain Hot Work Permit and assign fire watch\n- Set up welding screens to protect adjacent workers",
                ],
                [
                    'job_steps' => 'Perform fit-up and tack welding',
                    'hazards' => 'Burns from hot metal, eye injury from arc flash',
                    'controls' => "- Wear auto-darkening welding helmet (shade 10-13)\n- Use fire-resistant welding gloves and leather apron\n- Verify fit-up dimensions match WPS (Welding Procedure Spec)",
                ],
                [
                    'job_steps' => 'Complete root, fill, and cap welding passes',
                    'hazards' => 'Welding fume exposure (Cr, Ni, Mn), confined space hazards',
                    'controls' => "- Use local exhaust ventilation or supplied-air respirator\n- Monitor ambient gas levels if near enclosed spaces\n- Follow approved WPS parameters (amps, volts, travel speed)",
                ],
                [
                    'job_steps' => 'Post-weld heat treatment and visual inspection',
                    'hazards' => 'Contact burn from PWHT equipment, delayed cracking',
                    'controls' => "- Mark PWHT zone with warning tape and signage\n- Allow controlled cooling per procedure before handling\n- Perform VT inspection and document weld maps",
                ],
            ],
            'HVAC' => [
                [
                    'job_steps' => 'Inspect ductwork and prepare for installation/repair',
                    'hazards' => 'Sharp sheet metal edges causing lacerations, dust inhalation',
                    'controls' => "- Wear cut-resistant gloves and long sleeves\n- Use dust mask when cutting or grinding ductwork\n- Deburr all cut edges before handling",
                ],
                [
                    'job_steps' => 'Install or modify duct connections and dampers',
                    'hazards' => 'Working at height, dropped duct sections, noise exposure',
                    'controls' => "- Secure duct sections with temporary supports before releasing\n- Wear hearing protection when using power tools\n- Use scissor lift or scaffold with guardrails for overhead work",
                ],
                [
                    'job_steps' => 'Perform leak test and system balancing',
                    'hazards' => 'Fan start-up creating unexpected air flow, electrical hazard',
                    'controls' => "- Confirm LOTO is removed only after all personnel are clear\n- Use calibrated instruments for airflow measurement\n- Document all test results on commissioning check sheet",
                ],
            ],
            'Insulation' => [
                [
                    'job_steps' => 'Remove existing insulation and inspect surface',
                    'hazards' => 'Asbestos/fiber exposure, skin irritation from mineral wool',
                    'controls' => "- Test for asbestos before removal of old insulation\n- Wear disposable coveralls, gloves, and P2 respirator\n- Bag and label removed insulation waste per regulations",
                ],
                [
                    'job_steps' => 'Apply new insulation material and cladding',
                    'hazards' => 'Cuts from cladding sheet metal, burns from hot pipe surface',
                    'controls' => "- Verify pipe surface temperature is safe to touch or use heat shields\n- Wear cut-resistant gloves when handling aluminum cladding\n- Secure cladding bands tightly to prevent wind damage",
                ],
                [
                    'job_steps' => 'Seal joints and perform quality inspection',
                    'hazards' => 'Sealant chemical exposure, incomplete coverage leading to CUI',
                    'controls' => "- Use MSDS-approved sealants in ventilated area\n- Inspect all joints for gaps per insulation specification\n- Document thickness readings and photo evidence for QA/QC",
                ],
            ],
            'Painting / Coating' => [
                [
                    'job_steps' => 'Surface preparation (blasting, grinding, cleaning)',
                    'hazards' => 'Dust and abrasive particle inhalation, noise exposure, flying debris',
                    'controls' => "- Wear supplied-air respirator during blasting operations\n- Establish blasting exclusion zone with barricades\n- Use hearing protection (NRR 25+) and face shield",
                ],
                [
                    'job_steps' => 'Mix and apply primer/intermediate/topcoat',
                    'hazards' => 'VOC exposure, fire risk from flammable solvents, skin contact',
                    'controls' => "- Ensure adequate ventilation (LEV or forced air)\n- No hot work within 25m of painting operation\n- Wear organic vapor respirator and chemical-resistant gloves",
                ],
                [
                    'job_steps' => 'Perform DFT measurement and visual inspection',
                    'hazards' => 'Working at height during inspection, wet paint slip hazard',
                    'controls' => "- Allow adequate cure time before personnel access painted surfaces\n- Use calibrated DFT gauge per coating specification\n- Mark and record any areas requiring touch-up",
                ],
                [
                    'job_steps' => 'Clean up and dispose of coating materials',
                    'hazards' => 'Chemical waste spill, environmental contamination',
                    'controls' => "- Dispose of used solvents and paint waste in designated containers\n- Clean spray equipment in designated wash area with containment\n- Complete waste manifest per environmental regulations",
                ],
            ],
        ];

        $locations = [
            'Module M01 - Upper Deck', 'Module M02 - Lower Deck', 'Module M03 - Mezzanine',
            'Turret Area', 'Flare Tower Level 3', 'Process Area - Train 1',
            'Process Area - Train 2', 'Utility Module', 'Living Quarter - Deck A',
            'Helideck Support Structure', 'Moonpool Area', 'Engine Room',
            'Pipe Rack PR-01', 'Pipe Rack PR-02', 'Substation Room',
        ];

        $submitters = ['Inspector Kim', 'Inspector Lee', 'Inspector Park', 'QC Choi', 'Lead Yoo'];
        $reviewers = ['Safety Officer Moon', 'HSE Manager Rho', 'Site Safety Park'];
        $approvers = ['Site Director Jang', 'Project Manager Kim', 'Construction Manager Lee'];

        $punches = Punch::whereDoesntHave('jsa')->get();

        foreach ($punches as $punch) {
            $discipline = $punch->discipline ?? 'Mechanical';
            $steps = $stepsByDiscipline[$discipline] ?? $stepsByDiscipline['Mechanical'];

            // Pick 2-4 steps randomly
            $numSteps = rand(2, min(4, count($steps)));
            $selectedKeys = array_rand($steps, $numSteps);
            if (!is_array($selectedKeys)) $selectedKeys = [$selectedKeys];
            $selectedSteps = array_map(fn($k) => $steps[$k], $selectedKeys);

            // Select PPE preset
            $ppeKey = match ($discipline) {
                'Welding' => 'welding',
                'Electrical' => 'electrical',
                'Painting / Coating' => 'painting',
                'Structural' => 'height',
                default => 'default',
            };
            $ppe = $ppePresets[$ppeKey];

            PunchJsa::create([
                'punch_id' => $punch->id,
                'jsa_no' => $punch->number,
                'submitted_by' => $submitters[array_rand($submitters)],
                'reviewed_by' => $reviewers[array_rand($reviewers)],
                'approved_by' => $approvers[array_rand($approvers)],
                'job_description' => $punch->description,
                'location' => $locations[array_rand($locations)],
                'date' => $punch->issued_date,
                'ppe' => $ppe,
                'steps' => $selectedSteps,
            ]);
        }
    }
}
