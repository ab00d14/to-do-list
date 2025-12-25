  <!DOCTYPE html>
  <html lang="en">

  <?php
      $title = "index";
      include "head.php";
      ?>

  <body>
    
          <?php include "nav.php" ?>
        <!-- القسم العلوي -->
    <section class="hero" id="home">
      <h1>Welcome to <span style="color: blue;"> To-Do List </span></h1>
      <p>This app helps you manage your tasks easily and stay organized every day.</p>
      <button onclick="document.getElementById('tasks').scrollIntoView({behavior: 'smooth'});">
        View Tasks
      </button>
    </section>

    <section class="about-us" id="about">
    <div class="about-content">
      <h2>About Us</h2>
      <p class="intro">
        Welcome to <strong>My To-Do List App</strong> — your personal productivity partner!
        We believe that staying organized should be simple, beautiful, and effective.
      </p>

      <div class="about-details">
        <div class="about-card">
          <h3>🎯 Our Mission</h3>
          <p>
            To help students, professionals, and dreamers organize their tasks
            and focus on what truly matters every day.
          </p>
        </div>

        <div class="about-card">
          <h3>⚡ What We Offer</h3>
          <p>
            - Easy task creation & editing<br>
            - Daily reminders & progress tracking<br>
            - Clean, user-friendly interface
          </p>
        </div>

        <div class="about-card">
          <h3>💡 Why Choose Us</h3>
          <p>
            Our app is lightweight, responsive, and built to help you
            achieve your goals faster — anytime, anywhere.
          </p>
        </div>
      </div>

      <a href="register.php" class="about-btn">Start Organizing</a>
    </div>
  </section>




  <section class="contact" id="contact">
    <div class="contact-container">
      <h2>Contact Us</h2>
      <p class="contact-intro">
        Have questions, feedback, or suggestions?  
        We’d love to hear from you! Fill out the form below and we’ll get back to you soon.
      </p>

      <div class="contact-content">
        <div class="contact-info">
          <h3>📍 Our Office</h3>
          <p>Buraydah, Saudi Arabia</p>
          <h3>📧 Email</h3>
          <p>support@todoapp.com</p>
        </div>

        <form class="contact-form" action="#" method="post">
          <input type="text" name="name" placeholder="Your Name" required>
          <input type="email" name="email" placeholder="Your Email" required>
          <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
          <button type="submit">Send Message</button>
        </form>
      </div>
    </div>
  </section>


  <?php include "footer.php" ?>

  </body>
  </html>