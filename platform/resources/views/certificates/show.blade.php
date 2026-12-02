@php
    $u = $certificate->user;
    $c = $certificate->course;
    $hours = $c->certHours();
    $date = $certificate->issued_at->copy()->setTimezone('Asia/Baghdad');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>شهادة إتمام · {{ $u->name }} · غني أكاديمي</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@700&family=Readex+Pro:wght@400;600&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
    <style>
        @page { size: A4 landscape; margin: 0; }
        body { background: #1B1446; margin: 0; }
        .verify { max-width: 1200px; margin: 0 auto; padding: 18px 20px 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .cert-wrap { padding: 18px 20px 28px; display: grid; place-items: center; }
        .cert { position: relative; width: 1200px; max-width: 100%; aspect-ratio: 3508 / 2480; container-type: inline-size; box-shadow: 0 20px 60px rgba(0, 0, 0, .35); }
        .cert > img { position: absolute; inset: 0; width: 100%; height: 100%; display: block; }
        .t { position: absolute; left: 50%; transform: translate(-50%, -50%); white-space: nowrap; text-align: center; line-height: 1.25; letter-spacing: 0; }
        .ar-name { top: 38.2%; font-family: 'Alexandria', sans-serif; font-weight: 700; color: #5A35D6; font-size: 4.1cqw; max-width: 62%; line-height: 1.5; }
        .en-name { top: 44.2%; font-family: 'Cormorant Garamond', serif; font-weight: 600; color: #1B1446; font-size: 2.75cqw; max-width: 62%; }
        .ar-line { top: 50.9%; font-family: 'Readex Pro', sans-serif; color: #1B1446; font-size: 1.62cqw; max-width: 82%; }
        .ar-line b { font-weight: 600; }
        .en-line { top: 54.6%; font-family: 'Cormorant Garamond', serif; font-weight: 500; color: #2A2350; font-size: 1.72cqw; max-width: 82%; }
        .en-line b { font-weight: 700; color: #1B1446; }
        .date { left: 80.1%; top: 70.3%; font-family: 'Cormorant Garamond', serif; font-weight: 600; color: #1B1446; font-size: 2.15cqw; }
        .code { left: 80.1%; top: 77.9%; font-family: 'Readex Pro', sans-serif; color: #4A4370; font-size: 1.05cqw; }
        .ltr { direction: ltr; unicode-bidi: isolate; }
        @media print {
            html, body { background: #fff; }
            .verify { display: none; }
            .cert-wrap { padding: 0; }
            .cert { width: 297mm; max-width: none; box-shadow: none; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="verify no-print">
        <span class="badge badge-green" style="font-size:14px;padding:6px 14px">@include('partials.icon', ['n' => 'check-circle', 'class' => 'icon icon-sm']) شهادة موثقة صادرة من غني أكاديمي · <span class="ltr">{{ $certificate->code }}</span></span>
        <button class="btn btn-primary btn-sm" data-print>@include('partials.icon', ['n' => 'printer', 'class' => 'icon icon-sm']) طباعة / حفظ PDF</button>
    </div>
    <div class="cert-wrap">
        <div class="cert" role="img" aria-label="شهادة إتمام {{ $c->title }} باسم {{ $u->name }}">
            <img src="{{ asset('img/certificate-bg.jpg') }}?v={{ @filemtime(public_path('img/certificate-bg.jpg')) }}" alt="">
            <div class="t ar-name fit">{{ $u->name }}</div>
            @if ($u->name_en)<div class="t en-name fit ltr">{{ $u->name_en }}</div>@endif
            <div class="t ar-line fit">قد أتم بنجاح كورس <b>{{ $c->title }}</b> بواقع <b class="ltr">{{ $hours }}</b> {{ $hours >= 3 && $hours <= 10 ? 'ساعات تدريبية' : 'ساعة تدريبية' }}</div>
            <div class="t en-line fit ltr" dir="ltr">has successfully completed the <b>{{ $c->title_en ?: $c->title }}</b> course, comprising <b>{{ $hours }}</b> training {{ $hours === 1 ? 'hour' : 'hours' }}.</div>
            <div class="t date ltr">{{ $date->format('d / m / Y') }}</div>
            <div class="t code">تاريخ الإصدار · رقم الشهادة <span class="ltr">{{ $certificate->code }}</span></div>
        </div>
    </div>
    <script>
        // الأسماء الطويلة: نصغر الخط لحد ما يدخل بمكانه
        function fit() {
            document.querySelectorAll('.cert .fit').forEach(function (el) {
                el.style.fontSize = '';
                var w = el.parentElement.clientWidth, max = w * parseFloat(getComputedStyle(el).maxWidth) / 100;
                var cq = parseFloat(getComputedStyle(el).fontSize) / w * 100, n = 0;
                while (el.scrollWidth > max + 1 && n++ < 40) { cq *= 0.95; el.style.fontSize = cq + 'cqw'; }
            });
        }
        document.fonts ? document.fonts.ready.then(fit) : window.addEventListener('load', fit);
        window.addEventListener('resize', fit);
    </script>
<script>document.addEventListener('click', function (e) { if (e.target.closest('[data-print]')) { e.preventDefault(); window.print(); } });</script>
</body>
</html>
