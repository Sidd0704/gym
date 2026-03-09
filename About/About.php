<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="About.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- HEADER START  -->
    <header>
      <div>
        <a href="../Index.php" class="logo-link">
          <img src="../Logo.png" alt="Company Logo" class="logo" />
        </a>
      </div>
      <nav>
        <ul>
          <li><a class="anc" href="../Index.php">Home</a></li>
          <li><a class="anc" href="About.php">About</a></li>
          
          <li>
            <a class="anc" href="../Login/Login-Page.php" target="Index.html"
              >Login</a
            >
          </li>
        </ul>
      </nav>
    </header>
    <!-- HEADER END -->

    <!-- SLIDDER START  -->
    <div>
      <p id="heading">BEFORE / AFTER</p>
      <div id="slider">
        <div class="slides">
          <img class="img-slide" src="Comparision/Parth-B.jpeg" />
          <img class="img-slide" src="Comparision/Parth-A.jpeg" />
        </div>

        <div class="slides">
          <img class="img-slide" src="Comparision/Imaan-B.jpeg" />
          <img class="img-slide" src="Comparision/Imaan-A.jpeg" />
        </div>

        <div class="slides">
          <img class="img-slide" src="Comparision/Amooh-B.jpeg" />
          <img class="img-slide" src="Comparision/Amooh-A.jpeg" />
        </div>

        <div class="slides">
          <img class="img-slide" src="Comparision/Me-B.jpeg" />
          <img class="img-slide" src="Comparision/Me-A.jpeg" />
        </div>
      </div>
    </div>
    <!-- SLIDDER END -->
    <div class="cont-body">
      <div class="container">
        <div class="card__container">
          <article class="card__article">
            <img src="Dev's/Siddharth K.jpeg" alt="image" class="card__img" />
            <div class="card__data">
              <span class="card__description">Siddharth Kumar Kashyap</span>
              <!-- <h2 class="card__title"></h2> -->
            </div>
          </article>
          <article class="card__article">
            <img src="Dev's/Shreya M.jpeg" alt="image" class="card__img" />
            <div class="card__data">
              <span class="card__description">Shreya Maurya</span>
              <!-- <h2 class="card__title">Starry Night</h2> -->
            </div>
          </article>
          <article class="card__article">
            <img src="Dev's/Ananya S.jpeg" alt="image" class="card__img" />
            <div class="card__data">
              <span class="card__description">Ananya Srivastava</span>
              <!-- <h2 class="card__title">Path Of Peace</h2> -->
            </div>
          </article>
          <article class="card__article">
            <img src="Dev's/Ankur P.jpeg" alt="image" class="card__img" />
            <div class="card__data">
              <span class="card__description">Ankur Pandey</span>
              <!-- <h2 class="card__title">Path Of Peace</h2> -->
            </div>
          </article>
        </div>
      </div>
    </div>

    <!-- FOOTER START  -->
    <footer class="footer">
      <div class="footer-container">
        <div class="footer-brand">
          <img src="../Logo.png" alt="Gym Logo" class="footer-logo" />
          <span class="footer-title">GYM PROGRESS</span>
          <div class="footer-bottom">
            Empowering your fitness journey every day. |Made with &#9825;. | ©
            2025 GYM PROGRESS. All rights reserved. | Focus. Uplift. Transform.
          </div>
        </div>
      </div>
    </footer>
    <!-- FOOTER END -->

    <script src="About.js"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
