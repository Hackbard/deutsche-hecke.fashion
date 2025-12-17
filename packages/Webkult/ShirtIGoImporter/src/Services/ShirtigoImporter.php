<?php

namespace Webkult\ShirtIGoImporter\Services;

use Webkult\Api\Shirtigo\WebkultApiShirtigo;
use Webkult\ShirtIGoImporter\Http\Middleware\ShirtigoRateLimiter;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Attribute\Repositories\AttributeFamilyRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ShirtigoImporter
{
    protected $api;
    protected $categoryRepository;
    protected $productRepository;
    protected $attributeFamilyRepository;
    protected array $projectCategoryMap = [];

    public function __construct(
        CategoryRepository $categoryRepository,
        ProductRepository $productRepository,
        AttributeFamilyRepository $attributeFamilyRepository
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->productRepository = $productRepository;
        $this->attributeFamilyRepository = $attributeFamilyRepository;

        $this->initApi();
    }

    protected function initApi()
    {
        $this->api = new WebkultApiShirtigo();
        
        // Get config from Bagisto core config
        $apiKey = core()->getConfigData('shirtigo.settings.api.api_key');
        $baseUrl = core()->getConfigData('shirtigo.settings.api.base_url');

        if ($apiKey) {
            $this->api->withTokenAuth($apiKey);
        }

        // Attach Rate Limiter Middleware
        $this->api->middleware()->onRequest(new ShirtigoRateLimiter());
    }

    public function syncCategories($output = null)
    {
        if ($output) $output->info('Fetching categories from Shirtigo...');

        try {
            $projects = $this->fetchProjects();

            if ($output) $output->progressStart(count($projects));

            foreach ($projects as $project) {
                $this->processCategoryFromProject($project);
                if ($output) $output->progressAdvance();
            }

            if ($output) $output->progressFinish();

        } catch (\Exception $e) {
            Log::error('Shirtigo Category Sync Error: ' . $e->getMessage());
            if ($output) $output->error($e->getMessage());
        }
    }

    protected function processCategoryFromProject($data, $parentId = null)
    {
        $name = $data['name'] ?? ($data['reference'] ?? 'Unknown');
        $originalSlug = Str::slug($name);
        $slug = $originalSlug;
        
        // Check if exists by simple slug match first (Sync behavior)
        $category = $this->categoryRepository->findBySlug($slug);

        if (!$category) {
            // If not found, we are creating. Ensure the slug is truly unique in DB.
            $count = 1;
            while (!$this->categoryRepository->isSlugUnique(null, $slug)) {
                $slug = $originalSlug . '-' . $count++;
            }
            
            $categoryData = [
                'locale' => 'all',
                'name' => $name,
                'slug' => $slug,
                'status' => 1,
                'position' => 1,
                'display_mode' => 'products_and_description',
                'parent_id' => $parentId ?? 1, // 1 is usually Root
                'description' => $data['description'] ?? '',
                'attributes' => [],
            ];
            
            $category = $this->categoryRepository->create($categoryData);
        }

        // Cache mapping for product assignment by id and reference
        if (isset($data['id'])) {
            $this->projectCategoryMap[$data['id']] = $category->id;
        }

        if (isset($data['reference'])) {
            $this->projectCategoryMap[$data['reference']] = $category->id;
        }
    }

    public function syncProducts($output = null)
    {
        if ($output) $output->info('Fetching products from Shirtigo...');

        try {
            $projects = $this->fetchProjects();

            // Ensure categories exist when syncing products
            foreach ($projects as $project) {
                $this->processCategoryFromProject($project);
            }

            $totalProducts = 0;
            foreach ($projects as $project) {
                $projectProducts = $this->fetchProductsByProject($project['reference'] ?? null);
                $totalProducts += count($projectProducts);
            }

            if ($output) {
                $output->progressStart($totalProducts);
            }

            foreach ($projects as $project) {
                $projectProducts = $this->fetchProductsByProject($project['reference'] ?? null);
                foreach ($projectProducts as $shirtigoProduct) {
                    $this->processProduct($shirtigoProduct, $project['reference'] ?? null);
                    if ($output) {
                        $output->progressAdvance();
                    }
                }
            }

            if ($output) {
                $output->progressFinish();
            }

        } catch (\Exception $e) {
            Log::error('Shirtigo Product Sync Error: ' . $e->getMessage());
            if ($output) $output->error($e->getMessage());
        }
    }

    protected function processProduct($data, string $projectReference = null)
    {
        // Mapping Logic
        $reference = $data['reference'] ?? $data['id'];
        $sku = 'SHIRTIGO-' . $reference;

        // Prefer direct SKU lookup to avoid duplicates on the products table
        $product = $this->productRepository->findOneWhere(['sku' => $sku]);

        if (!$product) {
            // Create Product
            // 1. Get Attribute Family (Default)
            $family = $this->attributeFamilyRepository->findWhere(['code' => 'default'])->first();
            if (!$family) {
                $family = $this->attributeFamilyRepository->first();
            }

            // 2. Create Base Product
            $productData = [
                'type' => 'configurable', // Assuming configurable for variants
                'attribute_family_id' => $family->id,
                'sku' => $sku,
            ];

            $product = $this->productRepository->create($productData);
        }

        // Update Product Details
        $updateData = [
            'channel' => core()->getDefaultChannelCode(),
            'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
            'name' => $data['name'] ?? 'Shirtigo Product',
            'short_description' => $data['description'] ?? '',
            'description' => $data['description'] ?? '',
            'price' => $data['price']['amount'] ?? 0, // Need to check if price is net/gross and structure
            'weight' => 0.5, // Default weight
            'status' => 1,
            'visible_individually' => 1,
            'url_key' => $this->uniqueUrlKey($data['name'] ?? $sku, $reference, $product?->id),
            'new' => 1,
        ];

        // Assign category; fallback to root (id 1) if no project mapping found
        if ($projectReference && isset($this->projectCategoryMap[$projectReference])) {
            $updateData['categories'] = [$this->projectCategoryMap[$projectReference]];
        } else {
            $updateData['categories'] = [1];
        }

        $this->productRepository->update($updateData, $product->id);

        // Refresh product flat so it appears in listings without manual save
        $this->reindexProduct($product->id);

        // TODO: Handle Images
        // TODO: Handle Variants (Configurable)
    }

    /**
     * Fetch all projects/collections from Shirtigo.
     */
    protected function fetchProjects(): array
    {
        $response = $this->api->projectApi()->getAllProjectsCollections(
            page: 0,
            items: 50,
            sortCol: 'created_at',
            sortDir: 'desc'
        );

        $data = $response->json();

        return $data['data'] ?? $data ?? [];
    }

    /**
     * Fetch products for a given project.
     */
    protected function fetchProductsByProject(?string $projectId): array
    {
        if (! $projectId) {
            return [];
        }

        $response = $this->api->productApi()->getAllProducts(
            finished: true,
            search: null,
            projectId: $projectId,
            designId: null,
            baseProductId: null,
            tags: null
        );

        $data = $response->json();

        return $data['data'] ?? $data ?? [];
    }

    /**
     * Generate a unique url_key for product.
     */
    protected function uniqueUrlKey(string $baseName, string $reference, ?int $productId = null): string
    {
        $baseSlug = Str::slug($baseName) . '-' . $reference;
        $slug = $baseSlug;
        $suffix = 1;

        // Very lightweight uniqueness check by attempting to find product via url_key attribute.
        // If repository returns null, we consider slug free.
        while (true) {
            $existing = $this->productRepository->findBySlug($slug);

            if (! $existing || ($productId && $existing->id === $productId)) {
                return $slug;
            }

            $slug = $baseSlug . '-' . $suffix++;
        }
    }

    /**
     * Reindex product flat for immediate visibility.
     */
    protected function reindexProduct(int $productId): void
    {
        try {
            app('Webkul\Product\Helpers\Indexers\ProductFlatIndexer')->refresh([$productId]);
        } catch (\Throwable $e) {
            Log::warning('Product flat reindex failed for product '.$productId.': '.$e->getMessage());
        }
    }
}
