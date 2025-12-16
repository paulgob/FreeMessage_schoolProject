<?php

require_once("Modele/post.php");

function show_index_page($twig, $msg = null)
{
      $user = $_SESSION['username'] ?? null; // Get the username from the session
      $posts = get_all_posts(); // Get all posts from the database

      if (!empty($msg)) {
            echo $twig->render('index.html.twig', ['user' => $user, 'posts' => $posts, 'msg' => $msg]);
            return;
      }

      echo $twig->render('index.html.twig', ['user' => $user, 'posts' => $posts]);
}
