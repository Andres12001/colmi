{{-- Template: Creativo --}}
@php
$cvPhoto = null;
if (!empty($cv->personal_info['photo'])) {
    $p = public_path('cv-photos/' . $cv->personal_info['photo']);
    if (file_exists($p)) $cvPhoto = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($p));
}
@endphp
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',sans-serif;}</style></head>
<body>
<div style="width:100%;overflow:hidden;">
    {{-- Gradient banner --}}
    <div style="height:8px;background:#9333ea;"></div>
    <div style="padding:28px 32px;">
        {{-- Avatar + name --}}
        <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:18px;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width:64px;vertical-align:middle;padding:0 16px 0 0;">
                    @if($cvPhoto)
                        <img src="{{ $cvPhoto }}" style="width:64px;height:64px;border-radius:16px;object-fit:cover;display:block;">
                    @else
                        <div style="width:64px;height:64px;background:#9333ea;border-radius:16px;line-height:64px;text-align:center;color:white;font-size:24px;font-weight:800;">{{ strtoupper(substr($cv->personal_info['full_name'] ?? 'U', 0, 1)) }}</div>
                    @endif
                </td>
                <td style="vertical-align:middle;padding:0;">
                    <h1 style="font-size:22px;font-weight:800;color:#111;margin:0;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
                    @if(!empty($cv->personal_info['title']))
                        <p style="font-size:12px;color:#9333ea;font-weight:600;margin:2px 0 0;">{{ $cv->personal_info['title'] }}</p>
                    @endif
                </td>
            </tr>
        </table>

        {{-- Skill pills --}}
        @if($cv->skills->count())
        <div style="margin-bottom:18px;">
            @foreach($cv->skills as $skill)
                <span style="display:inline-block;font-size:10px;padding:4px 12px;border-radius:9999px;background:#f3e8ff;color:#9333ea;font-weight:600;margin:0 4px 6px 0;">{{ $skill->name }}</span>
            @endforeach
        </div>
        @endif

        {{-- Summary --}}
        @if($cv->summary)
        <p style="font-size:12px;color:#6b7280;line-height:1.6;margin:0 0 18px;padding-left:12px;border-left:3px solid #9333ea;">{{ $cv->summary }}</p>
        @endif

        {{-- Experience --}}
        @if($cv->experiences->count())
        <div style="margin-bottom:18px;">
            <h2 style="font-size:12px;font-weight:800;color:#9333ea;margin:0 0 10px;">&#10022; EXPERIENCIA</h2>
            @foreach($cv->experiences as $exp)
            <div style="margin-bottom:10px;">
                <strong style="font-size:13px;color:#111;">{{ $exp->position }}</strong>
                <span style="font-size:10px;color:#9ca3af;"> &middot; {{ $exp->company }}, {{ $exp->start_date?->format('Y') }}-{{ $exp->is_current ? 'Presente' : $exp->end_date?->format('Y') }}</span>
                @if($exp->description)
                    <p style="font-size:10px;color:#6b7280;margin:4px 0 0;line-height:1.5;">{{ $exp->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Education --}}
        @if($cv->educations->count())
        <div>
            <h2 style="font-size:12px;font-weight:800;color:#9333ea;margin:0 0 8px;">&#10022; EDUCACI&Oacute;N</h2>
            @foreach($cv->educations as $edu)
            <div style="margin-bottom:6px;">
                <strong style="font-size:12px;color:#111;">{{ $edu->degree }}</strong>
                <span style="font-size:10px;color:#9ca3af;"> &middot; {{ $edu->institution }}, {{ $edu->start_date?->format('Y') }}-{{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
</body>
</html>
