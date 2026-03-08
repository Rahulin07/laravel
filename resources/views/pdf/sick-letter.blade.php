<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Sakit</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 40px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 2px 0;
            font-size: 14px;
        }

        .line {
            border-top: 2px solid black;
            margin: 10px 0 20px 0;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            text-decoration: underline;
            margin-bottom: 30px;
        }

        .content {
            font-size: 14px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 4px;
            vertical-align: top;
        }

        .label {
            width: 180px;
        }

        .signature {
            width: 100%;
            margin-top: 60px;
            text-align: right;
        }

        .doctor-name {
            margin-top: 70px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>KLINIK SEHAT SENTOSA</h2>
        <p>Jl. Kesehatan No. 123, Medan</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="line"></div>

    <div class="title">
        SURAT KETERANGAN SAKIT
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

        <table>
            <tr>
                <td class="label">Nama Pasien</td>
                <td>: {{ $data->patient_name }}</td>
            </tr>

            <tr>
                <td class="label">Poliklinik</td>
                <td>: {{ $data->poli->poli }}</td>
            </tr>

            <tr>
                <td class="label">Dokter Pemeriksa</td>
                <td>: {{ $data->doctor->name }}</td>
            </tr>

            <tr>
                <td class="label">Tanggal Istirahat</td>
                <td>: {{ $data->start_date }} s/d {{ $data->end_date }}</td>
            </tr>
        </table>

        <p style="margin-top:20px;">
            Berdasarkan hasil pemeriksaan medis, pasien tersebut dinyatakan perlu beristirahat
            karena kondisi kesehatan yang memerlukan pemulihan.
        </p>

        <p><strong>Diagnosa:</strong></p>
        <p>{{ $data->diagnosis }}</p>
    </div>

    <div class="signature">
        <p>Medan, {{ date('d F Y') }}</p>
        <p>Dokter Pemeriksa</p>

        <div class="doctor-name">
            {{ $data->doctor->name }}
        </div>
    </div>

</body>

</html>
