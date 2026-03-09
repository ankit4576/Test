<?php

namespace Drupal\seller_calculation\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\taxonomy\Entity\Term;
use Drupal\Core\Url;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\ReplaceCommand;
use Drupal\Core\Ajax\OpenModalDialogCommand;

class FirstForm extends FormBase {

    public function getFormId() {
        return 'seller_calculation_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state) {
        try {
        

        // Retrieve marketplace taxonomy terms.
        $marketplace_terms = \Drupal::entityTypeManager()
        ->getStorage('taxonomy_term')
        ->loadTree('marketplaces', 0, 1); // Parent terms only (depth 1)

        $marketplace_options = [];
        foreach ($marketplace_terms as $term) {
            $marketplace_options[$term->tid] = $term->name;
        }


        // Ensure form is cached for AJAX to work reliably in blocks
        // $form_state->setCached(TRUE); // Removed to prevent LogicException on GET

        $form['form_row_1'] = [
            '#markup' => '<div class="seller-fee-text row">',
        ];

        $form['left_section_1'] = [
            '#markup' => '<div class="section-wrapper-first gsc-column col-lg-6 col-md-6 col-sm-12 col-xs-12 ">',
        ];

        // Marketplace Select Field.
        $form['marketplace'] = [
            '#type' => 'select',
            '#title' => $this->t('Select Marketplace'),
            '#options' => $marketplace_options,
            '#empty_option' => $this->t('- Select Marketplace -'),
            '#required' => TRUE,
            '#ajax' => [
                'callback' => '::updateFields',
                'wrapper' => 'ginesys-seller-dynamic-wrapper',
                'event' => 'change',
            ],
            '#limit_validation_errors' => [['marketplace']],
            '#default_value' => $form_state->getValue('marketplace', ''),
        ];

        // Container for dynamic fields.
        $form['dynamic_fields'] = [
            '#type' => 'container',
            '#attributes' => ['id' => 'ginesys-seller-dynamic-wrapper'],
        ];

        $form['dynamic_fields']['category'] = [
            '#type' => 'select',
            '#title' => $this->t('Select Category'),
            '#empty_option' => $this->t('- Select Category -'),
            '#disabled' => TRUE,
        ];
        
        $form['dynamic_fields']['subcategory'] = [
            '#type' => 'select',
            '#title' => $this->t('Select Subcategory'),
            '#empty_option' => $this->t('- Select Subcategory -'),
            '#disabled' => TRUE,
        ];

        $form['dynamic_fields']['product_type'] = [
            '#type' => 'select',
            '#title' => $this->t('Select Product Type'),
            '#empty_option' => $this->t('- Select Product Type -'),
            '#disabled' => TRUE,
        ];

        $form['dynamic_fields']['standard_rate'] = [
            '#type' => 'select',
            '#title' => $this->t('Select Standard Rate'),
            '#empty_option' => $this->t('- Select Standard Rate -'),
            '#disabled' => TRUE,
        ];

        $form['left_section_2'] = [
            '#markup' => '</div>',
        ];

        // Get the selected marketplace value
        $selected_marketplace_tid = $form_state->getValue('marketplace');
        $selected_category_tid = $form_state->getValue('category');
        $selected_subcategory_tid = $form_state->getValue('subcategory');
        $selected_product_type = $form_state->getValue('product_type');

        // Add Category field for all marketplaces
        if ($selected_marketplace_tid) {
            $form['dynamic_fields']['category'] = [
            '#type' => 'select',
            '#title' => $this->t('Select Category'),
            '#options' => $this->getChildTerms($selected_marketplace_tid),
            '#empty_option' => $this->t('- Select Category -'),
            '#required' => TRUE,
            '#ajax' => [
                'callback' => '::updateFields',
                'wrapper' => 'ginesys-seller-dynamic-wrapper',
                'event' => 'change',
            ],
            '#limit_validation_errors' => [['marketplace'], ['category']],
            '#default_value' => $form_state->getValue('category', ''),
            ];
        }

        // Add dynamic fields based on the selected marketplace
        if ($selected_category_tid) {
            $marketplace_term = Term::load($selected_marketplace_tid);
            $marketplace_name = strtolower($marketplace_term->getName());

            // If Amazon or Snapdeal is selected, Category -> Standard Rate (No Subcategory)
            if ($marketplace_name === 'amazon' || $marketplace_name === 'snapdeal') {
                $form['dynamic_fields']['standard_rate'] = [
                    '#type' => 'select',
                    '#title' => $this->t('Select Standard Rate'),
                    '#options' => $this->getChildTerms($selected_category_tid),
                    '#empty_option' => $this->t('- Select Standard Rate -'),
                    '#required' => TRUE,
                    '#default_value' => $form_state->getValue('standard_rate', ''),
                    '#ajax' => [
                        'callback' => '::updateSellingPriceRange',
                        'wrapper' => 'ginesys-seller-price-wrapper',
                    ],
                ];
            }
            
            // If Flipkart is selected, Category -> Subcategory -> Standard Rate
            elseif ($marketplace_name === 'flipkart') {
                $form['dynamic_fields']['subcategory'] = [
                    '#type' => 'select',
                    '#title' => $this->t('Select Subcategory'),
                    '#options' => $this->getChildTerms($selected_category_tid),
                    '#empty_option' => $this->t('- Select Subcategory -'),
                    '#required' => TRUE,
                    '#ajax' => [
                    'callback' => '::updateFields',
                        'wrapper' => 'ginesys-seller-dynamic-wrapper',
                        'event' => 'change',
                        ],
                    '#limit_validation_errors' => [['marketplace'], ['category'], ['subcategory']],
                    '#default_value' => $form_state->getValue('subcategory', ''),
                ];

                // Standard Rate will be shown after selecting Subcategory
                if ($selected_subcategory_tid) {
                    $form['dynamic_fields']['standard_rate'] = [
                    '#type' => 'select',
                    '#title' => $this->t('Select Standard Rate'),
                    '#options' => $this->getChildTerms($selected_subcategory_tid),
                    '#empty_option' => $this->t('- Select Standard Rate -'),
                    '#default_value' => $form_state->getValue('standard_rate', ''),
                    '#required' => TRUE,
                    '#ajax' => [
                        'callback' => '::updateSellingPriceRange',
                        'wrapper' => 'ginesys-seller-price-wrapper',
                    ],
                    ];
                }
            }

            // If Jiomart is selected, Category -> Subcategory -> Product Type -> Standard Rate
            elseif ($marketplace_name === 'jiomart') {
            $form['dynamic_fields']['subcategory'] = [
                '#type' => 'select',
                '#title' => $this->t('Select Subcategory'),
                '#options' => $this->getChildTerms($selected_category_tid),
                '#empty_option' => $this->t('- Select Subcategory -'),
                '#default_value' => $form_state->getValue('subcategory', ''),
                '#required' => TRUE,
                '#ajax' => [
                'callback' => '::updateFields',
                'wrapper' => 'ginesys-seller-dynamic-wrapper',
                'event' => 'change',
                ],
                '#limit_validation_errors' => [['marketplace'], ['category'], ['subcategory']],
            ];

            // Product Type will be shown after selecting Subcategory
            if ($selected_subcategory_tid) {
                $form['dynamic_fields']['product_type'] = [
                '#type' => 'select',
                '#title' => $this->t('Select Product Type'),
                '#options' => $this->getChildTerms($selected_subcategory_tid),
                '#empty_option' => $this->t('- Select Product Type -'),
                '#default_value' => $form_state->getValue('product_type', ''),
                '#required' => TRUE,
                '#ajax' => [
                    'callback' => '::updateFields',
                    'wrapper' => 'ginesys-seller-dynamic-wrapper',
                    'event' => 'change',
                ],
                // Limit validation to ensure product type change updates standard rates without price error
                '#limit_validation_errors' => [['marketplace'], ['category'], ['subcategory'], ['product_type']],
            ];
        }

            // Standard Rate will be shown after selecting Product Type
            if ($selected_product_type) {
                $form['dynamic_fields']['standard_rate'] = [
                '#type' => 'select',
                '#title' => $this->t('Select Standard Rate'),
                '#options' => $this->getChildTerms($selected_product_type),
                '#empty_option' => $this->t('- Select Standard Rate -'),
                '#default_value' => $form_state->getValue('standard_rate', ''),
                '#required' => TRUE,
                '#ajax' => [
                        'callback' => '::updateSellingPriceRange',
                        'wrapper' => 'ginesys-seller-price-wrapper',
                    ],
                ];
            }
        }
        }

        $form['right_section_1'] = [
            '#markup' => '<div class="section-wrapper-second gsc-column col-lg-6 col-md-6 col-sm-12 col-xs-12 ">',
        ];

        // Wrapper to update the selling price dynamically
        $form['selling_price_wrapper'] = [
            '#type' => 'container',
            '#attributes' => ['id' => 'ginesys-seller-price-wrapper'],
        ];

        // Add logic to set min/max price based on standard_rate
        $min_price = '';
        $max_price = '';
        $standard_rate_tid = $form_state->getValue('standard_rate');
        if ($standard_rate_tid) {
             $term = Term::load($standard_rate_tid);
             if ($term) {
                 $min_price = $term->get('field_min_selling_price')->value;
                 $max_price = $term->get('field_max_selling_price')->value;
             }
        }

        $form['selling_price_wrapper']['selling_price'] = [
            '#type' => 'number',
            '#title' => $this->t('Selling Price'),
            '#default_value' => $form_state->getValue('selling_price', ''),
            '#attributes' => ['placeholder' => $this->t('Enter Selling Price')],
            '#description' => $this->t('<p>Please enter selling price based on standard rate selection.</p>'),
            '#required' => TRUE,
            '#min' => $min_price,
            '#max' => $max_price,
        ];

        $form['gst'] = [
            '#type' => 'select',
            '#title' => $this->t('GST %'),
            '#options' => [
                '2' => $this->t('2'),
                '5' => $this->t('5'),
                '10' => $this->t('10'),
                '18' => $this->t('18'),
            ],
            // '#default_value' => $form_state->getValue('gst', ''),
            '#default_value' => $form_state->hasValue('gst') ? $form_state->getValue('gst') : '18',
            '#required' => TRUE,
        ];

        $form['shipping_method'] = [
            '#type' => 'select',
            '#title' => $this->t('Shipping Method'),
            '#options' => [
                'any' => $this->t('- Any -'),
                'easy_ship' => $this->t('Easy Ship'),
                'easy_ship_prime' => $this->t('Easy Ship Prime'),
                'self_ship' => $this->t('Self Ship'),
            ],
            '#default_value' => $form_state->getValue('shipping_method', ''),
        ]; 

        $form['shipping_features'] = [
            '#type' => 'select',
            '#title' => $this->t('Shipping Features'),
            '#options' => [
                'any' => $this->t('- Any -'),
                'local' => $this->t('Local'),
                'regional' => $this->t('Regional'),
                'national' => $this->t('National'),
            ],
            '#default_value' => $form_state->getValue('shipping_features', ''),
        ];  

        $form['right_section_2'] = [
            '#markup' => '</div>',
        ];
        $form['form_row_2'] = [
            '#markup' => '</div>',
        ];
        $form['actions']['submit'] = [
            '#type' => 'submit',
            '#value' => $this->t('Submit'),
        ];
        
            return $form;
        } catch (\Exception $e) {
            \Drupal::logger('seller_calculation')->error('Error in buildForm: @message', ['@message' => $e->getMessage()]);
            return [
                '#markup' => '<div class="messages messages--error">Error building form: ' . $e->getMessage() . '</div>',
            ];
        }
    }

