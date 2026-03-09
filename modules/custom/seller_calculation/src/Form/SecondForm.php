<?php

namespace Drupal\seller_calculation\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\OpenModalDialogCommand;

class SecondForm extends FormBase {

    public function getFormId() {
      return 'seller_calculation_second_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state) {

      $form['#prefix'] = '<div class="modal-overlay"><div class="modal-content">';
      // $form['#suffix'] = '<button type="button" class="modal-close">×</button></div></div>';
      $form['#suffix'] = '</div></div>';

      $form['second_form_section_1'] = [
        '#markup' => '<div class="second-form-section-wrapper">',
      ];
            
      $form['name'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Full Name:'),
        '#default_value' => $form_state->getValue('name', ''),
        '#required' => TRUE,
      ];

      $form['email'] = array(
        '#type' => 'email',
        '#title' => t('Enter Email ID:'),
        '#default_value' => $form_state->getValue('email', ''),
        '#required' => TRUE,
      );
      $form['#validate'][] = '::validateEmailAddress';

      $form['phone'] = [
        '#type' => 'tel',
        '#title' => $this->t('Phone Number:'),
        '#required' => TRUE, 
        '#attributes' => [
          'maxlength' => 10, // Enforce max length on frontend
          'pattern' => '[0-9]{10}', // Enforce 10-digit number pattern
        ],
      ];
      
       $form['#validate'][] = '::validatePhoneNumber';

      $form['privacy_policy'] = [
        '#type' => 'checkbox',
        '#title' => $this->t('I agree to the privacy policy'),
        '#description' => $this->t('I agree to the terms and conditions and consent to the use of my data for marketing purposes as outlined in the Privacy Policy.'),
        '#required' => TRUE,
      ];

      $form['second_form_button_section_1'] = [
          '#markup' => '<div class="second-form-button-section">',
      ];
        
      $form['actions']['submit'] = [
        '#type' => 'submit',
        '#value' => $this->t('Submit'),
      ];

      $form['actions']['back'] = [
        '#type' => 'button',
        '#value' => $this->t('Close'),
        '#attributes' => [
          'class' => ['pop-up-back-button'],
          'onclick' => 'window.location.href = "/seller-fee-calculation"; return false;',  
          ],
      ];


      $form['second_form_button_section_2'] = [
          '#markup' => '</div>',
      ];

      $form['second_form_section_2'] = [
          '#markup' => '</div>',
        ];
      return $form;
    }
    
    public function validateEmailAddress(array &$form, FormStateInterface $form_state) {
      $email = strtolower(trim($form_state->getValue('email')));

      // Blocked emails list
      $blocked_emails = [
        'vinodhansrajsathwara@gmail.com',
        'atul.shekhar@hotmail.com',
      ];

      // Standard email format + blocking specific emails
      if (!filter_var($email, FILTER_VALIDATE_EMAIL) || in_array($email, $blocked_emails)) {
        $form_state->setErrorByName('email', $this->t('Please enter a valid email address. This email is not allowed.'));
      }
    }

    public function validatePhoneNumber(array &$form, FormStateInterface $form_state) {
      $phone = $form_state->getValue('phone');
  
      // if (!preg_match('/^\d{10}$/', $phone)) {
      if (!preg_match('/^(?!9116895460$)[6-9][0-9]{9}$/', $phone)) {
          $form_state->setErrorByName('phone', $this->t('The phone number must be exactly 10 digits.'));
      }
    }

    public function submitForm(array &$form, FormStateInterface $form_state) {
      $session = \Drupal::service('session');

      // Set session variable to track Form 2 submission and store current timestamp
      $current_time = time();
      $session->set('seller_calculation_second_form_submitted', TRUE);
      $session->set('seller_calculation_second_form_time', $current_time);

      // Collect form data
      $name = $form_state->getValue('name');
      $email = $form_state->getValue('email');
      $phone = $form_state->getValue('phone');
      $privacy_policy = $form_state->getValue('privacy_policy');
      $submission_date = time();

      // Save to database (optional)
      \Drupal::database()->insert('custom_table_formtwo')
          ->fields([
              'name' => $name,
              'email' => $email,
              'phone' => $phone,
              'privacy_policy' => $privacy_policy,
              'submission_date' => $submission_date, // Store current timestamp
          ])
          ->execute();

          // Getting form first submitted value 
          $get_marketplace = \Drupal::state()->get('seller_calculation_values');
          $marketplace_lable = '';
          if ($get_marketplace){
            $marketplace_lable = $get_marketplace['marketplace'];
          }

      // Get mail service
      $mailManager = \Drupal::service('plugin.manager.mail');
      $module = 'seller_calculation'; // Replace with your module name
      $key = 'form_submission';
      $langcode = \Drupal::currentUser()->getPreferredLangcode();

      // Format the submission date and time
      $dateFormatter = \Drupal::service('date.formatter');
      $formatted_date = $dateFormatter->format($current_time, 'custom', 'D, m/d/Y - H:i');

      // Send confirmation email to user
      $params['subject'] = 'Ginesys Seller Fee Calculation';
      $params['message'] = "Dear $name,\n\nThank You for choosing Ginesys Seller Fee Calculation.\n\nBest regards,\nGinesys";
      $mailManager->mail($module, $key, $email, $langcode, $params, NULL, TRUE);

      // Site Owner emails array
      $owner_emails = [
        // 'sales@gsl.in',
        // 'bikram.r@ginesys.in',
        'ankit@blufig.digital',
      ];

      $to = implode(',', $owner_emails);

      // Send single email to all owners
      $params['subject'] = 'Webform submission Seller Fee Calculator';
      $params['message'] = "Submitted on: $formatted_date\n\nSubmitted values are:\n\nSubmitted by: $name\nEmail: $email\nPhone: $phone\nMarketplace: $marketplace_lable\n\nThank you.";
      $mailManager->mail($module, $key, $to, $langcode, $params, NULL, TRUE);
      

      // \Drupal::messenger()->addMessage(t('Your submission has been received. A confirmation email has been sent.'));

      // Redirect after submission
      $form_state->setRedirectUrl(\Drupal\Core\Url::fromUri('internal:/seller-fee-calculation/thankyou'));
    }



    public function backButtonSubmit(array &$form, FormStateInterface $form_state) {
      \Drupal::logger('seller_calculation')->notice('Back button clicked');
  
      // Set session data if needed.
      $session = \Drupal::service('session');
      $session->set('seller_calculation_last_submission_time', 0);
  
      // Clear form validation to prevent any validation errors from triggering.
      $form_state->set('no_validation', TRUE);
      $form['#validate'] = []; // Clear the validate array to prevent validation
  
      // Redirect to the first form or any other page. Adjust this path accordingly.
      $form_state->setRedirect('seller_calculation.first_form'); 
    }
    
  

}
