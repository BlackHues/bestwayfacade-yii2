<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class OurProductsController extends Controller
{
    /**
     * Displays products listing page.
     *
     * @return string
     */
    public function actionIndex()
    {
        $products = \app\models\Product::getPublished();
        
        // Group products by category
        $productsByCategory = [];
        foreach ($products as $product) {
            $category = $product->category ?: 'Other';
            if (!isset($productsByCategory[$category])) {
                $productsByCategory[$category] = [];
            }
            $productsByCategory[$category][] = $product;
        }
        
        return $this->render('index', [
            'productsByCategory' => $productsByCategory,
        ]);
    }

    /**
     * Displays product category page.
     *
     * @param string $category
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionCategory($category)
    {
        // Try to find product by slug first
        $product = \app\models\Product::findBySlug($category);
        
        if ($product) {
            // Load related images and features
            $product->populateRelation('productImages', $product->productImages);
            $product->populateRelation('productFeatures', $product->productFeatures);
            
            return $this->render('category', [
                'product' => $product,
                'categoryKey' => $category,
            ]);
        }
        
        // Fallback to hardcoded categories for backward compatibility
        $categories = [
            "curtainwall" => [
                "title" => "Aluminium Glazed Curtainwall Systems",
                "description" => "High-performance curtainwall systems including Unitized, Structural Glazing, and Capped.",
                "images" => [
                    "/assets/our-products/Aluminium Curtainwall Glazing/Capped Curtainwall System.jpg",
                    "/assets/our-products/Aluminium Curtainwall Glazing/Curtainwall Front Cover Page.jpg",
                    "/assets/our-products/Aluminium Curtainwall Glazing/Curtainwall with Openables.jpg",
                    "/assets/our-products/Aluminium Curtainwall Glazing/Structural Glazing.jpg",
                    "/assets/our-products/Aluminium Curtainwall Glazing/Unitized Curtinwall System.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-thermometer-three-quarters", "text" => "High-performance insulation"],
                    ["icon" => "fas fa-building", "text" => "Aesthetic and modern look"],
                    ["icon" => "fas fa-cloud-sun-rain", "text" => "Weather-resistant & durable"]
                ]
            ],
            "doors-windows" => [
                "title" => "Aluminium Glazed Doors & Windows",
                "description" => "Modern and durable aluminium glazed doors and windows for commercial and residential buildings.",
                "images" => [
                    "/assets/our-products/Aluminium GLazed Doors & Windows/Aluminium Glazed Doors & Windows - Cover Page.jpg",
                    "/assets/our-products/Aluminium GLazed Doors & Windows/Hinged Aluminium Glass Doors.jpg",
                    "/assets/our-products/Aluminium GLazed Doors & Windows/Hinged ALuminium Glass Sliding Folding Door System.jpg",
                    "/assets/our-products/Aluminium GLazed Doors & Windows/Hinged Aluminium GLass Sliding Windows & Doors.jpg",
                    "/assets/our-products/Aluminium GLazed Doors & Windows/Hinged Aluminium Glass Windows.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-lightbulb", "text" => "Energy-efficient glazing"],
                    ["icon" => "fas fa-lock", "text" => "Secure and sturdy"],
                    ["icon" => "fas fa-palette", "text" => "Customizable designs"]
                ]
            ],
            "louvers" => [
                "title" => "Aluminium Decorative Box & Louvers",
                "description" => "Stylish and functional aluminium louvers and decorative boxes for ventilation and aesthetics.",
                "images" => [
                    "/assets/our-products/Aluminium Louvers/Aluminium Decorative Louver.jpg",
                    "/assets/our-products/Aluminium Louvers/Aluminium Louver Face Page.jpg",
                    "/assets/our-products/Aluminium Louvers/Fixed Louvers.jpg",
                    "/assets/our-products/Aluminium Louvers/Louver Doors & Windows.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-wind", "text" => "Improves ventilation"],
                    ["icon" => "fas fa-cloud-showers-heavy", "text" => "Weather and corrosion resistant"],
                    ["icon" => "fas fa-brush", "text" => "Enhances aesthetics"]
                ]
            ],
            "skylights" => [
                "title" => "Aluminium Skylights & Canopies",
                "description" => "Enhance your space with durable, stylish aluminium skylights and canopies, offering natural light, weather protection, and modern elegance for homes and businesses.",
                "images" => [
                    "/assets/our-products/Aluminium Glass Skylight/Aluminium Glass Skylights.jpg",
                    "/assets/our-products/Aluminium Glass Skylight/Glass Canopies.jpg",
                    "/assets/our-products/Aluminium Glass Skylight/Roof Lights.jpg",
                    "/assets/our-products/Aluminium Glass Skylight/Skylight & Canopies Cover Page.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-sun", "text" => "Maximizes natural light"],
                    ["icon" => "fas fa-bolt", "text" => "Reduces electricity consumption"],
                    ["icon" => "fas fa-shield-alt", "text" => "Weather-sealed & durable"]
                ]
            ],
            "handrails" => [
                "title" => "Glass Handrails & Balustrades",
                "description" => "Enhance safety and style with glass handrails & balustrades, offering sleek, modern aesthetics, durability, and unobstructed views. Ideal for balconies, staircases, and facades, they ensure elegance with strength and low maintenance.",
                "images" => [
                    "/assets/our-products/Glass Handrails & Balustrades/SS Stud Type Glass Handrails.jpg",
                    "/assets/our-products/Glass Handrails & Balustrades/Aluminium Glass Handrails.jpg",
                    "/assets/our-products/Glass Handrails & Balustrades/Glass Handrails Front Cover Page.jpg",
                    "/assets/our-products/Glass Handrails & Balustrades/SS Glass Handrail.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-eye", "text" => "Transparent and sleek design"],
                    ["icon" => "fas fa-hard-hat", "text" => "Strong and impact-resistant"],
                    ["icon" => "fas fa-water", "text" => "Weatherproof materials"]
                ]
            ],
            "glass-partitions" => [
                "title" => "Frameless Glass Partitions",
                "description" => "Create modern, adaptable spaces with frameless glass partitions featuring smart glass technology for instant privacy. Offering sleek aesthetics, sound insulation, and transparency, they're perfect for offices and interiors, ensuring elegance and flexibility.",
                "images" => [
                    "/assets/our-products/Frameless Glass Partitions/Cover Page.jpg",
                    "/assets/our-products/Frameless Glass Partitions/Frameless Glass Doors.jpg",
                    "/assets/our-products/Frameless Glass Partitions/Office Glass Partitions.jpg",
                    "/assets/our-products/Frameless Glass Partitions/Shower Glass Partition.jpg",
                    "/assets/our-products/Smart Glass Technology/Smart Glass Cover Page.jpg",
                    "/assets/our-products/Smart Glass Technology/Smart Glass Partition.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-volume-mute", "text" => "Provides acoustic insulation"],
                    ["icon" => "fas fa-magic", "text" => "Smart glass technology"],
                    ["icon" => "fas fa-desktop", "text" => "Enhances workspace aesthetics"]
                ]
            ],
            "aluminium-composite" => [
                "title" => "Aluminium Composite Panels Cladding",
                "description" => "Aluminium Composite Panels (ACP) are lightweight, durable, and versatile materials used for cladding, signage, and interior applications. They offer weather resistance, fire resistance, and a sleek, modern finish, making them ideal for both commercial and residential projects.",
                "images" => [
                    "/assets/our-products/ACP - Aluminium Composite Panel Cladding Works/ACP Canopy Cladding.jpg",
                    "/assets/our-products/ACP - Aluminium Composite Panel Cladding Works/Aluminium Composite Panel Cladding - Cover Page.jpg",
                    "/assets/our-products/ACP - Aluminium Composite Panel Cladding Works/ACP Wall Cladding.jpg",
                    "/assets/our-products/ACP - Aluminium Composite Panel Cladding Works/ACP Column CLadding.jpg",
                    "/assets/our-products/ACP - Aluminium Composite Panel Cladding Works/Decorative ACP Cladding Works.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-shield-alt", "text" => "Weather & fire resistant"],
                    ["icon" => "fas fa-palette", "text" => "Wide range of colors & finishes"],
                    ["icon" => "fas fa-ruler-combined", "text" => "Lightweight & easy to install"],
                ]
            ],
            "kitchen-cabinets" => [
                "title" => "Aluminium Kitchen Cabinets",
                "description" => "Upgrade your kitchen with aluminium kitchen cabinets, offering sleek design, durability, and resistance to moisture, rust, and pests. Easy to maintain and stylish, they ensure a modern, long-lasting, and hygienic cooking space.",
                "images" => [
                    "/assets/our-products/Kitchen Cabinet Works/Cover Page.jpg",
                    "/assets/our-products/Kitchen Cabinet Works/Aluminium Kitchen Cabinets.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-tint", "text" => "Moisture & rust-resistant"],
                    ["icon" => "fas fa-cog", "text" => "Durable and stylish"],
                    ["icon" => "fas fa-broom", "text" => "Easy to clean & maintain"]
                ]
            ],
            "fire-rated" => [
                "title" => "Fire-rated & Soundproof Windows",
                "description" => "Ensure safety and comfort with fire-rated & soundproof windows, offering superior fire resistance, noise reduction, and energy efficiency. Ideal for homes and commercial spaces, they provide protection, peace, and modern aesthetics",
                "images" => [
                    "/assets/our-products/Fire-rated & Bullet Proof Windows & Doors/Cover Page.jpg",
                    "/assets/our-products/Fire-rated & Bullet Proof Windows & Doors/Bullet Proof Windows.jpg",
                    "/assets/our-products/Fire-rated & Bullet Proof Windows & Doors/Fire-Rated Doors & WIndows.jpg",
                    "/assets/our-products/Sound Proof & Acoustic Systems/Cover Page.jpg",
                    "/assets/our-products/Sound Proof & Acoustic Systems/Acoustic Glass PArtition.jpg",
                    "/assets/our-products/Sound Proof & Acoustic Systems/Acoustic Louvers.jpg",
                    "/assets/our-products/Sound Proof & Acoustic Systems/Acoustic Sound Proof Windows.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-fire", "text" => "Fireproof glass for safety"],
                    ["icon" => "fas fa-volume-off", "text" => "Reduces noise pollution"],
                    ["icon" => "fas fa-battery-full", "text" => "Energy-efficient"]
                ]
            ],
            "wood-panels" => [
                "title" => "Wooden Decorative Panels",
                "description" => "Enhance interiors with wooden decorative panels, offering warmth, elegance, and timeless charm. Perfect for walls and ceilings, they provide durability, acoustic benefits, and a sophisticated touch to any space.",
                "images" => [
                    "/assets/our-products/Specialized Aluminium Decoration Work/7113.jpg",
                    "/assets/our-products/Specialized Aluminium Decoration Work/926.jpg",
                    "/assets/our-products/Specialized Aluminium Decoration Work/68883.jpg",
                    "/assets/our-products/Specialized Aluminium Decoration Work/1882.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-tree", "text" => "Elegant and timeless"],
                    ["icon" => "fas fa-microphone", "text" => "Acoustic benefits"],
                    ["icon" => "fas fa-paint-roller", "text" => "Enhances interior aesthetics"]
                ]
            ],
            "spider-glazing" => [
                "title" => "Spider Glazing System",
                "description" => "Achieve a sleek, modern facade with spider glazing, offering seamless transparency, structural strength, and weather resistance. Ideal for commercial buildings, it ensures maximum natural light, durability, and an elegant architectural appeal.",
                "images" => [
                    "/assets/our-products/Spider Glass System/Spider Glazing - Cover Page.jpg",
                    "/assets/our-products/Spider Glass System/Spider Glazing.jpg",
                ],
                "advantages" => [
                    ["icon" => "fas fa-window-maximize", "text" => "Seamless, modern appearance"],
                    ["icon" => "fas fa-lightbulb", "text" => "Allows natural light"],
                    ["icon" => "fas fa-shield-alt", "text" => "Strong, weather-resistant"]
                ]
            ]
        ];

        if (!isset($categories[$category])) {
            throw new NotFoundHttpException('Category not found.');
        }

        return $this->render('category', [
            'category' => $categories[$category],
            'categoryKey' => $category,
        ]);
    }
}

