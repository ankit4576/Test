<?php

namespace Drupal\seller_calculation\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Seller Calculation' Block.
 *
 * @Block(
 *   id = "seller_calculation_block",
 *   admin_label = @Translation("Seller Calculation Block"),
 *   category = @Translation("Custom"),
 * )
 */
class SellerCalculationBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The form builder service.
   *
   * @var \Drupal\Core\Form\FormBuilderInterface
   */
  protected $formBuilder;

  /**
   * Constructor.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, FormBuilderInterface $form_builder) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->formBuilder = $form_builder;
  }

  /**
   * Dependency injection.
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('form_builder')
    );
  }

  /**
   * Build block content.
   */
    public function build() {
    return [
        '#type' => 'container',
        '#attributes' => ['class' => ['seller-calculation-block-wrapper']],
        'form' => $this->formBuilder->getForm('Drupal\seller_calculation\Form\FirstForm'),

        // Ensure proper AJAX processing inside block
        '#attached' => [
        'library' => ['core/drupal.ajax'],
        ],

        // Disable caching completely for dynamic AJAX form
        '#cache' => [
        'max-age' => 0,
        ],
    ];
    }


  /**
   * Disable block cache so AJAX dynamic form works.
   */
  public function getCacheMaxAge() {
    return 0;
  }

  /**
   * Add cache contexts to avoid wrong cached render.
   */
  public function getCacheContexts() {
    return ['url', 'user'];
  }

}
