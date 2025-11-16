<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Project;
use app\models\ProjectImage;
use app\models\Product;
use app\models\Career;

/**
 * Command to import existing data to database
 */
class ImportDataController extends Controller
{
    /**
     * Import existing projects, products, and careers data
     */
    public function actionIndex()
    {
        echo "Starting data import...\n";
        
        $this->importProjects();
        $this->importProducts();
        $this->importCareers();
        
        echo "Data import completed!\n";
    }

    /**
     * Import projects
     */
    protected function importProjects()
    {
        echo "Importing projects...\n";
        
        $projects = [
            [
                'title' => 'NAD AL SHEBA GARDENS',
                'slug' => 'nad-al-sheba-gardens',
                'subtitle' => 'Parcel G Villas & Town Houses',
                'description' => 'A prestigious residential development featuring modern architectural excellence. This project showcases our expertise in premium façade solutions, combining contemporary design with superior materials. The development includes luxury villas and townhouses with meticulously crafted exteriors that reflect elegance and sophistication.',
                'location' => 'Dubai, UAE',
                'project_type' => 'Residential Development',
                'main_image' => '/assets/projects/main.jpg',
                'status' => 'published',
                'sort_order' => 1,
                'images' => [
                    '/assets/projects/Nad-Al-Sheba-Gardens-Phase-10-TH1-GARDEN-01.jpg',
                    '/assets/projects/WhatsApp Image 2025-05-20 at 1.05.22 PM.jpeg',
                    '/assets/projects/WhatsApp Image 2025-05-20 at 1.05.31 PM.jpeg',
                ],
            ],
            [
                'title' => 'SPORTZ BY DANUBE',
                'slug' => 'sportz-by-danube',
                'subtitle' => 'Sports City Community',
                'description' => 'An innovative sports-themed residential community designed for active lifestyles. Our façade solutions enhance the vibrant atmosphere with dynamic architectural elements and durable materials. The project features state-of-the-art facilities with exteriors that capture the energy and spirit of sports excellence.',
                'location' => 'Dubai, UAE',
                'project_type' => 'Sports & Recreation',
                'main_image' => '/assets/projects/Sportz-by-Danube-Properties.jpg',
                'status' => 'published',
                'sort_order' => 2,
                'images' => [
                    '/assets/projects/Sportz-by-Danube-Properties-kids-play.jpg',
                    '/assets/projects/sportz-by-danube-popup.jpg',
                ],
            ],
        ];

        foreach ($projects as $projectData) {
            $images = $projectData['images'];
            unset($projectData['images']);
            
            $project = Project::findOne(['slug' => $projectData['slug']]);
            if (!$project) {
                $project = new Project();
                $project->attributes = $projectData;
                $project->created_at = time();
                $project->updated_at = time();
                
                if ($project->save()) {
                    echo "  ✓ Created project: {$project->title}\n";
                    
                    // Import project images
                    foreach ($images as $index => $imagePath) {
                        $projectImage = new ProjectImage();
                        $projectImage->project_id = $project->id;
                        $projectImage->image_path = $imagePath;
                        $projectImage->alt_text = $project->title;
                        $projectImage->sort_order = $index;
                        $projectImage->created_at = time();
                        $projectImage->save();
                    }
                } else {
                    echo "  ✗ Failed to create project: {$projectData['title']}\n";
                    print_r($project->errors);
                }
            } else {
                echo "  - Project already exists: {$projectData['title']}\n";
            }
        }
    }

