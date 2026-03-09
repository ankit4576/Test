<?php

namespace Drupal\hsn_calculator_react\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns the page that loads the React application.
 */
class ReactCalculatorController extends ControllerBase {
  /**
   * Render callback.
   */
  public function page() {
    return [
      '#type' => 'markup',
      '#markup' => '<div id="root"></div>',
      '#attached' => [
        'library' => ['hsn_calculator_react/react_calculator'],
        'drupalSettings' => [
          'hsn_calculator_react' => [
            'base_path' => base_path(),
          ],
        ],
      ],
    ];
  }
}

?>
