
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio Website</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background-color: #121212;
      color: #ffffff;
      cursor: none;
      overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6, p, a, li {
      color: #ffffff !important;
    }

    .hero {
      padding: 50px 0;
      text-align: center;
    }

    .heading {
      font-size: 2.8rem;
      font-weight: 700;
      color: #ffffff;
      animation: fadeInDown 1s ease forwards;
    }

    .subheading {
      font-size: 1.3rem;
      color: #ffffff;
      margin-top: 10px;
      animation: fadeInUp 1.2s ease forwards;
    }

    .navbar-custom .nav-link {
      color: #ffffff !important;
      transition: color 0.3s, transform 0.3s;
    }

    .navbar-custom .nav-link:hover,
    .navbar-custom .nav-link.active {
      color: #ffd54f !important;
      transform: scale(1.1);
    }

    .card {
      background-color: #1e1e1e;
      border: none;
      box-shadow: 0 5px 20px rgba(255, 255, 255, 0.05);
      animation: fadeIn 1s ease forwards;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 30px rgba(255, 213, 79, 0.5);
    }

    .card-title {
      color: #ffd54f;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
    }

    .list-group-item {
      background-color: transparent;
      border: none;
      color: #ffffff !important;
    }

    footer {
      background-color: #1a1a1a;
      color: #ffffff;
    }

    /* ==== CUSTOM CURSOR ==== */
    .cursor {
      position: fixed;
      top: 0;
      left: 0;
      width: 20px;
      height: 20px;
      background: #ffffff;
      border-radius: 50%;
      pointer-events: none;
      z-index: 9999;
      transform: translate(-50%, -50%);
      transition: transform 0.15s ease, background-color 0.3s;
    }

    .cursor-hover {
      transform: translate(-50%, -50%) scale(1.8);
      background: #ffd54f;
    }

    /* Animations */
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-30px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(30px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>

<body>
  <!-- Hero/Header -->
  <header class="hero">
    <div class="container">
      <h1 class="heading"><i class="bi bi-person-circle"></i> Maryann Caisip Castro</h1>
      <p class="subheading">Encoder | Front-End</p>
      <nav class="navbar navbar-expand-lg navbar-custom mt-4">
        <div class="container-fluid justify-content-center">
          <ul class="navbar-nav">
            <li class="nav-item mx-3">
              <a class="nav-link" href="index3.php">
                <i class="bi bi-house-door-fill"></i> Home
              </a>
            </li>
            <li class="nav-item mx-3">
              <a class="nav-link" href="project1.php">
                <i class="bi bi-folder-fill"></i> Projects
              </a>
            </li>
            <li class="nav-item mx-3">
              <a class="nav-link" href="gallery.php">
                <i class="bi bi-image-fill"></i> Gallery
              </a>
            </li>
            <li class="nav-item mx-3">
              <a class="nav-link" href="contact.php">
                <i class="bi bi-envelope-fill"></i> Contact
              </a>
            </li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <!-- Content -->
  <div class="container py-5">
    <!-- About Me -->
    <div class="card mb-4" style="animation-delay: 0.2s;">
      <div class="card-body">
        <h2 class="card-title text-center"><i class="bi bi-info-circle-fill"></i> About Me</h2>
        <p class="card-text">Hi! I’m Maryann Caisip Castro, 21 years old from Sta. Rita, Concepcion, Tarlac. I’m a young entrepreneur running a small online business where I sell affordable and quality products. I started this shop to become financially independent and do something I love  making shopping easy and enjoyable for others.</p>
        <p class="card-text">I handle everything myself from taking orders to packing and delivering with care. Every order matters, and I always aim to give the best service. Thanks for supporting my small business  it truly means a lot!</p>
      </div>
    </div>

    <!-- Education -->
    <div class="card mb-4" style="animation-delay: 0.4s;">
      <div class="card-body text-center">
        <h2 class="card-title"><i class="bi bi-mortarboard-fill"></i> Education</h2>
        <p> Elementary School 2021-2017</p>
        <p> Junior High School 2017-2021 </p>
        <p> Senior High School CSS 2021-2023</p>
        <p>Concepcion Holy Cross College - RTS</p>
        <p>Bachelor of Science in Computer Science</p>
        <p>2023–2027</p>
      </div>
    </div>

    <!-- Skills -->
    <div class="card mb-4" style="animation-delay: 0.6s;">
      <div class="card-body">
        <h2 class="card-title text-center"><i class="bi bi-lightning-fill"></i> Skills</h2>
        <ul class="list-group list-group-flush bg-transparent">
          <li class="list-group-item">Online Selling and Customer Engagement</li>
          <li class="list-group-item">Time Management and Multitasking</li>
          <li class="list-group-item">Basic Photo Editing for Product Listings</li>
          <li class="list-group-item">Cash Handling and Basic Accounting</li>
          <li class="list-group-item">Clear and Concise Verbal Communication</li>
          <li class="list-group-item">Teamwork and Collaboration</li>
        </ul>
      </div>
    </div>

    <!-- Certifications -->
    <div class="card mb-4" style="animation-delay: 0.8s;">
      <div class="card-body">
        <h2 class="card-title text-center"><i class="bi bi-award-fill"></i> Certifications and Achievements</h2>
        <ul
```


class="list-group list-group-flush bg-transparent"> <li class="list-group-item">Certificate of Completion in Introduction</li> <li class="list-group-item">Installing and Configuring Computer Systems</li> <li class="list-group-item">Setting Up Computer Networks</li> <li class="list-group-item">Maintaining Computer Systems and Networks</li> <li class="list-group-item">Honor Student in Senior High School</li> </ul> </div> </div>

  </div>

  <!-- Footer -->

  <footer class="text-center py-3">
    <div class="container">
      <p class="mb-0">&copy; 2025 Maryann Castro. All rights reserved.</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Cursor Script -->

  <script>
    const cursor = document.createElement('div');
    cursor.classList.add('cursor');
    document.body.appendChild(cursor);

    document.addEventListener('mousemove', (e) => {
      cursor.style.top = e.clientY + 'px';
      cursor.style.left = e.clientX + 'px';
    });

    const hoverTargets = document.querySelectorAll('a, button, .btn, .nav-link');
    hoverTargets.forEach(el => {
      el.addEventListener('mouseenter', () => cursor.classList.add('cursor-hover'));
      el.addEventListener('mouseleave', () => cursor.classList.remove('cursor-hover'));
    });

    document.addEventListener('mousedown', () => {
      cursor.style.transform += ' scale(0.85)';
    });

    document.addEventListener('mouseup', () => {
      cursor.style.transform = cursor.classList.contains('cursor-hover')
        ? 'translate(-50%, -50%) scale(1.8)'
        : 'translate(-50%, -50%) scale(1)';
    });
  </script>

</body>
</html>
