<?php

namespace Drupal\hsn_calculator\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\hsn_calculator\Service\HsnDataService;

class HsnAutocompleteController extends ControllerBase {

  protected HsnDataService $hsnService;

  public function __construct(HsnDataService $hsn_service) {
    $this->hsnService = $hsn_service;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('hsn_calculator.data_service')
    );
  }

  /**
   * -------------------------------------------------
   * HSN CODE AUTOCOMPLETE
   * Route: hsn_calculator.autocomplete
   * -------------------------------------------------
   */
  public function handleAutocomplete(Request $request): JsonResponse {
    $input = trim($request->query->get('q'));

    // Minimum 2 characters
    if (strlen($input) < 2) {
      return new JsonResponse([]);
    }

    // Service already returns:
    // value => HSN
    // label => "HSN - Description (IGST %)"
    return new JsonResponse(
      $this->hsnService->searchHsn($input)
    );
  }

  /**
   * -------------------------------------------------
   * PRODUCT DESCRIPTION AUTOCOMPLETE
   * Route: hsn_calculator.description_autocomplete
   * -------------------------------------------------
   */
  public function handleDescriptionAutocomplete(Request $request): JsonResponse {
    $input = trim($request->query->get('q'));

    // Minimum 2 characters
    if (strlen($input) < 2) {
      return new JsonResponse([]);
    }

    // Service already returns:
    // value => Description
    // label => "Description (HSN, IGST %)"
    return new JsonResponse(
      $this->hsnService->searchByDescription($input)
    );
  }

}
