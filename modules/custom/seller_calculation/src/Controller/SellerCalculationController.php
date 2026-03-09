<?php
namespace Drupal\seller_calculation\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Pager\PagerManagerInterface;
use Symfony\Component\HttpFoundation\Response;

class SellerCalculationController extends ControllerBase {

  protected $database;
  protected $pagerManager;

  public function __construct(Connection $database, PagerManagerInterface $pager_manager) {
    $this->database = $database;
    $this->pagerManager = $pager_manager;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('database'),
      $container->get('pager.manager')
    );
  }

  public function displayTable() {
    // Query with pagination using PagerSelectExtender
    $query = $this->database->select('custom_table_formtwo', 'sc')
      ->fields('sc', ['id', 'name', 'email', 'phone', 'submission_date'])
      ->orderBy('sc.id', 'DESC')
      ->extend('Drupal\Core\Database\Query\PagerSelectExtender')
      ->limit(100); // Set number of items per page

    // Execute the query
    $results = $query->execute()->fetchAll();

    // Define the header for the table
    $header = [
      ['data' => $this->t('Sl. No.'), 'field' => 'id', 'sort' => 'asc'],
      ['data' => $this->t('Name'), 'field' => 'name'],
      ['data' => $this->t('Email'), 'field' => 'email'],
      ['data' => $this->t('Phone'), 'field' => 'phone'],
      ['data' => $this->t('Submission Date'), 'field' => 'submission_date'],
    ];

    // Initialize rows array for the table
    $rows = [];
    foreach ($results as $result) {
      $rows[] = [
        'id' => $result->id,
        'name' => $result->name,
        'email' => $result->email,
        'phone' => $result->phone,
        'submission_date' => date('Y-m-d H:i:s', $result->submission_date),
      ];
    }

    // Build the table render array
    $build['table'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('No data available.'),
    ];

    // Add the pager
    $build['pager'] = [
      '#type' => 'pager',
    ];

    $html_content = [
      '#type' => 'markup',
      '#markup' => '<div class="custom-html-content"><h2>' . $this->t('Sellers fee submissions list') . '</h2></div>
       <p class="csv-download"><a href="/seller-calculation/download-csv">Download as CSV</a></p>',
    ];

    return [
      $html_content,
      $build,
    ];
  }



  

  /**
   * Controller method to download the CSV.
   */
  public function downloadCsv() {
    // Query to fetch all the required data.
    $query = $this->database->select('custom_table_formtwo', 'sc')
      ->fields('sc', ['id', 'name', 'email', 'phone','submission_date'])
      ->orderBy('sc.id', 'ASC');
    
    // Execute the query
    $results = $query->execute()->fetchAll();
  
    // Check if there is any data
    if (empty($results)) {
      // If no data is found, show a message or handle it
      throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException('No data available.');
    }
  
    // Open PHP output buffer to send the CSV directly to the browser
    $output = fopen('php://output', 'w');
    
    // Set the headers to trigger the file download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="seller_data.csv"');
    
    // Add the header row to the CSV
    fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Submission Date']); // Adjust column names as necessary
  
    // // Loop through the results and write them to the CSV
    // foreach ($results as $row) {
    //   fputcsv($output, (array) $row); // Convert the object to an array for fputcsv
    // }

    
    foreach ($results as $row) {
      // Convert the object to an array
      $rowArray = (array) $row;
    
      // Convert the submission_date (UNIX timestamp) to a readable format
      if (!empty($rowArray['submission_date'])) {
        $rowArray['submission_date'] = date('Y-m-d H:i:s', $rowArray['submission_date']); // Format: YYYY-MM-DD HH:MM:SS
      } else {
        $rowArray['submission_date'] = 'N/A'; // Handle empty values
      }
    
      // Write the updated row to CSV
      fputcsv($output, $rowArray);
    }
    
    
    // Close the output file
    fclose($output);
    exit(); // Ensure no further output is sent
  }
  

}
