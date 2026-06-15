<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home - Portfolio</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Times New Roman', serif;
      background: #ffffff;
    }

    /* NAVBAR */
    nav {
      background: #c0392b;
      display: flex;
      justify-content: center;
      gap: 50px;
      padding: 18px 0;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-size: 18px;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    /* ISI HALAMAN */
    .konten {
      display: flex;
      flex-direction: row;
      align-items: center;
      padding: 60px 80px;
      gap: 60px;
    }

    /* FOTO */
    .foto img {
      width: 220px;
      height: 260px;
      border-radius: 50%;
      object-fit: cover;
    }

    /* TEKS */
    .teks .halo {
      font-size: 16px;
      color: #333;
      margin-bottom: 8px;
    }

    .teks h1 {
      font-size: 38px;
      font-weight: bold;
      color: #111;
      margin-bottom: 20px;
    }

    .teks p {
      font-size: 15px;
      color: #333;
      line-height: 1.8;
      max-width: 500px;
      margin-bottom: 40px;
    }

    .tombol {
      background: #c0392b;
      color: #fff;
      border: none;
      padding: 12px 30px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      font-family: 'Times New Roman', serif;
    }

    .tombol:hover {
      background: #a93226;
    }
  </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
    <a href="{{ url('/') }}">Home</a>
    <a href="{{ url('/about') }}">About</a>
    <a href="{{ url('/skills') }}">Skills</a>
    <a href="{{ url('/experience') }}">Experience</a>
    <a href="{{ url('/projects') }}">Projects</a>
    <a href="{{ url('/contact') }}">Contact</a>
    </nav>

  <!-- ISI -->
  <div class="konten">

    <!-- FOTO -->
    <div class="foto">
     <img src="{{ asset('asset/citra.jpg') }}" alt="Foto Profil" />
    </div>

    <!-- TEKS -->
    <div class="teks">
      <p class="halo">Halo,Saya</p>
      <h1>Citra Ninsih Restami</h1>
      <p>Saya adalah siswa jurusan Pengembangan Perangkat Lunak dan Gim
      (PPLG) yang memiliki minat dalam pengembangan website dan teknologi.
      saya senang belajar hal baru serta mengembangkan keterampilan dibidang
      pemrograman.</p>
     <a href="{{ url('/about') }}" class="tombol">About Me</a>
    </div>

  </div>

</body>
</html>