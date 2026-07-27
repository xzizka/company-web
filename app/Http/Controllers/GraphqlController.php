<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\Service;
use App\Models\Product;
use App\Models\PricingPlan;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\CaseStudy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GraphqlController extends Controller
{
    protected array $types = [
        'BlogArticle' => BlogArticle::class,
        'Service' => Service::class,
        'Product' => Product::class,
        'PricingPlan' => PricingPlan::class,
        'TeamMember' => TeamMember::class,
        'Testimonial' => Testimonial::class,
        'Faq' => Faq::class,
        'CaseStudy' => CaseStudy::class,
    ];

    public function __invoke(Request $request): JsonResponse
    {
        $query = $request->input('query', '');
        $variables = $request->input('variables', []);

        if (empty($query)) {
            return response()->json(['errors' => [['message' => 'No query provided']]]);
        }

        try {
            $result = $this->executeQuery($query, $variables);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'errors' => [['message' => $e->getMessage()]],
            ]);
        }
    }

    protected function executeQuery(string $query, array $variables): array
    {
        $query = trim($query);

        if (str_starts_with($query, '{')) {
            return $this->executeSimpleQuery($query, $variables);
        }

        if (preg_match('/mutation\s+(\w+)/', $query, $matches)) {
            return $this->executeMutation($matches[1], $variables);
        }

        return ['errors' => [['message' => 'Unsupported query type']]];
    }

    protected function executeSimpleQuery(string $query, array $variables): array
    {
        if (preg_match('/blogPost(?:s)?\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveBlog($m[1], $m[2], $variables);
        }
        if (preg_match('/services\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(Service::class, 'is_active', $m[2], $variables);
        }
        if (preg_match('/products\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(Product::class, 'is_active', $m[2], $variables);
        }
        if (preg_match('/pricingPlans\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(PricingPlan::class, 'is_active', $m[2], $variables);
        }
        if (preg_match('/teamMembers\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(TeamMember::class, 'is_active', $m[2], $variables);
        }
        if (preg_match('/testimonials\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(Testimonial::class, 'is_approved', $m[2], $variables);
        }
        if (preg_match('/faqs\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(Faq::class, 'is_active', $m[2], $variables);
        }
        if (preg_match('/caseStudies\s*\(([^)]*)\)\s*\{([^}]+)\}/', $query, $m)) {
            return $this->resolveCollection(CaseStudy::class, 'is_published', $m[2], $variables);
        }

        return ['data' => null];
    }

    protected function resolveBlog(string $args, string $fields, array $variables): array
    {
        if (preg_match('/slug:\s*"([^"]+)"/', $args, $m)) {
            $post = BlogArticle::where('slug', $m[1])->firstOrFail();
            return ['data' => ['blogPost' => $this->formatModel($post, $fields)]];
        }

        $first = 10;
        if (preg_match('/first:\s*(\d+)/', $args, $m)) {
            $first = (int) $m[1];
        }

        $posts = BlogArticle::published()->limit($first)->get();
        return ['data' => ['blogPosts' => $posts->map(fn ($p) => $this->formatModel($p, $fields))->toArray()]];
    }

    protected function resolveCollection(string $modelClass, string $activeColumn, string $fields, array $variables): array
    {
        $first = 10;
        if (preg_match('/first:\s*(\d+)/', $fields, $m)) {
            $first = (int) $m[1];
        }

        $items = $modelClass::where($activeColumn, true)->limit($first)->get();
        $typeName = class_basename($modelClass);
        return ['data' => [$typeName . 's' => $items->map(fn ($i) => $this->formatModel($i, $fields))->toArray()]];
    }

    protected function formatModel($model, string $fields): array
    {
        $data = $model->toArray();
        $requested = $this->parseFieldNames($fields);

        if (empty($requested)) {
            return $data;
        }

        return array_intersect_key($data, array_flip($requested));
    }

    protected function parseFieldNames(string $fields): array
    {
        $names = [];
        preg_match_all('/\b([a-z_][a-z0-9_]*)\b(?=\s*[\{:,)\n]|$)/mi', $fields, $m);
        foreach ($m[1] as $name) {
            if (!in_array($name, ['data', 'first', 'page', 'query'])) {
                $names[] = $name;
            }
        }
        return array_unique($names);
    }

    protected function executeMutation(string $name, array $variables): array
    {
        return ['data' => [$name => null, 'message' => 'Mutation not implemented']];
    }
}
