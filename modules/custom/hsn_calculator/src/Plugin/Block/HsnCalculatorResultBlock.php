<?php

namespace Drupal\hsn_calculator\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides an 'HSN Calculator Result' Block.
 *
 * @Block(
 *   id = "hsn_calculator_result_block",
 *   admin_label = @Translation("HSN Calculator: Result Block"),
 *   category = @Translation("HSN Calculator"),
 * )
 */
class HsnCalculatorResultBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The class resolver service.
   *
   * @var \Drupal\Core\DependencyInjection\ClassResolverInterface
   */
  protected $classResolver;

  /**
   * Constructor.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, $class_resolver) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->classResolver = $class_resolver;
  }

  /**
   * Dependency injection.
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('class_resolver')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    // We use the class resolver to get the instance of the controller.
    $controller = $this->classResolver->getInstanceFromDefinition('Drupal\hsn_calculator\Controller\HsnThankYouController');
    
    return [
      '#type' => 'container',
      '#attributes' => ['class' => ['hsn-calculator-result-block-wrapper']],
      'content' => $controller->content(),
      '#cache' => [
        'max-age' => 0,
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    return 0;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    return ['url', 'session'];
  }

}
