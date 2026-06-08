{{-- Template: Diagonal Gradiente --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',Arial,sans-serif;color:#1f2937;}</style></head>
<body>
<div style="width:100%;overflow:hidden;">

    {{-- Gradient Header --}}
    <div style="background:#1d4ed8;padding:34px 38px 28px;">
        <h1 style="font-size:28px;font-weight:800;color:#fff;margin:0 0 5px 0;letter-spacing:-0.5px;">{{ $cv->personal_info['full_name'] ?? 'Nombre Completo' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:14px;color:rgba(255,255,255,0.85);font-weight:500;margin:0 0 14px 0;">{{ $cv->personal_info['title'] }}</p>
        @endif
        <p style="font-size:10px;color:rgba(255,255,255,0.7);margin:0;letter-spacing:0.3px;">
            @if(!empty($cv->personal_info['email'])){{ $cv->personal_info['email'] }}@endif
            @if(!empty($cv->personal_info['phone'])) &nbsp;&bull;&nbsp; {{ $cv->personal_info['phone'] }}@endif
            @if(!empty($cv->personal_info['address'])) &nbsp;&bull;&nbsp; {{ $cv->personal_info['address'] }}@endif
            @if(!empty($cv->personal_info['linkedin'])) &nbsp;&bull;&nbsp; {{ $cv->personal_info['linkedin'] }}@endif
        </p>
    </div>

    {{-- Tri-color accent stripe --}}
    <table style="width:100%;border:none;border-collapse:collapse;height:4px;" cellpadding="0" cellspacing="0">
        <tr>
            <td style="background:#f59e0b;width:33%;padding:0;height:4px;"></td>
            <td style="background:#06b6d4;width:34%;padding:0;height:4px;"></td>
            <td style="background:#1d4ed8;width:33%;padding:0;height:4px;"></td>
        </tr>
    </table>

    {{-- Two-column body --}}
    <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
        <tr>
            {{-- Left sidebar: skills + contact --}}
            <td style="width:31%;vertical-align:top;padding:26px 18px 26px 28px;background:#f0f9ff;border-right:1px solid #bae6fd;">

                @if($cv->skills->count())
                <div style="margin-bottom:22px;">
                    <h3 style="font-size:10px;font-weight:800;color:#1d4ed8;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 12px 0;padding-bottom:5px;border-bottom:2px solid #bfdbfe;">Habilidades</h3>
                    @foreach($cv->skills as $skill)
                    <div style="margin-bottom:8px;">
                        <p style="font-size:10px;font-weight:600;color:#1e3a5f;margin:0 0 3px;">{{ $skill->name }}</p>
                        <div style="background:#dbeafe;height:5px;width:100%;border-radius:9999px;">
                            @php
                                $lvl = match(strtolower($skill->level ?? 'intermedio')) {
                                    'básico','basico','principiante' => '38%',
                                    'intermedio' => '65%',
                                    'avanzado' => '83%',
                                    'experto','nativo' => '100%',
                                    default => '68%'
                                };
                            @endphp
                            <div style="background:#1d4ed8;height:5px;border-radius:9999px;width:{{ $lvl }};"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                @if(!empty($cv->personal_info['website']))
                <div>
                    <h3 style="font-size:10px;font-weight:800;color:#1d4ed8;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 6px 0;padding-bottom:5px;border-bottom:2px solid #bfdbfe;">Portfolio</h3>
                    <p style="font-size:10px;color:#374151;margin:0;word-break:break-all;">{{ $cv->personal_info['website'] }}</p>
                </div>
                @endif

            </td>

            {{-- Right main: summary + experience + education --}}
            <td style="vertical-align:top;padding:26px 30px 26px 22px;">

                @if($cv->summary)
                <div style="margin-bottom:20px;">
                    <h2 style="font-size:11px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 7px 0;padding-bottom:4px;border-bottom:2px solid #bae6fd;">Resumen</h2>
                    <p style="font-size:11px;color:#374151;line-height:1.65;margin:0;">{{ $cv->summary }}</p>
                </div>
                @endif

                @if($cv->experiences->count())
                <div style="margin-bottom:20px;">
                    <h2 style="font-size:11px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 10px 0;padding-bottom:4px;border-bottom:2px solid #bae6fd;">Experiencia</h2>
                    @foreach($cv->experiences as $exp)
                    <div style="margin-bottom:12px;padding-left:11px;border-left:3px solid #bae6fd;">
                        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:0;font-size:12px;font-weight:700;color:#111827;">{{ $exp->position }}</td>
                                <td style="padding:0;font-size:10px;color:#9ca3af;text-align:right;white-space:nowrap;">{{ $exp->start_date?->format('M Y') }} &ndash; {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</td>
                            </tr>
                        </table>
                        <p style="font-size:11px;color:#1d4ed8;font-weight:600;margin:2px 0 3px;">{{ $exp->company }}</p>
                        @if($exp->description)
                            <p style="font-size:10px;color:#4b5563;margin:0;line-height:1.5;">{{ $exp->description }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

                @if($cv->educations->count())
                <div>
                    <h2 style="font-size:11px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 10px 0;padding-bottom:4px;border-bottom:2px solid #bae6fd;">Educación</h2>
                    @foreach($cv->educations as $edu)
                    <div style="margin-bottom:10px;padding-left:11px;border-left:3px solid #bae6fd;">
                        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:0;font-size:12px;font-weight:700;color:#111827;">{{ $edu->degree }}{{ $edu->field ? ' &mdash; '.$edu->field : '' }}</td>
                                <td style="padding:0;font-size:10px;color:#9ca3af;text-align:right;white-space:nowrap;">{{ $edu->start_date?->format('Y') }} &ndash; {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</td>
                            </tr>
                        </table>
                        <p style="font-size:11px;color:#1d4ed8;font-weight:600;margin:2px 0;">{{ $edu->institution }}</p>
                    </div>
                    @endforeach
                </div>
                @endif

            </td>
        </tr>
    </table>

</div>
</body>
</html>
