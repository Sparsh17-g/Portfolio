<?php
$submitted   = false;
$name        = "";
$email       = "";
$message_txt = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name        = htmlspecialchars(trim($_POST["name"]    ?? ""));
  $email       = htmlspecialchars(trim($_POST["email"]   ?? ""));
  $message_txt = htmlspecialchars(trim($_POST["message"] ?? ""));
  $submitted   = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sparsh Gupta – Contact</title>

  <link rel="stylesheet" href="style.css" />

  <style>
    .contact-header { text-align: center; margin-bottom: 32px; }
    .contact-header p { color: #888aaa; font-size: 1rem; }
    .req { color: #ec4899; }

    .two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 28px;
    }

    @media (max-width: 640px) {
      .two-col { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<nav>
  <div class="logo">✦ Sparsh.dev</div>
  <ul>
    <li><a href="index.html">Home</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="contact.php" class="active">Contact</a></li>
  </ul>
</nav>

<div class="hero" style="padding: 80px 40px 70px;">
  <h1>Contact Me</h1>
  <h2>I'd love to hear from you ✦</h2>
</div>

<main>

  <?php if ($submitted): ?>
  <div class="success-box">
    <h3>✅ Message Received!</h3>
    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Message:</strong> <?php echo $message_txt; ?></p>
  </div>

  <div class="php-output">
    <h4>📋 PHP Code That Ran (Unit 4 Demo)</h4>
    <pre>
$_POST["name"]    → "<?php echo $name; ?>"
$_POST["email"]   → "<?php echo $email; ?>"
$_POST["message"] → "<?php echo $message_txt; ?>"</pre>
  </div>
  <?php endif; ?>

  <div class="two-col">

    <div class="card" style="margin-bottom:0;">
      <div class="contact-header">
        <h2>Send a Message</h2>
        <p>Fill the form and I'll reply soon.</p>
      </div>

      <form action="contact.php" method="POST" id="contactForm" novalidate style="margin-top: 8px;">

        <div class="form-group">
          <label for="name">Your Name <span class="req">*</span></label>
          <input type="text" id="name" name="name"
            placeholder="e.g. Sparsh Gupta"
            value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
          />
          <div class="error-msg" id="nameError">⚠ Name cannot be empty.</div>
        </div>

        <div class="form-group">
          <label for="email">Email Address <span class="req">*</span></label>
          <input type="email" id="email" name="email"
            placeholder="e.g. sparsh@example.com"
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
          />
          <div class="error-msg" id="emailError">⚠ Email must contain "@".</div>
        </div>

        <div class="form-group">
          <label for="message">Your Message <span class="req">*</span></label>
          <textarea id="message" name="message"
            placeholder="Write your message here..."
          ><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
          <div class="error-msg" id="msgError">⚠ Message cannot be empty.</div>
        </div>

        <button type="submit" class="btn" onclick="return validateForm()" style="width:100%;">
          Send Message →
        </button>

      </form>
    </div>

    <div>
      <div class="card" style="margin-bottom:28px;">
        <h2>Reach Me</h2>
        <h3>Other Ways to Connect</h3>

        <div class="contact-item">
          <div class="contact-icon">📧</div>
          <div>
            <div class="contact-label">Email</div>
            <div class="contact-val">
              <a href="mailto:sparsh@example.com">sparsh@example.com</a>
            </div>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">📱</div>
          <div>
            <div class="contact-label">Phone</div>
            <div class="contact-val">+91 9XXXXXXXXX</div>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">🌐</div>
          <div>
            <div class="contact-label">GitHub</div>
            <div class="contact-val">
              <a href="https://github.com" target="_blank">github.com/yourusername ↗</a>
            </div>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">📍</div>
          <div>
            <div class="contact-label">Location</div>
            <div class="contact-val">Rajasthan, India</div>
          </div>
        </div>
      </div>

      <div class="card"
        style="background: linear-gradient(135deg, rgba(124,58,237,0.15), rgba(236,72,153,0.1));
               border-color: rgba(124,58,237,0.35); margin-bottom:0;">
        <h2>Response Time</h2>
        <h3>When to Expect a Reply</h3>
        <p>I typically respond within <strong style="color:#a855f7;">24–48 hours</strong>.</p>
        <p>For urgent matters, calling is the fastest way to reach me!</p>
      </div>
    </div>

  </div>

</main>

<footer>
  <p>© 2026 Sparsh Gupta &nbsp;·&nbsp; Built with <span>♥</span> for Web Development Practice</p>
</footer>

<script>
  function validateForm() {
    var valid = true;

    var name  = document.getElementById("name").value.trim();
    var email = document.getElementById("email").value.trim();
    var msg   = document.getElementById("message").value.trim();

    ["nameError","emailError","msgError"].forEach(function(id) {
      document.getElementById(id).style.display = "none";
    });

    if (name === "") {
      document.getElementById("nameError").style.display = "block";
      valid = false;
    }

    if (email === "" || !email.includes("@")) {
      document.getElementById("emailError").style.display = "block";
      valid = false;
    }

    if (msg === "") {
      document.getElementById("msgError").style.display = "block";
      valid = false;
    }

    return valid;
  }
</script>

</body>
</html>