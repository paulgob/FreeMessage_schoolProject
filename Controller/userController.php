<?php

require_once("Modele/user.php");

function show_login_form($twig)
{
      echo $twig->render('form-login.html.twig');
}

function login_user($twig, $username, $password)
{
      $error_msg = 'Nom d\'utilisateur ou mot de passe incorrect.';

      $user_data = authentificate_user($username, $password); // Try to authenticate user

      if ($user_data) {
            // Successful authentication : store user info in session and show index page
            $_SESSION['user_id'] = $user_data['ID'];
            $_SESSION['username'] = $user_data['name'];
            show_index_page($twig);
      } else {
            show_index_page($twig, $error_msg); // Else show login form with error message
      }
}

function logout_user($twig)
{
      session_unset();
      session_destroy();
      show_index_page($twig);
}

function show_create_account_form($twig)
{
      echo $twig->render('form-crea-account.html.twig');
}

function create_account($twig)
{
      insert_user($_POST['username'], $_POST['password']);
}
