{{-- Template: Harvard --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Times New Roman',Times,serif;color:#000;background:#fff;}</style></head>
<body>
<div style="padding:52px 64px;width:100%;box-sizing:border-box;">

    {{-- Header --}}
    <div style="text-align:center;margin-bottom:4px;">
        <h1 style="font-size:20px;font-weight:700;color:#000;margin:0;letter-spacing:2px;text-transform:uppercase;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:12px;margin:5px 0 0;color:#000;font-style:italic;">{{ $cv->personal_info['title'] }}</p>
        @endif
        @php
            $contact = [];
            if(!empty($cv->personal_info['address'])) $contact[] = $cv->personal_info['address'];
            if(!empty($cv->personal_info['phone'])) $contact[] = $cv->personal_info['phone'];
            if(!empty($cv->personal_info['email'])) $contact[] = $cv->personal_info['email'];
            if(!empty($cv->personal_info['linkedin'])) $contact[] = $cv->personal_info['linkedin'];
            if(!empty($cv->personal_info['website'])) $contact[] = $cv->personal_info['website'];
        @endphp
        @if(count($contact))
            <p style="font-size:11px;color:#000;margin:6px 0 0;line-height:1.6;">{{ implode(' &nbsp;|&nbsp; ', $contact) }}</p>
        @endif
    </div>
    <hr style="border:none;border-top:2px solid #000;margin:10px 0 0;">

    {{-- Summary --}}
    @if($cv->summary)
    <div style="margin-top:16px;margin-bottom:14px;">
        <h2 style="font-size:12px;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 3px;">Summary</h2>
        <hr style="border:none;border-top:1px solid #000;margin:0 0 8px;">
        <p style="font-size:11px;color:#000;line-height:1.75;margin:0;">{{ $cv->summary }}</p>
    </div>
    @endif

    {{-- Experience --}}
    @if($cv->experiences->count())
    <div style="margin-bottom:14px;">
        <h2 style="font-size:12px;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 3px;">Professional Experience</h2>
        <hr style="border:none;border-top:1px solid #000;margin:0 0 10px;">
        @foreach($cv->experiences as $exp)
        <div style="margin-bottom:13px;">
            <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding:0;font-size:12px;font-weight:700;color:#000;vertical-align:top;">{{ $exp->position }}</td>
                    <td style="padding:0;font-size:11px;color:#000;text-align:right;white-space:nowrap;vertical-align:top;">{{ $exp->start_date?->format('M Y') }} &ndash; {{ $exp->is_current ? 'Present' : $exp->end_date?->format('M Y') }}</td>
                </tr>
            </table>
            <p style="font-size:11px;color:#000;margin:2px 0 0;font-style:italic;">{{ $exp->company }}</p>
            @if($exp->description)
                <p style="font-size:11px;color:#000;margin:5px 0 0;line-height:1.65;">{{ $exp->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Education --}}
    @if($cv->educations->count())
    <div style="margin-bottom:14px;">
        <h2 style="font-size:12px;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 3px;">Education</h2>
        <hr style="border:none;border-top:1px solid #000;margin:0 0 10px;">
        @foreach($cv->educations as $edu)
        <div style="margin-bottom:11px;">
            <table style="width:100%;border:none;border-collapse:collapse;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding:0;font-size:12px;font-weight:700;color:#000;vertical-align:top;">{{ $edu->degree }}{{ $edu->field ? ', ' . $edu->field : '' }}</td>
                    <td style="padding:0;font-size:11px;color:#000;text-align:right;white-space:nowrap;vertical-align:top;">{{ $edu->start_date?->format('Y') }} &ndash; {{ $edu->is_current ? 'Present' : $edu->end_date?->format('Y') }}</td>
                </tr>
            </table>
            <p style="font-size:11px;color:#000;margin:2px 0 0;font-style:italic;">{{ $edu->institution }}</p>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Skills --}}
    @if($cv->skills->count())
    <div>
        <h2 style="font-size:12px;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:1.5px;margin:0 0 3px;">Skills</h2>
        <hr style="border:none;border-top:1px solid #000;margin:0 0 8px;">
        <p style="font-size:11px;color:#000;line-height:1.8;margin:0;">{{ $cv->skills->pluck('name')->join(' &middot; ') }}</p>
    </div>
    @endif

</div>
</body>
</html>
