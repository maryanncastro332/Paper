<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,700;1,400&family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background-color: #121212;
      color: #e0e0e0;
    }
    .navbar-custom .nav-link {
      color: #ccc;
      position: relative;
      transition: color 0.3s ease;
    }
    .navbar-custom .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -3px;
      width: 0;
      height: 2px;
      background-color: #64b5f6;
      transition: width 0.3s ease;
      border-radius: 2px;
    }
    .navbar-custom .nav-link:hover,
    .navbar-custom .nav-link.active {
      color: #fff;
    }
    .navbar-custom .nav-link:hover::after,
    .navbar-custom .nav-link.active::after {
      width: 100%;
    }
    .gallery-card {
      position: relative;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.05);
      cursor: pointer;
      
      /* Animation */
      opacity: 0;
      transform: scale(0.95);
      animation-name: fadeScaleIn;
      animation-duration: 0.6s;
      animation-fill-mode: forwards;
      animation-timing-function: ease-out;
    }
    /* Stagger animation delays */
    .gallery-card:nth-child(1) { animation-delay: 0.1s; }
    .gallery-card:nth-child(2) { animation-delay: 0.25s; }
    .gallery-card:nth-child(3) { animation-delay: 0.4s; }
    .gallery-card:nth-child(4) { animation-delay: 0.55s; }
    .gallery-card:nth-child(5) { animation-delay: 0.7s; }
    .gallery-card:nth-child(6) { animation-delay: 0.85s; }
    .gallery-card:nth-child(7) { animation-delay: 1s; }
    .gallery-card:nth-child(8) { animation-delay: 1.15s; }
    .gallery-card:nth-child(9) { animation-delay: 1.3s; }

    @keyframes fadeScaleIn {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    
    .gallery-card img {
      height: 250px;
      width: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
      border-radius: 12px;
    }
    /* Zoom image on hover */
    .gallery-card:hover img {
      transform: scale(1.05);
    }
    /* Overlay container */
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      opacity: 0;
      transition: opacity 0.3s ease;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 12px;
    }
    /* Show overlay on hover */
    .gallery-card:hover .overlay {
      opacity: 1;
    }
    /* Icon inside overlay */
    .overlay i {
      font-size: 3rem;
      color: #64b5f6;
      animation-name: pulse, bounce;
      animation-duration: 2s, 3s;
      animation-iteration-count: infinite, infinite;
      transition: transform 0.3s ease, color 0.3s ease;
      cursor: pointer;
      position: relative;
      display: inline-block;
    }
    /* Icon pulse animation */
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.15); }
    }
    /* Bounce animation */
    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
    /* Icon hover scale */
    .overlay i:hover {
      transform: scale(1.3);
      color: #42a5f5;
    }

    /* Animate heading zoom in */
    #gallery h2 {
      animation: zoomIn 0.8s ease forwards;
      opacity: 0;
      transform: scale(0.8);
      margin-bottom: 3rem;
    }
    @keyframes zoomIn {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
  </style>
</head>
<body>
  <header class="header-nav py-3">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid justify-content-center">
          <ul class="navbar-nav">
            <li class="nav-item mx-3"><a class="nav-link" href="index3.php">Home</a></li>
            <li class="nav-item mx-3"><a class="nav-link" href="project1.php">Projects</a></li>
            <li class="nav-item mx-3"><a class="nav-link active" href="gallery.php">Gallery</a></li>
            <li class="nav-item mx-3"><a class="nav-link" href="contact.php">Contact</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <section id="gallery" class="py-5">
    <div class="container">
      <h2 class="text-center text-white">My Gallery</h2>
      <div class="row g-4">
        <!-- Icon classes cycling: eye, arrows-fullscreen, plus-circle -->
        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="swit.webp" target="_blank" class="d-block position-relative">
              <img src="swit.webp" alt="Gallery Image 1" />
              <div class="overlay">
                <i class="bi bi-eye"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="korea.webp" target="_blank" class="d-block position-relative">
              <img src="korea.webp" alt="Gallery Image 2" />
              <div class="overlay">
                <i class="bi bi-arrows-fullscreen"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="new.webp" target="_blank" class="d-block position-relative">
              <img src="new.webp" alt="Gallery Image 3" />
              <div class="overlay">
                <i class="bi bi-plus-circle"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="canada.webp" target="_blank" class="d-block position-relative">
              <img src="canada.webp" alt="Gallery Image 4" />
              <div class="overlay">
                <i class="bi bi-eye"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="beach.webp" target="_blank" class="d-block position-relative">
              <img src="beach.webp" alt="Gallery Image 5" />
              <div class="overlay">
                <i class="bi bi-arrows-fullscreen"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="japan.webp" target="_blank" class="d-block position-relative">
              <img src="japan.webp" alt="Gallery Image 6" />
              <div class="overlay">
                <i class="bi bi-plus-circle"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="strong.webp" target="_blank" class="d-block position-relative">
              <img src="strong.webp" alt="Gallery Image 7" />
              <div class="overlay">
                <i class="bi bi-eye"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="smile.webp" target="_blank" class="d-block position-relative">
              <img src="smile.webp" alt="Gallery Image 8" />
              <div class="overlay">
                <i class="bi bi-arrows-fullscreen"></i>
              </div>
            </a>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card">
            <a href="shop.png" target="_blank" class="d-block position-relative">
              <img src="shop.png" alt="Gallery Image 9" />
              <div class="overlay">
                <i class="bi bi-plus-circle"></i>
              </div>
            </a>
          </div>
        </div>
        
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const iconCycle = ['bi-eye', 'bi-arrows-fullscreen', 'bi-plus-circle'];

    document.querySelectorAll('.gallery-card').forEach(card => {
      const icon = card.querySelector('.overlay i');
      let originalClass = icon.classList[1]; // save original icon class
      let index = iconCycle.indexOf(originalClass);
      let interval;

      card.addEventListener('mouseenter', () => {
        interval = setInterval(() => {
          index = (index + 1) % iconCycle.length;
          icon.className = 'bi ' + iconCycle[index];
        }, 1500);
      });

      card.addEventListener('mouseleave', () => {
        clearInterval(interval);
        icon.className = 'bi ' + originalClass; // reset to original icon
      });
    });
  </script>
</body>
</html>
