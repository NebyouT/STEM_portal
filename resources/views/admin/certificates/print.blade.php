<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate — {{ $certificate->certificate_number }}</title>
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f0f0; }
        .font-serif { font-family: 'Playfair Display', serif; }
        @media print {
            body { background: white; }
            .no-print { display: none !important; }
            .cert-page { box-shadow: none !important; margin: 0 !important; }
        }
        .cert-page {
            width: 297mm;
            min-height: 210mm;
            margin: 20px auto;
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>
<body>
    {{-- Print Button --}}
    <div class="no-print text-center py-4">
        <button onclick="window.print()" style="background:#1B4DA1;color:white;padding:12px 32px;border:none;border-radius:8px;font-weight:bold;font-size:14px;cursor:pointer">
            🖨️ Print Certificate
        </button>
        <a href="{{ route('admin.certificates.show', $certificate) }}" style="color:#666;margin-left:16px;text-decoration:none;font-size:14px">← Back</a>
    </div>

    @if($rendered)
        <?php $r = $rendered; ?>
        <div class="cert-page" style="border: 3px solid {{ $r['primary_color'] }}">
            {{-- Top Band --}}
            <div style="position:absolute;top:0;left:0;right:0;height:8px;background:linear-gradient(90deg,{{ $r['primary_color'] }},{{ $r['secondary_color'] }},{{ $r['accent_color'] }})"></div>

            {{-- Border corners --}}
            @if($r['show_border'])
                <div style="position:absolute;top:20px;left:20px;width:80px;height:80px;border-top:4px solid {{ $r['primary_color'] }};border-left:4px solid {{ $r['primary_color'] }};border-radius:8px 0 0 0"></div>
                <div style="position:absolute;top:20px;right:20px;width:80px;height:80px;border-top:4px solid {{ $r['primary_color'] }};border-right:4px solid {{ $r['primary_color'] }};border-radius:0 8px 0 0"></div>
                <div style="position:absolute;bottom:20px;left:20px;width:80px;height:80px;border-bottom:4px solid {{ $r['primary_color'] }};border-left:4px solid {{ $r['primary_color'] }};border-radius:0 0 0 8px"></div>
                <div style="position:absolute;bottom:20px;right:20px;width:80px;height:80px;border-bottom:4px solid {{ $r['primary_color'] }};border-right:4px solid {{ $r['primary_color'] }};border-radius:0 0 8px 0"></div>
            @endif

            {{-- Seal --}}
            @if($r['show_seal'])
                <img src="{{ asset('ddu-logo.png') }}" style="width:100px;height:100px;border-radius:50%;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,0.1)">
            @endif

            {{-- Header --}}
            <h1 class="font-serif" style="font-size:36px;font-weight:700;color:{{ $r['primary_color'] }};margin-bottom:8px">
                {{ $r['header_text'] }}
            </h1>

            <div style="width:160px;height:3px;background:linear-gradient(90deg,{{ $r['secondary_color'] }},{{ $r['accent_color'] }});margin:16px auto"></div>

            {{-- Body --}}
            <p style="color:#888;font-size:14px;margin-bottom:8px">This is to certify that</p>
            <p class="font-serif" style="font-size:32px;font-weight:700;color:{{ $r['primary_color'] }};margin-bottom:16px">
                {{ $r['student_name'] }}
            </p>
            <p style="color:#555;font-size:15px;line-height:1.8;max-width:600px;margin:0 auto 32px">
                {{ $r['body_text'] }}
            </p>

            {{-- Score & Lessons --}}
            <div style="display:flex;justify-content:center;gap:60px;margin-bottom:40px">
                <div>
                    <p style="font-size:42px;font-weight:700;color:{{ $r['accent_color'] }}">{{ $certificate->final_score }}%</p>
                    <p style="font-size:12px;color:#999;margin-top:4px">Final Score</p>
                </div>
                <div style="width:1px;background:#eee"></div>
                <div>
                    <p style="font-size:42px;font-weight:700;color:{{ $r['primary_color'] }}">{{ $certificate->lessons_completed }}/{{ $certificate->total_lessons }}</p>
                    <p style="font-size:12px;color:#999;margin-top:4px">Lessons Completed</p>
                </div>
            </div>

            {{-- Signatures --}}
            <div style="display:flex;justify-content:center;gap:80px;margin-bottom:32px">
                <div style="text-align:center">
                    <div style="width:180px;border-bottom:2px solid #ccc;margin-bottom:8px"></div>
                    <p style="font-size:13px;color:#888">Program Director</p>
                </div>
                <div style="text-align:center">
                    <div style="width:180px;border-bottom:2px solid #ccc;margin-bottom:8px"></div>
                    <p style="font-size:13px;color:#888">University Dean</p>
                </div>
            </div>

            {{-- Footer --}}
            <p style="font-size:14px;font-weight:600;color:{{ $r['primary_color'] }}">{{ $r['footer_text'] }}</p>
            <p style="font-size:11px;color:#aaa;margin-top:4px">Certificate Number: {{ $certificate->certificate_number }}</p>

            {{-- QR Code --}}
            @if($r['show_qr_code'] && $qrSvg)
                <div style="margin-top:20px;display:inline-block;padding:8px;border:1px solid #eee;border-radius:8px">
                    {!! $qrSvg !!}
                </div>
                <p style="font-size:10px;color:#bbb;margin-top:4px">Scan to verify authenticity</p>
            @endif

            {{-- Bottom Band --}}
            <div style="position:absolute;bottom:0;left:0;right:0;height:8px;background:linear-gradient(90deg,{{ $r['accent_color'] }},{{ $r['secondary_color'] }},{{ $r['primary_color'] }})"></div>
        </div>
    @else
        {{-- Fallback without template --}}
        <div class="cert-page" style="border:3px solid #1B4DA1">
            <div style="position:absolute;top:0;left:0;right:0;height:8px;background:linear-gradient(90deg,#1B4DA1,#FFD600,#00A550)"></div>
            <img src="{{ asset('ddu-logo.png') }}" style="width:100px;height:100px;border-radius:50%;margin-bottom:16px">
            <h1 class="font-serif" style="font-size:36px;font-weight:700;color:#1B4DA1;margin-bottom:16px">Certificate of Achievement</h1>
            <p style="font-size:32px;font-weight:700;color:#1B4DA1;margin:16px 0" class="font-serif">{{ $certificate->user->name }}</p>
            <p style="color:#555;margin-bottom:16px">{{ $certificate->course->title }} — Score: {{ $certificate->final_score }}%</p>
            @if($qrSvg)
                <div style="margin-top:20px">{!! $qrSvg !!}</div>
            @endif
            <p style="font-size:11px;color:#aaa;margin-top:8px">{{ $certificate->certificate_number }}</p>
            <div style="position:absolute;bottom:0;left:0;right:0;height:8px;background:linear-gradient(90deg,#00A550,#FFD600,#1B4DA1)"></div>
        </div>
    @endif
</body>
</html>
