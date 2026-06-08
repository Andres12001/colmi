{{-- Template: Profesional Clásico --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',Arial,sans-serif;color:#1f2937;}</style></head>
<body>
<div style="padding:40px;width:100%;box-sizing:border-box;">
    {{-- Header --}}
    <div style="text-align:center;margin-bottom:24px;padding-bottom:16px;border-bottom:3px solid #1a56db;">
        <h1 style="font-size:28px;font-weight:800;color:#111827;margin:0 0 4px 0;">{{ $cv->personal_info['full_name'] ?? 'Nombre Completo' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:16px;color:#1a56db;font-weight:500;margin:0 0 8px 0;">{{ $cv->personal_info['title'] }}</p>
        @endif
        <p style="font-size:11px;color:#6b7280;margin:0;">
            @if(!empty($cv->personal_info['email'])){{ $cv->personal_info['email'] }}@endif
            @if(!empty($cv->personal_info['phone'])) &bull; {{ $cv->personal_info['phone'] }}@endif
            @if(!empty($cv->personal_info['address'])) &bull; {{ $cv->personal_info['address'] }}@endif
            @if(!empty($cv->personal_info['linkedin'])) &bull; {{ $cv->personal_info['linkedin'] }}@endif
        </p>
    </div>

    {{-- Summary --}}
    @if($cv->summary)
    <div style="margin-bottom:20px;">
        <h2 style="font-size:13px;font-weight:700;color:#1a56db;text-transform:uppercase;letter-spacing:1px;margin:0 0 8px 0;padding-bottom:4px;border-bottom:1px solid #e5e7eb;">Resumen Profesional</h2>
        <p style="font-size:12px;color:#374151;line-height:1.6;margin:0;">{{ $cv->summary }}</p>
    </div>
    @endif

    {{-- Experience --}}
    @if($cv->experiences->count())
    <div style="margin-bottom:20px;">
        <h2 style="font-size:13px;font-weight:700;color:#1a56db;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px 0;padding-bottom:4px;border-bottom:1px solid #e5e7eb;">Experiencia Laboral</h2>
        @foreach($cv->experiences as $exp)
        <div style="margin-bottom:12px;">
            <table style="width:100%;border:none;border-collapse:collapse;">
                <tr>
                    <td style="padding:0;font-size:13px;font-weight:bold;color:#111827;">{{ $exp->position }}</td>
                    <td style="padding:0;font-size:11px;color:#9ca3af;text-align:right;white-space:nowrap;">{{ $exp->start_date?->format('M Y') }} - {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</td>
                </tr>
            </table>
            <p style="font-size:12px;color:#1a56db;margin:0;">{{ $exp->company }}</p>
            @if($exp->description)
                <p style="font-size:11px;color:#4b5563;margin:4px 0 0;line-height:1.5;">{{ $exp->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Education --}}
    @if($cv->educations->count())
    <div style="margin-bottom:20px;">
        <h2 style="font-size:13px;font-weight:700;color:#1a56db;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px 0;padding-bottom:4px;border-bottom:1px solid #e5e7eb;">Educación</h2>
        @foreach($cv->educations as $edu)
        <div style="margin-bottom:10px;">
            <table style="width:100%;border:none;border-collapse:collapse;">
                <tr>
                    <td style="padding:0;font-size:13px;font-weight:bold;color:#111827;">{{ $edu->degree }}{{ $edu->field ? ' - ' . $edu->field : '' }}</td>
                    <td style="padding:0;font-size:11px;color:#9ca3af;text-align:right;white-space:nowrap;">{{ $edu->start_date?->format('M Y') }} - {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('M Y') }}</td>
                </tr>
            </table>
            <p style="font-size:12px;color:#1a56db;margin:0;">{{ $edu->institution }}</p>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Skills --}}
    @if($cv->skills->count())
    <div>
        <h2 style="font-size:13px;font-weight:700;color:#1a56db;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px 0;padding-bottom:4px;border-bottom:1px solid #e5e7eb;">Habilidades</h2>
        <div>
            @foreach($cv->skills as $skill)
                <span style="background:#eff6ff;color:#2563eb;padding:4px 12px;border-radius:9999px;font-size:11px;display:inline-block;margin:0 4px 4px 0;">{{ $skill->name }}</span>
            @endforeach
        </div>
    </div>
    @endif
</div>
</body>
</html>
