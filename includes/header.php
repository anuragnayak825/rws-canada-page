<header>
  <div class="top-header">
    <div class="header-contact-infromation">
      <div class="inform-div">
        <i class="fa-solid fa-phone"></i>
        <p>+ 91-9560034244</p>
      </div>
      <div class="inform-div">
        <i class="fa-solid fa-envelope"></i>
        <p>info@raisingwebsolutions.com</p>
      </div>
    </div>
    <div class="social-icon">
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-facebook"></i>
      <i class="fa-brands fa-x-twitter"></i>
      <i class="fa-brands fa-linkedin"></i>
    </div>
  </div>
</header>
<header class="sticky-header">
  <nav>
    <img src="./images/rws-logo.webp" alt="rws-logo">

    <div class="main-header">
      <ul>
        <li onclick="window.location.href='ai-seo-services.php'" id="btn" class="ai bubble-btn"><a
            href="ai-seo-services.php">AI</a></li>
        <li><a href="index.php">Home</a></li>
        <li><a href="about-us.php">About</a></li>

        <!-- SERVICES MENU -->
        <li class="service-menu">
          <p>Service</p>
          <i class="fa-solid fa-angle-down service-icon"></i>

          <!-------------------- SUB MENU ----------------------->
          <div class="sub-menu">
            <div class="list has-nested">
              <p>Development</p>
              <i class="fa-solid fa-angle-down"></i>

              <!-- Nested Submenu -->
              <div class="nested-sub-menu">
                <a href="website-development.php">Website Design & Development</a>
                <a href="e-commerce-development.php">E-commerce Development</a>
                <!-- <a href="#">Custom Web App</a> -->
              </div>
            </div>

            <div class="list">
              <p>Digital Marketing</p>
              <i class="fa-solid fa-angle-down"></i>


              <!-- Nested Submenu -->
              <div class="nested-sub-menu">
                <a href="social-media-marketing.php">Social Media Marketing</a>
                <a href="seo-service.php">Search Engine Optamization</a>
                <a href="meta-advertising.php">Google / Meta Advertising</a>
                <a href="google-and-ppc-advertising.php">Google / PPC Advertising </a>

              </div>
            </div>

          </div>

        </li>

        <!-- Package Submenu -->
        <li class="service-menu package-menu">
          <p> Package</p>
          <i class="fa-solid fa-angle-down service-icon"></i>

          <!-------------------- SUB MENU ----------------------->
          <div class="sub-menu">
            <div class="list has-nested">
              <p>Web Design</p>
            </div>
            <div class="list has-nested">
              <p>Development & E-commerce</p>
            </div>
            <div class="list has-nested">
              <a href="social-media-marketing-packages.php">Social Media Marketing</a>
            </div>
            <div class="list has-nested">
              <a href="seo-services-packages.php">Search Engine Optimization</a>
            </div>
            <div class="list has-nested">
              <a href="adwords-ppc-advertising.php">Google Ads</a>
            </div>
            <div class="list has-nested">
              <p>Meta Advertising</p>
            </div>



          </div>

        </li>



        <li><a href="">Portfolio</a></li>
        <li><a href="contact-us.php">Contact Us</a></li>
      </ul>
      <button><a>Book A Call</a></button>


      <div class="hamber-menu">
        <div class="container" onclick="myFunction(this)">
          <div class="bar1"></div>
          <div class="bar2"></div>
          <div class="bar3"></div>
        </div>
      </div>

    </div>
  </nav>


  <div class="mobile-menu">
    <ul>
      <li id="btn" class="ai bubble-btn"><a class="link" href="ai-seo-services.php">AI</a></li>
      <li>
        <a class="link" href="index.php">Home</a>
      </li>
      <li>
        <a class="link" href="about-us.php">About</a>
      </li>
      <li class="drop-down">
        <div class="menu-div">
          <a class="link">Development</a>
          <i class="fa-solid fa-angle-down"></i>
        </div>

        <div class="mobile-sub-menu">
          <a href="website-development.php">Website Design & Development</a>
          <a href="e-commerce-development.php">E-commerce Development</a>
          <!-- <a href="#">Custom Web App</a> -->
        </div>
      </li>
      <li class=" drop-down">
        <div class="menu-div">
          <a class="link">Digital Marketing</a>
          <i class="fa-solid fa-angle-down"></i>
        </div>

        <div class="mobile-sub-menu">
          <a href="social-media-marketing.php">Social Media Marketing</a>
          <a href="seo-service.php">Search Engine Optamization</a>
          <a href="meta-advertising.php">Google / Meta Advertising</a>
          <a href="google-and-ppc-advertising.php">Google / PPC Advertising </a>

        </div>

      </li>
      <li class=" drop-down">
        <div class="menu-div">
          <a class="link">Packages</a>
          <i class="fa-solid fa-angle-down"></i>
        </div>

        <div class="mobile-sub-menu">
          <a href="social-media-marketing-packages.php">Social Media Marketing</a>
          <a href="seo-services-packages.php">Search Engine Optimization</a>
          <a href="adwords-ppc-advertising.php">Google Ads</a>
        </div>

      </li>
      <li>
        <a class="link" href="">Portfolio</a>
      </li>
      <li>
        <a class="link" href="contact-us.php">Contact Us</a>
      </li>
    </ul>

  </div>
