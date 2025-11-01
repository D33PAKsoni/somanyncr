<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Somany Institute Of Technology And Management</title>
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/aos.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/swiper.min.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>style.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/landings.css">
        <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header.css">
                <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
    <link rel="canonical" href="https://admission.somanyitmncr.com/">
</head>

<body>
    <?php $this->load->view('home/inner/components/header.php'); ?>
    <div class="new_contact-container">
      <!-- Contact Card -->
      <div class="contact-card">
        <h1 class="contact-main-heading">Contact Us</h1>

        <div class="contact-contact-grid">
          <!-- Contact Details -->
          <div class="contact-contact-section">
            <div class="contact-contact-item">
              <i class="fas fa-phone contact-icon"></i>
              <div>
                <h3 class="contact-contact-label">Phone Numbers</h3>
                <p class="contact-contact-text">Landline: 01274261239</p>
                <p class="contact-contact-text">
                  Mobile: 9541069998, 9034717734
                </p>
              </div>
            </div>

            <div class="contact-contact-item">
              <i class="fab fa-whatsapp contact-icon"></i>
              <div>
                <h3 class="contact-contact-label">WhatsApp</h3>
                <p class="contact-contact-text">09541069998</p>
              </div>
            </div>

            <div class="contact-contact-item">
              <i class="fas fa-fax contact-icon"></i>
              <div>
                <h3 class="contact-contact-label">Tele Fax</h3>
                <p class="contact-contact-text">01274-261239</p>
              </div>
            </div>
          </div>

          <div class="contact-contact-section">
            <div class="contact-contact-item">
              <i class="fas fa-envelope contact-icon"></i>
              <div>
                <h3 class="contact-contact-label">Email</h3>
                <p class="contact-contact-text">somanyitmncr@gmail.com</p>
              </div>
            </div>

            <div class="contact-contact-item">
              <i class="fas fa-map-marker-alt contact-icon"></i>
              <div>
                <h3 class="contact-contact-label">Address</h3>
                <p class="contact-contact-text">
                  Delhi - Jaipur Highway NH - 48, Sector-26, Rewari City - 123401
                  ( Haryana ) India
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-card">
        <h2 class="contact-form-heading">Send us a message</h2>
        <form class="contact-contact-form">
          <div class="contact-form-grid">
            <div>
              <label class="contact-form-label">Name</label>
              <input type="text" class="contact-form-input" />
            </div>
            <div>
              <label class="contact-form-label">Email</label>
              <input type="email" class="contact-form-input" />
            </div>
          </div>
          <div>
            <label class="contact-form-label">Message</label>
            <textarea rows="4" class="contact-form-input"></textarea>
          </div>
          <button type="submit" class="contact-submit-button">
            Send Message
          </button>
        </form>
      </div>

      <!-- Map Card -->
      <div class="contact-card" id="location">
        <h2 class="contact-form-heading">Location</h2>
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3517.6039286648033!2d76.62623847609892!3d28.158543175926983!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d4ddf5c6a778f%3A0xfd07d2bd50425250!2sSomany%20Institute%20of%20Technology%20%26%20Management!5e0!3m2!1sen!2sin!4v1738565749518!5m2!1sen!2sin"
          width="100%"
          height="450"
          style="border: 0"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
        <div class="map_img"><img src="<?= base_url('public/home/')?>assets/images/landings/webp/map.webp" alt="Map" /></div>
      </div>
    </div>
    <?php $this->load->view('home/inner/components/footer.php'); ?>





<script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
</body>

</html>