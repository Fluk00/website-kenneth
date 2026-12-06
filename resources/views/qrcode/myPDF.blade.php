<!DOCTYPE html>
<html>
<head>
    <title>Hi</title>
</head>
<body>
    <h1 style="text-align: center;">{{$date}}</h1>
    <h1 style="text-align: center;">{{$jam}}</h1>
    <h1 style="text-align: center;">{{$sesi}}</h1><br><br><br>
    <div style="text-align: center;">
        <img src="data:image/png;base64, {!! $qrcode !!}">
    </div>
    <br><br><br><br><br><br>
    <h1 style="text-align: center;">{{$ket}}</h1>
</body>
</html>