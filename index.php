<?php
// echo "ROUTER -- OK<br>"; // Debugging to see if the router is accessed

require_once __DIR__ . '/bootstrap.php'; // Load Twig environnment
require_once __DIR__ . '/Controller/userController.php'; // Load user controller functions
require_once __DIR__ . '/Controller/postController.php'; // Load post controller functions
require_once __DIR__ . '/Controller/globalController.php'; // Load global controller functions



session_start(); // Start the session to manage user sessions

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');
$segments = explode('/', $uri);

// Determine the route based on the first segment of the URI, defaulting to 'index'
if (empty($segments[0])) {
      $route = 'index';
} else {
      $route = $segments[0];
}

switch ($route) {
      // Home page route : we handle login attempts before showing the index page and posts
      case 'index':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  if ($_POST['method'] === 'CREATE_POST') {
                        $imgSrc = null;
                        $content = $_POST['post-content'];
                        $category = $_POST['categories'];
                        $userId = $_SESSION['user_id'];

                        if (isset($_FILES['post-image'])) {
                              $uploadDir = 'Images/'; // Directory where the images are uploaded

                              if (!is_dir($uploadDir)) {
                                    mkdir($uploadDir, 0755, true); // Create the directory if it doesn't exist
                              }

                              // Check if a file has been uploaded
                              if ($_FILES['post-image']['error'] === UPLOAD_ERR_OK) {

                                    // Generate unique file name 
                                    $fileExtension = pathinfo($_FILES['post-image']['name'], PATHINFO_EXTENSION);
                                    $fileName = uniqid('post_', true) . '.' . $fileExtension;
                                    $filePath = $uploadDir . $fileName;

                                    move_uploaded_file($_FILES['post-image']['tmp_name'], $filePath);
                                    $imgSrc = $filePath;
                              }
                        }

                        create_post($twig, $imgSrc, $content, $category, $userId); // Post creation attempt
                        header('Location: /index'); // Redirect to index to prevent form resubmission
                        exit();
                  } else if ($_POST['method'] === 'LIKEPOST') {
                        like_post($_POST['postID']); // Like post attempt
                  } else if ($_POST['method'] === 'DISLIKEPOST') {
                        dislike_post($_POST['postID']); // Dislike post attempt
                  } else if (isset($_POST['username']) && isset($_POST['password'])) {
                        login_user($twig, $_POST['username'], $_POST['password']); // Login attempt
                  } else {
                        show_index_page($twig);
                  }
            } else {
                  show_index_page($twig);
            }
            break;

      // Login page route : we handle account creation attempts before showing the login form
      case 'login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  create_account($twig, $_POST['username'], $_POST['password']); // Account creation attempt
            }

            show_login_form($twig);
            break;

      // Logout route
      case 'logout':
            logout_user($twig);
            break;

      // Create account page route
      case 'create-account':
            show_create_account_form($twig);
            break;

      // Create post route
      case 'create-post':
            // Check if user is logged in before allowing post creation
            if (!isset($_SESSION['username'])) {
                  user_not_logged_in($twig);
            } else {
                  show_create_post_form($twig);
            }

            break;

      // Create comment route 
      case 'create-comment':
            // Check if user is logged in before allowing comment creation
            if (!isset($_SESSION['username'])) {
                  user_not_logged_in($twig);
            } else {
                  show_create_comment_form($twig, $_POST['postID']);
            }

            break;

      // Comment page route
      case 'comment':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  $postId = $_POST['postID'];

                  if ($_POST['method'] === 'SHOWCOMMENTPAGE') {
                  } else if ($_POST['method'] === 'CREATECOMMENT') {
                        $content = $_POST['comment-content'];
                        $userId = $_SESSION['user_id'];

                        create_comment($content, $postId, $userId); // Comment creation attempt
                        header('Location: /comment?postID=' . $postId); // Redirect to index to prevent form resubmission
                        exit();
                  }

                  show_comment_page($twig, $postId);
            }
            // The GET method is used to prevent reposting comments when refreshing the page
            else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                  $postId = $_GET['postID'];
                  show_comment_page($twig, $postId);
            }

            break;


      // Default case for unknown routes : show 404 error
      default:
            echo "404 Page non trouvée :(";
            break;
}
