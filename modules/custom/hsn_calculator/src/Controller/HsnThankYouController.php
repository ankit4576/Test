<?php

namespace Drupal\hsn_calculator\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;

/**
 * Controller for the HSN Thank You page.
 */
class HsnThankYouController extends ControllerBase {

  /**
   * Renders the thank you page content.
   */
  public function content() {
    // Get the session service directly.
    $session = \Drupal::service('session');
    $data = $session->get('hsn_calculation_result');

    if (empty($data)) {
      return [
        '#markup' => '<div class="no-calculation-data">' . $this->t('No calculation data found.') . '</div>',
      ];
    }

    // User Submitted Info markup.
    $html_content = [
      '#markup' => '<div class="user-submitted-inner-wrapper">
        <div class="user-submitted-inner">
          <h2 class="user-info">' . $this->t('User Submitted Info') . '</h2>' .
          (!empty($data['hsn']) ? '<p><b>' . $this->t('HSN Code:') . '</b> ' . $data['hsn'] . '</p>' : '') .
          (!empty($data['product_name']) ? '<p><b>' . $this->t('Product:') . '</b> ' . $data['product_name'] . '</p>' : '') .
          (!empty($data['place_of_supply']) ? '<p><b>' . $this->t('Place of Supply:') . '</b> ' . $data['place_of_supply'] . '</p>' : '') .
        '</div>
      </div>',
    ];

    $hsn_fee_url = [
      '#markup' => '<p class="hsn-fee-url"><a href="/hsn-gst-calculator">' . $this->t('Try Another Calculation') . '</a></p>',
    ];

    $table_html = [
      '#markup' => '<h2 class="table-header">' . $this->t('HSN GST Breakdown') . '</h2>',
    ];

    $footer_html = [
      '#markup' => '
      <div class="notes-section">
        <div class="notes-left"><p><i><b>' . $this->t('Note:') . '</b></i></p></div>
        <div class="notes-right">
          <ul>
            <li><i>' . $this->t('This calculation is an approximation and not an exact figure.') . '</i></li>
            <li><i>' . $this->t('The HSN codes, associated product descriptions, and applicable GST rates have been sourced from the CBIC website.') . '</i></li>
          </ul>
        </div>
      </div>',
    ];

    $marketing_footer = [
      '#markup' => '
      <div class="notes-section">
        <div class="notes-left"><p><i><b>' . $this->t('Disclaimer:') . '</b></i></p></div>
        <div class="notes-right">
          <ul>
            <li><i>' . $this->t('This GST calculator is provided for informational purposes only.') . '</i></li>
          </ul>
        </div>
      </div>',
    ];

    // Build the results table rows.
    $rows = [
      [$this->t('Taxable Value'), '₹' . ($data['taxable_value'] ?? '0.00')],
    ];

    if (($data['place_of_supply'] ?? '') === 'Local') {
      $rows[] = [Markup::create('SGST (<i>' . ($data['sgst_rate'] ?? '0%') . '</i>)'), '₹' . ($data['sgst_amount'] ?? '0.00')];
      $rows[] = [Markup::create('CGST (<i>' . ($data['cgst_rate'] ?? '0%') . '</i>)'), '₹' . ($data['cgst_amount'] ?? '0.00')];
    }
    else {
      $rows[] = [Markup::create('IGST (<i>' . ($data['igst_rate'] ?? '0%') . '</i>)'), '₹' . ($data['igst_amount'] ?? '0.00')];
    }

    $rows[] = [$this->t('Total Tax'), '₹' . ($data['total_tax'] ?? '0.00')];
    $rows[] = [$this->t('Total Amount'), '₹' . ($data['total_amount'] ?? '0.00')];

    $table = [
      '#type' => 'table',
      '#header' => [$this->t('Details'), $this->t('Value')],
      '#rows' => $rows,
      '#attributes' => ['class' => ['gst-result-table']],
    ];

    return [
      '#type' => 'container',
      '#attributes' => ['class' => ['container']],
      'content' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['row', 'hsn-thankyou']],
        'left' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'col-md-4', 'user-submitted-info']],
          'markup' => $html_content,
        ],
        'right' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'col-md-8', 'hsn-fee-breakdown']],
          'title' => $table_html,
          'table' => $table,
        ],
      ],
      'footer_links' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['row']],
        'cta' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['col-sm-12', 'another-calculation-cta']],
          'link' => $hsn_fee_url,
        ],
      ],
      'notes' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['gst-calculator-thankyou-notes']],
        'footer' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['note-section']],
          'markup' => $footer_html,
        ],
      ],
      'disclaimer' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['gst-calculator-thankyou']],
        'markup' => $marketing_footer,
      ],
      '#attached' => [
        'library' => ['hsn_calculator/hsn_calculator.styles'],
      ],
      '#cache' => [
        'max-age' => 0,
      ],
    ];
  }

}