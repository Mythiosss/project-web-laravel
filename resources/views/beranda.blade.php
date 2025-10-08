<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Sederhana</title>
  <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head>
<body>
  <header>
    <h1>Beranda</h1>
    <nav>
      <a href="#fitur">Fitur</a>
      <a href="#tentang">Tentang</a>
      <a href="#kontak">Kontak</a>
    </nav>
  </header>

  <section>
    <h2>Selamat Datang</h2>
  </section>

  <section id="fitur">
    <h2>Fitur</h2>
  </section>

  <section id="tentang">
    <h2>Tentang</h2>
  </section>

  <section id="kontak">
    <h2>Kontak</h2>
  </section>

  <footer>
    <p>© <span id="y"></span> Mythios. All rights reserved.</p>
  </footer>

  <script>
    document.getElementById('y').textContent = new Date().getFullYear();
  </script>
</body>
</html>