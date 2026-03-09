<?php

namespace Drupal\hsn_calculator\Service;

use PhpOffice\PhpSpreadsheet\IOFactory;

class HsnDataService {

  protected array $data = [];

  public function __construct() {
    $this->loadExcelData();
  }

  protected function loadExcelData(): void {
    $module_handler = \Drupal::service('extension.list.module');
    $path = $module_handler->getPath('hsn_calculator');
    $file = DRUPAL_ROOT . '/' . $path . '/data/HSN_GST_Data.xlsx';
    if (!file_exists($file)) {
      \Drupal::logger('hsn_calculator')->error('Excel file not found at: ' . $file);
      return;
    }

    try {
      $rows = IOFactory::load($file)
        ->getActiveSheet()
        ->toArray(null, true, true, true);
    }
    catch (\Throwable $e) {
      \Drupal::logger('hsn_calculator')->error('Error loading Excel: ' . $e->getMessage());
      return;
    }

    foreach ($rows as $i => $row) {
      if ($i === 1 || empty($row['A']) || empty($row['B'])) {
        continue;
      }

      $hsnList = array_map('trim', explode(',', $row['A']));

      $cgst = (float) str_replace('%', '', $row['C'] ?? 0);
      $sgst = (float) str_replace('%', '', $row['D'] ?? 0);
      $igst = (float) str_replace('%', '', $row['E'] ?? 0);

      foreach ($hsnList as $hsn) {
        if ($hsn === '') {
          continue;
        }

        $this->data[$hsn] = [
          'hsn' => $hsn,
          'description' => trim($row['B']),
          'cgst' => $cgst,
          'sgst' => $sgst,
          'igst' => $igst,
        ];
      }
    }
  }

  /* ================= LOOKUP ================= */

  public function getHsnInfo(string $hsn): ?array {
    return $this->data[$hsn] ?? NULL;
  }

  /* ================= AUTOCOMPLETE: HSN ================= */
  public function searchHsn(string $query): array {
    if (!ctype_digit($query)) {
      return [];
    }

    $results = [];

    foreach ($this->data as $hsn => $row) {
      if (strpos($hsn, $query) !== FALSE) {
        $results[] = [
          // ✅ ONLY HSN GOES INTO INPUT
          'value' => $hsn,

          // Label can be anything
          'label' => $hsn . ' - ' . $row['description'] . ' (GST ' . $row['igst'] . '%)',
        ];
      }
    } 

    return $results;
  }

  /* ================= AUTOCOMPLETE: DESCRIPTION ================= */

  public function searchByDescription(string $query): array {
    $results = [];

    foreach ($this->data as $row) {
      if (stripos($row['description'], $query) !== FALSE) {
        $results[] = [
          // ✅ ONLY DESCRIPTION GOES INTO INPUT
          'value' => $row['description'],

          'label' => $row['description'] . ' (HSN ' . $row['hsn'] . ', GST ' . $row['igst'] . '%)',
        ];
      }
    }

    return $results;
  }
}
