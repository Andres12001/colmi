{{-- Template: Moderno Azul --}}
@php
$cvPhoto = null;
if (!empty($cv->personal_info['photo'])) {
    $p = public_path('cv-photos/' . $cv->personal_info['photo']);
    if (file_exists($p)) $cvPhoto = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($p));
}
@endphp
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',Arial,sans-serif;}</style></head>
<body>
<table style="width:100%;border-collapse:collapse;" cellpadding="0" cellspacing="0">
    <tr>
        {{-- Sidebar --}}
        <td style="width:35%;background:#1e40af;color:white;padding:32px 20px;vertical-align:top;">
            <div style="text-align:center;margin-bottom:24px;">
                @if($cvPhoto)
                    <img src="{{ $cvPhoto }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;display:block;margin:0 auto 12px;">
                @else
                    <div style="width:80px;height:80px;background:rgba(255,255,255,0.2);border-radius:50%;margin:0 auto 12px;line-height:80px;text-align:center;">
                        <span style="font-size:32px;font-weight:700;">{{ strtoupper(substr($cv->personal_info['full_name'] ?? 'U', 0, 1)) }}</span>
                    </div>
                @endif
                <h1 style="font-size:20px;font-weight:700;margin:0 0 4px;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
                @if(!empty($cv->personal_info['title']))
                    <p style="font-size:12px;opacity:0.8;margin:0;">{{ $cv->personal_info['title'] }}</p>
                @endif
            </div>

            <div style="margin-bottom:24px;">
                <h3 style="font-size:11px;text-transform:uppercase;letter-spacing:2px;opacity:0.7;margin:0 0 10px;padding-bottom:4px;border-bottom:1px solid rgba(255,255,255,0.3);">Contacto</h3>
                @if(!empty($cv->personal_info['email']))<p style="font-size:11px;margin:0 0 6px;">{{ $cv->personal_info['email'] }}</p>@endif
                @if(!empty($cv->personal_info['phone']))<p style="font-size:11px;margin:0 0 6px;">{{ $cv->personal_info['phone'] }}</p>@endif
                @if(!empty($cv->personal_info['address']))<p style="font-size:11px;margin:0 0 6px;">{{ $cv->personal_info['address'] }}</p>@endif
                @if(!empty($cv->personal_info['linkedin']))<p style="font-size:11px;margin:0 0 6px;">{{ $cv->personal_info['linkedin'] }}</p>@endif
            </div>

            @if($cv->skills->count())
            <div>
                <h3 style="font-size:11px;text-transform:uppercase;letter-spacing:2px;opacity:0.7;margin:0 0 10px;padding-bottom:4px;border-bottom:1px solid rgba(255,255,255,0.3);">Habilidades</h3>
                @foreach($cv->skills as $skill)
                    <div style="margin-bottom:8px;">
                        <p style="font-size:11px;margin:0 0 3px;">{{ $skill->name }}</p>
                        @php $widths = ['beginner' => '25%', 'intermediate' => '50%', 'advanced' => '75%', 'expert' => '100%']; @endphp
                        <div style="background:rgba(255,255,255,0.2);border-radius:4px;height:4px;">
                            <div style="background:white;border-radius:4px;height:4px;width:{{ $widths[$skill->level] ?? '50%' }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        </td>

        {{-- Main Content --}}
        <td style="width:65%;padding:32px 24px;vertical-align:top;">
            @if($cv->summary)
            <div style="margin-bottom:24px;">
                <h2 style="font-size:14px;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:1px;margin:0 0 8px;padding-bottom:4px;border-bottom:2px solid #1e40af;">Resumen</h2>
                <p style="font-size:12px;color:#374151;line-height:1.6;margin:0;">{{ $cv->summary }}</p>
            </div>
            @endif

            @if($cv->experiences->count())
            <div style="margin-bottom:24px;">
                <h2 style="font-size:14px;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:1px;margin:0 0 12px;padding-bottom:4px;border-bottom:2px solid #1e40af;">Experiencia</h2>
                @foreach($cv->experiences as $exp)
                <div style="margin-bottom:14px;padding-left:12px;border-left:3px solid #dbeafe;">
                    <strong style="font-size:13px;color:#111827;">{{ $exp->position }}</strong>
                    <br><span style="font-size:12px;color:#1e40af;">{{ $exp->company }}</span>
                    <br><span style="font-size:10px;color:#9ca3af;">{{ $exp->start_date?->format('M Y') }} - {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</span>
                    @if($exp->description)
                        <p style="font-size:11px;color:#4b5563;margin:4px 0 0;line-height:1.5;">{{ $exp->description }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            @if($cv->educations->count())
            <div>
                <h2 style="font-size:14px;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:1px;margin:0 0 12px;padding-bottom:4px;border-bottom:2px solid #1e40af;">Educación</h2>
                @foreach($cv->educations as $edu)
                <div style="margin-bottom:10px;padding-left:12px;border-left:3px solid #dbeafe;">
                    <strong style="font-size:13px;color:#111827;">{{ $edu->degree }}{{ $edu->field ? ' - ' . $edu->field : '' }}</strong>
                    <br><span style="font-size:12px;color:#1e40af;">{{ $edu->institution }}</span>
                    <br><span style="font-size:10px;color:#9ca3af;">{{ $edu->start_date?->format('M Y') }} - {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('M Y') }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </td>
    </tr>
</table>
</body>
</html>
