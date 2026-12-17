<x-layouts.app :title="$category?->meta_title ?? $category?->name ?? 'Shop'" :description="$category?->meta_description">
    <livewire:shop-index :category="$category" />
</x-layouts.app>
