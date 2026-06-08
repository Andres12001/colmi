{{-- Template: Minimalista --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:Georgia,serif;color:#1f2937;}</style></head>
<body>
<div style="padding:48px;width:100%;box-sizing:border-box;">
    <div style="margin-bottom:32px;">
        <h1 style="font-size:32px;font-weight:400;color:#111827;margin:0;letter-spacing:-0.5px;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:14px;color:#6b7280;margin:4px 0 0;font-style:italic;">{{ $cv->personal_info['title'] }}</p>
        @endif
        <div style="margin-top:12px;font-size:11px;color:#9ca3af;">
            @if(!empty($cv->personal_info['email'])){{ $cv->personal_info['email'] }}@endif
            @if(!empty($cv->personal_info['phone'])) &middot; {{ $cv->personal_info['phone'] }}@endif
            @if(!empty($cv->personal_info['address'])) &middot; {{ $cv->personal_info['address'] }}@endif
        </div>
        <hr style="border:none;border-top:1px solid #d1d5db;margin-top:16px;">
    </div>

    @if($cv->summary)
    <div style="margin-bottom:28px;">
        <p style="font-size:12px;color:#4b5563;line-height:1.8;margin:0;font-style:italic;">{{ $cv->summary }}</p>
    </div>
    @endif

    @if($cv->experiences->count())
    <div style="margin-bottom:28px;">
        <h2 style="font-size:12px;font-weight:400;color:#6b7280;text-transform:uppercase;letter-spacing:3px;margin:0 0 16px;">Experiencia</h2>
        @foreach($cv->experiences as $exp)
        <div style="margin-bottom:16px;">
            <table style="width:100%;border:none;border-collapse:collapse;">
                <tr>
                    <td style="padding:0;font-size:14px;font-weight:600;color:#111827;">{{ $exp->position }}</td>
                    <td style="padding:0;font-size:10px;color:#9ca3af;font-style:italic;text-align:right;white-space:nowrap;">{{ $exp->start_date?->format('M Y') }} – {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</td>
                </tr>
            </table>
            <p style="font-size:12px;color:#6b7280;margin:2px 0 0;">{{ $exp->company }}</p>
            @if($exp->description)
                <p style="font-size:11px;color:#4b5563;margin:6px 0 0;line-height:1.6;">{{ $exp->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    @if($cv->educations->count())
    <div style="margin-bottom:28px;">
        <h2 style="font-size:12px;font-weight:400;color:#6b7280;text-transform:uppercase;letter-spacing:3px;margin:0 0 16px;">Educación</h2>
        @foreach($cv->educations as $edu)
        <div style="margin-bottom:12px;">
            <span style="font-size:13px;font-weight:600;color:#111827;">{{ $edu->degree }}{{ $edu->field ? ', ' . $edu->field : '' }}</span>
            <p style="font-size:12px;color:#6b7280;margin:2px 0 0;">{{ $edu->institution }} &middot; {{ $edu->start_date?->format('Y') }} – {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</p>
        </div>
        @endforeach
    </div>
    @endif

    @if($cv->skills->count())
    <div>
        <h2 style="font-size:12px;font-weight:400;color:#6b7280;text-transform:uppercase;letter-spacing:3px;margin:0 0 12px;">Habilidades</h2>
        <p style="font-size:12px;color:#374151;line-height:1.8;margin:0;">
            {{ $cv->skills->pluck('name')->join(' · ') }}
        </p>
    </div>
    @endif
</div>
</body>
</html>
