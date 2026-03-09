<?php

namespace Drupal\webform_otp_twilio\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Drupal\Core\Controller\ControllerBase;
use Twilio\Rest\Client;

class WebformOtpController extends ControllerBase {

  public function sendOtp(Request $request) {
    $phone = $request->request->get('phone');

    if (empty($phone)) {
      return new JsonResponse(['message' => 'Phone number is required.'], 400);
    }

    // Generate a 6-digit OTP
    $otp = rand(100000, 999999);

    // Save OTP temporarily in private temp store
    \Drupal::service('user.private_tempstore')->get('webform_otp_twilio')->set('otp_' . $phone, [
      'code' => $otp,
      'timestamp' => time()
    ]);

    // --- Twilio credentials (replace with your own) ---
    $sid    = 'ACe36aceec83a44e885006d220c90b3880'; //Account SID
    $token  = '2c20f6632592c0c5b24eee7c782df6a5';
    $from   = '+12293982142'; // e.g., +12025550123

    try {
      $client = new Client($sid, $token);
      $client->messages->create(
        $phone,
        [
          'from' => $from,
          'body' => "Your OTP for verification is: {$otp}. It expires in 5 minutes."
        ]
      );

      return new JsonResponse(['message' => 'OTP sent successfully to ' . $phone]);
    } catch (\Exception $e) {
      \Drupal::logger('webform_otp_twilio')->error($e->getMessage());
      return new JsonResponse(['message' => 'Failed to send OTP. Check Twilio credentials.'], 500);
    }
  }
}
