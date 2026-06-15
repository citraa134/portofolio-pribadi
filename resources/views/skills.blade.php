<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Skills - Portfolio</title>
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
      flex-wrap: wrap;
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
      padding: 40px 80px;
    }

    /* JUDUL */
    h2 {
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      letter-spacing: 2px;
      margin-bottom: 40px;
      color: #111;
    }

    /* GRID 2 KOLOM */
    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }

    /* KARTU SKILL */
    .kartu {
      background: #e0e0e0;
      border-radius: 10px;
      padding: 30px 20px;
      text-align: center;
    }

    /* BADGE */
    .badge {
      display: inline-block;
      background: #c0392b;
      color: #fff;
      font-size: 12px;
      font-weight: bold;
      padding: 4px 16px;
      border-radius: 20px;
      margin-bottom: 16px;
    }

    /* NAMA SKILL */
    .kartu h3 {
      font-size: 20px;
      font-weight: bold;
      color: #111;
      margin-bottom: 8px;
    }

    /* LEVEL */
    .kartu p {
      font-size: 18px;
      color: #333;
    }

    /* =====================
       RESPONSIF - TABLET
    ===================== */
    @media (max-width: 768px) {
      nav {
        gap: 20px;
        padding: 14px 16px;
      }

      nav a {
        font-size: 15px;
      }

      .konten {
        padding: 30px 30px;
      }

      .grid {
        grid-template-columns: 1fr 1fr;
        gap: 16px;
      }

      .kartu {
        padding: 24px 16px;
      }

      .kartu h3 {
        font-size: 18px;
      }

      .kartu p {
        font-size: 16px;
      }
    }

    /* =====================
       RESPONSIF - HP
    ===================== */
    @media (max-width: 480px) {
      nav {
        gap: 12px;
        padding: 12px 10px;
        justify-content: center;
      }

      nav a {
        font-size: 13px;
      }

      .konten {
        padding: 24px 16px;
      }

      h2 {
        font-size: 20px;
        margin-bottom: 24px;
      }

      .grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }

      .kartu {
        padding: 20px 16px;
      }

      .kartu h3 {
        font-size: 18px;
      }

      .kartu p {
        font-size: 16px;
      }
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

    <h2>MY SKILLS</h2>

    <div class="grid">

      @php
        $skills = \App\Models\Skill::all();
      @endphp

      @forelse($skills as $skill)
        <div class="kartu">
          <span class="badge">{{ $skill->category }}</span>
          <h3>{{ $skill->skill_name }}</h3>
          <p>{{ $skill->proficiency_level }}</p>
        </div>
      @empty
        <p style="text-align:center; color:#888; grid-column: span 2;">
          Belum ada skill yang ditambahkan.
        </p>
      @endforelse

    </div>
  </div>

</body>
</html>