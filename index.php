<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <!--meta charset is to ensure the HTML document is read, this is where characters, emojis,etc. are made viewable and not be garbled text-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login ft Register</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="container" id="signUp" style="display: none">
      <h4>OH MY GOSH, LUDGER IS A DILF</h4>
      <h1 class="form-title">Registration</h1>
      <form method="post" action="register.php">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input
            type="text"
            name="gName"
            id="gName"
            placeholder="Given Name"
            required
          >
          <label for="gName">Given Name</label>
        </div>
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input
            type="text"
            name="fName"
            id="fName"
            placeholder="Family Name"
            required
          >
          <label for="fName">Family Name</label>
        </div>
        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input
            type="email"
            name="email"
            id="email"
            placeholder="Email"
            required
          >
          <label for="email">Email</label>
        </div>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input
            type="password"
            name="password"
            id="password"
            placeholder="password"
            required
          >
          <label for="password">Password</label>
        </div>
        <input type="submit" class="btn" value="Sign Up" name="signup" >
      </form>

      <p class="or">---or---</p>
      <div class="icons">
        <i class="fab fa-google"></i>
        <i class="fab fa-facebook"></i>
      </div>
      <div class="links">
        <p>Already have an account?</p>
        <button id="signInButton">Sign In</button>
      </div>
    </div>
    <div class="container" id="signIn">
      <h4>
        if you think about it, the Ryougi Family and Uchiha Family are very
        similar, kthxbye
      </h4>

      <h1 class="form-title">Sign In</h1>
      <form method="post" action="register.php">
        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input
            type="email"
            name="email"
            id="email"
            placeholder="email"
            required
          >
          <label for="email">Email</label>
        </div>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input
            type="password"
            name="password"
            id="password"
            placeholder="password"
            required
          >
          <label for="password">Password</label>
        </div>
        <input type="submit" class="btn" value="Sign In" name="signin" >
        <div><a href="#">Recover Password</a></div>
        <div class="links">
          <p>Don't have an account?</p>
          <button id="signUpButton">Sign Up</button>
        </div>
      </form>
    </div>
    <div class="container" id="socials">
      <i class="fas fa-arrow-down"></i>
      <p>Socials:</p>
      <a href="https://youtu.be/z3DblEEBz1A">Youtube</a>
      <i class="fas fa-bird"></i>
      <p><a href="#">Twitter</a></p>
      <p><a href="#">Github</a></p>
    </div>
    <script src="script.js"></script>
  </body>
</html>
