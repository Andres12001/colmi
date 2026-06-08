{{-- Template: Ejecutivo --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',sans-serif;}</style></head>
<body>
<div style="width:100%;">
    {{-- Header --}}
    <div style="background:#1e3a5f;color:white;padding:28px 36px;">
        <h1 style="font-size:24px;font-weight:800;margin:0;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
        @php
            $hc = [];
            if(!empty($cv->personal_info['title'])) $hc[] = $cv->personal_info['title'];
            if(!empty($cv->personal_info['email'])) $hc[] = $cv->personal_info['email'];
        @endphp
        @if(count($hc))
            <p style="font-size:12px;opacity:0.8;margin:4px 0 0;">{{ implode(' · ', $hc) }}</p>
        @endif
    </div>

    {{-- Two-column body --}}
    <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
        <tr>
            {{-- Left main content --}}
            <td style="width:65%;vertical-align:top;padding:24px 28px;">
                @if($cv->summary)
                <div style="margin-bottom:18px;">
                    <h2 style="font-size:12px;font-weight:700;color:#1e3a5f;text-transform:uppercase;letter-spacing:1px;margin:0 0 8px;padding-bottom:4px;border-bottom:2px solid #1e3a5f;">Resumen</h2>
                    <p style="font-size:12px;color:#4b5563;line-height:1.6;margin:0;">{{ $cv->summary }}</p>
                </div>
                @endif

                @if($cv->experiences->count())
                <div style="margin-bottom:18px;">
                    <h2 style="font-size:12px;font-weight:700;color:#1e3a5f;text-transform:uppercase;letter-spacing:1px;margin:0 0 8px;padding-bottom:4px;border-bottom:2px solid #1e3a5f;">Experiencia</h2>
                    @foreach($cv->experiences as $exp)
                    <div style="margin-bottom:12px;">
                        <strong style="font-size:13px;color:#111;">{{ $exp->position }}</strong>
                        <div style="font-size:11px;color:#1e3a5f;">{{ $exp->company }} &middot; {{ $exp->start_date?->format('M Y') }} - {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</div>
                        @if($exp->description)
                            <p style="font-size:10px;color:#6b7280;margin:4px 0 0;line-height:1.5;">{{ $exp->description }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

                @if($cv->educations->count())
                <div style="margin-bottom:18px;">
                    <h2 style="font-size:12px;font-weight:700;color:#1e3a5f;text-transform:uppercase;letter-spacing:1px;margin:0 0 8px;padding-bottom:4px;border-bottom:2px solid #1e3a5f;">Educaci&oacute;n</h2>
                    @foreach($cv->educations as $edu)
                    <div style="margin-bottom:8px;">
                        <strong style="font-size:12px;">{{ $edu->degree }}</strong>
                        <div style="font-size:10px;color:#1e3a5f;">{{ $edu->institution }} &middot; {{ $edu->start_date?->format('Y') }}-{{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</div>
                    </div>
                    @endforeach
                </div>
                @endif
            </td>

            {{-- Right sidebar --}}
            <td style="width:35%;vertical-align:top;background:#f1f5f9;padding:24px 20px;">
                @if($cv->skills->count())
                <div style="margin-bottom:18px;">
                    <h3 style="font-size:11px;font-weight:700;color:#1e3a5f;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px;">Habilidades</h3>
                    @foreach($cv->skills as $skill)
                        <p style="font-size:11px;color:#475569;margin:0 0 4px;">&bull; {{ $skill->name }}</p>
                    @endforeach
                </div>
                @endif
            </td>
        </tr>
    </table>
</div>
</body>
</html>
