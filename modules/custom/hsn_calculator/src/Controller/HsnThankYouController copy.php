<?php

namespace Drupal\hsn_calculator\Controller;

use Drupal\Core\Controller\ControllerBase;

class HsnThankYouController extends ControllerBase {

  public function content() {

    $session = \Drupal::service('session');
    $data = $session->get('hsn_calculation_result');

    if (!$data) {
      return [
        '#markup' => '<p>No calculation data found.</p>',
      ];
    }

    // User Submitted Info markup (left column)
    $html_content = [
      '#markup' => '<div class="user-submitted-inner-wrapper">
        <div class="user-submitted-inner">
          <h2 class="user-info">User Submitted Info</h2>' .
          ($data['hsn'] ? '<p><b>HSN Code:</b> ' . $data['hsn'] . '</p>' : '') .
          ($data['description'] ? '<p><b>Product Name:</b> ' . $data['description'] . '</p>' : '') .
          ($data['taxable_value'] ? '<p><b>Taxable Value:</b> ₹' . $data['taxable_value'] . '</p>' : '') .
          ($data['place_of_supply'] ? '<p><b>Place of Supply:</b> ' . $data['place_of_supply'] . '</p>' : '') .
        '</div>
      </div>',
    ];

    // Try Another Calculation link
    $hsn_fee_url = [
      '#markup' => '<p class="hsn-fee-url"><a href="/hsn-gst-calculator">Try Another Calculation</a></p>',
    ];

    // HSN GST Breakdown header
    $table_html = [
      '#markup' => '<h2 class="table-header">HSN GST Breakdown</h2>',
    ];

    // Note
    $footer_html = [
      '#markup' => '<p class="custom-note"><i><b>Note</b> This calculation is an approximation and not an exact figure.</i></p>',
    ];

    // Marketing footer
    $footer_content = [
      '#markup' => '<p>Want to optimize marketplace marketing, simplify product listing, and ensure accurate payment reconciliation?<br>Ginesys helps you boost efficiency and prevent losses today!</p>
        <p class="ask-demo-fee-url"><a href="/ask-for-demo">Yes, I&rsquo;m Interested</a></p>',
    ];

    // Table rows - only your 6 fields
    $rows = [
      [$this->t('HSN Code'), $data['hsn'] ?? '—'],
      [$this->t('Product Name'), $data['description'] ?? '—'],
      [$this->t('Taxable Value'), $data['taxable_value'] ?? '—'],

      [$this->t('SGST ') . ($data['sgst_rate'] ?? 'N/A'), '₹' . ($data['sgst_amount'] ?? 'N/A')],
      // [$this->t('SGST'), $data['sgst_rate'] ?? 'N/A'],
      // [$this->t('SGST Amount'), $data['sgst_amount'] ?? 'N/A'],

      
      [$this->t('CGST ') . ($data['cgst_rate'] ?? 'N/A'), '₹' . ($data['cgst_amount'] ?? 'N/A')],
      // [$this->t('CGST'), $data['cgst_rate'] ?? 'N/A'],
      // [$this->t('CGST Amount'), $data['cgst_amount'] ?? 'N/A'],

      [$this->t('IGST ') . ($data['igst_rate'] ?? 'N/A'), '₹' . ($data['igst_amount'] ?? 'N/A')],
      // [$this->t('IGST'), $data['igst_rate'] ?? 'N/A'],
      // [$this->t('IGST Amount'), $data['igst_amount'] ?? 'N/A'],
      
    ];

    if ($data['igst_rate'] !== 'N/A') {
      $rows[] = [$this->t('IGST ') . ($data['igst_rate'] ?? 'N/A'), '₹' . ($data['igst_amount'] ?? 'N/A')];
    }

    $rows[] = [$this->t('Place of supply - ') . ($data['place_of_supply'] ?? 'N/A'), '₹' . ($data['place_of_supply_amount'] ?? 'N/A')];
          // [$this->t('Place of supply'), $data['place_of_supply'] ?? 'N/A'],
          // [$this->t('Supply Fee'), $data['place_of_supply_amount'] ?? 'N/A'],

    $rows[] = [$this->t('Totel Tax'),'₹' . $data['total_tax'] ?? '—'];
          // [$this->t('Totel Tax'), $data['total_tax'] ?? '—'],

    $rows[] = [$this->t('Totel Amount'),'₹' . $data['total_amount'] ?? '—'];

    // The table
    $table = [
      '#type' => 'table',
      '#header' => [$this->t('Details'), $this->t('Value')],
      '#rows' => $rows,
      '#attributes' => ['class' => ['gst-result-table']],
    ];

    // Exact same layout as seller_calculation
    $final_html = [
      '#type' => 'container',
      '#attributes' => ['class' => ['container']],

      'header' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['row']],
        'header_content' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12']],
        ],
      ],

      'content' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['row', 'hsn-thankyou']],

        'left_column' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'col-md-4', 'user-submitted-info']],
          'content_markup' => $html_content,
        ],

        'right_column' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'col-md-8', 'hsn-fee-breakdown']],
          'table_header' => $table_html,
          'table' => $table,
        ],
      ],

      'footer' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['row']],

        'left_column' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'col-md-4']],
          'hns_fee_url' => $hsn_fee_url,
        ],

        'right_column' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'col-md-8']],
          'footer' => $footer_html,
        ],
      ],

      'new_footer' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['thankyou-new-footer-content']],
        'new_footer' => $footer_content,
      ],
    ];

    // Return directly — no #children
    return $final_html + ['#cache' => ['max-age' => 0]];
  }
}