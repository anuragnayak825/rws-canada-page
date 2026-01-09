<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <?php include 'includes/common-header.php'; ?>
</head>

<body>
  <!-- HEader -->
  <?php include 'includes/header.php'; ?>
  <!-- Header -->


  <!-- Banner Section -->

  <section id="inner-banner" class="contact_US">
    <div class="container">
      <div class="inner-banner-content">
        <h1>Contact Us</h1>
        <p><a href="index.php">Home</a> / Contact Us</p>
      </div>
    </div>
  </section>

  <!-- Banner Section -->


  <!----- Form section ------>
  <section class="contact-us-form-section">

    <div class="left-side-form">
      <h6>contact us</h6>
      <h2>Get in Touch For Expert</h2>

      <p>
        From strategy to execution, we deliver smart web and digital solutions that drive real business growth. Let’s
        transform your ideas into measurable success. Get in touch today.
      </p>

      <form action="">
        <div class="input-detail">

          <div class="input-container">
            <!-- <label>Name <span>*</span></label> -->
            <div class="input-div">
              <input placeholder="Your Name..." type="text">
            </div>
          </div>
          <div class="input-container">
            <!-- <label>Email <span>*</span></label> -->
            <div class="input-div">
              <input placeholder="Your Email..." type="text">
            </div>
          </div>
        </div>

        <div class="input-container">
          <!-- <label>Phone No. <span>*</span></label> -->
          <div class="input-div phone-cont">
            <img src="./images/canada_6211324.svg" alt="">
            <input id="canadaPhone" placeholder="+1 (647) 555-1298" type="text">
          </div>
        </div>

        <div class="input-container">
          <div class="input-div">
            <select name="" id="">
              <option value="">-- Select Service ---</option>
              <option value="">Web Design & Development</option>
              <option value="">Digital Marketing</option>
            </select>
          </div>
        </div>

        <div class="input-container">
          <!-- <label>Message</label> -->
          <div class="input-div">
            <textarea placeholder="Enter Your Message..." type="text"></textarea>
          </div>
        </div>

        <button>
          SEND
        </button>


      </form>

    </div>
    <div class="right-side-contnet">
      <div class="img-div">

      </div>

      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.7914311116706!2d77.42705757457169!3d28.606033185285213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef6165728471%3A0xf027989e066991a4!2sGaur%20City%20Mall!5e0!3m2!1sen!2sin!4v1765730691599!5m2!1sen!2sin"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

  </section>


  <!----- Form section ------>









  <?php include 'includes/footer.php'; ?>

  <!-- FOOTER  -->

  <script>
    const input = document.getElementById("canadaPhone");

    input.addEventListener("input", (e) => {
      let value = e.target.value.replace(/\D/g, "");

      // limit to 11 digits
      if (value.length > 11) {
        value = value.slice(0, 11);
      }

      // force +1 country code
      if (!value.startsWith("1")) {
        value = "1" + value;
      }

      let formatted = "+1";

      if (value.length > 1) {
        formatted += " (" + value.substring(1, 4);
      }
      if (value.length >= 5) {
        formatted += ") " + value.substring(4, 7);
      }
      if (value.length >= 8) {
        formatted += "-" + value.substring(7, 11);
      }

      e.target.value = formatted;
    });

    // prevent non-number keys
    input.addEventListener("keydown", (e) => {
      if (
        !/[0-9]/.test(e.key) &&
        !["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Tab"].includes(e.key)
      ) {
        e.preventDefault();
      }
    });
  </script>
</body>

</html>