    public function submitForm(array &$form, FormStateInterface $form_state) {

        $form_data = $form_state ->getValues();

        // ----------------------------------------------

        $product_type_label = $subcategory_label = '';

        // Get the label (name) of the term marketplace
        $marketplace_value = $form_data['marketplace'];
        $marketplace_term = \Drupal\taxonomy\Entity\Term::load($marketplace_value);
        $marketplace_label = $marketplace_term->getName();  // Get the label (name) of the term

        // Get the label (name) of the term category
        if($form_data['category']) {
            $category_value = $form_data['category'];
            $category_term = \Drupal\taxonomy\Entity\Term::load($category_value);
            $category_label = $category_term->getName();  // Get the label (name) of the term
        }

        // Get the label (name) of the term subcategory
        if($marketplace_label == 'Flipkart' || $marketplace_label == 'Jiomart') {
            $subcategory_value = $form_data['subcategory'];
            if ( $subcategory_value){
                $subcategory_term = \Drupal\taxonomy\Entity\Term::load($subcategory_value);
                $subcategory_label = $subcategory_term->getName();  // Get the label (name) of the term
            }
        }

        // Get the label (name) of the term product_type
        if($marketplace_label == 'Jiomart') {
            $product_type_value = $form_data['product_type'];
            if ( $product_type_value){
                $product_type_term = \Drupal\taxonomy\Entity\Term::load($product_type_value);
                $product_type_label = $product_type_term->getName();  // Get the label (name) of the term
            }
        }
        // ----------------------------------------------
        // Retrieve other values from the current form submission
        $gst_value = $form_data['gst'];
        $shipping_method = $form_data['shipping_method'];
        $shipping_features = $form_data['shipping_features'];
        
        // Calculate values based on the data
        $selling_price = $form_data['selling_price'];
        $standard_rate_tid = $form_data['standard_rate'];
    
        $commission_percent = 0;
        $closing_fee = 0;
        $handling_fee = 0;
        $handling_fee_range = 0;
    
        // Load standard rate term if available and calculating closing fees
        if ($standard_rate_tid) {
            $standard_rate_term = Term::load($standard_rate_tid);
            if ($standard_rate_term) {
                $commission_percent = $standard_rate_term->get('field_commission_percent')->value;

                if ($shipping_method =='self_ship' ){
                    $closing_fee = $standard_rate_term->get('field_self_ship_fee')->value;
                    $shipping_method_label = 'Self ship';

                }elseif($shipping_method =='easy_ship_prime'){
                    $closing_fee = $standard_rate_term->get('field_easy_ship_prime_fee')->value;  
                    $shipping_method_label = 'Easy ship prime'; 

                }else{
                    $closing_fee = $standard_rate_term->get('field_easy_ship_fee')->value;
                    $shipping_method_label = 'Easy ship';
                }
            }
        }

        // Handling fee 
        if ($shipping_features == 'regional' ){
            $handling_fee = '60.5';
            $handling_fee_range = '54.5-60.5';
            $shipping_features_label = 'Regional';

        }elseif ($shipping_features == 'national' ){
            $handling_fee = '81';
            $handling_fee_range = '76-81';
            $shipping_features_label = 'National';

        }else{      
            $handling_fee = '55'; // Handling fee for local 
            $handling_fee_range = '43-55';
            $shipping_features_label = 'Local';
        }
    
        // Perform calculations
        $commission_amount = ($selling_price * $commission_percent) / 100;
        $total_fees = $commission_amount + $closing_fee + $handling_fee;
        $gst_amount = ($total_fees * $gst_value) / 100;
        $total_with_gst = $total_fees + $gst_amount;
        $profit = $selling_price - $total_with_gst;


        // \Drupal::service('tempstore.private')->get('seller_calculation')->delete('thank_you_values');

        // // Store values in the session
        // \Drupal::service('tempstore.private')->get('seller_calculation')->set('thank_you_values', [
        //     'selling_price' => $selling_price,
        //     'commission_percent' => $commission_percent,
        //     'commission_amount' => $commission_amount,
        //     'closing_fee' => $closing_fee,
        //     'handling_fee' => $handling_fee,
        //     'handling_fee_range' => $handling_fee_range,
        //     'total_fees' => $total_fees,
        //     'gst_value' => $gst_value,
        //     'gst_amount' => $gst_amount,
        //     'total_with_gst' => $total_with_gst,
        //     'profit' => $profit,

        //     'marketplace' => $marketplace_label, // Store the label of the marketplace
        //     'category' => $category_label, // Store the label of the category
        //     'subcategory' => $subcategory_label, // Store the label of the subcategory
        //     'product_type' => $product_type_label, // Store the label of the product_type

        //     'shipping_method_label' => $shipping_method_label, // Store the label of the shipping_method_label
        //     'shipping_features_lablel' => $shipping_features_label, // Store the label of the shipping_features_lablel
        // ]);
        // ----------------------------------------------
        \Drupal::service('cache.default')->deleteAll(); // Clears the default cache bin
        \Drupal::service('cache.render')->deleteAll(); // Clears the render cache bin
        \Drupal::service('cache.bootstrap')->deleteAll(); // Clears the bootstrap cache bin;

        \Drupal::state()->set('seller_calculation_values', [
            'selling_price' => $selling_price,
            'commission_percent' => $commission_percent,
            'commission_amount' => $commission_amount,
            'closing_fee' => $closing_fee,
            'handling_fee' => $handling_fee,
            'handling_fee_range' => $handling_fee_range,
            'total_fees' => $total_fees,
            'gst_value' => $gst_value,
            'gst_amount' => $gst_amount,
            'total_with_gst' => $total_with_gst,
            'profit' => $profit,
        
            'marketplace' => $marketplace_label, // Store the label of the marketplace
            'category' => $category_label, // Store the label of the category
            'subcategory' => $subcategory_label, // Store the label of the subcategory
            'product_type' => $product_type_label, // Store the label of the product_type
        
            'shipping_method_label' => $shipping_method_label, // Store the label of the shipping_method_label
            'shipping_features_lablel' => $shipping_features_label, // Store the label of the shipping_features_lablel
        ]);
        
        // ----------------------------------------------

        // Get the session service
        $session = \Drupal::service('session');

        // Retrieve session variables
        $form_submitted = $session->get('seller_calculation_second_form_submitted');
        $form_submission_time = $session->get('seller_calculation_second_form_time');
        $current_time = time();
        $time_threshold = 3600; // 100 seconds as an example threshold

        // Check if Form 2 has been submitted and if the time is within the threshold
        if ($form_submitted && $form_submission_time && ($current_time - $form_submission_time) < $time_threshold) {
            // Redirect to Thank You page if Form 2 was submitted within the time threshold
            // $form_state->setRedirect('seller_calculation.thank_you');
            $form_state->setRedirectUrl(\Drupal\Core\Url::fromUri('internal:/seller-fee-calculation/thankyou'));
        } else {
            $form_state->setRedirect('seller_calculation.second_form');
        }
    }

