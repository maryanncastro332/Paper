<?php
// Initialize variables
$name = $mobile = $email = "";
$name_err = $mobile_err = $email_err = "";
$submission_status = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter your name.";
    } else {
        $name = htmlspecialchars(trim($_POST["name"]));
    }

    if (empty(trim($_POST["mobile"]))) {
        $mobile_err = "Please enter your mobile number.";
    } elseif (!preg_match("/^[0-9]{10}$/", trim($_POST["mobile"]))) {
        $mobile_err = "Please enter a valid 10-digit mobile number.";
    } else {
        $mobile = htmlspecialchars(trim($_POST["mobile"]));
    }

    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address.";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
    }

    if (empty($name_err) && empty($mobile_err) && empty($email_err)) {
        $submission_status = "success";
        $name = $mobile = $email = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Me</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background-color: #121212;
      color: #e0e0e0;
    }
    .contact-card {
      background-color: #1e1e1e;
      border: 1px solid #2c2c2c;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      animation: fadeInUp 0.8s ease forwards;
      opacity: 0;
      margin-bottom: 2rem;
      padding: 1.5rem 2rem;
    }

    /* Animate each contact info item with a small delay */
    .contact-info p {
      color: #ffffff;
      font-size: 1.1rem;
      display: flex;
      align-items: center;
      gap: 0.6rem;
      opacity: 0;
      animation: fadeInRight 0.7s ease forwards;
    }
    .contact-info p:nth-child(1) { animation-delay: 0.15s; }
    .contact-info p:nth-child(2) { animation-delay: 0.3s; }
    .contact-info p:nth-child(3) { animation-delay: 0.45s; }
    .contact-info p:nth-child(4) { animation-delay: 0.6s; }
    .contact-info p:nth-child(5) { animation-delay: 0.75s; }

    .contact-info i {
      font-size: 1.4rem;
      color: #64b5f6;
      animation: pulse 2.5s infinite;
      flex-shrink: 0;
    }

    /* Animate heading */
    h2 {
      font-weight: 700;
      color: #ffffff;
      animation: slideInDown 0.8s ease forwards;
      opacity: 0;
    }

    /* Form label */
    form label.form-label {
      color: #ffffff;
      font-weight: 600;
    }

    /* Form inputs */
    form input.form-control {
      color: #ffffff;
      background-color: #2c2c2c;
      border-color: #444444;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    form input.form-control:focus {
      color: #ffffff;
      background-color: #2c2c2c;
      border-color: #64b5f6;
      box-shadow: 0 0 8px 2px rgba(100, 181, 246, 0.7);
      outline: none;
    }

    .invalid-feedback {
      color: #ff6b6b;
    }

    /* Submit button */
    .btn-primary {
      transition: transform 0.3s ease, background-color 0.3s ease;
    }
    .btn-primary:hover {
      transform: scale(1.08);
      background-color: #42a5f5;
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes slideInDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeInRight {
      from {
        opacity: 0;
        transform: translateX(30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.15); }
    }
  </style>
</head>
<body>

  <header class="shadow-sm py-3 mb-4">
    <div class="container">
      <nav class="navbar navbar-expand-lg">
        <div class="container-fluid justify-content-center">
          <ul class="navbar-nav">
            <li class="nav-item mx-3"><a class="nav-link" href="index3.php">Home</a></li>
            <li class="nav-item mx-3"><a class="nav-link" href="project1.php">Projects</a></li>
            <li class="nav-item mx-3"><a class="nav-link" href="gallery.php">Gallery</a></li>
            <li class="nav-item mx-3"><a class="nav-link active" href="contact.php">Contact</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <section class="container py-5">
    <h2 class="text-center mb-5">Contact Information</h2>

    <div class="card contact-card">
      <div class="card-body contact-info">
        <p><i class="bi bi-telephone-fill"></i><strong>Phone:</strong> <span>09702911737</span></p>
        <p><i class="bi bi-envelope-fill"></i><strong>Email:</strong> <a href="mailto:maryanncastro332@gmail.com" class="text-decoration-none text-white">maryanncastro332@gmail.com</a></p>
        <p><i class="bi bi-facebook"></i><strong>Facebook:</strong> <a href="https://www.facebook.com/maryann.castro.790693/" class="text-decoration-none text-white" target="_blank">Maryann Caisip Castro</a></p>
        <p><i class="bi bi-tiktok"></i><strong>TikTok:</strong> <a href="https://www.tiktok.com/@maryanncaisipcast" class="text-decoration-none text-white" target="_blank">Maryann Caisip Castro</a></p>
        <p><i class="bi bi-github"></i><strong>GitHub:</strong> <a href="https://github.com/maryanncastro332" class="text-decoration-none text-white" target="_blank">maryanncastro332</a></p>
      </div>
    </div>

    <h2 class="text-center mb-4" style="animation-delay: 1s; animation-fill-mode: forwards; animation-name: slideInDown; animation-duration: 0.8s; opacity:0;">Leave a Message</h2>

    <?php if ($submission_status === "success"): ?>
      <div class="alert alert-success text-center fadeInUp" style="animation: fadeInUp 0.8s ease forwards;">
        Thank you for your submission! I will get back to you soon.
      </div>
    <?php endif; ?>

    <div class="card contact-card p-4" style="animation-delay: 1.2s; animation-fill-mode: forwards; opacity:0;">
      <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input
            type="text"
            name="name"
            class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>"
            id="name"
            value="<?php echo $name; ?>"
            required
          />
          <div class="invalid-feedback"><?php echo $name_err; ?></div>
        </div>

        <div class="mb-3">
          <label for="mobile" class="form-label">Mobile Number</label>
          <input
            type="tel"
            name="mobile"
            class="form-control <?php echo (!empty($mobile_err)) ? 'is-invalid' : ''; ?>"
            id="mobile"
            value="<?php echo $mobile; ?>"
            required
          />
          <div class="invalid-feedback"><?php echo $mobile_err; ?></div>
        </div>

        <div class="mb-4">
          <label for="email" class="form-label">Email Address</label>
          <input
            type="email"
            name="email"
            class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>"
            id="email"
            value="<?php echo $email; ?>"
            required
          />
          <div class="invalid-feedback"><?php echo $email_err; ?></div>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary px-4">Submit</button>
        </div>
      </form>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
