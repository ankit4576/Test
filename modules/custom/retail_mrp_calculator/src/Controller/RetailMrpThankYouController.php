<?php
namespace Drupal\retail_mrp_calculator\Controller;

use Drupal\Core\Controller\ControllerBase;

class RetailMrpThankYouController extends ControllerBase {

  public function content() {

    $session = \Drupal::service('session');
    $data = $session->get('retail_mrp_calculation_result');

    if (!$data) {
      return ['#markup' => '<p>No calculation data found.</p>'];
    }

    $rows = [
      ['Cost Price', '₹' . $data['cost_price']],
      ['Markup', $data['markup']],
      ['GST Applied', $data['gst_applied']],
      ['Discount', $data['discount']],
      ['MRP', '₹' . $data['mrp']],
      ['Final Price', '₹' . $data['final_price']],
      ['Profit', '₹' . $data['profit']],
      ['Profit Margin', $data['margin'] . '%'],
    ];

    return [
      '#type' => 'container',
      '#attributes' => ['class' => ['container', 'mrp-thankyou']],
      'table' => [
        '#type' => 'table',
        '#header' => ['Details', 'Value'],
        '#rows' => $rows,
      ],
      '#cache' => ['max-age' => 0],
    ];
  }
}
