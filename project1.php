<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Project Details</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">

  <!-- FontAwesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- AOS animation library -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background-color: #121212;
      color: #e0e0e0;
    }

    .navbar-custom .nav-link {
      color: #ccc;
    }

    .navbar-custom .nav-link.active,
    .navbar-custom .nav-link:hover {
      color: #fff;
    }

    .card {
      background-color: #1f1f1f;
      border: 1px solid #2c2c2c;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(100, 181, 246, 0.2);
    }

    .project-title {
      color: #64b5f6;
      text-decoration: none;
      font-weight: bold;
    }

    .project-title:hover {
      color: #90caf9;
    }

    .github-link img {
      width: 25px;
      margin-left: 10px;
      vertical-align: middle;
    }

    .icon-heading {
      font-size: 1.5rem;
      margin-right: 10px;
      color: #64b5f6;
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-5px); }
    }

    .list-group-item {
      color: #e0e0e0;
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
            <li class="nav-item mx-3"><a class="nav-link active" href="project1.php">Project</a></li>
            <li class="nav-item mx-3"><a class="nav-link" href="gallery.php">Gallery</a></li>
            <li class="nav-item mx-3"><a class="nav-link" href="contact.php">Contact</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <section id="projects" class="py-5">
    <div class="container">

      <!-- Project 1 -->
      <div class="card mb-4" data-aos="fade-up">
        <div class="card-body">
          <h3>
            <i class="fas fa-mug-hot icon-heading"></i>
            <a href="https://github.com/Venkat-Kolasani/Knight-s-Tour-Based-Cryptographic-Key-Generation" class="project-title">KAPETAN COFFEE SHOP</a>
            <a href="https://github.com/Venkat-Kolasani/Knight-s-Tour-Based-Cryptographic-Key-Generation" class="github-link">
              <img src="github-mark.svg" alt="GitHub">
            </a>
          </h3>
          <ul class="list-group list-group-flush bg-transparent">
            <li class="list-group-item bg-transparent">
              We created a website for Kapetan Online Coffee Shop, a modern platform that allows customers to conveniently order coffee online and have it delivered through Grab. The website features a user-friendly interface where users can browse the menu, place orders, and customize their drinks. A key function of Kapetan is its AI-powered chatbot, which provides real-time assistance, answers common questions, and guides users through the ordering process. Additionally, the site includes a real-time order tracker that lets customers monitor the status and live location of their delivery, ensuring transparency and a smooth coffee experience from order to doorstep.
            </li>
          </ul>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="card mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card-body">
          <h3>
            <i class="fas fa-school icon-heading"></i>
            <a href="https://github.com/Venkat-Kolasani/Hotel-Booking-System" class="project-title">Concepcion Holy Cross College Inc</a>
            <a href="https://github.com/Venkat-Kolasani/Hotel-Booking-System" class="github-link">
              <img src="github-mark.svg" alt="GitHub">
            </a>
          </h3>
          <ul class="list-group list-group-flush bg-transparent">
            <li class="list-group-item bg-transparent">
              We developed an official website for Concepcion Holy Cross College Inc. that brings the entire school experience online. The platform showcases school events, delivers important announcements, and provides a seamless enrollment system where users can check available slots for each course. Whether you're a student, parent, or incoming applicant, the website gives you easy access to everything you need to know—from academic programs and school updates to step-by-step enrollment guides. It’s a one-stop hub for staying connected and informed about everything happening at the school.
            </li>
          </ul>
        </div>
      </div>

    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
