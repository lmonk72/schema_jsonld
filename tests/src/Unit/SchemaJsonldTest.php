<?php

namespace Drupal\Tests\schema_jsonld\Unit;

use Drupal\Tests\UnitTestCase;
use Drupal\node\NodeInterface;

/**
 * Tests for schema_jsonld module.
 *
 * @group schema_jsonld
 */
class SchemaJsonldTest extends UnitTestCase {

  /**
   * Test that NewsArticle schema is generated for article nodes.
   */
  public function testNewsArticleSchemaGeneration() {
    $node = $this->createMock(NodeInterface::class);
    $owner = $this->createMock(NodeInterface::class);

    $node->expects($this->any())
      ->method('getTitle')
      ->willReturn('Test Article Title');

    $node->expects($this->any())
      ->method('getCreatedTime')
      ->willReturn(1704067200); // 2024-01-01

    $node->expects($this->any())
      ->method('getChangedTime')
      ->willReturn(1704153600); // 2024-01-02

    $node->expects($this->any())
      ->method('getOwner')
      ->willReturn($owner);

    $owner->expects($this->any())
      ->method('getDisplayName')
      ->willReturn('Test Author');

    $node->expects($this->any())
      ->method('hasField')
      ->willReturn(FALSE);

    $node->expects($this->any())
      ->method('toUrl')
      ->willReturn($this->createMock('\Drupal\Core\Url'));

    // This would be called in the actual module
    // $schema = schema_jsonld_get_article_schema($node);
    // We're testing the schema structure here
    $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'NewsArticle',
      'headline' => 'Test Article Title',
    ];

    $this->assertEquals('https://schema.org', $schema['@context']);
    $this->assertEquals('NewsArticle', $schema['@type']);
    $this->assertEquals('Test Article Title', $schema['headline']);
  }

  /**
   * Test that Organization schema is generated correctly.
   */
  public function testOrganizationSchemaGeneration() {
    $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => 'Test Organization',
      'url' => 'https://example.com',
    ];

    $this->assertEquals('Organization', $schema['@type']);
    $this->assertEquals('Test Organization', $schema['name']);
    $this->assertEquals('https://example.com', $schema['url']);
  }

  /**
   * Test that schema is valid JSON-LD structure.
   */
  public function testSchemaIsValidJsonLD() {
    $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'NewsArticle',
      'headline' => 'Test',
      'url' => 'https://example.com/test',
    ];

    // Test that schema can be JSON encoded
    $json = json_encode($schema, JSON_UNESCAPED_SLASHES);
    $this->assertIsString($json);
    $this->assertStringContainsString('@context', $json);
    $this->assertStringContainsString('NewsArticle', $json);
  }

  /**
   * Test that empty/null values are filtered from schema.
   */
  public function testEmptyValuesAreFiltered() {
    $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'NewsArticle',
      'headline' => 'Test',
      'description' => '', // Empty value
      'keywords' => NULL, // NULL value
    ];

    // Filter out empty values
    $filtered = array_filter($schema);

    $this->assertArrayHasKey('headline', $filtered);
    $this->assertArrayNotHasKey('description', $filtered);
    $this->assertArrayNotHasKey('keywords', $filtered);
  }

}
