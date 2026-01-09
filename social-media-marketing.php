<?php
// images/img folder se sari images auto load
$images = glob("images/service-hero-section/*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);
?>
<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Common Header Link -->
  <?php include 'includes/common-header.php'; ?>
</head>

<body>

  <!-- Header -->
  <?php include 'includes/header.php'; ?>

  <section class="Hero-Section">
    <div class="swiper heroSwiper">
      <div class="swiper-wrapper">
        <?php foreach ($images as $img): ?>
          <div class="swiper-slide herocard">
            <img src="<?= $img ?>" alt="<?= $img ?>">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ==================  OverlY ================== -->
    <div class="overlay-div seo-service">
      <div class="left-side-overlay">
        <h5>Social Media Marketing</h5>

        <h1>Advanced Social Media Marketing Strategies for Scalable Growth</h1>

        <p>
          Our Social Media Marketing services help brands strengthen online visibility and connect with the right
          audience across key platforms. Through data-driven campaigns and continuous optimization, we drive engagement,
          quality leads, and measurable business growth.
        </p>


        <div class="btns-div">
          <button>
            <span>Schedule a Consultation</span>
          </button>
          <button>
            <span>Start Your Project</span>
          </button>
        </div>

        <div>

        </div>
      </div>
      <div class="right-overlay-div">
        <!-- Form -->
        <?php include 'includes/servicepage-form.php'; ?>

      </div>
    </div>
  </section>



  <!-- ACHIEVEMENT -->
  <?php include 'includes/achievement.php'; ?>


  <section id="Development-contnet" class="smm-service">
    <div class="left-side-development">
      <h5>Expert Social Media Marketing Services.</h5>
      <h2>Boost Your Brand’s Digital Presence to New Heights</h2>
      <p>
        Boost your brand’s digital presence with strategies designed to increase visibility across search engines and
        social platforms. We focus on reaching the right audience at the right time to build strong brand awareness.
        Every campaign is aligned with your business goals for maximum impact.
      </p>
      <p>
        Our data-driven approach combines creative content, targeted marketing, and performance optimization to drive
        meaningful engagement. By analyzing user behavior and trends, we create campaigns that attract quality traffic
        and generate real leads. This ensures consistent and measurable growth.
      </p>


      <p>
        With continuous monitoring and optimization, we help your brand stay ahead in a competitive digital landscape.
        Our goal is to deliver sustainable results that strengthen your online authority and long-term success. Every
        step is focused on delivering value and ROI.
      </p>

    </div>
    <div class="right-side-development">
    </div>

  </section>
  <!-- common cta -->
  <section class="seo-cta">
    <h4>Start Your Social Media Marketing Journey with a Result-Driven Marketing Agency in Canada</h4>

    <h2>Generate Leads | Boost Sales | Build a Powerful Brand Presence</h2>

    <p class="first-chid">Social Media Marketing is not a one-time effort—it’s an ongoing strategy designed to
      strengthen your brand,
      engage your audience, and drive measurable business growth. Real success on social platforms comes from a balanced
      mix of content strategy, audience targeting, paid advertising, and consistent brand communication.

      As a trusted Social Media Marketing agency in Canada, we begin every campaign with a detailed brand audit
      and audience research to understand your market, competitors, and customer behavior. Using data-driven insights,
      we create a customized social media strategy that focuses on increasing engagement, driving website traffic,
      generating qualified leads, and building long-term brand loyalty across platforms like Facebook, Instagram,
      LinkedIn, and more.</p>

    <p class="last-child">
      Social Media Marketing is an ongoing strategy that builds brand awareness, engages your audience, and drives real
      business growth.
      As a trusted Social Media Marketing agency in Canada, we start with in-depth brand and audience research to
      understand your market.
      Using data-driven insights, we create customized strategies that boost engagement, generate leads, and grow your
      brand across platforms like Facebook, Instagram, and LinkedIn.
    </p>
    <button>
      <a href="contact-us.php">
        Contact Us
      </a>
    </button>

  </section>


  <!-- SEO SERVICES -->

  <section id="seo-service">
    <h2>Cutting-Edge Social Media Marketing Services</h2>

    <p>
      Our comprehensive social media marketing solutions are designed to help businesses grow across every industry and
      market.
      Whether you're a startup or an established brand, our affordable social media services in India, Canada, and
      focus on
      increasing engagement, generating leads, and building long-term brand value. Explore our social media solutions to
      see how
      we can elevate your online presence.
    </p>

    <div class="seo-service-body">
      <div class="swiper seo-service-swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide seo-service-card">
            <h4>Facebook Marketing</h4>
            <p>Reach the right audience with powerful Facebook marketing strategies designed to grow your brand. We
              create targeted campaigns, engaging content, and high-converting ads that drive leads, boost sales, and
              increase brand awareness. Our data-driven approach ensures maximum reach, engagement, and measurable
              results.
            </p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Instagram Marketing</h4>
            <p>Build a strong and engaging brand presence on Instagram with visually compelling content and smart
              marketing strategies. We create eye-catching posts, reels, and stories that attract the right audience and
              boost engagement. Our result-driven Instagram campaigns help increase followers, generate leads, and drive
              real business growth.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Twitter Marketing</h4>
            <p>Connect with your audience in real time through strategic Twitter marketing campaigns. We craft impactful
              tweets, manage trending conversations, and run targeted ads to increase brand visibility and engagement.
              Our approach helps your business build authority, grow followers, and drive meaningful traffic
              .</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>LinkedIn Marketing</h4>
            <p>Grow your professional brand with powerful LinkedIn marketing strategies designed for B2B success. We
              create targeted content and high-performing ad campaigns to connect with decision-makers and industry
              leaders. Our data-driven approach helps generate quality leads, build credibility, and drive long-term
              business growth.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Blog & Content Marketing</h4>
            <p>Build authority and attract the right audience with strategic blog and content marketing solutions. We
              create high-quality, SEO-friendly content that educates, engages, and converts readers into customers. Our
              content-driven approach helps increase website traffic, strengthen brand trust, and support long-term
              growth.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Paid Social Ads</h4>
            <p>Drive instant visibility and faster conversions with high-performing paid social ad campaigns. We create
              and manage targeted ads across platforms to reach the right audience at the right time. Our data-driven
              optimization ensures maximum ROI, quality leads, and measurable business results.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
        </div>


        <!-- Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Navigation -->
        <div class="swiper-button-prev">
          <i class="fa-solid fa-angle-left"></i>
        </div>

        <div class="swiper-button-next">
          <i class="fa-solid fa-angle-right"></i>
        </div>

      </div>
    </div>
  </section>

  <!-- Social Media Platforms -->
  <section id="Platforms">
    <h2>Most Effective Social Media Platforms for <br /> Your Business</h2>
    <div class="container">
      <div class="facebook-div ">
        <div class="left-side">
        </div>
        <div class="right-side">
          <h4>Facebook Marketing</h4>
          <p>
            Our social media marketing experts specialize in Facebook and know exactly how to turn it into a powerful
            growth tool for your business. We help you understand your current digital performance and create effective
            social media strategies that deliver real results. For brands aiming to succeed in the Canada, social media
            advertising is essential—and we offer complete solutions including brand page management, community
            engagement, and targeted ad campaigns. With our support, you can maximize your social media potential and
            build a stronger, more visible brand online.
          </p>

          <ul>
            <li>
              <b>Facebook Users:</b>
              Facebook reaches millions of active users every month across Canada, including major cities such as
              Toronto, Vancouver, Montreal, Calgary, and Ottawa. This makes it a powerful platform for businesses
              looking to connect with a wide and diverse audience.
            </li>

            <li>
              <b>Target Audience & Social Insights:</b>
              Based on social listening data, the most active Facebook users include both men and women, with a strong
              concentration in the 25 to 34+ age group. This demographic is highly engaged with brands, content, and
              online advertising, making Facebook ideal for targeted marketing campaigns.
            </li>

            <li>
              <b>Recommendations:</b>
              Facebook is an excellent platform for businesses of all sizes as well as individual brands. It offers
              advanced targeting features that help you reach the right audience and ensure your content is seen by the
              people who matter most. Whether your business focuses on B2B or B2C, Facebook marketing provides the tools
              needed to increase visibility, drive engagement, and generate consistent results across Canada.
            </li>
          </ul>

          <h4>Instagram Marketing</h4>
          <p>
            Want more people to discover and engage with your online content? Instagram is one of the most powerful
            social media platforms for sharing eye-catching images, videos, reels, and stories. When used as part of
            your Instagram marketing strategy, it helps promote your brand, create relatable content, and build strong
            connections with your audience. Instagram is also perfect for showcasing products or services and
            encouraging customers to explore something new. If you’re targeting audiences in Canada and want to boost
            posts or launch promotions, Instagram is an excellent choice.
          </p>

          <ul>
            <li>
              <b>Instagram Users::</b>
              Instagram has millions of active users every month across Canada, including major cities such as Toronto,
              Vancouver, Montreal, Calgary, and Mississauga, making it a valuable platform for brand visibility and
              engagement.
            </li>

            <li>
              <b>Target Audience (Social Listening):</b>
              Instagram’s core audience in Canada includes Generation Z and Millennials, with the most active users
              ranging from 15 to 55 years old. Engagement trends show a balanced mix of users, with approximately 60%
              men and 40% women, making Instagram ideal for reaching a broad and responsive audience.
            </li>

            <li>
              <b>Recommendations:</b>
              Instagram is an excellent platform for businesses that offer visually appealing products or experiences.
              Brands in industries such as fashion, beauty, food, travel, and lifestyle perform especially well. Through
              high-quality images, videos, reels, and stories, businesses can showcase their products in a creative way.
              When users connect with what they see, it naturally encourages interest, engagement, and purchasing
              decisions.
            </li>
          </ul>



          <h4>LinkedIn Marketing</h4>
          <p>
            LinkedIn is not only for professionals looking to advance their careers—it’s also a powerful platform for
            businesses to grow their brand. It allows you to share your story, connect with existing customers, and
            reach new decision-makers. With LinkedIn, you can publish content that highlights your expertise, promotes
            your services, and builds brand credibility. One of its biggest advantages is advanced targeting, which lets
            you reach users based on their job roles, industries, and professional interests—helping you connect with
            people who are most likely to engage with or purchase your offerings.
          </p>

          <ul>
            <li>
              <b>Twitter Users:</b>
              Twitter (X) has millions of active users every month across Canada, making it a valuable platform for
              brand visibility and conversations.
            </li>

            <li>
              <b>Target Audience (Social Listening):</b>
              Twitter’s audience is highly diverse, covering a wide age range from 18 to 65 years, which makes it
              suitable for reaching multiple customer segments across different industries.
            </li>

            <li>
              <b>Recommendations:</b>
              LinkedIn marketing is highly effective for businesses looking to engage with potential clients and
              partners within professional industries. It helps generate quality leads, strengthen brand credibility,
              and build long-term relationships through targeted and value-driven content.
            </li>
          </ul>

          <h4>Twitter Marketing</h4>
          <p>
            No matter what type of business you operate, Twitter (X) marketing helps you build real-time connections
            with your target audience. With the right strategy, your brand’s Twitter presence can drive engagement,
            expand reach, and generate quality leads. If you’re already active on Twitter but struggling to grow
            followers or brand loyalty, our social media marketing team can support you with effective content and lead
            generation campaigns designed for the Canadian market.
          </p>

          <ul>
            <li>
              <b>LinkedIn Users:</b>
              LinkedIn has millions of active users every month across Canada, making it an ideal platform for B2B
              marketing and professional networking.
            </li>

            <li>
              <b>Target Audience (Social Listening):</b>
              The core LinkedIn audience typically falls between 25 and 45 years old, with users coming from a strong
              professional and business-focused background. This makes LinkedIn especially effective for brands
              targeting executives, decision-makers, and industry professionals.
            </li>

            <li>
              <b>Recommendations:</b>
              Twitter marketing is perfect for businesses in Canada that want to connect with their audience in
              real-time and build a strong brand presence. It’s particularly effective for brands in cities like
              Toronto, Vancouver, and Montreal—especially in the news, entertainment, and sports industries—to share
              updates and engage with fans. Twitter also helps these businesses drive traffic to their website, generate
              leads, and provide customer support.
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>



  <!-- Why Chose US SEO SERVICE -->


  <section id="seo-why-choose">
    <h2>Why Our Social Media Marketing Services Are Better Than the Rest</h2>
    <p>In today’s digital world, connecting with your audience on social media is essential. Our comprehensive social
      media
      marketing services are designed to help your brand engage, grow, and convert. Here’s why partnering with us gives
      you an edge:
    </p>

    <div class="why-choose-seo-cardcontainer">
      <div class="seo-why-choose-card">
        <img src="./images/icon/guarantee-certificate.svg" alt="guarantee-certificate">
        <h4>Proven Industry Experience</h4>
        <p>Our team has extensive experience managing social media campaigns across multiple platforms. We understand
          trends, audience behavior, and platform algorithms to ensure your brand gets maximum visibility and
          engagement.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/hand-shake.svg" alt="hand-shake">
        <h4>Expert Social Media Strategists</h4>
        <p>Working with us means collaborating with specialists who craft data-driven social media strategies. From
          content planning to community management and paid campaigns, we focus on delivering measurable results for
          your business.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/growth.svg" alt="growth">
        <h4>Strong Partnerships, Real Results</h4>
        <p>We value long-term client relationships. By understanding your brand goals, audience, and challenges, we
          create custom social media campaigns that drive engagement, followers, and conversions.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/access-multi-device.svg" alt="access-multi-device">
        <h4>Continuous Optimization & Learning</h4>
        <p>Social media trends evolve constantly. Our team continuously analyzes performance, tests strategies, and
          optimizes campaigns to ensure your brand stays ahead of competitors.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/window.svg" alt="window">
        <h4>Ethical & Authentic Engagement</h4>
        <p>We focus on genuine interactions and authentic growth. Our strategies follow ethical marketing practices to
          build a loyal audience and enhance your brand reputation sustainably.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/pie-chart.svg" alt="pie-chart">
        <h4>Transparent Reporting & Insights</h4>
        <p>We provide detailed analytics and campaign reports so you can clearly see the impact of your social media
          investment. Track growth, engagement, reach, and conversions with full transparency.</p>
      </div>
    </div>
  </section>



  <!-- Our Adaptive SEO Methodology   -->

  <section id="adaptive-seo">
    <h2>Our Adaptive Social Media Marketing Methodology for Sustainable Growth</h2>
    <p>At Raising Web Solutions, we follow a flexible, results-focused social media marketing approach that drives
      measurable growth. Our strategies adapt continuously to platform trends, audience behavior, and engagement
      patterns, ensuring your campaigns remain effective and competitive. By combining creative content, targeted
      campaigns, and data-driven insights, we help businesses achieve sustainable long-term success on social media.</p>

    <h5>This is how our approach works:</h5>

    <div class="adaptive-contaniner">
      <div class="btn-container">
        <button class="btn btn1 active">Discover</button>
        <button class="btn btn2">Analyze</button>
        <button class="btn btn3">Strategize</button>
      </div>

      <div class="contnet-container">
        <div class="card card1 show">
          <p>Our process begins with <b>Audience Discovery</b>. We dive deep into your target audience, understanding
            their preferences, interests, and behaviors across social platforms. This phase identifies high-impact
            content themes and engagement opportunities that align with your brand goals. By mapping audience insights,
            we create a foundation for campaigns that resonate and drive meaningful interactions.</p>

          <img src="./images/460815.jpg" alt="460815">
        </div>
        <div class="card card2">
          <p>After discovery, we <b>analyze engagement data</b> to uncover trends and optimize campaigns. We monitor
            content performance, follower growth, and interaction metrics across platforms. Using advanced analytics
            tools, we identify what content resonates most, which channels are performing best, and where improvements
            can be made. This ensures your social media efforts are strategic and impact-driven.</p>

          <img src="./images/73.jpg" alt="73">
        </div>
        <div class="card card3">
          <p>With data and insights in hand, we <b>craft a tailored social media marketing strategy</b> to achieve your
            business objectives. This includes content planning, campaign scheduling, paid advertising, and influencer
            collaborations. Our holistic approach ensures all social media channels work together to increase reach,
            engagement, and conversions. We set clear, measurable goals to ensure every action contributes to long-term
            growth and brand visibility.</p>

          <img src="./images/123935.jpg" alt="123935">
        </div>
      </div>

    </div>
  </section>


  <!--  -->

  <section id="Investment">
    <div class="container">
      <div class="left-side">

      </div>
      <div class="right-side">
        <h2>Why Social Media Marketing is a Great Investment</h2>

        <p>
          In today’s competitive digital landscape, connecting with your audience on social media is essential for
          business growth. With countless brands vying for attention, social media marketing helps your business stand
          out by increasing visibility, engagement, and brand awareness across key platforms. Professional social media
          services drive meaningful interactions, enhance credibility, and connect you with the right audience, leading
          to higher-quality leads and better conversions.
        </p>

        <p>
          Social media marketing is a long-term investment that delivers sustainable returns. Unlike traditional
          advertising, it provides cost-effective strategies that consistently engage your audience without ongoing high
          ad spend. It also offers measurable insights, allowing businesses to track campaign performance, audience
          engagement, and ROI through detailed analytics and reporting.
        </p>

        <p>
          We leverage the full potential of social media to help businesses achieve measurable online growth. Our
          experienced social media specialists stay updated with platform trends, audience behavior, and engagement
          strategies—implementing data-driven campaigns tailored to your business goals for long-lasting results.
        </p>

        <p>
          Whether you’re a startup, a local business, or an established enterprise, social media marketing is a powerful
          tool for sustainable growth. Strengthen your digital presence, engage your audience, and drive meaningful
          business results with our professional SMM services. Start building your social media success today.
        </p>
      </div>
    </div>
  </section>





  <!-- Service page Faq  -->
  <section id="servie-faq" class="Faq-section">
    <h2>Need more clarity?
      <br>
      <span>Don’t worry </span>— all your questions are answered right here.
    </h2>

    <div class="faq-container">

      <!-- LEFT SIDE -->
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What is Social Media Marketing and why is it important?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Social Media Marketing helps your brand connect with your audience, increase engagement, and boost
              visibility across platforms like Facebook, Instagram, LinkedIn, and Twitter.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How long does it take to see SMM results?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Results can vary depending on your niche and audience, but most businesses notice increased engagement,
              reach, and follower growth within 2–4 months of consistent campaigns.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide local social media marketing?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we create campaigns targeting local audiences, including geo-targeted ads and content, to attract
              nearby customers and boost local engagement.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>What social media strategies do you use?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use content planning, audience analysis, paid ads, influencer collaborations, community engagement, and
              analytics-driven strategies to maximize reach and conversions.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Is SMM better than paid advertising?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Social Media Marketing builds long-term audience engagement, while paid ads provide quick visibility. A
              combination often delivers the best results.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDE -->
      <div class="Faq-rightside">

        <div class="box-div">
          <div class="que-header">
            <h5>Are your SMM practices safe and platform-compliant?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we follow best practices and platform guidelines to ensure secure, authentic, and penalty-free growth
              for your social channels.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide monthly SMM reports?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We provide detailed monthly reports including follower growth, engagement rates, content performance, and
              actionable insights for your campaigns.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Can you manage my existing social media accounts?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we audit and optimize your existing accounts, improving content strategy, engagement tactics, and
              overall channel performance.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How do you select the right audience and content?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use audience insights, platform analytics, and competitor research to target the right demographics
              with engaging, high-impact content.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Why choose Raising Web Solutions for Social Media Marketing?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We deliver data-driven, ROI-focused social media strategies that enhance engagement, grow followers, and
              drive meaningful business results.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>





  <!-- =============== Footer ==================== -->
  <?php include 'includes/footer.php'; ?>


  <!-- JS LINK -->
  <?php include 'includes/common-JS-link.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      new Swiper(".heroSwiper", {
        slidesPerView: 1,
        loop: true,
        speed: 1200,

        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },

        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },

        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });
    });
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      new Swiper(".seo-service-swiper", {
        loop: true,
        speed: 1000,
        spaceBetween: 20,

        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },

        pagination: {
          el: ".swiper-pagination",
          clickable: true,
          dynamicBullets: true,
        },

        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },

        breakpoints: {
          0: {
            slidesPerView: 1,
          },
          768: {
            slidesPerView: 2,
          },
          1200: {
            slidesPerView: 3,
          },
        },
      });
    });
  </script>


  <script>
    const buttons = document.querySelectorAll(".btn-container .btn");
    const cards = document.querySelectorAll(".contnet-container .card");

    buttons.forEach((btn, index) => {
      btn.addEventListener("click", () => {
        // remove active class from all buttons
        buttons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        // show corresponding card and hide others
        cards.forEach((c) => (c.classList.remove("show")));
        cards[index].classList.add("show"); // because your CSS uses flex
      });
    });

    // Initially show first card only
    // cards.forEach((c, i) => (c.classList = i === 0 ? "flex" : "none"));
  </script>

  <script>
    const list_faq_Boxes = document.querySelectorAll(".box-div ");

    list_faq_Boxes.forEach((box) => {
      const faq_que = box.querySelector(".que-header");
      const faq_ans = box.querySelector(".ans");
      const faq_icon = box.querySelector(".fa-solid");

      faq_que.addEventListener("click", () => {
        // sab close karo except current
        list_faq_Boxes.forEach((item) => {
          if (item !== box) {
            item.querySelector(".ans").classList.remove("active");
            item.querySelector(".fa-solid").classList.remove("active");
          }
        });

        // current toggle
        faq_ans.classList.toggle("active");
        faq_icon.classList.toggle("active");
      });
    });
  </script>




</body>

</html>