    /**
     * AJAX callback to dynamically update fields.
     */
    public function updateFields(array &$form, FormStateInterface $form_state) {
        // Clean any accidental output buffer to prevent valid JSON from breaking
        if (ob_get_level()) {
            ob_end_clean();
        }
        try {
            $response = new AjaxResponse();
            $response->addCommand(new ReplaceCommand('#ginesys-seller-dynamic-wrapper', $form['dynamic_fields']));
            return $response;
        } catch (\Exception $e) {
             $response = new AjaxResponse();
             $response->addCommand(new OpenModalDialogCommand('Error', 'Error in updateFields: ' . $e->getMessage()));
             return $response;
        }
    }

    /**
     * Helper function to get child terms of a parent term.
     */
    protected function getChildTerms($parent_tid) {
        $query = \Drupal::entityQuery('taxonomy_term')
            ->condition('parent', $parent_tid)
            ->condition('vid', 'marketplaces') // Replace with your vocabulary machine name if needed.
            ->accessCheck(FALSE);
        $term_ids = $query->execute();

        $options = [];
        foreach ($term_ids as $tid) {
            $term = Term::load($tid);
            if ($term) {
            $options[$tid] = $term->getName();
            }
        }

     return $options;
    }

    // AJAX callback function to update the selling price field
    public function updateSellingPriceRange(array &$form, FormStateInterface $form_state) {
        // Clean any accidental output buffer to prevent valid JSON from breaking
        if (ob_get_level()) {
             ob_end_clean();
        }
        try {
            $response = new AjaxResponse();
            // Logic to calculate min/max is done in buildForm or validation, 
            // but here we ensure the wrapper is returned with updated values
            // (which buildForm already updated during rebuild).
            
            // Note: usage of ReplaceCommand requires a selector.
            $response->addCommand(new ReplaceCommand('#ginesys-seller-price-wrapper', $form['selling_price_wrapper']));
            return $response;
        } catch (\Exception $e) {
             $response = new AjaxResponse();
             $response->addCommand(new OpenModalDialogCommand('Error', 'Error in updateSellingPriceRange: ' . $e->getMessage()));
             return $response;
        }
    }
}
