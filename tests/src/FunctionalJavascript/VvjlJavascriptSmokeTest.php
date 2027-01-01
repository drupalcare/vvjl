<?php

declare(strict_types=1);

namespace Drupal\Tests\vvjl\FunctionalJavascript;

use Drupal\Tests\vvj_core\FunctionalJavascript\VvjPatternJavascriptTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Browser smoke tests for the vvjl example view custom element.
 */
#[Group('vvjl')]
#[Group('vvj_javascript')]
#[RunTestsInSeparateProcesses]
final class VvjlJavascriptSmokeTest extends VvjPatternJavascriptTestBase {

  /**
   * {@inheritdoc}
   *
   * @var list<string>
   */
  protected static $modules = [
    'node',
    'block',
    'views',
    'field',
    'file',
    'filter',
    'text',
    'image',
    'vvj_core',
    'vvjl',
  ];

  /**
   * {@inheritdoc}
   */
  protected function vvjExampleViewId(): string {
    return 'vvjl_example';
  }

  /**
   * {@inheritdoc}
   */
  protected function vvjCustomElementTag(): string {
    return 'vvjl-lightbox';
  }

  /**
   * {@inheritdoc}
   */
  protected function vvjRequiresArticleImageField(): bool {
    return TRUE;
  }

  /**
   * Left and Right move between images in a view without a Pattern.
   */
  public function testArrowKeysMoveBetweenImages(): void {
    $this->drupalGet('<front>');
    $assert = $this->assertSession();
    $assert->waitForElement('css', 'vvjl-lightbox .vvjl-inner[class*="grid-count-"]');
    $this->getSession()->getPage()->find('css', 'vvjl-lightbox .modal-open')?->press();
    $this->assertNotNull($assert->waitForElementVisible('css', '.lightbox-modal[aria-hidden="false"]'));

    // A step runs inside a view transition, so wait for the counter.
    foreach (['ArrowRight' => '2', 'ArrowLeft' => '1'] as $key => $number) {
      $this->getSession()->executeScript("document.querySelector('.lightbox-modal').dispatchEvent(new KeyboardEvent('keydown', { key: '$key', bubbles: true, cancelable: true }))");
      $this->assertJsCondition("document.querySelector('.lightbox-modal .current-image').textContent === '$number'");
    }
  }

  /**
   * A swipe in the viewer of a Pattern follows the reading direction.
   */
  public function testSwipeFollowsTheReadingDirection(): void {
    // The left-to-right pass is the control.
    foreach (['ltr' => [300, 100], 'rtl' => [100, 300]] as $dir => [$from, $to]) {
      $this->drupalGet('<front>');
      $this->assertSession()->waitForElement('css', 'vvjl-lightbox .vvjl-inner[class*="grid-count-"]');
      // Swipe is wired at setup and only for a Pattern, so a copy that has the
      // class from the start stands in for one.
      $this->getSession()->executeScript(
        "document.documentElement.dir = '$dir';"
        . " const old = document.querySelector('vvjl-lightbox');"
        . " const copy = old.cloneNode(true);"
        . " copy.classList.add('vvj-pattern');"
        . " copy.setAttribute('data-eager', '');"
        . " old.replaceWith(copy);"
        . " copy.querySelector('.modal-open').click();"
        . " const fire = (type, x) => copy.querySelector('.lightbox-modal-content').dispatchEvent(new PointerEvent(type,"
        . " {bubbles: true, cancelable: true, pointerId: 7, pointerType: 'touch', clientX: x, clientY: 40}));"
        . " fire('pointerdown', $from);"
        . " fire('pointerup', $to);"
      );
      $this->assertJsCondition("document.querySelector('.lightbox-modal .current-image').textContent === '2'");
    }
  }

  /**
   * An arrow key while the viewer closes does not change the picture.
   */
  public function testArrowKeysDoNothingWhileClosing(): void {
    $this->drupalGet('<front>');
    $assert = $this->assertSession();
    $assert->waitForElement('css', 'vvjl-lightbox .vvjl-inner[class*="grid-count-"]');
    $this->getSession()->getPage()->find('css', 'vvjl-lightbox .modal-open')?->press();
    $this->assertNotNull($assert->waitForElementVisible('css', '.lightbox-modal[aria-hidden="false"]'));
    $this->getSession()->executeScript(
      "document.querySelector('.lightbox-modal .modal-close').click();"
      . " document.querySelector('.lightbox-modal').dispatchEvent(new KeyboardEvent('keydown', { key: 'ArrowRight', bubbles: true, cancelable: true }));"
    );
    $this->assertJsCondition("document.querySelector('.lightbox-modal').getAttribute('aria-hidden') === 'true'");
    $this->assertSame('1', $this->getSession()->evaluateScript("document.querySelector('.lightbox-modal .current-image').textContent"));
  }

}
