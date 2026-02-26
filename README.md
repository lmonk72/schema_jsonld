# Comms Dealer Schema Markup

Adds JSON-LD structured data (schema.org) markup to pages for enhanced SEO and rich snippets in search results.

## Features

### NewsArticle Schema
- Automatically added to article nodes
- Includes:
  - Headline (node title)
  - Publication date
  - Modification date
  - Author information
  - Featured image
  - Description
  - Keywords (from tags)
  - Publisher information

### Organization Schema
- Adds site-wide organization information
- Includes:
  - Organization name
  - Site URL
  - Logo
  - Social media profiles (configurable)

## Installation

1. Place the module in `/web/modules/custom/commsdealer_schema/`
2. Enable via Drush:
   ```bash
   drush pm:install commsdealer_schema
   ```
   Or via Drupal admin UI

## Configuration

No configuration needed for basic functionality. The module automatically:
- Detects article nodes and adds NewsArticle schema
- Adds Organization schema to all pages

### Customization

Edit `commsdealer_schema.module` to:
- Add social media profiles to Organization schema
- Modify image dimensions
- Add additional schema types
- Customize field mapping

## Schema Types Included

- **NewsArticle** - For article content type
- **Organization** - For site-wide information
- **ImageObject** - For featured images
- **Person** - For author information

## Testing

Validate your schema markup:
1. Google Rich Results Test: https://search.google.com/test/rich-results
2. Schema.org Validator: https://validator.schema.org/

## Dependencies

- Drupal 10+
- Node module

## Author

Claude Code

## License

GPL-2.0+
