<?php

namespace Drupal\hsn_calculator\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Pager\PagerManagerInterface;
use Symfony\Component\HttpFoundation\Response;

class HsnLeadsController extends ControllerBase {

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

  /* ============================================================
   * DISPLAY TABLE WITH PAGER
   * ============================================================ */
  public function displayTable() {

    $query = $this->database->select('hsn_leads', 'h')
      ->fields('h', [
        'id',
        'name',
        'email',
        'mobile',
        'company',
        'created',
      ])
      ->orderBy('h.id', 'DESC')
      ->extend('Drupal\Core\Database\Query\PagerSelectExtender')
      ->limit(50);

    $results = $query->execute()->fetchAll();

    $header = [
      $this->t('ID'),
      $this->t('Name'),
      $this->t('Email'),
      $this->t('Mobile'),
      $this->t('Company'),
      $this->t('Submitted On'),
    ];

    $rows = [];
    foreach ($results as $row) {
      $rows[] = [
        $row->id,
        $row->name,
        $row->email,
        $row->mobile,
        $row->company,
        date('d M Y, H:i', $row->created),
      ];
    }

    $build['header'] = [
      '#markup' => '<h2>HSN GST Calculator Submissions</h2>
        <p class="csv-download">
          <a href="/admin/hsn-users/download-csv">Download CSV</a>
        </p>',
    ];

    $build['table'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('No data available.'),
    ];

    $build['pager'] = [
      '#type' => 'pager',
    ];

    return $build;
  }

  /* ============================================================
   * DOWNLOAD CSV
   * ============================================================ */
  public function downloadCsv() {

    $query = $this->database->select('hsn_leads', 'h')
      ->fields('h', [
        'id',
        'name',
        'email',
        'mobile',
        'created',
      ])
      ->orderBy('h.id', 'ASC');

    $results = $query->execute()->fetchAll();

    if (empty($results)) {
      throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException('No data available.');
    }

    $response = new Response();
    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="hsn_users.csv"');

    $handle = fopen('php://output', 'w');

    // CSV Header
    fputcsv($handle, [
      'ID',
      'Name',
      'Email',
      'Mobile',
      'Submitted On',
    ]);

    foreach ($results as $row) {
      fputcsv($handle, [
        $row->id,
        $row->name,
        $row->email,
        $row->mobile,
        date('Y-m-d H:i:s', $row->created),
      ]);
    }

    fclose($handle);
    return $response;
  }

}
