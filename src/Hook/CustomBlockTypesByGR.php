<?php

declare(strict_types=1);

namespace Drupal\osu_custom_blocks\Hook;

use Drupal\block_content\BlockContentInterface;
use Drupal\Core\Entity\Display\EntityViewDisplayInterface;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hooks for OSU Custom Block Types Module.
 */
class CustomBlockTypesByGR {

  /**
   * Implements hook_block_content_view().
   */
  #[Hook('block_content_view')]
  public function customBlockTypesContentView(array &$build, BlockContentInterface $blockContent, EntityViewDisplayInterface $display, string $viewMode): void {
    $bundles = [
      'call_out_grid',
      'content_with_image',
      'cta_list_with_image',
      'hero_with_cta',
      'student_story',
    ];

    if (\in_array($blockContent->bundle(), $bundles, TRUE)) {
      $build['#attached']['library'][] = 'osu_custom_blocks/osu-custom-blocks';
    }
  }

}
