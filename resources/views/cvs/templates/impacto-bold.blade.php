{{-- Template: Impacto Bold --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',Arial,sans-serif;}</style></head>
<body>
<div style="width:100%;overflow:hidden;">

    {{-- Dark charcoal header --}}
    <div style="background:#1c1917;padding:30px 36px 26px;">
        <h1 style="font-size:30px;font-weight:900;color:#ffffff;margin:0;letter-spacing:-1px;text-transform:uppercase;">{{ $cv->personal_info['full_name'] ?? 'Nombre Completo' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:12px;color:#f59e0b;font-weight:700;margin:7px 0 0;letter-spacing:3px;text-transform:uppercase;">{{ $cv->personal_info['title'] }}</p>
        @endif
    </div>

    {{-- Amber accent bar --}}
    <div style="height:5px;background:#f59e0b;"></div>

    {{-- Dark contact strip --}}
    <div style="background:#292524;padding:9px 36px;">
        <p style="font-size:10px;color:#d6d3d1;margin:0;">
            @if(!empty($cv->personal_info['email']))&#9993; {{ $cv->personal_info['email'] }}@endif
            @if(!empty($cv->personal_info['phone'])) &nbsp;|&nbsp; &#9742; {{ $cv->personal_info['phone'] }}@endif
            @if(!empty($cv->personal_info['address'])) &nbsp;|&nbsp; &#128205; {{ $cv->personal_info['address'] }}@endif
            @if(!empty($cv->personal_info['linkedin'])) &nbsp;|&nbsp; {{ $cv->personal_info['linkedin'] }}@endif
        </p>
    </div>

    {{-- Body --}}
    <div style="padding:28px 36px;">

        @if($cv->summary)
        <div style="margin-bottom:22px;">
            <h2 style="font-size:12px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:2px;margin:0 0 10px 0;padding-bottom:6px;border-bottom:3px solid #f59e0b;">Perfil</h2>
            <p style="font-size:11px;color:#374151;line-height:1.7;margin:0;">{{ $cv->summary }}</p>
        </div>
        @endif

        @if($cv->experiences->count())
        <div style="margin-bottom:22px;">
            <h2 style="font-size:12px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:2px;margin:0 0 10px 0;padding-bottom:6px;border-bottom:3px solid #f59e0b;">Experiencia</h2>
            @foreach($cv->experiences as $exp)
            <div style="margin-bottom:10px;padding:11px 14px;border-left:4px solid #f59e0b;background:#fffbeb;">
                <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding:0;font-size:13px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:0.5px;">{{ $exp->position }}</td>
                        <td style="padding:0;font-size:10px;color:#78716c;text-align:right;white-space:nowrap;">{{ $exp->start_date?->format('M Y') }} &ndash; {{ $exp->is_current ? 'Presente' : $exp->end_date?->format('M Y') }}</td>
                    </tr>
                </table>
                <p style="font-size:11px;font-weight:700;color:#b45309;margin:3px 0 4px;">{{ $exp->company }}</p>
                @if($exp->description)
                    <p style="font-size:10px;color:#57534e;margin:0;line-height:1.6;">{{ $exp->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Bottom two columns: Education + Skills --}}
        <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width:54%;vertical-align:top;padding-right:22px;">
                    @if($cv->educations->count())
                    <h2 style="font-size:12px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:2px;margin:0 0 10px 0;padding-bottom:6px;border-bottom:3px solid #f59e0b;">Educación</h2>
                    @foreach($cv->educations as $edu)
                    <div style="margin-bottom:10px;padding-left:11px;border-left:3px solid #f59e0b;">
                        <p style="font-size:12px;font-weight:800;color:#1c1917;margin:0;">{{ $edu->degree }}{{ $edu->field ? ' &mdash; '.$edu->field : '' }}</p>
                        <p style="font-size:10px;font-weight:600;color:#b45309;margin:3px 0 0;">{{ $edu->institution }} &nbsp;&bull;&nbsp; {{ $edu->start_date?->format('Y') }}&ndash;{{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</p>
                    </div>
                    @endforeach
                    @endif
                </td>
                <td style="vertical-align:top;padding-left:22px;border-left:1px solid #e7e5e4;">
                    @if($cv->skills->count())
                    <h2 style="font-size:12px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:2px;margin:0 0 10px 0;padding-bottom:6px;border-bottom:3px solid #f59e0b;">Skills</h2>
                    <div>
                        @foreach($cv->skills as $skill)
                        <span style="display:inline-block;background:#1c1917;color:#f59e0b;font-size:9px;font-weight:700;padding:4px 10px;margin:0 4px 5px 0;text-transform:uppercase;letter-spacing:0.5px;">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                    @endif
                </td>
            </tr>
        </table>

    </div>
</div>
</body>
</html>
