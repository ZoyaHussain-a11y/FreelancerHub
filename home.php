<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Freelancer Hub - Hire Top Talent or Get Hired</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="home.css" />
  <style>
    .logo-symbol {
      color: #0682a5;
      font-weight: bold;
    }

    .profile-icon {
      margin-left: 15px;
    }

    .profile-link {
      display: flex;
      align-items: center;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 20px;
      transition: all 0.3s ease;
    }

    .profile-link:hover {
      background-color: #f0f8ff;
    }

    .circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #0682a5;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .circle:hover {
      background-color: #056a88;
    }

    .circle i {
      font-size: 1.5rem;
    }

    .profile-initial {
      font-size: 1.2rem;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container">
      <div class="top-bar">
        <div class="logo">
          <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
        </div>
        <div class="nav-links">
          <a href="ContactUs.php">Contact Us</a>
          <a href="login.php">Login</a>
          <a href="sign.php">Sign Up</a>
          <a href="admin.php">Admin</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1>Hire the Best Freelancers or Get Hired for Top Projects</h1>
      <p>Connect with top talent from around the world or find your next great opportunity on our platform.</p>
      <div class="search-container">
        <form class="search-form" id="searchForm">
          <input type="text" placeholder="Search for services or skills..." class="search-input" id="searchInput">
          <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Popular Services -->
  <section class="Popular-Services">
    <div class="container">
      <div class="section-title">
        <h2>Popular Services</h2>
        <p>Find the perfect service for your business needs</p>
      </div>

      <div class="services-grid">
        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/1055/1055666.png" alt="Web Development">
          <h4>Web Development</h4>
          <p>Build websites and web applications</p>
        </div>
        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/2779/2779775.png" alt="Graphic Design">
          <h4>Graphic Design</h4>
          <p>Create stunning visual designs</p>
        </div>
        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/2933/2933245.png" alt="Digital Marketing">
          <h4>Digital Marketing</h4>
          <p>Promote your business online</p>
        </div>
        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/3281/3281289.png" alt="Content Writing">
          <h4>Content Writing</h4>
          <p>Engaging content for your audience</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How it Works -->
  <section class="how-it-works">
    <div class="container">
      <div class="section-title">
        <h2>How It Works</h2>
        <p>Simple steps to find and hire the perfect freelancer</p>
      </div>
      <div class="steps-grid">
        <div class="step-card">
          <div class="step-number">1</div>
          <div class="step-content">
            <h3>Post Your Job</h3>
            <p>Describe your project requirements in detail and set your budget</p>
          </div>
        </div>
        <div class="step-card">
          <div class="step-number">2</div>
          <div class="step-content">
            <h3>Receive Proposals</h3>
            <p>Get proposals from interested freelancers with their rates and timelines</p>
          </div>
        </div>
        <div class="step-card">
          <div class="step-number">3</div>
          <div class="step-content">
            <h3>Hire the Best</h3>
            <p>Choose the perfect freelancer for your project and start collaborating</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h4>Pakistan / English</h4>
          <ul>
            <li><a href="#">Help & Support</a></li>
            <li><a href="#">Accessibility</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h4>Freelancer</h4>
          <ul>
            <li><a href="#">Categories</a></li>
            <li><a href="#">Projects</a></li>
            <li><a href="#">Contests</a></li>
            <li><a href="#">Freelancers</a></li>
            <li><a href="#">Enterprises</a></li>
            <li><a href="#">Innovation</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h4>About</h4>
          <ul>
            <li><a href="#">About us</a></li>
            <li><a href="#">Contact us</a></li>
            <li><a href="#">Terms</a></li>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms and Conditions</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h4>Apps</h4>
          <div class="app-stores">
            <a href="#" class="app-store-btn">
              <i class="fab fa-google-play"></i>
              <div>
                <small>GET IT ON</small>
                <div>Google Play</div>
              </div>
            </a>
            <a href="#" class="app-store-btn">
              <i class="fab fa-apple"></i>
              <div>
                <div>Download on the</div>
                <div>App Store</div>
              </div>
            </a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 FreelancerHub. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- JavaScript for search redirect -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const searchForm = document.getElementById('searchForm');
      const searchInput = document.getElementById('searchInput');

      if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const query = searchInput.value.trim();
          if (query) {
            window.location.href = 'job-listings.php?search=' + encodeURIComponent(query);
          }
        });
      }
    });
  </script>
</body>
</html>
