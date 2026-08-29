<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Lightweight View Rendering Engine with Layout & Component Support
 */
class View
{
    protected static array $sections = [];
    protected static ?string $currentSection = null;
    protected static ?string $layout = null;
    protected static array $sharedData = [];

    /**
     * Share data across all views
     */
    public static function share(string|array $key, mixed $value = null): void
    {
        if (is_array($key)) {
            self::$sharedData = array_merge(self::$sharedData, $key);
        } else {
            self::$sharedData[$key] = $value;
        }
    }

    /**
     * Render a view file with data and optional layout
     */
    public static function render(string $viewPath, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $baseViewDir = dirname(__DIR__) . '/Views/';
        $viewFile = $baseViewDir . str_replace('.', '/', $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View file not found: {$viewFile}");
        }

        self::$layout = $layout;
        $mergedData = array_merge(self::$sharedData, $data);
        extract($mergedData, EXTR_SKIP);

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        // If a layout is specified, wrap content into the layout
        if (self::$layout !== null) {
            $layoutFile = $baseViewDir . str_replace('.', '/', self::$layout) . '.php';
            if (!file_exists($layoutFile)) {
                throw new \RuntimeException("Layout file not found: {$layoutFile}");
            }

            // Make $content and sections available to layout
            $sections = self::$sections;
            $flash = Session::getFlash();

            ob_start();
            include $layoutFile;
            $content = ob_get_clean();
        }

        return $content;
    }

    /**
     * Include a reusable view component
     */
    public static function component(string $componentName, array $data = []): void
    {
        $baseViewDir = dirname(__DIR__) . '/Views/components/';
        $componentFile = $baseViewDir . str_replace('.', '/', $componentName) . '.php';

        if (!file_exists($componentFile)) {
            throw new \RuntimeException("Component not found: {$componentFile}");
        }

        $mergedData = array_merge(self::$sharedData, $data);
        extract($mergedData, EXTR_SKIP);

        include $componentFile;
    }

    /**
     * Start capturing a view section (e.g. scripts or styles)
     */
    public static function startSection(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    /**
     * Stop capturing current view section
     */
    public static function endSection(): void
    {
        if (self::$currentSection === null) {
            throw new \LogicException('endSection() called without startSection()');
        }

        self::$sections[self::$currentSection] = ob_get_clean();
        self::$currentSection = null;
    }

    /**
     * Get section content or default
     */
    public static function yieldSection(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }
}
