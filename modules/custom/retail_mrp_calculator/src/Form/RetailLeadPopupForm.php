<?php

namespace Drupal\retail_mrp_calculator\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

class RetailLeadPopupForm extends FormBase {

  public function getFormId() {
    return 'retail_lead_popup_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {

    // Attach same modal libraries (adjust if needed)
      $form['#attached']['library'][] = 'retail_mrp_calculator/retail_mrp.styles';

    // Modal wrapper
    $form['#prefix'] = '<div class="modal-overlay"><div class="modal-content">';
    $form['#suffix'] = '</div></div>';

    // Safety check: ensure tables exist.
    $database = \Drupal::database();
    $schema_manager = $database->schema();
    $tables = ['retail_mrp_leads', 'retail_mrp_utm_tracker'];
    
    foreach ($tables as $table) {
      if (!$schema_manager->tableExists($table)) {
        module_load_include('install', 'retail_mrp_calculator');
        if (function_exists('retail_mrp_calculator_schema')) {
          $schema = retail_mrp_calculator_schema();
          if (isset($schema[$table])) {
            $schema_manager->createTable($table, $schema[$table]);
          }
        }
      }
    }

    $form['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Name:'),
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email:'),
      '#required' => TRUE,
    ];

    $form['mobile'] = [
      '#type' => 'tel',
      '#title' => $this->t('Mobile Number:'),
      '#required' => TRUE,
      '#attributes' => [
        'maxlength' => 10,
        'pattern' => '[6-9][0-9]{9}',
      ],
    ];

    $form['company'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Company:'),
      '#required' => FALSE,
    ];

    $form['privacy_policy'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('I agree to the privacy policy.'),
      '#description' => $this->t(
        'I agree to the terms and conditions and consent to the use of my data for marketing purposes as outlined in the <a target="_blank" href="/privacy-policy">Privacy Policy</a>.'
      ),
      '#required' => TRUE,
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
      '#button_type' => 'primary',
    ];

    $form['actions']['cancel'] = [
      '#type' => 'submit',
      '#value' => $this->t('X'),
      '#submit' => ['::cancelSubmit'],
      '#limit_validation_errors' => [],
    ];

    return $form;
  }

  public function cancelSubmit(array &$form, FormStateInterface $form_state) {
    $form_state->setRedirectUrl(Url::fromUri('internal:/retail-mrp-calculator'));
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {

    $session = \Drupal::service('session');
    $current_time = time();

    /* ================= SESSION (1-HOUR RULE) ================= */

    $session->set('retail_lead_popup_submitted', TRUE);
    $session->set('retail_lead_popup_time', $current_time);

    /* ================= COLLECT LEAD ================= */

    $name    = $form_state->getValue('name');
    $email   = $form_state->getValue('email');
    $mobile  = $form_state->getValue('mobile');
    $company = $form_state->getValue('company');
    $privacy = (int) $form_state->getValue('privacy_policy');

    /* ================= SAVE LEAD ================= */

    \Drupal::database()->insert('retail_mrp_leads')
      ->fields([
        'name' => $name,
        'email' => $email,
        'mobile' => $mobile,
        'company' => $company,
        'privacy_consent' => $privacy,
        'created' => $current_time,
      ])
      ->execute();

    $lead_id = \Drupal::database()->lastInsertId();

    /* ================= UTM STORAGE ================= */

    if (function_exists('retail_mrp_calculator_store_utm_data')) {
      retail_mrp_calculator_store_utm_data($lead_id);
    }

    $utm_data = function_exists('retail_mrp_calculator_get_utm_data')
      ? retail_mrp_calculator_get_utm_data()
      : [];

    $utm_text = "\nUTM Tracking Details\n-------------------\n";
    if (!empty($utm_data)) {
      foreach ($utm_data as $key => $value) {
        $utm_text .= strtoupper(str_replace('_', ' ', $key)) . " : " . $value . "\n";
      }
      $utm_text .= "\nUTM Stored in DB : YES\n";
    } else {
      $utm_text .= "No UTM data found\nUTM Stored in DB : NO\n";
    }

    /* ================= CALCULATION DATA ================= */

    $calc = $session->get('retail_mrp_calculation_result', []);

    /* ================= MAIL MANAGER ================= */

    $mailManager = \Drupal::service('plugin.manager.mail');
    $module = 'retail_mrp_calculator';
    $key = 'form_submission';
    $langcode = \Drupal::currentUser()->getPreferredLangcode();

    /* ================= USER EMAIL ================= */

    $user_message  = "Dear $name,\n\n";
    $user_message .= "Thank you for using the Retail MRP Calculator.\n\n";
    $user_message .= "Cost Price   : ₹" . ($calc['cost_price'] ?? '—') . "\n";
    $user_message .= "Markup       : " . ($calc['markup'] ?? '—') . "\n";
    $user_message .= "GST Applied  : " . ($calc['gst_applied'] ?? '—') . "\n";
    $user_message .= "Discount     : " . ($calc['discount'] ?? '—') . "\n";
    $user_message .= "MRP          : ₹" . ($calc['mrp'] ?? '—') . "\n";
    $user_message .= "Final Price  : ₹" . ($calc['final_price'] ?? '—') . "\n";
    $user_message .= "Profit       : ₹" . ($calc['profit'] ?? '—') . "\n";
    $user_message .= "Margin       : " . ($calc['margin'] ?? '—') . "%\n\n";
    $user_message .= "Regards,\nGinesys Team";

    $params = [
      'subject' => 'Ginesys – Retail MRP Calculator',
      'message' => $user_message,
    ];

    $mailManager->mail($module, $key, $email, $langcode, $params, NULL, TRUE);

    /* ================= ADMIN EMAIL ================= */

    $admin_message  = "Submitted on: " . \Drupal::service('date.formatter')
      ->format($current_time, 'custom', 'D, d M Y H:i') . "\n";
    $admin_message .= "Lead ID : $lead_id\n\n";

    $admin_message .= "Lead Details:\n";
    $admin_message .= "Name    : $name\n";
    $admin_message .= "Email   : $email\n";
    $admin_message .= "Mobile  : $mobile\n";
    $admin_message .= "Company : $company\n\n";

    $admin_message .= "Retail MRP Calculation:\n";
    $admin_message .= "Cost Price  : ₹" . ($calc['cost_price'] ?? '—') . "\n";
    $admin_message .= "Markup      : " . ($calc['markup'] ?? '—') . "\n";
    $admin_message .= "GST Applied : " . ($calc['gst_applied'] ?? '—') . "\n";
    $admin_message .= "Discount    : " . ($calc['discount'] ?? '—') . "\n";
    $admin_message .= "MRP         : ₹" . ($calc['mrp'] ?? '—') . "\n";
    $admin_message .= "Final Price : ₹" . ($calc['final_price'] ?? '—') . "\n";
    $admin_message .= "Profit      : ₹" . ($calc['profit'] ?? '—') . "\n";
    $admin_message .= "Margin      : " . ($calc['margin'] ?? '—') . "%\n\n";
    $admin_message .= $utm_text;

    $params['subject'] = 'Webform submission – Retail MRP Calculator';
    $params['message'] = $admin_message;

    $mailManager->mail(
      $module,
      $key,
      implode(',', ['ankit@blufig.digital']),
      $langcode,
      $params,
      NULL,
      TRUE
    );

    /* ================= REDIRECT ================= */


      $this->messenger()->addStatus($this->t('Thank you!'));
      $form_state->setRedirectUrl(Url::fromUri('internal:/retail-mrp-calculator/thankyou'));
  }
}
