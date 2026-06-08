{{-- Template: Corporativo Dorado --}}
@php
$cvPhoto = null;
if (!empty($cv->personal_info['photo'])) {
    $p = public_path('cv-photos/' . $cv->personal_info['photo']);
    if (file_exists($p)) $cvPhoto = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($p));
}
@endphp
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',Arial,sans-serif;background:#fff;}</style></head>
<body>
<div style="width:100%;background:#fff;">

    {{-- Header oscuro con acento dorado --}}
    <div style="background:#1a1a2e;padding:36px 40px 22px;">
        <h1 style="font-size:26px;font-weight:300;color:#fff;margin:0;letter-spacing:4px;text-transform:uppercase;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:11px;color:#c9a84c;margin:7px 0 0;letter-spacing:3px;text-transform:uppercase;font-weight:600;">{{ $cv->personal_info['title'] }}</p>
        @endif
        {{-- Línea dorada decorativa --}}
        <div style="height:1px;background:#c9a84c;margin:16px 0 14px;opacity:0.6;"></div>
        {{-- Contacto --}}
        @php
            $contactItems = [];
            if(!empty($cv->personal_info['email'])) $contactItems[] = $cv->personal_info['email'];
            if(!empty($cv->personal_info['phone'])) $contactItems[] = $cv->personal_info['phone'];
            if(!empty($cv->personal_info['address'])) $contactItems[] = $cv->personal_info['address'];
            if(!empty($cv->personal_info['linkedin'])) $contactItems[] = $cv->personal_info['linkedin'];
        @endphp
        @if(count($contactItems))
        <p style="font-size:10px;color:#9ca3af;margin:0;letter-spacing:0.5px;">{{ implode('  &bull;  ', $contactItems) }}</p>
        @endif
    </div>

    {{-- Franja dorada delgada --}}
    <div style="height:3px;background:#c9a84c;"></div>

    {{-- Cuerpo: dos columnas --}}
    <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
        <tr>

            {{-- Columna principal izquierda (63%) --}}
            <td style="width:63%;vertical-align:top;padding:30px 30px 30px 40px;">

                @if($cv->summary)
                <div style="margin-bottom:22px;">
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:8px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:3px;background:#c9a84c;padding:0;"></td>
                            <td style="padding:0 0 0 10px;font-size:10.5px;font-weight:700;color:#1a1a2e;text-transform:uppercase;letter-spacing:2px;">Perfil Profesional</td>
                        </tr>
                    </table>
                    <p style="font-size:11px;color:#374151;line-height:1.8;margin:0;">{{ $cv->summary }}</p>
                </div>
                @endif

                @if($cv->experiences->count())
                <div style="margin-bottom:22px;">
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:10px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:3px;background:#c9a84c;padding:0;"></td>
                            <td style="padding:0 0 0 10px;font-size:10.5px;font-weight:700;color:#1a1a2e;text-transform:uppercase;letter-spacing:2px;">Experiencia Profesional</td>
                        </tr>
                    </table>
                    @foreach($cv->experiences as $exp)
                    <div style="margin-bottom:14px;padding-left:13px;border-left:1px solid #e5e7eb;">
                        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:0;font-size:12px;font-weight:700;color:#111827;vertical-align:top;">{{ $exp->position }}</td>
                                <td style="padding:0;font-size:9.5px;color:#c9a84c;text-align:right;white-space:nowrap;font-weight:700;vertical-align:top;">{{ $exp->start_date?->format('M Y') }} &ndash; {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</td>
                            </tr>
                        </table>
                        <p style="font-size:10.5px;color:#6b7280;margin:2px 0 0;font-style:italic;">{{ $exp->company }}</p>
                        @if($exp->description)
                            <p style="font-size:10.5px;color:#4b5563;margin:6px 0 0;line-height:1.65;">{{ $exp->description }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

                @if($cv->educations->count())
                <div>
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:10px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:3px;background:#c9a84c;padding:0;"></td>
                            <td style="padding:0 0 0 10px;font-size:10.5px;font-weight:700;color:#1a1a2e;text-transform:uppercase;letter-spacing:2px;">Educaci&oacute;n</td>
                        </tr>
                    </table>
                    @foreach($cv->educations as $edu)
                    <div style="margin-bottom:12px;padding-left:13px;border-left:1px solid #e5e7eb;">
                        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:0;font-size:12px;font-weight:700;color:#111827;vertical-align:top;">{{ $edu->degree }}</td>
                                <td style="padding:0;font-size:9.5px;color:#c9a84c;text-align:right;white-space:nowrap;font-weight:700;vertical-align:top;">{{ $edu->start_date?->format('Y') }} &ndash; {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</td>
                            </tr>
                        </table>
                        @if($edu->field)
                        <p style="font-size:10.5px;color:#6b7280;margin:2px 0 0;font-style:italic;">{{ $edu->field }}</p>
                        @endif
                        <p style="font-size:10.5px;color:#6b7280;margin:2px 0 0;">{{ $edu->institution }}</p>
                    </div>
                    @endforeach
                </div>
                @endif

            </td>

            {{-- Sidebar derecho (37%) --}}
            <td style="width:37%;vertical-align:top;background:#f8f7f4;padding:30px 24px;border-left:1px solid #e5e7eb;">

                @if($cv->skills->count())
                <div style="margin-bottom:24px;">
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:12px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:3px;background:#c9a84c;padding:0;"></td>
                            <td style="padding:0 0 0 10px;font-size:10.5px;font-weight:700;color:#1a1a2e;text-transform:uppercase;letter-spacing:2px;">Habilidades</td>
                        </tr>
                    </table>
                    @foreach($cv->skills as $skill)
                    @php
                        $pct = match($skill->level ?? '') { 'beginner' => 25, 'intermediate' => 55, 'advanced' => 78, 'expert' => 100, default => 60 };
                    @endphp
                    <div style="margin-bottom:9px;">
                        <p style="font-size:10.5px;color:#374151;margin:0 0 3px;">{{ $skill->name }}</p>
                        <div style="background:#e5e7eb;height:3px;border-radius:2px;">
                            <div style="width:{{ $pct }}%;background:#c9a84c;height:3px;border-radius:2px;"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                @if(!empty($cv->personal_info['website']))
                <div style="margin-bottom:20px;">
                    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:8px;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="width:3px;background:#c9a84c;padding:0;"></td>
                            <td style="padding:0 0 0 10px;font-size:10.5px;font-weight:700;color:#1a1a2e;text-transform:uppercase;letter-spacing:2px;">Portafolio</td>
                        </tr>
                    </table>
                    <p style="font-size:10px;color:#6b7280;margin:0;word-break:break-all;">{{ $cv->personal_info['website'] }}</p>
                </div>
                @endif

                {{-- Foto o iniciales decorativas --}}
                @php
                    $nameParts = explode(' ', trim($cv->personal_info['full_name'] ?? ''));
                    $initials = count($nameParts) >= 2
                        ? strtoupper(substr($nameParts[0],0,1) . substr($nameParts[1],0,1))
                        : strtoupper(substr($nameParts[0] ?? '',0,2));
                @endphp
                <div style="margin-top:28px;text-align:center;">
                    @if($cvPhoto)
                        <img src="{{ $cvPhoto }}" style="width:70px;height:70px;border-radius:50%;object-fit:cover;display:inline-block;border:2px solid #c9a84c;">
                    @elseif($initials)
                        <div style="display:inline-block;width:60px;height:60px;background:#1a1a2e;border-radius:50%;text-align:center;padding-top:16px;box-sizing:border-box;">
                            <span style="font-size:20px;font-weight:700;color:#c9a84c;letter-spacing:1px;">{{ $initials }}</span>
                        </div>
                    @endif
                </div>

            </td>
        </tr>
    </table>

    {{-- Footer con acento dorado --}}
    <div style="height:3px;background:#c9a84c;"></div>

</div>
</body>
</html>
