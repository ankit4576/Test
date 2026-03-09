<?php

namespace Drupal\hsn_calculator_react\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\hsn_calculator\Service\HsnDataService;

/**
 * Provides JSON endpoints for the React calculator.
 */
class HsnApiController extends ControllerBase {

  /**
   * Search HSN codes/descriptions.
   */
  public function search($q) {
    /** @var HsnDataService $service */
    $service = \Drupal::service('hsn_calculator.data_service');
    
    $results = [];
    $query = strtolower(trim($q));
    $mode = \Drupal::request()->query->get('mode', 'hsn'); 
    
    // Only search the relevant field to double the speed
    if ($mode === 'hsn') {
        $matches = $service->searchHsn($query);
    } else {
        $matches = $service->searchByDescription($query);
    }
    
    $count = 0;
    foreach ($matches as $match) {
        if ($count >= 20) break; // Limit results for maximum speed
        
        $hsn = $match['hsn'] ?? ($match['value'] ?? '');
        $idx = $match['row_index'];
        
        $info = $service->getHsnInfoByIndex($hsn, $idx);
        if ($info) {
            $results[] = [
                'hsn' => $info['hsn'],
                'description' => $info['description'],
                'igst' => $info['igst'],
                'cgst' => $info['cgst'],
                'sgst' => $info['sgst'],
            ];
            $count++;
        }
    }
    
    return new JsonResponse($results);
  }

  /**
   * Submit lead data and send emails.
   */
  public function submitLead(\Symfony\Component\HttpFoundation\Request $request) {
    $data = json_decode($request->getContent(), TRUE);
    if (!$data) {
        return new JsonResponse(['status' => 'error', 'message' => 'Invalid data'], 400);
    }

    $name = $data['name'] ?? 'User';
    $email = $data['email'] ?? '';
    $mobile = $data['mobile'] ?? '';
    $company = $data['company'] ?? '';
    $calc = $data['calculation_context'] ?? []; // Passed from React

    // 1. Send Admin Email
    $mailManager = \Drupal::service('plugin.manager.mail');
    $module = 'hsn_calculator';
    $key = 'form_submission';
    $langcode = 'en';

    $admin_message  = "New Lead from React HSN Calculator\n";
    $admin_message .= "Name: $name\nEmail: $email\nMobile: $mobile\nCompany: $company\n\n";
    $admin_message .= "Calculation Details:\n";
    $admin_message .= "HSN: " . ($calc['hsn'] ?? '—') . "\n";
    $admin_message .= "Product: " . ($calc['description'] ?? '—') . "\n";
    $admin_message .= "Amount: " . ($calc['amount'] ?? '—') . "\n";
    
    // Conditional breakdown based on context
    if (isset($calc['sgst']) && $calc['sgst']['v'] > 0) {
        $admin_message .= "SGST (" . $calc['sgst']['p'] . "): " . number_format($calc['sgst']['v'], 2) . "\n";
        $admin_message .= "CGST (" . $calc['cgst']['p'] . "): " . number_format($calc['cgst']['v'], 2) . "\n";
    } else {
        $admin_message .= "IGST (" . $calc['igst']['p'] . "): " . number_format($calc['igst']['v'], 2) . "\n";
    }
    
    $admin_message .= "Total GST: " . number_format($calc['totalTax'] ?? 0, 2) . "\n";
    $admin_message .= "Grand Total: " . number_format($calc['grandTotal'] ?? 0, 2) . "\n";

    $params = [
        'subject' => 'New Lead: GST Calculator (React)',
        'message' => $admin_message,
    ];

    // Send to admin
    $mailManager->mail($module, $key, 'ankit@blufig.digital', $langcode, $params, NULL, TRUE);

    // 2. Send User Email (Optional but follow original logic)
    if ($email) {
        $user_params = [
            'subject' => 'Ginesys - GST Calculation Details',
            'message' => "Dear $name,\n\nYour calculation for HSN " . ($calc['hsn'] ?? '') . " is ready.\nTotal: " . ($calc['grandTotal'] ?? '') . "\n\nRegards,\nGinesys Team",
        ];
        $mailManager->mail($module, $key, $email, $langcode, $user_params, NULL, TRUE);
    }

    return new JsonResponse(['status' => 'success']);
  }

}

?>
