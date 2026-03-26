<?php

namespace App\Exports;

use App\Models\Punch;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Http\Request;

class PunchExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        return Punch::query()
            ->with(['client', 'project', 'subProject', 'users'])
            ->when($this->request->client_id, fn ($q, $v) => $q->where('client_id', $v))
            ->when($this->request->project_id, fn ($q, $v) => $q->where('project_id', $v))
            ->when($this->request->sub_project_id, fn ($q, $v) => $q->where('sub_project_id', $v))
            ->when($this->request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($this->request->process, fn ($q, $v) => $q->where('process', $v))
            ->when($this->request->discipline, fn ($q, $v) => $q->where('discipline', $v))
            ->when($this->request->grade, fn ($q, $v) => $q->where('grade', $v))
            ->when($this->request->priority, fn ($q, $v) => $q->where('priority', $v))
            ->when($this->request->target_date_from, fn ($q, $v) => $q->where('target_date', '>=', $v))
            ->when($this->request->target_date_to, fn ($q, $v) => $q->where('target_date', '<=', $v))
            ->when($this->request->closed_date_from, fn ($q, $v) => $q->where('closed_date', '>=', $v))
            ->when($this->request->closed_date_to, fn ($q, $v) => $q->where('closed_date', '<=', $v))
            ->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'Punch No',
            'Ref No.',
            'Type',
            'Discipline',
            'Grade',
            'Tag No',
            'Sys No',
            'Priority',
            'Estimated M/h',
            'Issued By',
            'Issued Date',
            'Target Date',
            'Closed Date',
            'Status',
            'Process',
            'Technicians',
            'Description',
            'Working Summary',
            'Client Comment',
            'Vendor Comment',
        ];
    }

    public function map($punch): array
    {
        $processLabels = [
            1 => 'Before Start',
            2 => 'In Progress',
            3 => 'Under Inspection',
            4 => 'Cleared',
        ];

        return [
            $punch->number,
            $punch->ref_no,
            $punch->type,
            $punch->discipline,
            $punch->grade,
            $punch->tag_no,
            $punch->sys_no,
            $punch->priority,
            $punch->estimated_mh,
            $punch->issued_by,
            $punch->issued_date?->format('Y-m-d'),
            $punch->target_date?->format('Y-m-d'),
            $punch->closed_date?->format('Y-m-d'),
            $punch->getRawOriginal('status'),
            $processLabels[$punch->getRawOriginal('process')] ?? '',
            $punch->users->pluck('name')->implode(', '),
            $punch->description,
            $punch->working_summary,
            $punch->client_comment,
            $punch->vendor_comment,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
