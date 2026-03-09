<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GYM PROGRESS</title>
    <link rel="stylesheet" href="index.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
      crossorigin="anonymous"
    />
  </head>
  <body>
   <!-- Header HTML Start -->
    <header>
      <div >
            <a href="index.php" class="logo-link">
              <img src="logo.png" alt="Company Logo" class="logo" />
            </a>
      </div>
      <nav>
        <ul>
          <li><a class="anc" href="index.php">Home</a></li>
          <li><a class="anc" href="About/About.php">About</a></li>
          <li>
          <?php 
          if(empty($_SESSION['users'])){
            ?> <a class="anc" href="Login/Login-Page.php">Services</a>
            <?php
          }
          else{
            ?>
             <li class="nav-item dropdown" id="nav1">
             <a class="nav-link my-dropdown-toggle hide" href="#" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Services
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="bmicalculator/bmicalc.html">Know your BMI</a></li>
                <li><a class="dropdown-item" href="workout-form.html">Record Workout</a></li>
                <li><a class="dropdown-item" href="calorie-calculator.html">Calorie Counter</a></li>
            </ul>
            <?php
          }
          ?>
          </li>
          <!-- <li><a class="anc" href="#">Services</a></li> -->
          <li>
          <?php 
          if(empty($_SESSION['users'])){
            ?> <a class="anc" href="Login/Login-Page.php" >Log in</a>
            <?php
          }
          else{
            ?>
             <li class="nav-item dropdown" id="nav1">
             <a class="nav-link my-dropdown-toggle hide" href="#" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <img src="usericon.png" alt="logo_jpg" style="width:35px; border-radius:50%;">
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="logout.php">Log out</a></li>
            </ul>
            <?php
          }
          ?>
          </li>
        </ul>
      </nav>
    </header>
    <!-- Header HTML End -->
   
                                
    <!-- Page HTML Start -->

    <div class="content">
      <div class="write1">
        <p>
          <h4>
            "Surround yourself with the dreamers and the doers, the believers and
            thinkers, but most of all, surround yourself with those who see the
            greatness within you, even when you don't see it yourself"
          </h4>
        </p>
      </div>
      <div class="pic"><img class="MainPage" src="Images/ishani.jpeg" style="height: 400px; width: 300px"></div>
    </div>

    <div class="content">
      <div class="pic"><img class="MainPage" src="Images/Mannu-chaudhary.jpeg"></div>
      <div class="write1">
        <p>
          <h4>
            Push beyond your limits, for strength is built in struggle.  
            Each drop of sweat is a step towards greatness.  
            Consistency in the gym turns dreams into achievements.  
            Chase progress, not perfection, every single day.  
            The hardest lifts bring the strongest version of you.''
          </h4>
        </p>
      </div>
    </div>

    <div class="content">
      <div class="write1">
        <p>
          <h4>
            Push past your limits; greatness starts here.  
            Strength is built one rep at a time.  
            No excuses—just progress every day.  
            Your only competition is who you were yesterday.  
            Here, sweat becomes your success story.
          </h4>
        </p>
      </div>
      <div class="pic"><img class="MainPage" src="Images/aesurf.jpeg" ></div>
    </div>

    
    <div class="content">
      <div class="pic"><img class="MainPage" src="Images/deon.jpeg" ></div>
      <div class="write1">
        <p>
          <h4>
            Transform doubts into dedication with every lift.
            Each drop of sweat is a step toward greatness.
            Let your strength speak louder than excuses.
            Consistency is the secret ingredient to success.
            In this space, champions are forged every day.
          </h4>
        </p>
      </div>
    </div>

    <div class="content">
      <div class="write1">
        <p>
          <h4>
          Rise with purpose and conquer the day.  
          Every struggle in the gym builds unbreakable will.  
          Your future strength depends on today’s choices.  
          Embrace the challenge; trust your progress.  
          Here, every drop of sweat writes your story of success.
          </h4>
        </p>
      </div>
      <div class="pic"><img class="MainPage" src="Images/ananya.jpeg" ></div>
    </div>

    <div class="content">
      <div class="pic"><img class="MainPage" src="Images/Rajat dalal.jpg"></div>
      <div class="write1">
        <p>
          <h4>
            Unlock new levels every time you step inside.
            Dedication transforms effort into lasting strength.
            Mistakes are lessons, not limits—keep moving forward.
            Let determination fuel the fire within you.
            In this gym, your journey shapes your destiny
          </h4>
        </p>
      </div>
    </div>



<footer class="footer">
  <div class="footer-container">
    <div class="footer-brand">
      <img src="logo.png" alt="Gym Logo" class="footer-logo" >
      <span class="footer-title">GYM PROGRESS</span>
      <div class="footer-bottom">
      Empowering your fitness journey every day.
      |Made with &#9825;.
      | © 2025 GYM PROGRESS. All rights reserved. 
      | Focus. Uplift. Transform.
      
      
      </div>
    </div>
  </div>
</footer>



    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
      crossorigin="anonymous"
    ></script>
  </body>
</html>


