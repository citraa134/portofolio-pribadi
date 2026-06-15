<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Projects - Portfolio</title>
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
      align-items: center;
      flex-wrap: wrap;
      gap: 12px 40px;
      padding: 16px 24px;
    }

    .nav-header {
      display: none;
      width: 100%;
      justify-content: flex-end;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      background: none;
      border: none;
      cursor: pointer;
      padding: 4px;
    }

    .hamburger span {
      display: block;
      width: 26px;
      height: 3px;
      background: #fff;
      border-radius: 2px;
    }

    .nav-links {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px 40px;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-size: 18px;
      font-weight: bold;
      white-space: nowrap;
    }

    nav a:hover {
      text-decoration: underline;
    }

    /* ISI HALAMAN */
    .konten {
      padding: 40px 80px;
      max-width: 960px;
      margin: 0 auto;
    }

    /* JUDUL */
    h2 {
      text-align: center;
      font-size: 26px;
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

    /* KARTU */
    .kartu {
      background: #e0e0e0;
      border-radius: 10px;
      padding: 20px;
    }

    .kartu h3 {
      font-size: 17px;
      font-weight: bold;
      color: #111;
      margin-bottom: 14px;
    }

    .kartu img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 6px;
      margin-bottom: 14px;
    }

    .kartu p {
      font-size: 14px;
      color: #333;
      line-height: 1.7;
      margin-bottom: 14px;
    }

    .kartu a.link-project {
      color: #c0392b;
      font-size: 14px;
      font-weight: bold;
      text-decoration: none;
      display: block;
      text-align: center;
    }

    .kartu a.link-project:hover {
      text-decoration: underline;
    }

    .kosong {
      text-align: center;
      color: #888;
      font-size: 15px;
      margin-top: 40px;
    }

    /* ═══════════════════════════
       TABLET (≤ 768px)
    ═══════════════════════════ */
    @media (max-width: 768px) {
      .konten {
        padding: 30px 32px;
      }

      .grid {
        gap: 16px;
      }
    }

    /* ═══════════════════════════
       MOBILE (≤ 640px)
    ═══════════════════════════ */
    @media (max-width: 640px) {
      nav {
        flex-direction: column;
        align-items: stretch;
        padding: 14px 20px;
        gap: 0;
      }

      .nav-header {
        display: flex;
      }

      .hamburger {
        display: flex;
      }

      .nav-links {
        display: none;
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        width: 100%;
        padding-top: 14px;
      }

      .nav-links.open {
        display: flex;
      }

      nav a {
        font-size: 16px;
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
        padding: 16px;
      }

      .kartu img {
        height: 180px;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav>
    <div class="nav-header">
      <button class="hamburger" id="hamburger" aria-label="Buka menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
    <div class="nav-links" id="nav-links">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/about') }}">About</a>
      <a href="{{ url('/skills') }}">Skills</a>
      <a href="{{ url('/experience') }}">Experience</a>
      <a href="{{ url('/projects') }}">Projects</a>
      <a href="{{ url('/contact') }}">Contact</a>
    </div>
  </nav>

  <!-- ISI -->
  <div class="konten">

    <h2>MY PROJECT</h2>

    @php
      $projects = \App\Models\Project::all();
    @endphp

    @if($projects->isEmpty())
      <p class="kosong">Belum ada project yang ditambahkan.</p>
    @else
      <div class="grid">
    @foreach($projects as $project)
      <div class="kartu">
        <h3>{{ $project->project_title }}</h3>
        @if($project->thumbnail)
          <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->project_title }}">
        @else
          <div style="width:100%; height:160px; background:#ccc; border-radius:6px; margin-bottom:14px; display:flex; align-items:center; justify-content:center; color:#888; font-size:13px;">
            Tidak ada gambar
          </div>
        @endif
        <p>{{ $project->description }}</p>
        @if($project->project_url)
          <a href="{{ $project->project_url }}" target="_blank" class="link-project">Lihat Project →</a>
        @endif
      </div>
    @endforeach
      </div>
    @endif

  </div>

  <script>
    const hamburger = document.getElementById('hamburger');
    const navLinks  = document.getElementById('nav-links');
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });
  </script>

</body>
</html>