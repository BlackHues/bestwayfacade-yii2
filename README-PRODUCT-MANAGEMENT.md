# Product Management Guide

## Overview

Each product can have:
1. **Basic Information** - Name, slug, category, description
2. **Cover Image** - Main image for product listing
3. **Gallery Images** - Multiple images displayed on product category page
4. **Features/Highlights** - Key features with icons and descriptions

## Admin Panel Features

### Product Management

#### 1. Create Product
- Go to: `/admin/product/create`
- Fill in basic information
- Upload cover image
- After creating, manage images and features from product view

#### 2. Manage Gallery Images
- Go to: Product View → Click "Manage Images"
- Upload multiple images
- Images will be displayed as thumbnails on product category page
- Delete images individually
- First image becomes main gallery image

#### 3. Manage Features/Highlights
- Go to: Product View → Click "Manage Features"
- Add features with:
  - **Icon** - FontAwesome class (e.g., `fas fa-check-circle`)
  - **Title** - Feature description (e.g., "High-performance insulation")
- Delete features individually

### Database Structure

#### Product Table
- `id` - Primary key
- `name` - Product name
- `slug` - URL slug (auto-generated if empty)
- `category` - Product category
- `description` - Full description
- `short_description` - Brief description
- `cover_image` - Main image path
- `status` - published/draft
- `sort_order` - Display order

#### Product Images Table
- `id` - Primary key
- `product_id` - Foreign key to products
- `image_path` - Image file path
- `alt_text` - Alt text for image
- `sort_order` - Display order
- `created_at` - Creation timestamp

#### Product Features Table
- `id` - Primary key
- `product_id` - Foreign key to products
- `icon` - FontAwesome icon class
- `title` - Feature title/description
- `sort_order` - Display order
- `created_at` - Creation timestamp

## Frontend Display

### Product Category Page
- URL: `/our-products/category/{slug}`
- Displays:
  - Product title
  - Description
  - Main gallery image (first image or cover image)
  - Thumbnail gallery (all images)
  - Features/Highlights with icons

### Product Listing Page
- URL: `/our-products`
- Shows products grouped by category
- Displays cover image and basic info

## Example Usage

### Creating a Product with Images and Features

1. **Create Product:**
   ```
   Name: Aluminium Glazed Curtainwall Systems
   Slug: curtainwall
   Category: Curtainwall
   Description: High-performance curtainwall systems...
   Cover Image: [Upload image]
   ```

2. **Add Gallery Images:**
   - Go to product view
   - Click "Manage Images"
   - Upload 3-5 gallery images
   - First image becomes main display

3. **Add Features:**
   - Go to product view
   - Click "Manage Features"
   - Add features:
     - Icon: `fas fa-thermometer-three-quarters`, Title: "High-performance insulation"
     - Icon: `fas fa-building`, Title: "Aesthetic and modern look"
     - Icon: `fas fa-cloud-sun-rain`, Title: "Weather-resistant & durable"

## Image Requirements

- **Supported formats:** JPG, PNG, GIF, WebP
- **Recommended size:** 1200x800px or larger
- **Storage:** Images saved to `/assets/our-products/`
- **Naming:** Auto-generated unique filenames

## Features Tips

- Use FontAwesome icons (https://fontawesome.com/icons)
- Common icon classes:
  - `fas fa-check-circle` - Check mark
  - `fas fa-thermometer-three-quarters` - Temperature
  - `fas fa-building` - Building
  - `fas fa-shield-alt` - Shield/Security
  - `fas fa-lightbulb` - Light/Energy
  - `fas fa-cloud-sun-rain` - Weather

## Frontend URL Structure

- Product listing: `/our-products`
- Product category page: `/our-products/category/curtainwall`
- Admin: `/admin/product/index`

