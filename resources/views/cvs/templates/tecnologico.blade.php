{{-- Template: Tecnológico --}}
<html>
<head><meta charset="utf-8"><style>@page{margin:0}body{margin:0;padding:0;font-family:'Helvetica',sans-serif;background:#0f172a;}</style></head>
<body>
<div style="width:100%;background:#0f172a;color:#e2e8f0;min-height:1000px;">
    <div style="padding:32px 36px;">
        <h1 style="font-size:26px;font-weight:800;color:#fff;margin:0;">{{ $cv->personal_info['full_name'] ?? '' }}</h1>
        @if(!empty($cv->personal_info['title']))
            <p style="font-size:13px;color:#22d3ee;margin:4px 0 0;font-family:Courier,serif;">{{ $cv->personal_info['title'] }}</p>
        @endif
        @php
            $contactParts = [];
            if(!empty($cv->personal_info['email'])) $contactParts[] = $cv->personal_info['email'];
            if(!empty($cv->personal_info['phone'])) $contactParts[] = $cv->personal_info['phone'];
            if(!empty($cv->personal_info['address'])) $contactParts[] = $cv->personal_info['address'];
            if(!empty($cv->personal_info['linkedin'])) $contactParts[] = $cv->personal_info['linkedin'];
        @endphp
        @if(count($contactParts))
            <p style="font-size:10px;color:#64748b;margin:8px 0 0;font-family:Courier,serif;">{{ implode(' &middot; ', $contactParts) }}</p>
        @endif

        <div style="height:1px;background:#1e293b;margin:20px 0;"></div>

        @if($cv->summary)
            <p style="font-size:12px;color:#94a3b8;line-height:1.6;margin:0 0 20px;">{{ $cv->summary }}</p>
        @endif

        @if($cv->skills->count())
        <div style="margin-bottom:20px;">
            <h2 style="font-size:11px;font-weight:700;color:#22d3ee;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px;font-family:Courier,serif;">// Tech Stack</h2>
            <div>
                @foreach($cv->skills as $skill)
                    <span style="display:inline-block;font-size:10px;padding:3px 10px;border-radius:4px;background:#1e293b;color:#22d3ee;font-family:Courier,serif;margin:0 4px 6px 0;">{{ $skill->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

        @if($cv->experiences->count())
        <div style="margin-bottom:20px;">
            <h2 style="font-size:11px;font-weight:700;color:#22d3ee;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px;font-family:Courier,serif;">// Experience</h2>
            @foreach($cv->experiences as $exp)
            <div style="margin-bottom:12px;padding-left:12px;border-left:2px solid {{ $loop->first ? '#22d3ee' : '#334155' }};">
                <strong style="font-size:13px;color:#fff;">{{ $exp->position }}</strong>
                <div style="font-size:11px;color:#22d3ee;">{{ $exp->company }} &middot; {{ $exp->start_date?->format('Y') }}-{{ $exp->is_current ? 'Present' : $exp->end_date?->format('Y') }}</div>
                @if($exp->description)
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;line-height:1.5;">{{ $exp->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        @if($cv->educations->count())
        <div style="margin-bottom:20px;">
            <h2 style="font-size:11px;font-weight:700;color:#22d3ee;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px;font-family:Courier,serif;">// Education</h2>
            @foreach($cv->educations as $edu)
            <div style="margin-bottom:8px;">
                <strong style="font-size:12px;color:#fff;">{{ $edu->degree }}</strong>
                <div style="font-size:10px;color:#22d3ee;">{{ $edu->institution }} &middot; {{ $edu->start_date?->format('Y') }}-{{ $edu->is_current ? 'Presente' : $edu->end_date?->format('Y') }}</div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
</body>
</html>
