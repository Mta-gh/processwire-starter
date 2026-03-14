<?php
namespace ProcessWire;

/**
 * Vite helper functions for ProcessWire
 */

function vite($entry)
{
  $templatesPath = __DIR__ . '/';
  $distPath = $templatesPath . 'dist/';
  $hotFile = $distPath . 'hot';

  if (file_exists($hotFile)) {
    // Dev mode
    $viteDevServer = trim(file_get_contents($hotFile));
    if (!$viteDevServer)
      $viteDevServer = 'http://localhost:5173';

    echo '<script type="module" src="' . $viteDevServer . '/@vite/client"></script>';

    // Handle JS entries
    if (str_ends_with($entry, '.js')) {
      echo '<script type="module" src="' . $viteDevServer . '/' . $entry . '"></script>';
    }
    // Handle CSS/SCSS entries
    elseif (str_ends_with($entry, '.scss') || str_ends_with($entry, '.css')) {
      echo '<script type="module" src="' . $viteDevServer . '/' . $entry . '"></script>';
    }
  } else {
    // Prod mode
    $manifestPath = $distPath . '.vite/manifest.json';
    if (!file_exists($manifestPath)) {
      $manifestPath = $distPath . 'manifest.json';
    }

    if (file_exists($manifestPath)) {
      $manifest = json_decode(file_get_contents($manifestPath), true);
      if (isset($manifest[$entry])) {
        $item = $manifest[$entry];
        if (isset($item['file'])) {
          echo '<script type="module" src="/site/templates/dist/' . $item['file'] . '"></script>';
        }
        if (isset($item['css'])) {
          foreach ($item['css'] as $css) {
            echo '<link rel="stylesheet" href="/site/templates/dist/' . $css . '">';
          }
        }
      }
    }
  }
}
