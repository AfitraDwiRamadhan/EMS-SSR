<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="utf-8">
    <title>Export Word EMS Registrations</title>
    <!--[if gte mso 9]>
    <xml>
        <w:WordDocument>
            <w:View>Print</w:View>
            <w:Zoom>100</w:Zoom>
            <w:DoNotOptimizeForBrowser/>
        </w:WordDocument>
    </xml>
    <![endif]-->
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 5px; text-align: left; }
        th { background-color: #d9d9d9; font-weight: bold; }
        h1 { text-align: center; font-size: 16pt; }
    </style>
</head>
<body>
    <h1>Data Pendaftaran EMS SUNSHYNE</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Discord</th>
                <th>Roblox Username</th>
                <th>Visi Misi</th>
                <th>Pengalaman Roleplay</th>
                <th>Alasan Bergabung</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $reg)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $reg->full_name }}</td>
                <td>{{ $reg->age }}</td>
                <td>{{ $reg->discord }}</td>
                <td>{{ $reg->roblox_username ?? '-' }}</td>
                <td>{{ $reg->vision_mission }}</td>
                <td>{{ $reg->roleplay_experience }}</td>
                <td>{{ $reg->join_reason }}</td>
                <td>{{ $reg->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>