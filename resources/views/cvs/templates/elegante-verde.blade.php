{{-- Template: Elegante Verde --}}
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
<div style="padding:40px;color:#1f2937;width:100%;box-sizing:border-box;">
    {{-- Header with green accent --}}
    <table style="width:100%;border:none;border-collapse:collapse;margin-bottom:28px;padding-bottom:20px;border-bottom:3px solid #059669;" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width:70px;vertical-align:top;padding:0 20px 0 0;">
                @if($cvPhoto)
                    <img src="{{ $cvPhoto }}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;display:block;">
                @else
                    <div style="width:60px;height:60px;background:#059669;border-radius:50%;line-height:60px;text-align:center;">
                        <span style="font-size:22px;font-weight:800;color:white;">{{ strtoupper(substr($cv->personal_info['full_name'] ?? 'U', 0, 1)) }}</span>
                    </div>
                @endif
            </td>
            <td style="vertical-align:middle;padding:0;">
                <h1 style="font-size:26px;font-weight:700;color:#111827;margin:0;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
                @if(!empty($cv->personal_info['title']))
                    <p style="font-size:14px;color:#059669;margin:2px 0 0;font-weight:500;">{{ $cv->personal_info['title'] }}</p>
                @endif
                <div style="margin-top:6px;font-size:11px;color:#6b7280;">
                    @if(!empty($cv->personal_info['email'])){{ $cv->personal_info['email'] }}@endif
                    @if(!empty($cv->personal_info['phone'])) &middot; {{ $cv->personal_info['phone'] }}@endif
                    @if(!empty($cv->personal_info['address'])) &middot; {{ $cv->personal_info['address'] }}@endif
                </div>
            </td>
        </tr>
    </table>

    @if($cv->summary)
    <div style="margin-bottom:24px;">
        <p style="font-size:12px;color:#4b5563;line-height:1.7;margin:0;">{{ $cv->summary }}</p>
    </div>
    @endif

    @if($cv->experiences->count())
    <div style="margin-bottom:24px;">
        <h2 style="font-size:13px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:1px;margin:0 0 12px;padding-bottom:4px;border-bottom:1px solid #d1fae5;">Experiencia</h2>
        @foreach($cv->experiences as $exp)
        <div style="margin-bottom:14px;padding-left:12px;border-left:3px solid {{ $loop->first ? '#059669' : '#a7f3d0' }};">
            <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding:0;">
                        <strong style="font-size:13px;color:#111827;">{{ $exp->position }}</strong>
                    </td>
                    <td style="padding:0;text-align:right;white-space:nowrap;">
                        <span style="font-size:10px;color:#059669;background:#ecfdf5;padding:2px 8px;border-radius:4px;">{{ $exp->start_date?->format('M Y') }} - {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</span>
                    </td>
                </tr>
            </table>
            <p style="font-size:12px;color:#059669;margin:0;">{{ $exp->company }}</p>
            @if($exp->description)
                <p style="font-size:11px;color:#4b5563;margin:4px 0 0;line-height:1.6;">{{ $exp->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
        <tr>
            @if($cv->educations->count())
            <td style="width:50%;vertical-align:top;padding-right:16px;">
                <h2 style="font-size:13px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:1px;margin:0 0 12px;padding-bottom:4px;border-bottom:1px solid #d1fae5;">Educación</h2>
                @foreach($cv->educations as $edu)
                <div style="margin-bottom:10px;">
                    <strong style="font-size:12px;color:#111827;">{{ $edu->degree }}</strong>
                    <p style="font-size:11px;color:#059669;margin:0;">{{ $edu->institution }}</p>
                    <span style="font-size:10px;color:#9ca3af;">{{ $edu->start_date?->format('Y') }} - {{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</span>
                </div>
                @endforeach
            </td>
            @endif

            @if($cv->skills->count())
            <td style="width:50%;vertical-align:top;padding-left:16px;">
                <h2 style="font-size:13px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:1px;margin:0 0 12px;padding-bottom:4px;border-bottom:1px solid #d1fae5;">Habilidades</h2>
                <div>
                    @foreach($cv->skills as $skill)
                        <span style="display:inline-block;background:#ecfdf5;color:#065f46;padding:4px 12px;border-radius:16px;font-size:11px;border:1px solid #a7f3d0;margin:0 4px 6px 0;">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </td>
            @endif
        </tr>
    </table>
</div>
</body>
</html>