    /**
     * Import products
     */
    protected function importProducts()
    {
        echo "Importing products...\n";
        
        $products = [
            [
                'name' => 'Aluminium Glazed Curtainwall Systems',
                'slug' => 'curtainwall',
                'category' => 'Curtainwall',
                'short_description' => 'High-performance curtainwall systems including Unitized, Structural Glazing, and Capped.',
                'description' => 'High-performance curtainwall systems including Unitized, Structural Glazing, and Capped.',
                'cover_image' => '/assets/our-products/Aluminium Curtainwall Glazing/Capped Curtainwall System.jpg',
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'name' => 'Aluminium Glazed Doors & Windows',
                'slug' => 'doors-windows',
                'category' => 'Doors & Windows',
                'short_description' => 'Modern and durable aluminium glazed doors and windows for commercial and residential buildings.',
                'description' => 'Modern and durable aluminium glazed doors and windows for commercial and residential buildings.',
                'cover_image' => '/assets/our-products/Aluminium GLazed Doors & Windows/Aluminium Glazed Doors & Windows - Cover Page.jpg',
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'name' => 'Aluminium Decorative Box & Louvers',
                'slug' => 'louvers',
                'category' => 'Louvers',
                'short_description' => 'Stylish and functional aluminium louvers and decorative boxes for ventilation and aesthetics.',
                'description' => 'Stylish and functional aluminium louvers and decorative boxes for ventilation and aesthetics.',
                'cover_image' => '/assets/our-products/Aluminium Louvers/Aluminium Decorative Louver.jpg',
                'status' => 'published',
                'sort_order' => 3,
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::findOne(['slug' => $productData['slug']]);
            if (!$product) {
                $product = new Product();
                $product->attributes = $productData;
                $product->created_at = time();
                $product->updated_at = time();
                
                if ($product->save()) {
                    echo "  ✓ Created product: {$product->name}\n";
                } else {
                    echo "  ✗ Failed to create product: {$productData['name']}\n";
                    print_r($product->errors);
                }
            } else {
                echo "  - Product already exists: {$productData['name']}\n";
            }
        }
    }

    /**
     * Import careers
     */
    protected function importCareers()
    {
        echo "Importing careers...\n";
        
        $careers = [
            [
                'title' => 'Estimation Engineer',
                'description' => '5 Year UAE Experience',
                'location' => 'Dubai, UAE',
                'experience_required' => '5 Year UAE Experience',
                'icon' => 'fa-solid fa-calculator',
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'title' => 'Marketing Executive',
                'description' => '5 Year UAE Experience',
                'location' => 'Dubai, UAE',
                'experience_required' => '5 Year UAE Experience',
                'icon' => 'fa-solid fa-bullhorn',
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'title' => 'Project Engineer',
                'description' => '5 Year UAE Experience',
                'location' => 'Dubai, UAE',
                'experience_required' => '5 Year UAE Experience',
                'icon' => 'fa-solid fa-helmet-safety',
                'status' => 'published',
                'sort_order' => 3,
            ],
            [
                'title' => 'Factory Supervisor',
                'description' => '3 Year GCC Experience',
                'location' => 'Dubai, UAE',
                'experience_required' => '3 Year GCC Experience',
                'icon' => 'fa-solid fa-industry',
                'status' => 'published',
                'sort_order' => 4,
            ],
            [
                'title' => 'Draftsman',
                'description' => '3 Year GCC Experience',
                'location' => 'Dubai, UAE',
                'experience_required' => '3 Year GCC Experience',
                'icon' => 'fa-solid fa-pencil-ruler',
                'status' => 'published',
                'sort_order' => 5,
            ],
            [
                'title' => 'Site Supervisor',
                'description' => '5 Year UAE Experience',
                'location' => 'Dubai, UAE',
                'experience_required' => '5 Year UAE Experience',
                'icon' => 'fa-solid fa-hard-hat',
                'status' => 'published',
                'sort_order' => 6,
            ],
            [
                'title' => 'Fabricators',
                'description' => '',
                'location' => 'Dubai, UAE',
                'experience_required' => '',
                'icon' => 'fa-solid fa-tools',
                'status' => 'published',
                'sort_order' => 7,
            ],
        ];

        foreach ($careers as $careerData) {
            $career = Career::findOne(['title' => $careerData['title']]);
            if (!$career) {
                $career = new Career();
                $career->attributes = $careerData;
                $career->created_at = time();
                $career->updated_at = time();
                
                if ($career->save()) {
                    echo "  ✓ Created career: {$career->title}\n";
                } else {
                    echo "  ✗ Failed to create career: {$careerData['title']}\n";
                    print_r($career->errors);
                }
            } else {
                echo "  - Career already exists: {$careerData['title']}\n";
            }
        }
    }
}

