<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About - Portfolio</title>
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
      max-width: 900px;
      margin: 0 auto;
    }

    h2 {
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      letter-spacing: 2px;
      margin-bottom: 30px;
      color: #111;
    }

    /* ─── KOTAK ─── */
    .kotak {
      background: #f0f0f0;
      border-radius: 8px;
      padding: 20px 24px;
      margin-bottom: 20px;
    }

    .kotak h3 {
      font-size: 15px;
      font-weight: bold;
      color: #111;
      margin-bottom: 10px;
    }

    .kotak p {
      font-size: 13px;
      color: #333;
      line-height: 1.7;
    }

    /* ─── BARIS (DOB & LOCATION) ─── */
    .baris {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }

    .baris .kotak {
      flex: 1;
      margin-bottom: 0;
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
      /* Navbar hamburger */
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

      /* Konten */
      .konten {
        padding: 24px 16px;
      }

      h2 {
        font-size: 17px;
        margin-bottom: 20px;
      }

      /* DOB & Location jadi kolom */
      .baris {
        flex-direction: column;
        gap: 0;
      }

      .baris .kotak {
        margin-bottom: 20px;
      }

      .kotak {
        padding: 16px 18px;
      }

      .kotak h3 {
        font-size: 14px;
      }

      .kotak p {
        font-size: 13px;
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

    <h2>ABOUT ME</h2>

    <!-- DESCRIPTION -->
    <div class="kotak">
      <h3>Description</h3>
      <p>Halo, aku Citra. Aku memiliki hobi memasak dan senang mencoba berbagai resep baru. Aku adalah
      orang yang suka belajar dan selalu berusaha menjadi lebih baik setiap hari. Cita-citaku menjadi
      orang sukses dan membanggakan orang tua serta keluarga.</p>
    </div>

    <!-- DATE OF BIRTH & LOCATION -->
    <div class="baris">
      <div class="kotak">
        <h3>Date of Birth</h3>
        <p>13 January 2009</p>
      </div>
      <div class="kotak">
        <h3>Location</h3>
        <p>Lengkong Kaler, Tasikmalaya</p>
      </div>
    </div>

    <!-- VISION -->
    <div class="kotak">
      <h3>Vision</h3>
      <p>Menjadi pribadi yang sukses, mandiri, dan membanggakan orang tua
      serta keluarga.</p>
    </div>

    <!-- MISSION -->
    <div class="kotak">
      <h3>Mission</h3>
      <p>Belajar dengan rajin dan disiplin. Mengembangkan kemampuan diri. Tidak mudah
      menyerah. Selalu berusaha menjadi lebih baik.</p>
    </div>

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