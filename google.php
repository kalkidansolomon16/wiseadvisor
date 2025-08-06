<?php
require 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId('1021155027435-l4u18q648t7uqce3ok41t4prd93v4v5h.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://127.0.0.1:8000/callback.php');
//$client->setRedirectUri('https://wiselyadvisor.com/callback.php');
$client->addScope("email");
$client->addScope("profile");

// Redirect to Google's OAuth 2.0 server
header('Location: ' . $client->createAuthUrl());
exit();
?>