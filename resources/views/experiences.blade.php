<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Experience - Portfolio</title>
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

    /* ─── NAVBAR ─── */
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

    /* ─── KONTEN ─── */
    .konten {
      padding: 40px 80px;
      max-width: 960px;
      margin: 0 auto;
    }

    h2 {
      text-align: center;
      font-size: 26px;
      font-weight: bold;
      letter-spacing: 2px;
      margin-bottom: 40px;
      color: #111;
    }

    /* ─── GRID 2 KOLOM ─── */
    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }

    /* ─── KARTU ─── */
    .kartu {
      background: #e0e0e0;
      border-radius: 10px;
      padding: 24px 26px;
    }

    .kartu h3 {
      font-size: 20px;
      font-weight: bold;
      color: #111;
      margin-bottom: 6px;
      text-align: center;
    }

    .kartu .tanggal {
      font-size: 13px;
      color: #555;
      text-align: center;
      margin-bottom: 18px;
    }

    .kartu p {
      font-size: 13px;
      color: #333;
      line-height: 1.7;
    }

    /* ═══════════════════════════
       TABLET (≤ 768px)
    ═══════════════════════════ */
    @media (max-width: 768px) {
      .konten {
        padding: 30px 32px;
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
        padding: 18px 20px;
      }

      .kartu h3 {
        font-size: 17px;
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

    <h2>MY EXPERIENCE</h2>

    @php
      $experiences = \App\Models\Experience::orderBy('start_date', 'desc')->get();
    @endphp

    @if($experiences->isEmpty())
      <p style="text-align:center; color:#888;">Belum ada experience yang ditambahkan.</p>
    @else
      <div class="grid">
        @foreach($experiences as $exp)
          <div class="kartu">
            <h3>{{ $exp->position_title }}</h3>
            <p class="tanggal">
              {{ \Carbon\Carbon::parse($exp->start_date)->format('d F Y') }}
              @if($exp->end_date)
                - {{ \Carbon\Carbon::parse($exp->end_date)->format('d F Y') }}
              @endif
            </p>
            <p>{{ $exp->description }}</p>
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