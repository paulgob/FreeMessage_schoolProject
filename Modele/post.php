<?php
require_once("./connection.php");


function insert_post($imgSrc, $content, $numberLike, $numberDislike, $category, $userId)
{
      global $mysqli;

      // Retrieve the category ID based on the category name
      $categoryRes = mysqli_query($mysqli, "SELECT id FROM Category WHERE name = '$category'");
      $categoryRow = mysqli_fetch_assoc($categoryRes);
      $categoryId = $categoryRow['id'];

      // Insert the new post into the database
      $res = mysqli_query($mysqli, "INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryId, userId)
        VALUES ('$imgSrc', '$content', $numberLike, $numberDislike, $categoryId, $userId)");
      return $res;
}

function get_all_posts()
{
      global $mysqli;

      $request = "SELECT Post.id, 
                   Post.imgSrc, 
                   Post.content, 
                   Post.numberLike, 
                   Post.numberDislike, 
                   Category.name AS categoryName, 
                   User.name AS userName, 
                   COUNT(Comment.id) AS numberComment
            FROM Post
            JOIN Category ON Post.categoryId = Category.id
            JOIN User ON Post.userId = User.ID
            LEFT JOIN Comment ON Post.id = Comment.postID
            GROUP BY Post.id
            ORDER BY Post.id DESC";

      $res = mysqli_query($mysqli, $request);

      $posts = [];
      while ($row = mysqli_fetch_assoc($res)) {
            $posts[] = $row;
      }

      return $posts;
}

function add_like($postId)
{
      global $mysqli;

      // Increment the number of likes for the specified post
      $res = mysqli_query($mysqli, "UPDATE Post SET numberLike = numberLike + 1 WHERE id = $postId");
      return $res;
}

function add_dislike($postId)
{
      global $mysqli;

      // Increment the number of dislikes for the specified post
      $res = mysqli_query($mysqli, "UPDATE Post SET numberDislike = numberDislike + 1 WHERE id = $postId");
      return $res;
}

function get_comments_by_post($postId)
{
      global $mysqli;

      // Retrieve all comments associated with the specified post
      $res = mysqli_query($mysqli, "SELECT Comment.ID, Comment.content, User.name AS userName
        FROM Comment
        JOIN User ON Comment.userID = User.ID
        WHERE Comment.postID = $postId
        ORDER BY Comment.ID DESC");
      $comments = [];

      // Fetch all comments and store them in an array
      while ($row = mysqli_fetch_assoc($res)) {
            $comments[] = $row;
      }

      return $comments;
}

function insert_comment($content, $postId, $userId)
{
      global $mysqli;

      // Insert the new comment into the database
      $res = mysqli_query($mysqli, "INSERT INTO Comment (content, postID, userID)
        VALUES ('$content', $postId, $userId)");
      return $res;
}