</header>


<script>
  let lastScrollY = window.scrollY;
  const header = document.querySelector(".sticky-header");

  window.addEventListener("scroll", () => {
    const currentScrollY = window.scrollY;

    if (currentScrollY <= 100) {
      header.classList.add("active-sticky");
      header.classList.remove("hide-sticky");
      lastScrollY = currentScrollY;
      return;
    }

    if (currentScrollY < lastScrollY) {
      // scroll up
      header.classList.add("active-sticky");
      header.classList.remove("hide-sticky");
    } else {
      // scroll down
      header.classList.add("hide-sticky");
      header.classList.remove("active-sticky");
    }

    lastScrollY = currentScrollY;
  });
</script>


<script>
  const catButtons = document.querySelectorAll(".sub-menu-leftside ul li");
  const listBlocks = document.querySelectorAll(".sub-menu-rightside .digital");

  // DEFAULT: Show digital marketing
  document.querySelector('[data-category="digital-marketing"]').classList.add("show");

  catButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      catButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      const category = btn.getAttribute("data-filter");

      listBlocks.forEach((block) => {
        if (block.getAttribute("data-category") === category) {
          block.classList.add("show");
        } else {
          block.classList.remove("show");
        }
      });
    });
  });
</script>
<script>
  function myFunction(x) {
    x.classList.toggle("change");

    const menu = document.querySelector(".mobile-menu");
    const links = menu.querySelectorAll(".link");

    menu.classList.toggle("active");

    links.forEach((link, index) => {
      if (menu.classList.contains("active")) {
        link.style.transitionDelay = `${index * 0.15}s`; // 👈 delay
        link.classList.add("active");
      } else {
        link.style.transitionDelay = "0s";
        link.classList.remove("active");

        menulist.forEach(element => {
          element.classList.remove("active")
        });
      }
    });

  }

  const btnlist = document.querySelectorAll(".mobile-menu .fa-angle-down")
  const menulist = document.querySelectorAll(" .mobile-sub-menu")


  btnlist.forEach((btns, i) => {
    btns.addEventListener("click", () => {


      try {
        const isActive = menulist[i].classList.contains("active");
        menulist.forEach(menu => {
          menu.classList.remove("active");
        });

        if (!isActive) {
          menulist[i].classList.add("active");
        }
      } catch (error) {
        console.log(error)
      }
    });
  });
</script>
<!-- BUBBLE ANIMATION -->

<script>
  const btn = document.getElementById("btn");

  function createBubble() {
    const bubble = document.createElement("span");
    bubble.classList.add("bubble");

    // random size
    const size = Math.random() * 8 + 8;
    bubble.style.width = size + "px";
    bubble.style.height = size + "px";

    // random start position on button width
    bubble.style.left = Math.random() * btn.offsetWidth + "px";

    btn.appendChild(bubble);

    // remove after animation
    setTimeout(() => {
      bubble.remove();
    }, 3500);
  }

  // create bubble every 250ms
  setInterval(createBubble, 250);
</script>