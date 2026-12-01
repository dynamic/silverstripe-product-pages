# Silverstripe Product Pages

A product catalog for Silverstripe CMS 6, built from pages: product categories, product pages that own their SKU,
images and brochures, and a filterable product file collection.

[![Latest Stable Version](https://poser.pugx.org/dynamic/silverstripe-product-pages/v/stable)](https://packagist.org/packages/dynamic/silverstripe-product-pages)
[![License](https://poser.pugx.org/dynamic/silverstripe-product-pages/license)](https://packagist.org/packages/dynamic/silverstripe-product-pages)

## Relationship to dynamic/silverstripe-products

This package continues the **page-based model** of `dynamic/silverstripe-products` 1.x (product pages own their
SKU, Images and Brochures). `dynamic/silverstripe-products` 2.x moved to a different model (product pages link to a
separate `ProductObject`), so the two lines were split into separate packages.

Namespaces (`Dynamic\Products\...`) and table names are unchanged, so a project on `dynamic/silverstripe-products`
1.x switches by replacing the package in `composer.json` — no data migration beyond the image relation task below.
The two packages conflict and cannot be installed together.

### Upgrading from dynamic/silverstripe-products 1.0.x

`Product.Images` changed from `Image` to `File`, renaming the join column `Product_Images.ImageID` to `FileID`.
After `dev/build`, run once:

```
sake tasks:product-image-relation-update-task
```

## Overview

Products are created as pages in your website, and can be organized by Product Categories. Product files, such as the included Brochures, can be attached to products. With the Product File Collection page, you can display a filterable list of all brochures across the system.

Instructions to create custom product files are included below.

## Requirements

* Silverstripe CMS ^6 (PHP ^8.3)
* dynamic/silverstripe-collection ^4
* symbiote/silverstripe-gridfieldextensions ^5
* bummzack/sortablefile ^3

## Installation

```
composer require dynamic/silverstripe-product-pages
```

## Usage

### Upgrading to 1.1.0

Upgrading from 1.0.x to 1.1.0 will require running the following task as the Product's image upload now supports `mp4` video files for upload.

`sake dev/tasks/product-image-relation-update-task`

### Related Products

If you'd like to add the ability to include related products on a product page, you can apply the `RelatedProductsDataExtension` to `Product`.

In `config.yml`:

```
Dynamic\Products\Page\Product:
  extensions:
    - Dynamic\Products\Extension\RelatedProductsDataExtension
```

Related products can be added to any page type on your website, such as a `BlogPost`.

### Custom Product Files

SilverStripe Products includes a Brochure object, which is an example of a Product File that can be assigned to products. You can create additional product file types per the following example:

```
use Dynamic\Products\Extension\ProductFileDataExtension;

class SpecSheet extends ProductFile
{
	private static $table_name = 'SpecSheet';
	
	private static $extensions = [ProductFileDataExtension::class];
}
```

Then, create a DataExtension and apply it to `Product`. Include the relation to the new product file:

```
private static $many_many = [
	'SpecSheets' => SpecSheet::class,
];

private static $many_many_extraFields = [
	'SpecSheets' => [
		'SortOrder' => 'Int',
	]
];
```

## License

See [License](license.md)

## Maintainers
 * Dynamic <dev@dynamicagency.com>
 
## Bugtracker
Bugs are tracked in the issues section of this repository. Before submitting an issue please read over 
existing issues to ensure yours is unique. 
 
If the issue does look like a new bug:
 
 - Create a new issue
 - Describe the steps required to reproduce your issue, and the expected outcome. Unit tests, screenshots 
 and screencasts can help here.
 - Describe your environment as detailed as possible: SilverStripe version, Browser, PHP version, 
 Operating System, any installed SilverStripe modules.
 
Please report security issues to the module maintainers directly. Please don't file security issues in the bugtracker.
 
## Development and contribution
If you would like to make contributions to the module please ensure you raise a pull request and discuss with the module maintainers.
