<?php

declare(strict_types=1);

namespace WPLand\Core\UI\Controllers;

use WPLand\Core\UI\AppConfig;
use WPLand\Core\UI\Pages\PageRegistry;
use WPLand\Core\Http\API\Controller;
use WP_REST_Response;

final class PagesController extends Controller
{
    public function __construct(private PageRegistry $pages, private AppConfig $config)
    {
    }

    public function getPages(): WP_REST_Response
    {
        return $this->respond([
            'app' => $this->config->metadata(),
            'pages' => $this->pages->pages(),
        ]);
    }
}
