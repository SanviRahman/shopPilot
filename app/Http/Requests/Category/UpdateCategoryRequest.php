<?php

namespace App\Http\Requests\Category;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth('admin')->user()?->can('categories.update');
    }

    public function rules(): array
    {
        /** @var Category $category */
        $category = $this->route('category');

        return [
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if (blank($value) || ! $category) {
                        return;
                    }
                    $parentId = (int) $value;
                    $categoryId = (int) $category->getKey();

                    if ($parentId === $categoryId) {
                        $fail('A category cannot be its own parent.');
                        return;
                    }

                    if (in_array($parentId, $category->allDescendantIds(), true)) {
                        $fail('A child / descendant category cannot be selected as parent (circular tree reference).');
                        return;
                    }

                    $parentCategory = Category::find($parentId);
                    if ($parentCategory && $parentCategory->getDepth() > $category->getDepth()) {
                        $fail('A lower-level category cannot be selected as parent.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:200',
                Rule::unique('categories', 'slug')->ignore($category?->getKey()),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'image_media_id' => ['nullable', 'integer', 'exists:media,id'],
            
            // SEO validation
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'og_image_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:500'],
            'twitter_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'twitter_image_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'remove_image' => ['nullable', 'boolean'],
            'remove_og_image' => ['nullable', 'boolean'],
            'remove_twitter_image' => ['nullable', 'boolean'],
        ];
    }
}