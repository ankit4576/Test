<?php

namespace Drupal\retail_mrp_calculator\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

class RetailMrpCalculatorForm extends FormBase {

  public function getFormId() {
    return 'retail_mrp_calculator_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {

    $form['#attached']['library'][] = 'retail_mrp_calculator/retail_mrp.styles';

    $form['form_section_1'] = [
      '#markup' => '<div class="retail-calclulator-form">',
    ];

    $form['cost_price'] = [
      '#type' => 'number',
      '#title' => $this->t('Cost Price:'),
      '#required' => TRUE,
      '#step' => '0.01',
      '#attributes' => ['placeholder' => $this->t('e.g. 1000')],
      '#description' => $this->t('Enter the cost price of the product'),
    ];

    $form['markup'] = [
      '#type' => 'number',
      '#title' => $this->t('Markup Percentage (%):'),
      '#required' => TRUE,
      '#step' => '0.01',
      '#attributes' => ['placeholder' => $this->t('e.g. 10')],
      '#description' => $this->t('Specify the markup percentage you want to apply'),
    ];

    $form['gst'] = [
    '#type' => 'radios',
    '#title' => $this->t('Include GST?'),
    '#options' => [
      1 => $this->t('Yes'),
      0 => $this->t('No'),
      ],
      '#default_value' => 0,
      '#attributes' => [
        'class' => ['include-gst'],
      ],
    ];

    $form['gst_rate'] = [
      '#type' => 'select',
      '#title' => $this->t('Select GST Rate (%)'),
      '#options' => [
        '2' => $this->t('2%'),
        '5' => $this->t('5%'),
        '10' => $this->t('10%'),
        '18' => $this->t('18%'),
      ],
      '#default_value' => '18',
      '#states' => [
        'visible' => [
          ':input[name="gst"]' => ['value' => '1'],
        ],
        'required' => [
          ':input[name="gst"]' => ['value' => '1'],
        ],
      ],
      '#attributes' => [
        'class' => ['gst-rates'],
      ],
    ];

    $form['discount'] = [
      '#type' => 'number',
      '#title' => $this->t('Discount % (Optional):'),
      '#step' => '0.01',
      '#attributes' => ['placeholder' => $this->t('e.g. 10')],
      '#description' => $this->t('Enter applicable discount to assess post-discount profitability'),
    ];



$form['form_section_1_close'] = [
'#markup' => '</div>',
];
$form['form_section_2'] = [
'#markup' => '<div class="retail-calclulator-form-submit-btn">',
];

 $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Calculate'),
    ];
        $form['form_section_2_close'] = [
        '#markup' => '</div>',
        ];

    return $form;
  }

public function submitForm(array &$form, FormStateInterface $form_state) {

  // ✅ Init session
  $session = \Drupal::service('session');

  $cost = (float) $form_state->getValue('cost_price');
  $markup = (float) $form_state->getValue('markup');
  $gst = (int) $form_state->getValue('gst');
  $gst_rate = (float) $form_state->getValue('gst_rate');

  $discount = $form_state->getValue('discount');
  $discount = is_numeric($discount) ? (float) $discount : 0;

  // Base MRP
  $mrp = $cost + ($cost * $markup / 100);

  // GST
  if ($gst === 1) {
    $mrp += ($mrp * $gst_rate / 100);
  }

  // Discount
  $final_price = $mrp - ($mrp * $discount / 100);

  // Profit
  $profit = $final_price - $cost;
  $margin = ($final_price > 0) ? ($profit / $final_price) * 100 : 0;

  // ✅ Store calculation in session
  $session->set('retail_mrp_calculation_result', [
    'cost_price' => number_format($cost, 2),
    'markup' => number_format($markup, 2) . '%',
    'gst_applied' => $gst === 1 ? 'Yes (' . $gst_rate . '%)' : 'No',
    'discount' => number_format($discount, 2) . '%',
    'mrp' => number_format($mrp, 2),
    'final_price' => number_format($final_price, 2),
    'profit' => number_format($profit, 2),
    'margin' => number_format($margin, 2),
  ]);

  $time = $session->get('retail_lead_popup_time');

  // $form_state->setRedirect(
  //   ($time && time() - $time < 3600)
  //     ? 'retail_mrp_calculator.thankyou'
  //     : 'retail_mrp_calculator.lead_popup'
  // );

  if ($time && time() - $time < 3600) {
    $form_state->setRedirectUrl(
      Url::fromUri('internal:/retail-mrp-calculator/thankyou')
    );
  }
  else {
    $form_state->setRedirect('retail_mrp_calculator.lead_popup');
  }

}


}
