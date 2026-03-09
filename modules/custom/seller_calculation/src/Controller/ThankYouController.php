<?php

namespace Drupal\seller_calculation\Controller;

use Drupal\Core\Controller\ControllerBase;

class ThankYouController extends ControllerBase {

    public function thankYou() {
        // Retrieve data from the state service.
        $values = \Drupal::state()->get('seller_calculation_values');
    
        // If no values are found, show a message.
        if (!$values) {
            return [
                '#markup' => $this->t('No data available.'),
            ];
        }
    
        // Header for the table.
        $header = [
            $this->t('Details'),
            $this->t('Value (&#8377;)'),
        ];
    
        // Rows for the table.
        $rows = [
            [$this->t('Selling Price'), $values['selling_price']],
            [$this->t('Commission Percent <i>(' . $values['commission_percent'] . '%)</i>'), $values['commission_amount']],
            [$this->t('Closing Fee'), $values['closing_fee']],
            [$this->t('Handling Fee <i>(Fee range ' . $values['handling_fee_range'] . ')</i>'), $values['handling_fee']],
            [$this->t('Total Fees <i>(Commission + Closing + Handling Fee)</i>'), $values['total_fees']],
            [$this->t('GST on Total Fees <i>(' . $values['gst_value'] . '%)</i>'), $values['gst_amount']],
            [$this->t('Total <i>(Including GST)</i>'), $values['total_with_gst']],
            [$this->t('Net In Hand'), $values['profit']],
        ];
    
        // Create the table render array.
        $table = [
            '#type' => 'table',
            '#header' => $header,
            '#rows' => $rows,
            '#attributes' => ['class' => ['seller-calculation-table']],
        ];
    
        // Content to display above the table.
        $html_content = [
            '#markup' => '<div class="user-submitted-inner-wrapper"><div class="user-submitted-inner"><h2 class="user-info">User Submitted Info</h2>' .
                ($values['marketplace'] ? '<p><b>Marketplace:</b> ' . $values['marketplace'] . '</p>' : '') .
                ($values['category'] ? '<p><b>Category:</b> ' . $values['category'] . '</p>' : '') .
                ($values['subcategory'] ? '<p><b>Subcategory:</b> ' . $values['subcategory'] . '</p>' : '') .
                ($values['product_type'] ? '<p><b>Product Type:</b> ' . $values['product_type'] . '</p>' : '') .
                ($values['shipping_method_label'] ? '<p><b>Shipping Method:</b> ' . $values['shipping_method_label'] . '</p>' : '') .
                ($values['shipping_features_lablel'] ? '<p><b>Shipping Features:</b> ' . $values['shipping_features_lablel'] . '</p>' : '') .
                ($values['selling_price'] ? '<p><b>Selling price:</b> ' . $values['selling_price'] . '</p>' : '') .
                ($values['gst_value'] ? '<p><b>GST:</b> ' . $values['gst_value'] . '%</p>' : '') . 
                '</div></div>',
        ];

        $seller_fee_url = [
            '#markup' => '<p class="seller-fee-url"><a href="/seller-fee-calculation">Try Another Calculation </a></p>',
        ];

        // Header content.
        // $header_html = [
        //     '#markup' => '<h1 class="text-center">Marketplace Seller Fee Estimator</h1>',
        // ];
        // Table content.
        $table_html = [
            '#markup' => '<h2 class="table-header">Seller Fee Breakdown</h2>',
        ];
        // Footer content.
        $footer_html = [
            '#markup' => '<p class="custom-note"><i><b>Note</b> This calculation is an approximation and not an exact figure.</i></p>',
        ];
        $footer_content = [
            '#markup' => '<p>Want to optimize marketplace marketing, simplify product listing, and ensure accurate payment reconciliation? </br>Ginesys helps you boost efficiency and prevent losses today!</p>
                <p class="ask-demo-fee-url"><a href="/ask-for-demo">Yes, I&rsquo;m Interested </a></p>',
        ];


        $final_html = [
            '#type' => 'container',
            '#attributes' => ['class' => ['container']],
            'header' => [
                '#type' => 'container',
                '#attributes' => ['class' => ['row']],
                'header_content' => [
                    '#type' => 'container',
                    '#attributes' => ['class' => ['col-sm-12']],
                    // 'header_markup' => $header_html,
                ],
            ],
            'content' => [
                '#type' => 'container',
                '#attributes' => ['class' => ['row', 'seller-thankyou']],
                'left_column' => [
                    '#type' => 'container',
                    '#attributes' => ['class' => ['col-sm-12', 'col-md-4', 'user-submitted-info']],
                    'content_markup' => $html_content,
                ],
                'right_column' => [
                    '#type' => 'container',
                    '#attributes' => ['class' => ['col-sm-12', 'col-md-8', 'seller-fee-breakdown']],
                    'table_header ' => $table_html ,
                    'table' => $table,
                    // 'footer' => $footer_html,
                ],
            ],
            'footer' => [
                '#type' => 'container',
                '#attributes' => ['class' => ['row', 'another-button']],
                'left_column' => [
                    '#type' => 'container',
                    '#attributes' => ['class' => ['col-sm-12', 'col-md-4']],
                    'seller_fee_url' => $seller_fee_url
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
    
        // Return all the content together as a render array.
        return [
            '#type' => 'container',
            '#children' => [
                $final_html,
                // $footer_html,
            ],
            '#cache' => [
                'max-age' => 0, // Disable cache for this specific element
            ],
        ];
        // return [
        //     '#type' => 'container',
        //     '#children' => [
        //         $html_content,
        //         $table,
        //         $footer_html,
        //     ],
        //     '#cache' => [
        //         'max-age' => 0, // Disable cache for this specific element
        //     ],
        // ];
    }
}
