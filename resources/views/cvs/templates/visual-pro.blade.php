{{-- Template: Visual Pro --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',Arial,sans-serif;color:#1f2937;}</style></head>
<body>
<div style="width:100%;overflow:hidden;">

    {{-- Header --}}
    <div style="padding:30px 36px 22px;">
        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="vertical-align:bottom;padding:0;">
                    <h1 style="font-size:26px;font-weight:800;color:#111827;margin:0;letter-spacing:-0.5px;">{{ $cv->personal_info['full_name'] ?? 'Nombre Completo' }}</h1>
                    @if(!empty($cv->personal_info['title']))
                        <p style="font-size:13px;color:#f97316;font-weight:700;margin:5px 0 0;">{{ $cv->personal_info['title'] }}</p>
                    @endif
                </td>
                <td style="vertical-align:bottom;text-align:right;width:42%;padding:0;">
                    <p style="font-size:10px;color:#6b7280;margin:0;line-height:1.9;">
                        @if(!empty($cv->personal_info['email'])){{ $cv->personal_info['email'] }}<br>@endif
                        @if(!empty($cv->personal_info['phone'])){{ $cv->personal_info['phone'] }}<br>@endif
                        @if(!empty($cv->personal_info['address'])){{ $cv->personal_info['address'] }}@endif
                    </p>
                </td>
            </tr>
        </table>
        <div style="height:3px;margin-top:14px;background:#f97316;"></div>
    </div>

    {{-- Two-column body --}}
    <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
        <tr>
            {{-- Left: Skills bars + online --}}
            <td style="width:32%;vertical-align:top;padding:18px 18px 26px 28px;border-right:1px solid #f3f4f6;">

                @if($cv->skills->count())
                <div style="margin-bottom:22px;">
                    <h3 style="font-size:10px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:2px;margin:0 0 13px 0;">Habilidades</h3>
                    @foreach($cv->skills as $skill)
                    <div style="margin-bottom:10px;">
                        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:0;font-size:10px;font-weight:600;color:#374151;">{{ $skill->name }}</td>
                                @php
                                    $pct = match(strtolower($skill->level ?? 'intermedio')) {
                                        'básico','basico','principiante' => '38%',
                                        'intermedio' => '65%',
                                        'avanzado' => '83%',
                                        'experto','nativo' => '95%',
                                        default => '70%'
                                    };
                                @endphp
                                <td style="padding:0;font-size:9px;color:#9ca3af;text-align:right;">{{ $pct }}</td>
                            </tr>
                        </table>
                        <div style="background:#f3f4f6;height:6px;width:100%;border-radius:9999px;margin-top:3px;">
                            <div style="background:#f97316;height:6px;border-radius:9999px;width:{{ $pct }};"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                @if(!empty($cv->personal_info['linkedin']) || !empty($cv->personal_info['website']))
                <div>
                    <h3 style="font-size:10px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:2px;margin:0 0 8px 0;">Online</h3>
                    @if(!empty($cv->personal_info['linkedin']))<p style="font-size:9px;color:#374151;margin:0 0 4px;word-break:break-all;">{{ $cv->personal_info['linkedin'] }}</p>@endif
                    @if(!empty($cv->personal_info['website']))<p style="font-size:9px;color:#374151;margin:0;word-break:break-all;">{{ $cv->personal_info['website'] }}</p>@endif
                </div>
                @endif

            </td>

            {{-- Right: Summary + Experience + Education --}}
            <td style="vertical-align:top;padding:18px 30px 26px 22px;">

                @if($cv->summary)
                <div style="margin-bottom:20px;padding:13px 16px;background:#fff7ed;border-left:4px solid #f97316;">
                    <p style="font-size:11px;color:#374151;line-height:1.7;margin:0;">{{ $cv->summary }}</p>
                </div>
                @endif

                @if($cv->experiences->count())
                <div style="margin-bottom:20px;">
                    <h2 style="font-size:11px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:2px;margin:0 0 12px 0;">Experiencia</h2>
                    @foreach($cv->experiences as $exp)
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:12px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:10px;vertical-align:top;padding:4px 9px 0 0;">
                                <div style="width:8px;height:8px;background:#f97316;border-radius:50%;"></div>
                            </td>
                            <td style="vertical-align:top;padding:0;">
                                <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding:0;font-size:12px;font-weight:700;color:#111827;">{{ $exp->position }}</td>
                                        <td style="padding:0;font-size:9px;color:#9ca3af;text-align:right;white-space:nowrap;">{{ $exp->start_date?->format('M Y') }} &ndash; {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</td>
                                    </tr>
                                </table>
                                <p style="font-size:10px;font-weight:700;color:#f97316;margin:2px 0 3px;">{{ $exp->company }}</p>
                                @if($exp->description)
                                    <p style="font-size:10px;color:#4b5563;margin:0;line-height:1.5;">{{ $exp->description }}</p>
                                @endif
                            </td>
                        </tr>
                    </table>
                    @endforeach
                </div>
                @endif

                @if($cv->educations->count())
                <div>
                    <h2 style="font-size:11px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:2px;margin:0 0 12px 0;">Educación</h2>
                    @foreach($cv->educations as $edu)
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:10px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:10px;vertical-align:top;padding:4px 9px 0 0;">
                                <div style="width:8px;height:8px;background:#fed7aa;border:2px solid #f97316;border-radius:50%;"></div>
                            </td>
                            <td style="vertical-align:top;padding:0;">
                                <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding:0;font-size:12px;font-weight:700;color:#111827;">{{ $edu->degree }}{{ $edu->field ? ' &mdash; '.$edu->field : '' }}</td>
                                        <td style="padding:0;font-size:9px;color:#9ca3af;text-align:right;white-space:nowrap;">{{ $edu->start_date?->format('Y') }} &ndash; {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</td>
                                    </tr>
                                </table>
                                <p style="font-size:10px;font-weight:600;color:#f97316;margin:2px 0;">{{ $edu->institution }}</p>
                            </td>
                        </tr>
                    </table>
                    @endforeach
                </div>
                @endif

            </td>
        </tr>
    </table>

</div>
</body>
</html>
