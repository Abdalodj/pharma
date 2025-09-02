<?php

/**
 * Sneat Template Helper
 * Utilitaires pour intégrer facilement les assets Sneat dans Laravel
 */

if (!function_exists('sneat_asset')) {
    /**
     * Génère l'URL d'un asset Sneat
     *
     * @param string $path
     * @return string
     */
    function sneat_asset($path)
    {
        return asset('assets/sneat/' . ltrim($path, '/'));
    }
}

if (!function_exists('sneat_css')) {
    /**
     * Génère les tags CSS pour Sneat (à utiliser dans le layout)
     *
     * @param array $additional_css
     * @return string
     */
    function sneat_css($additional_css = [])
    {
        $core_css = [
            'vendor/css/core.css',
            'vendor/css/theme-default.css',
            'vendor/fonts/boxicons.css',
            'css/demo.css'
        ];
        
        $all_css = array_merge($core_css, $additional_css);
        $output = '';
        
        foreach ($all_css as $css) {
            $output .= '<link rel="stylesheet" href="' . sneat_asset($css) . '">' . "\n";
        }
        
        return $output;
    }
}

if (!function_exists('sneat_js')) {
    /**
     * Génère les tags JavaScript pour Sneat (à utiliser dans le layout)
     *
     * @param array $additional_js
     * @return string
     */
    function sneat_js($additional_js = [])
    {
        $core_js = [
            'vendor/libs/jquery/jquery.js',
            'vendor/libs/popper/popper.js',
            'vendor/libs/perfect-scrollbar/perfect-scrollbar.js',
            'vendor/js/helpers.js',
            'js/config.js',
            'js/main.js'
        ];
        
        $all_js = array_merge($core_js, $additional_js);
        $output = '';
        
        foreach ($all_js as $js) {
            $output .= '<script src="' . sneat_asset($js) . '"></script>' . "\n";
        }
        
        return $output;
    }
}

if (!function_exists('sneat_page_js')) {
    /**
     * Génère le JavaScript spécifique à une page Sneat
     *
     * @param string $page
     * @return string
     */
    function sneat_page_js($page)
    {
        $js_file = "js/{$page}.js";
        
        if (file_exists(public_path("assets/sneat/{$js_file}"))) {
            return '<script src="' . sneat_asset($js_file) . '"></script>';
        }
        
        return '';
    }
}

if (!function_exists('sneat_vendor_lib')) {
    /**
     * Inclut une librairie vendor spécifique de Sneat
     *
     * @param string $lib (ex: 'apex-charts', 'masonry')
     * @param array $files (optionnel, sinon détection auto)
     * @return string
     */
    function sneat_vendor_lib($lib, $files = [])
    {
        $output = '';
        $lib_path = "vendor/libs/{$lib}";
        
        if (empty($files)) {
            // Auto-détection des fichiers CSS et JS
            $css_file = "{$lib_path}/{$lib}.css";
            $js_file = "{$lib_path}/{$lib}.js";
            
            if (file_exists(public_path("assets/sneat/{$css_file}"))) {
                $output .= '<link rel="stylesheet" href="' . sneat_asset($css_file) . '">' . "\n";
            }
            
            if (file_exists(public_path("assets/sneat/{$js_file}"))) {
                $output .= '<script src="' . sneat_asset($js_file) . '"></script>' . "\n";
            }
        } else {
            foreach ($files as $file) {
                $file_path = "{$lib_path}/{$file}";
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                
                if ($ext === 'css') {
                    $output .= '<link rel="stylesheet" href="' . sneat_asset($file_path) . '">' . "\n";
                } elseif ($ext === 'js') {
                    $output .= '<script src="' . sneat_asset($file_path) . '"></script>' . "\n";
                }
            }
        }
        
        return $output;
    }
}
