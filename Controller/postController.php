<?php

require_once("Modele/post.php");

function user_not_logged_in($twig)
{
      $post_error_msg = "Vous devez être connecté pour créer un post ou ajouter un commentaire.";
      show_index_page($twig, $post_error_msg);
}

function show_create_post_form($twig)
{
      echo $twig->render('form-crea-post.html.twig');
}

function create_post($twig, $imgSrc, $content, $category, $userId)
{
      $numberLike = 0; // Likes and Dislikes are null for new posts
      $numberDislike = 0;
      insert_post($imgSrc, $content, $numberLike, $numberDislike, $category, $userId);
}

function like_post($postId)
{
      add_like($postId);
}

function dislike_post($postId)
{
      add_dislike($postId);
}

function show_create_comment_form($twig, $postId)
{
      echo $twig->render('form-crea-comment.html.twig', ['postID' => $postId]);
}

function show_comment_page($twig, $postId)
{
      $user = $_SESSION['username'] ?? null; // Get the username from the session
      $comments = get_comments_by_post($postId);
      echo $twig->render('comment.html.twig', [
            'comments' => $comments,
            'postId' => $postId,
            'user' => $user
      ]);
}

function create_comment($content, $postId, $userId)
{
      insert_comment($content, $postId, $userId);
}
