<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punch Report - {{ $punch->number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            margin: 8mm 12mm 5mm 12mm;
            size: A4;
            @top-left { content: ''; }
            @top-center { content: ''; }
            @top-right { content: ''; }
            @bottom-left { content: ''; }
            @bottom-center { content: ''; }
            @bottom-right { content: ''; }
        }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            padding-bottom: 20px;
        }
        .page-break { page-break-before: always; }
        .avoid-break { page-break-inside: avoid; }
        tr { page-break-inside: avoid; }
        .report-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' },
                        accent: { 50: '#f0fdf4', 500: '#22c55e', 600: '#16a34a' },
                        danger: { 50: '#fef2f2', 500: '#ef4444', 600: '#dc2626' },
                        slate: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1', 400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155', 800: '#1e293b', 900: '#0f172a' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-slate-800 text-[11px] leading-tight">

    {{-- Print Button --}}
    <div class="no-print fixed top-4 right-4 z-50 flex gap-2">
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print / Save PDF
        </button>
        <button onclick="window.close()" class="bg-slate-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-slate-700">Close</button>
    </div>

    {{-- ===== HEADER BANNER ===== --}}
    <div class="flex items-center justify-between border-b-[3px] border-primary-600 pb-3 mb-4">
        {{-- Company Logo --}}
        <div class="flex items-center gap-2">
            @if($companyInfo?->logo)
                <img src="{{ asset('storage/logos/' . $companyInfo->logo) }}" alt="{{ $companyInfo->name ?? 'Company' }}" style="height: 48px; width: 120px; object-fit: contain;">
            @else
                <div class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            @endif
            @if(!$companyInfo?->logo)
            <div>
                <div class="text-[12px] font-bold text-slate-800">{{ $companyInfo?->name_en ?? $companyInfo?->name ?? 'IES' }}</div>
            </div>
            @endif
        </div>

        {{-- Title --}}
        <div class="text-center">
            <h1 class="text-[18px] font-extrabold text-slate-900 tracking-tight">Punch Report</h1>
            <div class="text-[10px] text-slate-500 mt-0.5">{{ $punch->number }}</div>
            <div class="text-[9px] text-slate-400 mt-0.5">{{ $punch->project?->name ?? '' }} / {{ $punch->client?->name ?? '' }}</div>
        </div>

        {{-- Client Info --}}
        <div class="flex items-center gap-2">
            <div class="text-right">
                <div class="text-[12px] font-bold text-slate-800">{{ $punch->client?->code ?? '' }}</div>
                <div class="text-[8px] text-slate-400">{{ $punch->client?->name ?? '' }}</div>
            </div>
        </div>
    </div>

    {{-- ===== PUNCH INFORMATION ===== --}}
    <div class="avoid-break mb-4">
        <div class="bg-slate-800 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-t-md">
            Punch Information
        </div>
        <table class="w-full border-collapse">
            <tbody>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 w-[18%]">Punch No.</td>
                    <td class="border border-slate-200 px-3 py-2 font-medium w-[32%]">{{ $punch->number }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 w-[18%]">Tag No.</td>
                    <td class="border border-slate-200 px-3 py-2 font-medium w-[32%]">{{ $punch->tag_no ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Type</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->type ?? '-' }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Grade</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->grade }}</td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Discipline</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->discipline ?? '-' }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Sys No.</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->sys_no ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Ref No.</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->ref_no ?? '-' }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Priority</td>
                    <td class="border border-slate-200 px-3 py-2">
                        @for($i = 1; $i <= 5; $i++)
                            <span style="color: {{ $i <= $punch->priority ? '#EAB308' : '#D1D5DB' }};">&#9733;</span>
                        @endfor
                    </td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Sub Project</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->subProject?->name ?? '-' }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Issued By</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->issued_by ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Issued Date</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->issued_date?->format('d M Y') ?? '-' }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Target Date</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->target_date?->format('d M Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Closed Date</td>
                    <td class="border border-slate-200 px-3 py-2">{{ $punch->closed_date?->format('d M Y') ?? '-' }}</td>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600">Status</td>
                    <td class="border border-slate-200 px-3 py-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold
                            @if($punch->getRawOriginal('status') === 'OPEN') bg-blue-100 text-blue-700
                            @elseif($punch->getRawOriginal('status') === 'CLOSED') bg-green-100 text-green-700
                            @else bg-slate-100 text-slate-700 @endif">{{ $punch->getRawOriginal('status') }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- ===== DESCRIPTION ===== --}}
    @if($punch->description || $punch->working_summary || $punch->client_comment || $punch->vendor_comment)
    <div class="avoid-break mb-4">
        <div class="bg-slate-800 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-t-md">
            Description & Comments
        </div>
        <table class="w-full border-collapse">
            <tbody>
                @if($punch->description)
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 w-[18%] align-top">Description</td>
                    <td class="border border-slate-200 px-3 py-2 whitespace-pre-line">{{ $punch->description }}</td>
                </tr>
                @endif
                @if($punch->working_summary)
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 align-top">Working Summary</td>
                    <td class="border border-slate-200 px-3 py-2 whitespace-pre-line">{{ $punch->working_summary }}</td>
                </tr>
                @endif
                @if($punch->client_comment)
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 align-top">Client Comment</td>
                    <td class="border border-slate-200 px-3 py-2 whitespace-pre-line">{{ $punch->client_comment }}</td>
                </tr>
                @endif
                @if($punch->vendor_comment)
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 align-top">Vendor Comment</td>
                    <td class="border border-slate-200 px-3 py-2 whitespace-pre-line">{{ $punch->vendor_comment }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif

    {{-- ===== PHOTOS ===== --}}
    @if($punch->images->count() > 0)
    <div class="mb-4">
        <div class="bg-slate-800 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-t-md flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Photo Documentation
        </div>
        @php $imageGroups = $punch->images->groupBy('category'); @endphp
        @foreach($imageGroups as $category => $images)
        <div class="avoid-break border border-slate-200 {{ $loop->first ? 'border-t-0' : 'mt-3' }} rounded-b-md overflow-hidden">
            <div class="bg-slate-50 px-3 py-1 border-b border-slate-200">
                <span class="text-[10px] font-bold text-slate-700">{{ $category }}</span>
                <span class="text-[9px] text-slate-400 ml-1">({{ $images->count() }} photo{{ $images->count() > 1 ? 's' : '' }})</span>
            </div>
            <table class="w-full border-collapse">
                @foreach($images->chunk(2) as $row)
                <tr>
                    @foreach($row as $image)
                    <td class="text-center p-1.5 w-1/2 border border-slate-100 align-top">
                        <div class="inline-block">
                            <img src="{{ asset('storage/images/' . $image->name) }}" alt="{{ $image->origin_name }}" class="max-w-full rounded" style="max-height: 180px;">
                        </div>
                        @if($image->description)
                        <div class="text-[9px] text-slate-600 mt-1.5">{{ $image->description }}</div>
                        @endif
                    </td>
                    @endforeach
                    @if($row->count() === 1)
                    <td class="w-1/2 border border-slate-100"></td>
                    @endif
                </tr>
                @endforeach
            </table>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ===== APPROVAL / SIGN-OFF ===== --}}
    <div class="avoid-break mb-4">
        <div class="bg-slate-800 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-t-md flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            Approval &amp; Sign-off
        </div>
        <table class="w-full border-collapse">
            <thead>
                <tr>
                    <th class="bg-slate-100 border border-slate-200 px-3 py-2 text-center text-[9px] font-bold text-slate-600 uppercase w-[16%]"></th>
                    <th class="bg-primary-50 border border-slate-200 px-3 py-2 text-center text-[9px] font-bold text-primary-700 uppercase w-[28%]">Carried Out By (IES)</th>
                    <th class="bg-indigo-50 border border-slate-200 px-3 py-2 text-center text-[9px] font-bold text-indigo-700 uppercase w-[28%]">Inspected By</th>
                    <th class="bg-amber-50 border border-slate-200 px-3 py-2 text-center text-[9px] font-bold text-amber-700 uppercase w-[28%]">Accepted By (Client)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 text-center">Name</td>
                    <td class="border border-slate-200 px-3 py-2 text-center font-medium">
                        {{ $punch->users->pluck('name')->implode(', ') ?: '' }}
                    </td>
                    <td class="border border-slate-200 px-3 py-2 text-center font-medium"></td>
                    <td class="border border-slate-200 px-3 py-2 text-center font-medium"></td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 text-center">Date</td>
                    <td class="border border-slate-200 px-3 py-2 text-center"></td>
                    <td class="border border-slate-200 px-3 py-2 text-center"></td>
                    <td class="border border-slate-200 px-3 py-2 text-center"></td>
                </tr>
                <tr>
                    <td class="bg-slate-50 border border-slate-200 px-3 py-2 font-semibold text-slate-600 text-center" style="height: 50px;">Signature</td>
                    <td class="border border-slate-200 px-3 py-2"></td>
                    <td class="border border-slate-200 px-3 py-2"></td>
                    <td class="border border-slate-200 px-3 py-2"></td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- ===== COMMENTS ===== --}}
    <div class="avoid-break mb-4">
        <div class="bg-slate-800 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-t-md flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
            Comments
        </div>
        <div class="border border-slate-200 border-t-0 bg-white px-3 py-3 rounded-b-md" style="min-height: 70px;">
            @forelse($punch->comments()->whereNull('parent_id')->with('user')->orderBy('created_at')->get() as $comment)
            <div class="mb-2 {{ !$loop->last ? 'border-b border-slate-100 pb-2' : '' }}">
                <div class="flex items-center gap-2 text-[9px] text-slate-400 mb-0.5">
                    <span class="font-semibold text-slate-600">{{ $comment->user?->name }}</span>
                    <span>{{ $comment->created_at?->format('d M Y H:i') }}</span>
                </div>
                <div class="text-[10px] text-slate-700">{{ $comment->content }}</div>
            </div>
            @empty
            @endforelse
        </div>
    </div>

    {{-- ===== FOOTER ===== --}}
    <div class="report-footer pt-1 border-t border-slate-200 flex items-center justify-between bg-white px-3 pb-0.5">
        <div class="text-[8px] text-slate-400">Generated by {{ $companyInfo?->name_en ?? $companyInfo?->name ?? 'PMS' }} - Punch Management System</div>
        <div class="text-[8px] text-slate-400">{{ now()->format('d M Y, H:i:s') }}</div>
        <div class="text-[8px] text-slate-400">Punch No. {{ $punch->number }}</div>
    </div>

</body>
</html>
