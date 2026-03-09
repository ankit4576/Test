<?php

namespace Drupal\hsn_calculator\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\hsn_calculator\Service\HsnDataService;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\ReplaceCommand;

class HsnCalculatorForm extends FormBase {

  protected HsnDataService $hsnService;

  public function __construct(HsnDataService $hsn_service) {
    $this->hsnService = $hsn_service;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('hsn_calculator.data_service')
    );
  }

  public function getFormId() {
    return 'hsn_calculator_form';
  }

  /* ================= BUILD FORM ================= */

  public function buildForm(array $form, FormStateInterface $form_state) {

    $form['#attributes']['class'][] = 'hsn-calculator-form';
    $form['#prefix'] = '<div id="hsn-form-wrapper">';
    $form['#suffix'] = '</div>';

    $form['#attached']['library'][] = 'hsn_calculator/hsn_calculator.styles';
    $form['#attached']['library'][] = 'hsn_calculator/hsn_calculator.dialog';

    $mode = $form_state->getValue('search_mode') ?? 'hsn';

    // Get HSN based on mode
    $hsn = NULL;

    if ($mode === 'hsn') {
      $hsn = $form_state->getValue('hsn_code');
    }
    else {
      $description = $form_state->getValue('product_name');
      if ($description) {
        // find HSN from description
        foreach ($this->hsnService->searchByDescription($description) as $item) {
          if ($item['value'] === $description) {
            preg_match('/HSN (\d+)/', $item['label'], $m);
            $hsn = $m[1] ?? NULL;
            break;
          }
        }
      }
    }

    $info = $hsn ? $this->hsnService->getHsnInfo($hsn) : NULL;

    /* ================= SEARCH MODE ================= */

    $form['search_mode'] = [
      '#type' => 'radios',
      '#title' => $this->t('Search using'),
      '#options' => [
        'hsn' => $this->t('HSN Code'),
        'description' => $this->t('Product'),
      ],
      '#default_value' => $mode,
      '#ajax' => [
        'callback' => '::rebuildForm',
        'wrapper' => 'hsn-form-wrapper',
      ],
      '#limit_validation_errors' => [],
      '#attributes' => [
        'class' => ['search-by-field'],
      ],
    ];

    $form['search_wrapper'] = [
      '#type' => 'container',
      '#attributes' => ['id' => 'search-wrapper'],
    ];

    $form['search_wrapper']['content'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['whole-section-wrapper', 'row']],
    ];

    // Left Column
    $form['search_wrapper']['content']['left'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['inner-section-first', 'col-sm-6']],
    ];

    if ($mode === 'hsn') {
      $form['search_wrapper']['content']['left']['hsn_code'] = [
        '#type' => 'textfield',
        '#title' => $this->t('HSN Code:'),
        '#maxlength' => 1000,
        '#autocomplete_route_name' => 'hsn_calculator.autocomplete',
        '#default_value' => $hsn ?? '',
        '#required' => TRUE,
        '#attributes' => [
          'class' => ['hsn-autocomplete-field', 'hsn-autocomplete-hsn'],
        ],
        '#ajax' => [
          'callback' => '::rebuildForm',
          'event' => 'autocompleteclose',
          'wrapper' => 'hsn-form-wrapper',
        ],
      ];

      $form['search_wrapper']['content']['left']['product_name'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Product:'),
        '#default_value' => $info['description'] ?? '',
        '#disabled' => TRUE,
      ];
    }
    else {
      $form['search_wrapper']['content']['left']['product_name'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Product:'),
        '#maxlength' => 1000,
        '#autocomplete_route_name' => 'hsn_calculator.description_autocomplete',
        '#default_value' => $info['description'] ?? '',
        '#required' => TRUE,
        '#attributes' => [
          'class' => ['hsn-autocomplete-field', 'hsn-autocomplete-description'],
        ],
        '#ajax' => [
          'callback' => '::rebuildForm',
          'event' => 'autocompleteclose',
          'wrapper' => 'hsn-form-wrapper',
        ],
      ];

      $form['search_wrapper']['content']['left']['hsn_code'] = [
        '#type' => 'textfield',
        '#title' => $this->t('HSN Code:'),
        '#default_value' => $hsn ?? '',
        '#disabled' => TRUE,
      ];
    }

    $form['search_wrapper']['content']['left']['gst_rate'] = [
      '#type' => 'textfield',
      '#title' => $this->t('GST Rate'),
      '#default_value' => $info ? $info['igst'] . '%' : '',
      '#disabled' => TRUE,
    ];

    // Right Column
    $form['search_wrapper']['content']['right'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['inner-section-second', 'col-sm-6']],
    ];

    $form['search_wrapper']['content']['right']['taxable_value'] = [
      '#type' => 'number',
      '#title' => $this->t('Taxable Value:'),
      '#step' => '0.01',
      '#required' => TRUE,
    ];

    $form['search_wrapper']['content']['right']['place_of_supply'] = [
      '#type' => 'select',
      '#title' => $this->t('Place of Supply:'),
      '#options' => [
        '' => $this->t('- Select -'),
        'local' => $this->t('Local'),
        'inter_state' => $this->t('Inter-State'),
      ],
      '#required' => TRUE,
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Calculate'),
    ];

    return $form;
  }

  /* ================= AJAX ================= */

  public function rebuildForm(array &$form, FormStateInterface $form_state) {
    // Clean any accidental output buffer (like Twig debug comments) 
    // to prevent valid JSON from breaking.
    if (ob_get_level()) {
      ob_end_clean();
    }

    try {
      $response = new AjaxResponse();
      $response->addCommand(new ReplaceCommand('#hsn-form-wrapper', $form));
      return $response;
    } 
    catch (\Exception $e) {
      \Drupal::logger('hsn_calculator')->error('AJAX Error: ' . $e->getMessage());
      return $form;
    }
  }

  /* ================= VALIDATION ================= */

  public function validateForm(array &$form, FormStateInterface $form_state) {
    // Only validate if the submit button was clicked
    $trigger = $form_state->getTriggeringElement();
    if ($trigger && end($trigger['#parents']) === 'submit') {
      if (
        !$form_state->getValue('hsn_code') &&
        !$form_state->getValue('product_name')
      ) {
        $form_state->setErrorByName(
          'hsn_code',
          $this->t('Please select a value from the suggestions.')
        );
      }
    }
  }

  /* ================= SUBMIT ================= */

  public function submitForm(array &$form, FormStateInterface $form_state) {
    // ✅ Session initialized
    $session = \Drupal::service('session');

    $hsn = $form_state->getValue('hsn_code');

    $info = $this->hsnService->getHsnInfo($hsn);
    // ✅ Safety check
    if (!$info) {
      $this->messenger()->addError($this->t('Invalid HSN selected.'));
      return;
    }

    // ✅ Correct field name
    $product_name = $form_state->getValue('product_name');

    $taxable = (float) $form_state->getValue('taxable_value');
    $place = $form_state->getValue('place_of_supply');

    // ✅ ALWAYS initialize variables
    $cgst = 0;
    $sgst = 0;
    $igst = 0;

    $cgst_rate = '0%';
    $sgst_rate = '0%';
    $igst_rate = '0%';

    $total_gst = ($taxable * $info['igst']) / 100;

    if ($place === 'local') {
      $cgst_rate = ($info['igst'] / 2) . '%';
      $sgst_rate = ($info['igst'] / 2) . '%';

      $cgst = $total_gst / 2;
      $sgst = $total_gst / 2;
      $igst = 0;
    }
    else {
      $igst_rate = $info['igst'] . '%';      
      $igst = $total_gst;
      $cgst = $sgst = 0;
    }

    $session->set('hsn_calculation_result', [
      'hsn' => $hsn,
      'product_name' => $product_name,      
      'place_of_supply' => $place === 'local' ? 'Local' : 'Inter-state',
      'taxable_value' => number_format($taxable, 2),

      'cgst_rate' => $cgst_rate,
      'cgst_amount' => number_format($cgst, 2),

      'sgst_rate' => $sgst_rate,
      'sgst_amount' => number_format($sgst, 2),

      'igst_rate' => $igst_rate,
      'igst_amount' => number_format($igst, 2),

      'total_tax' => number_format($total_gst, 2),
      'total_amount' => number_format($taxable + $total_gst, 2),
    ]);

    $time = $session->get('hsn_lead_popup_time');

    $form_state->setRedirect(
      ($time && time() - $time < 3600)
        ? 'hsn_calculator.thankyou'
        : 'hsn_calculator.lead_popup'
    );
  }

}
