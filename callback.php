<?php
require 'vendor/autoload.php';
require '_m.class/cl_queries.php';
$q = new CL_QUERIES();
$client = new Google_Client();
$client->setClientId('1021155027435-l4u18q648t7uqce3ok41t4prd93v4v5h.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://127.0.0.1:8000/callback.php');

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (!isset($token['error']))
    {
        // Set access token
        $client->setAccessToken($token['access_token']);

        // Get user profile info
        $oauth = new Google_Service_Oauth2($client);
        $userInfo = $oauth->userinfo->get();

        // You can now use $userInfo to access user data
        // echo 'Welcome, ' . $userInfo->name;
        // echo '<br>Email: ' . $userInfo->email;

        $fist_name  = $userInfo->givenName;
        $last_name   = $userInfo->familyName;
        $profile_pic = $userInfo->picture;
        $email = $userInfo->email;
        

        if(!$q->user_exists($email))
        {
            $imageUrl = $userInfo->picture;
            $localPath = 'uploads/profile_images/wa_'.rand(111,999) . '.jpg';

            file_put_contents($localPath, file_get_contents($imageUrl));
            if($q->register_vistor($email,$fist_name,$last_name,$localPath,$user_id))
            {
                
            }
            else
            {
                
            }
        }
        else
        {

        }
        session_start();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $userInfo->name;
        header('Location: index.php');

    }
    else
    {
        echo 'Error fetching token';
    }
}
else
{
    echo 'No code received';
}
?>
