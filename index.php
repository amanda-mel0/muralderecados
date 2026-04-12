<?php
include "auth/logout.php";
?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="css/pg.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&family=Comic+Neue:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
    <title>RECADOS</title>
  </head>
  <body>
    <form action="auth/login.php" method="post">
      <h1>Login</h1>
      <div class="row">
        <input type="email" name="email" placeholder="Email" />
      </div>
      <div class="row">
        <input type="password" name="senha" class="senha" placeholder="Senha" />
      </div>
      <input class="send" type="submit" value="Enviar" />
    </form>

   
    <script src="js/pg.js"></script>
  </body>
</html>