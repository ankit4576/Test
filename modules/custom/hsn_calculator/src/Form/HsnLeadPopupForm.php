<?php

namespace Drupal\hsn_calculator\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

class HsnLeadPopupForm extends FormBase {

  public function getFormId() {
    return 'hsn_lead_popup_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['#attached']['library'][] = 'hsn_calculator/hsn_calculator.styles';
    $form['#attached']['library'][] = 'hsn_calculator/hsn_calculator.dialog';

    // Popup wrapper
    $form['#prefix'] = '<div class="modal-overlay"><div class="modal-content">';
    $form['#suffix'] = '</div></div>';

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
      '#required' => False,
    ];

    // Privacy Policy Checkbox with clickable link
    // CHANGE 999 TO YOUR ACTUAL PRIVACY POLICY NODE ID
    // $privacy_url = Url::fromRoute('entity.node.canonical', ['node' => 1068]);
    // $privacy_link = \Drupal::l($this->t('Privacy Policy'), $privacy_url);

    $form['privacy_policy'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('I agree to the privacy policy.'),
      '#description' => $this->t('I agree to the terms and conditions and consent to the use of my data for marketing purposes as outlined in the <a target="_blank" href="/privacy-policy">Privacy Policy</a>.'),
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
    // $form_state->setRedirectUrl(Url::fromRoute('hsn_calculator.form'));
    $form_state->setRedirectUrl(Url::fromUri('internal:/hsn-gst-calculator'));
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {

    $session = \Drupal::service('session');
    $current_time = time();

    // 1. Save popup submission time (1-hour rule)
    $session->set('hsn_lead_popup_submitted', TRUE);
    $session->set('hsn_lead_popup_time', $current_time);

    // 2. Collect lead data
    $name   = $form_state->getValue('name');
    $email  = $form_state->getValue('email');
    $mobile = $form_state->getValue('mobile');
    $company = $form_state->getValue('company');
    $privacy_consent = (int) $form_state->getValue('privacy_policy'); // 1 = agreed, 0 = not (but required so always 1)

    // 3. Save lead to DB (including privacy consent)
    \Drupal::database()->insert('hsn_leads')
      ->fields([
        'name' => $name,
        'email' => $email,
        'mobile' => $mobile,
        'company' => $company,
        'privacy_consent' => $privacy_consent,
        'created' => $current_time,
      ])
      ->execute();

    $lead_id = \Drupal::database()->lastInsertId();

    // 4. Store UTM data
    if (function_exists('hsn_calculator_store_utm_data')) {
      hsn_calculator_store_utm_data($lead_id);
    }

    // 5. Build UTM summary
    $utm_data = function_exists('hsn_calculator_get_utm_data') ? hsn_calculator_get_utm_data() : [];

    $utm_text = "\nUTM Tracking Details\n-------------------\n";
    if (!empty($utm_data)) {
      foreach ($utm_data as $key => $value) {
        $utm_text .= strtoupper(str_replace('_', ' ', $key)) . " : " . $value . "\n";
      }
      $utm_text .= "\nUTM Stored in DB : YES\n";
    } else {
      $utm_text .= "No UTM data found\nUTM Stored in DB : NO\n";
    }

    // $utm_text .= "Captured At : " . \Drupal::service('date.formatter') ->format($current_time, 'custom', 'd M Y, H:i') . "\n";
    // $utm_text .= "Submission ID : " . $lead_id . "\n";

    // 6. Get calculation result
    $calc = $session->get('hsn_calculation_result', []);

    // 7. Mail manager
    $mailManager = \Drupal::service('plugin.manager.mail');
    $module = 'hsn_calculator';
    $key = 'form_submission';
    $langcode = \Drupal::currentUser()->getPreferredLangcode();

    /* ================= USER EMAIL ================= */

    $user_message  = "Dear $name,\n\n";
    $user_message .= "Thank you for using the GST Calculator.\n\n";
    $user_message .= "HSN Code     : " . ($calc['hsn'] ?? '—') . "\n";
    $user_message .= "Product      : " . ($calc['product_name'] ?? '—') . "\n";
    $user_message .= "Taxable Value: " . ($calc['taxable_value'] ?? '—') . "\n";
    $user_message .= "Place of Supply : " . ($calc['place_of_supply'] ?? '—') . "\n";
    if (($calc['place_of_supply'] ?? '') === 'Local') {
      $user_message .= "CGST (" . $calc['cgst_rate'] . ") : " . $calc['cgst_amount'] . "\n";
      $user_message .= "SGST (" . $calc['sgst_rate'] . ") : " . $calc['sgst_amount'] . "\n";
    }
    
    if (($calc['place_of_supply'] ?? '') === 'Inter-state') {
      $user_message .= "IGST (" . $calc['igst_rate'] . ") : " . $calc['igst_amount'] . "\n";
    }
    $user_message .= "Total Amount : " . ($calc['total_amount'] ?? '—') . "\n\n";
    $user_message .= "Regards,\nGinesys Team";

    $params = [
      'subject' => 'Ginesys - GST Calculator',
      'message' => $user_message,
    ];

    $mailManager->mail($module, $key, $email, $langcode, $params, NULL, TRUE);

    /* ================= ADMIN EMAIL ================= */

    $admin_message  = "Submitted on: " . \Drupal::service('date.formatter')
      ->format($current_time, 'custom', 'D, d M Y H:i') . "\n";    
    $admin_message .= "Submission ID : $lead_id\n\n";

    $admin_message .= "Submitted by:\n";
    $admin_message .= "Name   : $name\n";
    $admin_message .= "Email  : $email\n";
    $admin_message .= "Mobile : $mobile\n";
    $admin_message .= "Company : $company\n\n";

    $admin_message .= "GST calculation details:-\n";
    $admin_message .= "HSN Code        : " . ($calc['hsn'] ?? '—') . "\n";
    $admin_message .= "Product         : " . ($calc['product_name'] ?? '—') . "\n";
    $admin_message .= "Taxable Value   : " . ($calc['taxable_value'] ?? '—') . "\n";
    
    if (($calc['place_of_supply'] ?? '') === 'Local') {
      $admin_message .= "CGST (" . $calc['cgst_rate'] . ") : " . $calc['cgst_amount'] . "\n";
      $admin_message .= "SGST (" . $calc['sgst_rate'] . ") : " . $calc['sgst_amount'] . "\n";
    }
    
    if (($calc['place_of_supply'] ?? '') === 'Inter-state') {
      $admin_message .= "IGST (" . $calc['igst_rate'] . ") : " . $calc['igst_amount'] . "\n";
    }
    
    $admin_message .= "Place of Supply : " . ($calc['place_of_supply'] ?? '—') . "\n";
    $admin_message .= "Total Tax    : " . ($calc['total_tax'] ?? '—') . "\n";
    $admin_message .= "Total Amount : " . ($calc['total_amount'] ?? '—') . "\n\n";
    $admin_message .= $utm_text;

    $params['subject'] = 'Webform submission GST Calculator';
    $params['message'] = $admin_message;

    $mailManager->mail(
      $module,
      $key,
      implode(',', ['sales@gsl.in','bikram.r@ginesys.in']),
      $langcode,
      $params,
      NULL,
      TRUE
    );
    // 10. Success message and redirect
    $this->messenger()->addStatus($this->t('Thank you!'));
    $form_state->setRedirectUrl(Url::fromUri('internal:/hsn-gst-calculator/thankyou'));
  }
}