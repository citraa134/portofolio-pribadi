<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact - Portfolio</title>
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
      padding: 40px 80px;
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

    /* DAFTAR KONTAK */
    .kontak-list {
      display: flex;
      flex-direction: column;
      gap: 26px;
      max-width: 500px;
      margin: 0 auto;
    }

    /* TIAP BARIS KONTAK */
    .kontak-item {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    /* IKON */
    .kontak-item img {
      width: 42px;
      height: 42px;
    }

    /* LABEL */
    .kontak-item .label {
      font-size: 16px;
      font-weight: bold;
      color: #111;
      width: 100px;
    }

    /* KOTAK NILAI */
    .kontak-item .nilai {
      background: #e0e0e0;
      border-radius: 8px;
      padding: 10px 20px;
      font-size: 14px;
      color: #333;
      min-width: 220px;
    }

    /* IKON SVG EMAIL */
    .icon-email {
      width: 42px;
      height: 42px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* IKON WHATSAPP & INSTAGRAM */
    .icon-img {
      width: 42px;
      height: 42px;
      border-radius: 10px;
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

    <h2>CONTACT ME</h2>

    <div class="kontak-list">

      <!-- EMAIL -->
      <div class="kontak-item">
        <div class="icon-email">
          <svg width="42" height="42" viewBox="0 0 42 42" fill="none">
            <rect x="4" y="10" width="34" height="24" rx="3" stroke="#111" stroke-width="2"/>
            <path d="M4 13l17 12L38 13" stroke="#111" stroke-width="2"/>
            <line x1="4" y1="34" x2="15" y2="23" stroke="#111" stroke-width="2"/>
            <line x1="38" y1="34" x2="27" y2="23" stroke="#111" stroke-width="2"/>
          </svg>
        </div>
        <div class="label">Email</div>
        <div class="nilai">ctrannsh@gmail.com</div>
      </div>

      <!-- WHATSAPP -->
      <div class="kontak-item">
        <svg width="42" height="42" viewBox="0 0 42 42" fill="none">
          <circle cx="21" cy="21" r="20" fill="#25D366"/>
          <path d="M30 26.5c-.5-.25-2.8-1.4-3.3-1.55-.5-.17-.83-.25-1.17.25-.33.5-1.3 1.55-1.6 1.88-.3.33-.58.37-1.08.12-.5-.25-2.1-.77-4-2.47-1.48-1.33-2.48-2.97-2.77-3.47-.28-.5-.03-.77.22-1.02.22-.22.5-.58.75-.87.25-.28.33-.5.5-.83.17-.33.08-.62-.03-.87-.12-.25-1.17-2.8-1.6-3.83-.42-.98-.85-.85-1.17-.87-.3-.02-.62-.02-.95-.02-.33 0-.87.12-1.32.62-.45.5-1.72 1.68-1.72 4.1s1.77 4.75 2.02 5.08c.25.33 3.48 5.32 8.43 7.45 1.18.5 2.1.8 2.82 1.02 1.18.37 2.25.32 3.1.2.95-.14 2.92-1.2 3.33-2.35.42-1.15.42-2.13.3-2.33-.12-.2-.45-.32-.95-.57z" fill="white"/>
        </svg>
        <div class="label">WhatsApp</div>
        <div class="nilai">0895401493114</div>
      </div>

      <!-- INSTAGRAM -->
      <div class="kontak-item">
        <svg width="42" height="42" viewBox="0 0 42 42" fill="none">
          <defs>
            <radialGradient id="ig" cx="30%" cy="107%" r="150%">
              <stop offset="0%" stop-color="#fdf497"/>
              <stop offset="5%" stop-color="#fdf497"/>
              <stop offset="45%" stop-color="#fd5949"/>
              <stop offset="60%" stop-color="#d6249f"/>
              <stop offset="90%" stop-color="#285AEB"/>
            </radialGradient>
          </defs>
          <rect width="42" height="42" rx="10" fill="url(#ig)"/>
          <rect x="10" y="10" width="22" height="22" rx="6" stroke="white" stroke-width="2.2"/>
          <circle cx="21" cy="21" r="5.5" stroke="white" stroke-width="2.2"/>
          <circle cx="28.5" cy="13.5" r="1.4" fill="white"/>
        </svg>
        <div class="label">Instragram</div>
        <div class="nilai">@ctrnsh</div>
      </div>

    </div>
  </div>

</body>
</html>