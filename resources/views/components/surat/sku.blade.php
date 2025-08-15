<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Domisili</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 5px double black;
            box-shadow: 0px 8px 0px black;
            padding-bottom: 15px;
            text-align: center;
            position: relative;
        }

        .header .logo {
            width: 100px;
            height: auto;
            position: absolute;
            left: 10px;
        }

        .header .text {
            flex-grow: 1;
            text-align: center;
        }

        .header p {
            font-size: 18px;
            margin: 5px 0;
        }

        .detail {
            text-align: center;
            font-size: 16px;
            margin-top: 20px;
        }

        .detail span {
            font-weight: bolder;
            border-bottom: 2px solid black;
            padding-bottom: 0;
            display: inline-block;
            margin-bottom: 0px;
        }

        .detail p {
            margin: 0 0;
        }

        .content {
            margin-top: 10px;
            line-height: 1.6;
            text-align: justify;
            font-size: 16px;
        }

        .content dl {
            margin: 5px;
        }

        .content dt {
            display: inline-block;
            min-width: 180px;
        }

        .content dd {
            display: inline-block;
            margin: 0;
        }

        .footer {
            float: right;
            text-align: left;
            margin-top: 20px;
            font-size: 16px;
            width: fit-content;
        }

        .footer .stamp-signature {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-top: 10px;
            position: relative;
        }

        .footer .stamp-signature img.stamp {
            width: 240px;
            height: auto;
            margin-top: -40px;
            margin-left: -40px;
            margin-bottom: -40px;
        }

        .footer .stamp-signature img.signature {
            position: absolute;
            transform: translateX(-50%);
            width: 50px;
            height: auto;
            margin-top: -20px;
            margin-left: -100px;
            margin-bottom: -40px;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('assets/img/icons/icon.png') }}" alt="Logo" class="logo">
        <div class="text">
            <p>PEMERINTAH KABUPATEN BATANGHARI</p>
            <p>KECAMATAN BAJUBANG</p>
            <p><strong>DESA BUNGKU</strong></p>
            <p>Jl. Desa Bungku, Kec. Bajubang, Kab. Batanghari, Jambi</p>
        </div>
    </div>

    <div class="detail">
        <span>{{ Str::upper($dataSurat->jenis_surat) }}</span>
        <p>Nomor : SKD/ {{ date('Y') }}</p>
    </div>

    <div class="content">
        <p><strong>Yang bertanda tangan di bawah ini :</strong></p>
        <dl>
            <dt>Nama</dt>
            <dd>: Ronal Amson, SE</dd>
        </dl>
        <dl>
            <dt>Jabatan</dt>
            <dd>: Kepala Desa</dd>
        </dl>

        <p style="margin-top: 0px;"><strong>Menerangkan Bahwa :</strong></p>
        <dl>
            <dt>Nama</dt>
            <dd>: {{ $dataSurat->penduduk->nama }}</dd>
        </dl>
        <dl>
            <dt>NIK</dt>
            <dd>: {{ $dataSurat->penduduk->nik }}</dd>
        </dl>
        <dl>
            <dt>Jenis Kelamin</dt>
            <dd>: {{ $dataSurat->penduduk->jenis_kelamin }}</dd>
        </dl>
        <dl>
            <dt>Tempat Tanggal Lahir</dt>
            <dd>: {{ $dataSurat->penduduk->tempat_lahir }}, {{ \Carbon\Carbon::parse($dataSurat->penduduk->tanggal_lahir)->format('d-m-Y') }}</dd>
        </dl>
        <dl>
            <dt>Pekerjaan</dt>
            <dd>: {{ $dataSurat->penduduk->pekerjaan }}</dd>
        </dl>
        <dl>
            <dt>Agama</dt>
            <dd>: {{ $dataSurat->penduduk->agama }}</dd>
        </dl>
        <dl>
            <dt>Status Perkawinan</dt>
            <dd>: {{ $dataSurat->penduduk->status_kawin }}</dd>
        </dl>

        <p>Yang bersangkutan benar-benar berdomisili di Desa Bungku, Kecamatan Bajubang, Kabupaten Batanghari, Provinsi Jambi sejak tanggal {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}.</p>
        <p>Demikian Surat Keterangan ini dibuat untuk dapat digunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <p>Ditetapkan di Betung</p>
        <p>pada tanggal {{ \Carbon\Carbon::parse($dataSurat->updated_at)->translatedFormat('d F Y') }}</p>
        <p>SEKRETARIS DESA BUNGKU,</p>

        <div class="stamp-signature">
            <img src="/public/images/Picture2.png" alt="Stempel" class="stamp">
            <img src="/public/images/Picture3.png" alt="Stempel" class="signature">
        </div>

        <p>ANDRI SAGITA, SE</p>
    </div>
</body>
</html>
